<?php
require_once('couch/cms.php');

// Decode only the scalar, base64-encoded tile schema used by the installed addon.
function couch_api_decode_mosaic_schema($raw) {
	if (!is_string($raw) || strlen($raw) > 1048576) return false;
	$schema = @unserialize($raw, array('allowed_classes' => false));
	if (!is_array($schema) || count($schema) > 1000) return false;
	$decoded = array();
	foreach ($schema as $key => $tile) {
		if (!is_string($key) || $key === '' || !is_array($tile) || count($tile) > 32) return false;
		$decoded[$key] = array();
		foreach ($tile as $name => $value) {
			if (!is_string($name) || !is_string($value)) return false;
			$value = base64_decode($value, true);
			if ($value === false) return false;
			$decoded[$key][$name] = $value;
		}
		if (!isset($decoded[$key]['name'], $decoded[$key]['tpl_name'], $decoded[$key]['tpl_id'])
			|| $decoded[$key]['name'] !== $key
			|| !preg_match('/^[A-Za-z0-9_-]+$/D', $decoded[$key]['tpl_name'])
			|| !preg_match('/^[1-9][0-9]*$/D', $decoded[$key]['tpl_id'])) return false;
	}
	return $decoded;
}

// Share URL and local-upload path checks without treating files as images.
function couch_api_file_value_error($value, $kind) {
	global $Config;
	$local_prefix = $Config['k_append_url'].$Config['UserFilesPath'].$kind.'/';
	if ($value !== '') {
		$url = filter_var($value, FILTER_VALIDATE_URL);
		$parts = $url ? parse_url($url) : false;
		if (!$parts || !isset($parts['scheme'], $parts['host']) || !in_array(strtolower($parts['scheme']), array('http', 'https'), true) || isset($parts['user']) || isset($parts['pass']) || preg_match('/[\x00-\x20\x7f]/', $value)) {
			return 'File fields require an absolute HTTP or HTTPS URL, or an empty string.';
		}
		if (strpos($value, $local_prefix) === 0) {
			$relative = substr($value, strlen($local_prefix));
			if ($relative === '' || strpbrk($relative, '?#\\') !== false || preg_match('/%(?![0-9a-fA-F]{2})/', $relative)) return 'Invalid local file path.';
			$decoded = rawurldecode($relative);
			$root = realpath($Config['UserFilesAbsolutePath'].$kind);
			if (!$root || strpos($decoded, "\0") !== false || preg_match('/[\x00-\x1f\x7f\\\\]/', $decoded)) return 'Invalid local file path.';
			$parts = explode('/', $decoded);
			$path = $root;
			foreach ($parts as $part) {
				if ($part === '' || $part === '.' || $part === '..') return 'Invalid local file path.';
				$path .= DIRECTORY_SEPARATOR.$part;
				if (is_link($path)) return 'Local file paths cannot contain symlinks.';
			}
			$resolved = realpath($path);
			if (!$resolved || strpos($resolved, $root.DIRECTORY_SEPARATOR) !== 0 || !is_file($resolved) || !is_readable($resolved)) return 'Local file must be readable within its uploads directory.';
			if ($kind === 'image' && !@getimagesize($resolved)) return 'Local image must be a readable image within uploads/image/.';
		}
	}
	return '';
}

function couch_api_image_value_error($value, $existing, $local_prefix) {
	return couch_api_file_value_error($value, 'image');
}
?>

<cms:content_type 'application/json' />


<cms:capture into='response' is_json='1'>{
	"success" : true,
	"message" : "Reached API"
}</cms:capture>


<!--
	:: FUNCTIONS
	| 'dd' -- die and dump, for debugging
	| 'set-this' -- for use within Couch arrays for converting given variables into key / value pairs
	| 'curl' -- fetch content with http requests
	| 'print-r-to-array' -- converts a PHP print_r dump back into an array
	| 'dump-to-array' -- converts a CouchCMS HTML dump into an array
	| 'post-or-get' -- returns POST or GET data
	| 'resource-by-id' -- fetch info about a given Couch page ID (including its parent template)
	| 'api-response' -- aborts the script and returns a JSON response for the API
	| 'api-abort' -- abrots the script and returns success: false by default, usually used for debugging
-->


<cms:func 'dd' message='' all='0'>
	<cms:abort>
		<cms:if message>
			<cms:show message />
		<cms:else_if all='1' />
			<cms:dump_all />
		<cms:else />
			<cms:dump />
		</cms:if>
	</cms:abort>
</cms:func>

<!-- Couch may filter relation values; never report success without checking the readback. -->
<cms:func 'api-verify-relations'>
	<cms:php>
		global $CTX;
		$fields = $CTX->get('request.api.template.fields');
		$posted = $CTX->get('request.resource.postings');
		$record = $CTX->get('api_record');
		$mismatch = false;
		foreach ((array)$fields as $field) {
			if (!isset($field['name'], $field['type']) || $field['type'] !== 'relation' || !is_array($posted) || !array_key_exists($field['name'], $posted)) continue;
			$name = $field['name'];
			if (!isset($record['fields']) || !array_key_exists($name, $record['fields']) || !is_string($record['fields'][$name])) { $mismatch = true; break; }
			$expected = $posted[$name] === '' ? array() : explode(',', $posted[$name]);
			$actual = $record['fields'][$name] === '' ? array() : explode(',', $record['fields'][$name]);
			sort($expected); sort($actual);
			if ($expected !== $actual) { $mismatch = true; break; }
		}
		$CTX->set('api_relation_readback_failed', $mismatch ? '1' : '0', 'global');
		$import = $CTX->get('api_image_import');
		$image_mismatch = is_array($import) && !$CTX->get('api_tile_image_import') && (!isset($record['fields'][$import['field']]) || $record['fields'][$import['field']] !== $import['url']);
		$CTX->set('api_import_readback_failed', $image_mismatch ? '1' : '0', 'global');
	</cms:php>
	<cms:if api_relation_readback_failed='1'>
		<cms:php>http_response_code(409);</cms:php>
		<cms:call 'api-abort' message='The saved relation did not match the request; changes may have been applied. Read the record before retrying.' />
	</cms:if>
	<cms:if api_import_readback_failed='1'>
		<cms:php>http_response_code(409);</cms:php>
		<cms:call 'api-abort' message='The saved image did not match the imported file; changes may have been applied. Read the record before retrying.' />
	</cms:if>
</cms:func>

<!-- Verify the requested mosaic order after Couch has persisted the parent. -->
<cms:func 'api-verify-mosaic-order'>
	<cms:php>
		global $CTX;
		$fields = (array)$CTX->get('request.api.template.fields');
		$posted = $CTX->get('request.resource.postings');
		$record = $CTX->get('api_record');
		$mismatch = false;
		foreach ($fields as $field) {
			if (!isset($field['name'], $field['type']) || $field['type'] !== '__mosaic' || !is_array($posted) || !array_key_exists($field['name'], $posted)) continue;
			$name = $field['name'];
			if (!isset($record['fields'][$name]['rows']) || !is_array($record['fields'][$name]['rows'])) { $mismatch = true; break; }
			$expected = array();
			foreach ($posted[$name] as $row) $expected[] = (string)$row['pid'];
			$actual = array();
			foreach ($record['fields'][$name]['rows'] as $row) {
				if (!is_array($row) || !isset($row['id'])) { $mismatch = true; break; }
				$actual[] = (string)$row['id'];
			}
			if ($expected !== $actual) $mismatch = true;
			if ($mismatch) break;
		}
		$CTX->set('api_mosaic_order_mismatch', $mismatch ? '1' : '0', 'global');
	</cms:php>
	<cms:if api_mosaic_order_mismatch='1'>
		<cms:php>http_response_code(409);</cms:php>
		<cms:call 'api-abort' message='The saved mosaic order did not match the request; changes may have been applied. Read the record before retrying.' />
	</cms:if>
</cms:func>

<!-- Build tile pages after the parent exists, then attach successful tiles in order. -->
<cms:func 'api-build-mosaic'>
	<cms:php>
		global $CTX;
		$build = $CTX->get('api_mosaic_build');
		$GLOBALS['api_mosaic_build_result'] = array('parentId'=>(string)$CTX->get('api_build_parent_id'), 'field'=>$build['field'], 'created'=>array(), 'failures'=>array(), 'attached'=>false);
		$GLOBALS['api_mosaic_build_expected'] = array();
		$CTX->set('api_build_failed', '0', 'global');
	</cms:php>
	<cms:each api_mosaic_build.tiles as='build_tile'>
		<cms:php>
			global $CTX, $FUNCS;
			$tile = $CTX->get('build_tile');
			$tpl_id = (int)$tile['template_id'];
			$GLOBALS['api_build_listener'] = function(&$insert, &$page) use ($tpl_id) {
				if ((int)$page->tpl_id === $tpl_id) {
					$insert['ref_count'] = 0;
					$insert['status'] = K_MOSAIC_STATUS_ORPHAN;
				}
			};
			$FUNCS->add_event_listener('alter_create_insert', $GLOBALS['api_build_listener']);
			$CTX->set('api_build_title', 'api-tile-'.bin2hex(random_bytes(12)), 'global');
		</cms:php>
		<cms:db_persist _masterpage=build_tile.template _mode='create' _fields=build_tile.fields k_page_title=api_build_title k_page_name=api_build_title>
			<cms:if k_success>
				<cms:php>
					global $CTX;
					$tile = $CTX->get('build_tile');
					$id = (string)$CTX->get('k_last_insert_id');
					$GLOBALS['api_mosaic_build_result']['created'][] = array('id'=>$id, 'type'=>$tile['type'], 'index'=>$tile['index']);
					$GLOBALS['api_mosaic_build_expected'][$id] = array('type'=>$tile['type'], 'fields'=>$tile['fields']);
				</cms:php>
			<cms:else />
				<cms:php>
					global $CTX;
					$tile = $CTX->get('build_tile');
					$GLOBALS['api_mosaic_build_result']['failures'][] = array('type'=>$tile['type'], 'index'=>$tile['index'], 'message'=>(string)$CTX->get('k_error'));
					$CTX->set('api_build_failed', '1', 'global');
				</cms:php>
			</cms:if>
		</cms:db_persist>
		<cms:php>
			global $FUNCS;
			$FUNCS->remove_event_listener('alter_create_insert', $GLOBALS['api_build_listener']);
			unset($GLOBALS['api_build_listener']);
		</cms:php>
	</cms:each>
	<cms:php>
		global $CTX;
		$build = $CTX->get('api_mosaic_build');
		$ids = $build['existing'];
		$insert = array();
		foreach ($GLOBALS['api_mosaic_build_result']['created'] as $tile) $insert[] = $tile['id'];
		array_splice($ids, $build['position'], 0, $insert);
		$rows = array();
		foreach ($ids as $id) $rows[] = array('pid'=>$id);
		$_POST['_f_'.$build['field'].'_sortorder'] = '';
		$CTX->set('api_build_postings', array($build['field']=>$rows), 'global');
		$CTX->set('request.resource.postings.'.$build['field'], $rows, 'global');
	</cms:php>
	<cms:db_persist _masterpage=request.api.template.name _mode='edit' _page_id=api_build_parent_id _fields=api_build_postings>
		<cms:if k_success>
			<cms:php>$GLOBALS['api_mosaic_build_result']['attached'] = true;</cms:php>
		<cms:else />
			<cms:php>
				global $CTX, $FUNCS;
				$GLOBALS['api_mosaic_build_result']['failures'][] = array('stage'=>'attach', 'message'=>(string)$CTX->get('k_error'));
				$CTX->set('api_build_failed', '1', 'global');
			</cms:php>
		</cms:if>
	</cms:db_persist>
</cms:func>

<cms:func 'api-verify-mosaic-build'>
	<cms:php>
		global $CTX;
		$valid = true;
		if (!empty($GLOBALS['api_mosaic_build_result'])) {
			$build = $GLOBALS['api_mosaic_build_result'];
			$record = $CTX->get('api_record');
			$rows = isset($record['fields'][$build['field']]['rows']) ? $record['fields'][$build['field']]['rows'] : array();
			$by_id = array();
			foreach ($rows as $row) if (isset($row['id'])) $by_id[(string)$row['id']] = $row;
			foreach ($GLOBALS['api_mosaic_build_expected'] as $id => $expected) {
				if (!isset($by_id[$id]['type'], $by_id[$id]['fields']) || $by_id[$id]['type'] !== $expected['type']) { $valid = false; break; }
				foreach ($expected['fields'] as $key => $value) {
					if (!isset($by_id[$id]['fields'][$key]) || $by_id[$id]['fields'][$key] !== $value) { $valid = false; break 2; }
				}
			}
		}
		$CTX->set('api_build_readback_valid', $valid ? '1' : '0', 'global');
	</cms:php>
	<cms:if api_build_readback_valid='0'>
		<cms:php>http_response_code(409);</cms:php>
		<cms:call 'api-abort' message='A built tile did not match the requested values.' />
	</cms:if>
</cms:func>

<!-- Build the same record in every page context, including structured fields. -->
<cms:func 'api-build-record'>
	<!-- Fail closed before serializing a page above the administrator baseline. -->
	<cms:php>
		global $CTX;
		$template_id = (int)$CTX->get('k_template_id');
		$page_id = (int)$CTX->get('k_page_id');
		$access_check = 'error';
		if ($template_id > 0 && $page_id > 0) {
			$page = new KWebpage($template_id, $page_id);
			if (!$page->error) {
				$inherited = false;
				$access_check = $page->get_access_level($inherited) <= K_ACCESS_LEVEL_ADMIN ? 'allowed' : 'denied';
			}
			$page->destroy();
			unset($page);
		}
		$CTX->set('api_record_access_check', $access_check, 'global');
		if ($access_check !== 'allowed') {
			$response = $CTX->get('response');
			unset($response['data'], $response['totalRecords'], $response['paginateLimit'], $response['hasMore'], $response['nextOffset']);
			$CTX->set('response', $response, 'global');
		}
	</cms:php>
	<cms:if api_record_access_check='error'>
		<cms:php>http_response_code(503);</cms:php>
		<cms:call 'api-abort' message='Unable to check record access.' />
	</cms:if>
	<cms:if api_record_access_check='denied'>
		<cms:php>http_response_code(404);</cms:php>
		<cms:call 'api-abort' message='Record not found.' />
	</cms:if>
	<cms:capture into='api_record' is_json='1' scope='global'>{"fields":{}}</cms:capture>
	<cms:put var='api_record.id' value=k_page_id scope='global' />
	<cms:put var='api_record.k_page_name' value=k_page_name scope='global' />
	<!-- Couch exposes title text HTML-encoded; JSON consumers need text, not HTML. -->
	<cms:php>
		global $CTX;
		$title = $CTX->get('k_page_title');
		$CTX->set('api_record.k_page_title', html_entity_decode((string)$title, ENT_QUOTES | ENT_HTML5, K_CHARSET), 'global');
	</cms:php>
	<cms:put var='api_record.k_page_date' value="<cms:date k_page_date format='Y-m-d H:i:s' />" scope='global' />
	<cms:each request.api.template.fields as='field'>
		<cms:if field.type='__repeatable'>
			<cms:capture into='api_repeatable_rows' is_json='1' scope='global'>[]</cms:capture>
			<cms:show_repeatable field.name into='api_repeatable_rows' scope='global' />
			<cms:put var="api_record.fields.<cms:show field.name />" value=api_repeatable_rows scope='global' />
		<cms:else_if field.type='__mosaic' />
			<cms:capture into="api_record.fields.<cms:show field.name />" is_json='1' scope='global'>{"rows":[]}</cms:capture>
			<cms:set api_row_index='0' scope='global' />
			<cms:show_mosaic field.name>
				<cms:capture into='api_tile' is_json='1' scope='global'>{"fields":{}}</cms:capture>
				<cms:put var='api_tile.id' value=k_page_id scope='global' />
				<cms:put var='api_tile.type' value=k_tile_name scope='global' />
				<cms:put var='api_tile.label' value=k_tile_label scope='global' />
				<cms:put var="api_record.fields.<cms:show field.name />.rows." value=api_tile scope='global' />
				<cms:each field.tiles as='tile'>
					<cms:if tile.name=k_tile_name>
						<cms:each tile.fields as='tile_field'>
							<cms:put var="api_record.fields.<cms:show field.name />.rows.<cms:show api_row_index />.fields.<cms:show tile_field.name />" value="<cms:get tile_field.name />" scope='global' />
						</cms:each>
					</cms:if>
				</cms:each>
				<cms:incr api_row_index />
			</cms:show_mosaic>
		<cms:else_if field.type='image' />
			<cms:php>
				global $CTX;
				$name = $CTX->get('field.name');
				$value = $CTX->get($name);
				$CTX->set('api_record.fields.'.$name, html_entity_decode((string)$value, ENT_QUOTES | ENT_HTML5, K_CHARSET), 'global');
			</cms:php>
		<cms:else />
			<cms:put var="api_record.fields.<cms:show field.name />" value="<cms:get field.name />" scope='global' />
		</cms:if>
	</cms:each>
</cms:func>




<cms:func 'api-respond'>
	<cms:abort>
		<cms:show response as_json='1' />
	</cms:abort>
</cms:func>




<cms:func 'api-abort' message='Request failed'>
	<cms:set response.message=message scope='global' />
	<cms:php>
		global $CTX;
		$status = http_response_code();
		if (!$status || $status < 400) {
			http_response_code(400);
		}
		$arr = $CTX->get('response');
		$arr['success'] = false;
		if (!empty($GLOBALS['api_created_mosaic_tile'])) {
			$arr['mosaicAppend'] = $GLOBALS['api_created_mosaic_tile'];
			$arr['message'] .= ' The tile may exist or be attached; inspect it and the parent before retrying.';
		}
		if (!empty($GLOBALS['api_edited_mosaic_tile'])) {
			$arr['mosaicEdit'] = $GLOBALS['api_edited_mosaic_tile'];
			$arr['message'] .= ' The tile may have changed; inspect the parent before retrying.';
		}
		if (!empty($GLOBALS['api_removed_mosaic_tile'])) {
			$arr['mosaicRemove'] = $GLOBALS['api_removed_mosaic_tile'];
			$arr['message'] .= ' The mosaic may have changed; inspect the parent before retrying.';
		}
		if (!empty($GLOBALS['api_mosaic_build_result'])) {
			$arr['mosaicBuild'] = $GLOBALS['api_mosaic_build_result'];
			$arr['message'] .= ' The parent or tiles may have been saved; inspect them before retrying.';
		}
		if (!empty($GLOBALS['api_import_persistence_started'])) {
			$import = $CTX->get('api_image_import');
			if (is_array($import)) {
				$arr['imageImport'] = $import;
				$arr['message'] .= ' The imported file may remain; inspect the record and file before cleanup.';
			}
		}
		$CTX->set('response', $arr, 'global');
	</cms:php>
	<cms:call 'api-respond' />
</cms:func>




<cms:func 'curl'
	url="<cms:add_querystring k_site_link querystring='view=json' />"
	method='get'
	headers="Content-type: application/x-www-form-urlencoded"
	is_json=''
	data=''
	auth="username:password"
	into="curl-response"
>

	<cms:capture into=into is_json='1'>[]</cms:capture>
	<cms:php>
		
		global $CTX;

		$ch = curl_init();

		curl_setopt($ch, CURLOPT_URL, "<cms:show url />");
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
		curl_setopt($ch, CURLOPT_TIMEOUT, 20);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, strtoupper("<cms:show method />"));
		curl_setopt($ch, CURLOPT_HTTPHEADER, explode(" | ", "<cms:show headers />"));
		$data = json_decode($CTX->get('data'));
		if(isset($data)) {
			curl_setopt($ch, CURLOPT_POSTFIELDS, $CTX->get('is_json') == '1' ? json_encode($data) : http_build_query($data));
		}
		curl_setopt($ch, CURLOPT_USERPWD, "<cms:show auth />");
		curl_setopt($ch, CURLOPT_USERAGENT, "CouchCMS " . $CTX->get('k_cms_version') );
		curl_setopt($ch, CURLOPT_REFERER, $CTX->get('k_page_link') );

		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);

		$response = curl_exec($ch);
		$CTX->set("<cms:show into />", $FUNCS->json_decode($response), 'global');
		curl_close($ch);

	</cms:php>

</cms:func>




<cms:func 'print-r-to-array' string='' into='array-response'>
	<cms:capture into=array-response is_json='1'>{}</cms:capture>
	<cms:php>
		global $CTX;
		if (!function_exists('reverse_reverse')) {
			function reverse_reverse($in) {
			    $lines = explode("\n", trim($in));
			    if (trim($lines[0]) != 'Array') {
			    	return $in;
			    } else {
			        if (preg_match("/(\s{5,})\(/", $lines[1], $match)) {
			            $spaces = $match[1];
			            $spaces_length = strlen($spaces);
			            $lines_total = count($lines);
			            for ($i = 0; $i < $lines_total; $i++) {
			                if (substr($lines[$i], 0, $spaces_length) == $spaces) {
			                    $lines[$i] = substr($lines[$i], $spaces_length);
			                }
			            }
			        }
			        array_shift($lines);
			        array_shift($lines);
			        array_pop($lines);
			        $in = implode("\n", $lines);
			        preg_match_all("/^\s{4}\[(.+?)\] \=\> /m", $in, $matches, PREG_OFFSET_CAPTURE | PREG_SET_ORDER);
			        $pos = array();
			        $previous_key = '';
			        $in_length = strlen($in);
			        foreach ($matches as $match) {
			            $key = $match[1][0];
			            $start = $match[0][1] + strlen($match[0][0]);
			            $pos[$key] = array($start, $in_length);
			            if ($previous_key != '') $pos[$previous_key][1] = $match[0][1] - 1;
			            $previous_key = $key;
			        }
			        $ret = array();
			        foreach ($pos as $key => $where) {
			            $ret[$key] = reverse_reverse(substr($in, $where[0], $where[1] - $where[0]));
			        }
			        return $ret;
			    }
			}
		}

		if (!function_exists('htmlPrintRToArray')) {
			function htmlPrintRToArray($input) {
			    $input = html_entity_decode($input);
			    $input = strip_tags($input);
			    return reverse_reverse($input);
			}
		}

		$html = $CTX->get('string');
		$array = htmlPrintRToArray($html);
		$CTX->set($CTX->get('into'), $array, 'global');
	</cms:php>
</cms:func>




<cms:func 'dump-to-array' dump='' into='dump-response'>
	<cms:php>
		global $CTX;

		$html = $CTX->get('dump');
		$dom = new DOMDocument();
		libxml_use_internal_errors(true);
		$dom->loadHTML($html);
		libxml_clear_errors();
		$root = $dom->getElementsByTagName('ul')->item(0);

		if(!function_exists('parseUL')) {
			function parseUL($node) {
			    $result = array();
			    foreach ($node->childNodes as $child) {
			        if ($child->nodeName == 'li') {
			            $key = trim($child->getElementsByTagName('b')->item(0)->nodeValue, ': ');
			            $value = $child->nodeValue;
			            if (strpos($value, $key.': ') === 0) {
			                $value = substr($value, strlen($key)+2);
			            }
			            if ($child->getElementsByTagName('ul')->length > 0) {
			                $value = parseUL($child->getElementsByTagName('ul')->item(0));
			            }
			            $result[$key] = $value;
			        }
			    }
			    return $result;
			}
		}
	    $CTX->set('dump-response', parseUL($root), 'global');
	</cms:php>
</cms:func>




<cms:func 'post-or-get' var=''><cms:php>
	global $CTX;
	<cms:set tmp_var="<cms:gpc var method='get' />" />
	<cms:if tmp_var=''><cms:set tmp_var="<cms:gpc var method='post' />" /></cms:if>
	echo $CTX->get('tmp_var');
</cms:php></cms:func>




<cms:func 'resource-by-id' id='' into='resource-response'>
	<cms:set id_is_valid="<cms:validate value=id validator='non_zero_integer' />" />
	<cms:if id_is_valid>
		<cms:query sql="SELECT * FROM <cms:php>echo K_TBL_PAGES;</cms:php> WHERE id='<cms:show id />'">
			<cms:capture into=into is_json='1'>{
				"id" : "<cms:show id />",
				"template" : "<cms:templates><cms:if k_template_id=template_id><cms:show k_template_name /></cms:if></cms:templates>"
			}</cms:capture>
		</cms:query>
	<cms:else />
		<cms:call 'api-abort' message='Invalid ID' />
	</cms:if>
</cms:func>






<!-- - - - - - - - - - - - - - - - -->





<!--
	:: VARIABLES
	| 'request' -- the array that gets built based on internal Couch data and is used to inform the subsequent response
	| 'response' -- the array that gets built and ultimately returned to the client
-->


<cms:capture into='request' is_json='1'>{
	"endpoint" : "",
	"get" : {},
	"post" : {},
	"api" : {
		"id" : "",
		"template" : {},
		"routes" : {}
	}
}</cms:capture>
<!-- Decode JSON before authentication, but do not expose its contents in Couch context. -->
<cms:php>
	global $CTX;
	$json_status = 'ok';
	$content_type = isset($_SERVER['CONTENT_TYPE']) ? strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'], 2)[0])) : '';
	if ($content_type === 'application/json') {
		$raw = file_get_contents('php://input', false, null, 0, 1048577);
		$input = is_string($raw) && strlen($raw) <= 1048576 ? json_decode($raw) : null;
		if (!is_object($input) || json_last_error() !== JSON_ERROR_NONE) {
			$json_status = 'invalid';
		} else {
			$_POST = get_object_vars($input);
		}
		unset($raw, $input);
	}
	$CTX->set('api_json_status', $json_status, 'global');
	$configured = defined('K_API_TOKEN') && is_string(K_API_TOKEN) && K_API_TOKEN !== '';
	$provided = isset($_SERVER['HTTP_X_COUCH_API_TOKEN']) && is_string($_SERVER['HTTP_X_COUCH_API_TOKEN']) ? $_SERVER['HTTP_X_COUCH_API_TOKEN'] : '';
	$CTX->set('api_admin_level', K_ACCESS_LEVEL_ADMIN, 'global');
	$CTX->set('api_token_configured', $configured ? '1' : '0', 'global');
	$CTX->set('api_token_valid', $configured && hash_equals(K_API_TOKEN, $provided) ? '1' : '0', 'global');
	unset($configured, $provided);
</cms:php>
<cms:if api_token_configured='0'>
	<cms:php>http_response_code(503);</cms:php>
	<cms:call 'api-abort' message='API unavailable (API token not set).' />
</cms:if>
<cms:if api_token_valid='0'>
	<cms:php>http_response_code(401);</cms:php>
	<cms:call 'api-abort' message='Unauthorized' />
</cms:if>
<cms:if api_json_status='invalid'>
	<cms:php>http_response_code(400);</cms:php>
	<cms:call 'api-abort' message='Request body must be a JSON object no larger than 1 MiB.' />
</cms:if>
<cms:set request.endpoint="<cms:gpc 'q' method='get' />" scope='global' />
<cms:set request.api.id="<cms:call 'post-or-get' var='id' />" scope='global' />
<!-- Make sure request.api.id is valid -->
<cms:set id_is_valid="<cms:validate request.api.id validator='non_zero_integer' />" />
<cms:if request.api.id && id_is_valid='0'>
	<cms:call 'api-abort' message='Invalid ID' />
</cms:if>




<cms:capture into='system' is_json='1'>{
	"version" : {
		"latest" : "1-alpha"
	},
	"timing" : {
		"timestamp" : "<cms:date format='Y-m-d H:i:s' />",
		"datetime" : "<cms:date format='c' />",
		"date" : "<cms:date format='Y-m-d' />",
		"time" : "<cms:date format='H:i:s' />",
		"day" : "<cms:date format='l' />",
		"day_short" : "<cms:date format='D' />",
		"month" : "<cms:date format='F' />",
		"month_short" : "<cms:date format='M' />",
		"year" : "<cms:date format='Y' />",
		"year_short" : "<cms:date format='y' />",
		"day_of_week" : "<cms:date format='N' />",
		"day_of_year" : "<cms:date format='z' />",
		"week_of_year" : "<cms:date format='W' />",
		"week_of_month" : "<cms:date format='W' />",
		"leap_year" : "<cms:date format='L' />",
		"dst" : "<cms:date format='I' />",
		"unix_timestamp" : "<cms:date format='U' />"
	},
	"endpoints" : {}
}</cms:capture>




<cms:call 'print-r-to-array' string="<cms:dump_routes />" into='_tmpRoutes' />
<cms:php>
	global $CTX;
	$arr = $CTX->get('_tmpRoutes')['<cms:show k_template_name />'];
	$CTX->set('_tmpRoutes', $arr, 'global');
</cms:php>
<cms:each _tmpRoutes as='_tmpRoute'>
	<cms:capture into='_tmpRouteObject' is_json='1'>
		{
			"name" : "<cms:show _tmpRoute.name />",
			"path" : "<cms:show _tmpRoute.path />"
		}
	</cms:capture>
	<cms:put var="_tmpRoutes.<cms:show k_count />" value=_tmpRouteObject scope='global' />
</cms:each>
<cms:set system.endpoints=_tmpRoutes scope='global' />





<!-- - - - - - - - - - - - - - - - - -->





<!-- - - - - - - - - - - - - - - - -->





<!--
	:: REQUEST.API.TEMPLATES
	| This puts all the basic template info into context by looping through the cms:templates array.
	| For each template, we also capture its respective fields with cms:db_fields
-->


<cms:capture into='request.api.templates' is_json='1'>[]</cms:capture>
<cms:set templates_count='0' />

<!-- Use Couch's visible, ordinary templates and cap exposure at admin level. -->
<cms:templates show_hidden='0'>
	<cms:if k_template_access_level le api_admin_level>

	<cms:capture into='api_template_object' is_json='1' scope='global'>{}</cms:capture>
	<cms:put var='api_template_object.id' value=k_template_id scope='global' />
	<cms:put var='api_template_object.name' value=k_template_name scope='global' />
	<cms:put var='api_template_object.title' value=k_template_title scope='global' />
	<cms:put var='api_template_object.is_clonable' value=k_template_is_clonable scope='global' />
	<cms:put var='api_template_object.is_gallery' value=k_template_is_gallery scope='global' />
	<cms:php>
		global $CTX;
		$CTX->set('api_template_object.basename', basename($CTX->get('k_template_name'), '.php'), 'global');
	</cms:php>
	<cms:put var='api_template_object.fields' value='[]' is_json='1' scope='global' />
	<cms:put var='request.api.templates.' value=api_template_object scope='global' />

	<cms:set fields_count='0' />
	<cms:db_fields masterpage=k_template_name skip_system='1' skip_deleted='1' names="NOT k_comments_open, k_access_level, k_page_folder_id" types="NOT group">
		<cms:capture into='fields_object' is_json='1'>{}</cms:capture>
		<cms:set field_keys="id | template_id | name | label | desc | data | required | type | max_length | masterpage | field | validator | validator_msg | opt_values | opt_selected | min_length | order | separator | val_separator | group" />
		<cms:each field_keys as='key'>
			<cms:capture into='key_value'><cms:get var=key /></cms:capture>
			<cms:if key_value>
				<cms:capture into="fields_object.<cms:show key />"><cms:get var=key /></cms:capture>
			</cms:if>
			<cms:if key='type' && key_value='__mosaic'>
				<cms:php>
					global $CTX;
					$decoded = couch_api_decode_mosaic_schema($CTX->get('schema'));
					$CTX->set('api_mosaic_schema_valid', $decoded !== false ? '1' : '0', 'global');
					$CTX->set('decoded_schema', $decoded !== false ? $decoded : array(), 'global');
				</cms:php>
				<cms:if api_mosaic_schema_valid='0'>
					<cms:php>http_response_code(503);</cms:php>
					<cms:call 'api-abort' message='A mosaic schema is invalid or unsupported.' />
				</cms:if>
				<cms:each decoded_schema as='decoded_field'>
					<cms:put var="decoded_schema.<cms:show key />.fields" value='[]' is_json='1' scope='global' />
					<cms:db_fields masterpage=decoded_field.tpl_name skip_system='1'>
						<cms:capture into='tile_fields_object' is_json='1'>{}</cms:capture>
						<cms:each field_keys as='tile_key'>
							<cms:capture into='tile_key_value'><cms:get var=tile_key /></cms:capture>
							<cms:if tile_key_value>
								<cms:capture into="tile_fields_object.<cms:show tile_key />"><cms:get var=tile_key /></cms:capture>
							</cms:if>
						</cms:each>
						<cms:put var="decoded_schema.<cms:show key />.fields." value=tile_fields_object scope='global' />
					</cms:db_fields>
				</cms:each>
				<cms:capture into="fields_object.tiles" is_json='1'><cms:show decoded_schema as_json='1' /></cms:capture>
			</cms:if>
		</cms:each>
		<cms:if fields_object.type='__repeatable'>
			<cms:php>
				global $CTX;
				$raw = $CTX->get('schema');
				$schema = is_string($raw) ? @unserialize($raw, array('allowed_classes' => false)) : false;
				$cells = array();
				$supported = is_array($schema) && count($schema) > 0;
				if ($supported) {
					foreach ($schema as $cell) {
						if (!is_array($cell) || !isset($cell['name'], $cell['k_type']) || !is_string($cell['name']) || !is_string($cell['k_type']) || (isset($cell['deleted']) && !is_string($cell['deleted']))) {
							$supported = false;
							break;
						}
						$name = base64_decode($cell['name'], true);
						$type = base64_decode($cell['k_type'], true);
						$deleted = isset($cell['deleted']) ? base64_decode($cell['deleted'], true) : '';
						if (!is_string($name) || $name === '' || !in_array($type, array('text', 'textarea', 'richtext', 'radio', 'dropdown', 'checkbox'), true) || ($deleted !== '' && $deleted !== '0') || isset($cells[$name])) {
							$supported = false;
							break;
						}
						$cells[$name] = $type;
					}
				}
				$CTX->set('fields_object.repeatable_cells', $supported ? $cells : array(), 'global');
			</cms:php>
		</cms:if>
		<!-- Capabilities describe the current API, not the full Couch field type. -->
		<cms:capture into='api_field_capabilities' is_json='1' scope='global'>{"read":"experimental","write":"unsupported"}</cms:capture>
		<cms:php>
			global $CTX;
			$field = $CTX->get('fields_object');
			$type = is_array($field) && isset($field['type']) ? $field['type'] : '';
			$write_types = array('text', 'textarea', 'richtext', 'radio', 'checkbox', 'dropdown', 'datetime');
			if (in_array($type, $write_types, true) && (!isset($field['name']) || $field['name'] !== 'api_token')) {
				$CTX->set('api_field_capabilities.write', 'experimental', 'global');
			}
			if ($type === '__repeatable' && !empty($field['repeatable_cells']) && (!isset($field['name']) || $field['name'] !== 'api_token')) {
				$CTX->set('api_field_capabilities.write', 'experimental', 'global');
			}
			if ($type === 'relation' && class_exists('Relation')) {
				$CTX->set('api_field_capabilities.write', 'experimental', 'global');
			}
			if ($type === 'image' || $type === 'file') {
				$CTX->set('api_field_capabilities.write', 'experimental', 'global');
			}
			if ($type === '__mosaic' && class_exists('KMosaic')) {
				$CTX->set('api_field_capabilities.write', 'experimental', 'global');
				$CTX->set('api_field_capabilities.write_operations', array('reorder_existing', 'append_text_tile', 'edit_text_tile', 'remove_text_tile', 'append_image_tile', 'edit_image_tile', 'remove_image_tile', 'build_tiles'), 'global');
			}
		</cms:php>
		<cms:put var='fields_object.capabilities' value=api_field_capabilities scope='global' />
		<cms:put var="request.api.templates.<cms:show templates_count />.fields." value=fields_object scope='global' />
		<cms:incr fields_count />
	</cms:db_fields>

	<cms:incr templates_count />

	</cms:if>
</cms:templates>





<!-- - - - - - - - - - - - - - - - -->





<!--
	:: DEFINE THE API TEMPLATE
	| This is the template that will be used to render the API response.
	| No editables here as of now, just route definitions.
-->


<cms:template title='API' hidden='1' routable='1'>

	<cms:route
		name='v1-alpha.index'
		path='v1-alpha/index/'
	/>

	<cms:route
		name='v1-alpha.templates'
		path='v1-alpha/templates/'
	/>

	<cms:route
		name='v1-alpha.image-import'
		path='v1-alpha/import/image/'
	/>

	<cms:route
		name='v1-alpha.file-import'
		path='v1-alpha/import/file/'
	/>

	<cms:route
		name='v1-alpha.securefile-upload'
		path='v1-alpha/{:template}/securefile/'
	/>

	<cms:route
		name='v1-alpha.list'
		path='v1-alpha/{:template}/'
	/>

	<cms:route
		name='v1-alpha.doc'
		path='v1-alpha/{:template}/doc/'
	/>

	<cms:route
		name='v1-alpha.create'
		path='v1-alpha/{:template}/create/'
	/>

	<cms:route
		name='v1-alpha.edit'
		path='v1-alpha/{:template}/edit/'
	/>

	<cms:route
		name='v1-alpha.delete'
		path='v1-alpha/{:template}/delete/'
	/>

</cms:template>
<cms:match_route debug='0' />

<!-- Mutations must never be triggered by a read request. -->
<cms:if k_matched_route='v1-alpha.create' || k_matched_route='v1-alpha.edit' || k_matched_route='v1-alpha.delete' || k_matched_route='v1-alpha.image-import' || k_matched_route='v1-alpha.file-import' || k_matched_route='v1-alpha.securefile-upload'>
	<cms:php>
		global $CTX;
		$CTX->set('api_request_is_post', isset($_SERVER['REQUEST_METHOD']) && strtoupper($_SERVER['REQUEST_METHOD']) === 'POST' ? '1' : '0', 'global');
	</cms:php>
	<cms:if api_request_is_post='0'>
		<cms:php>
			http_response_code(405);
			header('Allow: POST');
		</cms:php>
		<cms:call 'api-abort' message='This operation requires POST.' />
	</cms:if>
</cms:if>
<cms:if k_matched_route='v1-alpha.edit' || k_matched_route='v1-alpha.delete' || k_matched_route='v1-alpha.securefile-upload'>
	<cms:if request.api.id=''>
		<cms:php>http_response_code(400);</cms:php>
		<cms:call 'api-abort' message='An ID is required for this operation.' />
	</cms:if>
</cms:if>





<!-- - - - - - - - - - - - - - - - -->





<!--
	:: LOGICAL TEMPLATE FILTERS
	| ## Check rt_template
	| Check if rt_template was passed. If so, we check the request.api.template array
	| for the matching template. If it doesn't exist, we abort and let the client know that
	| template does not presently exist. While we're there, we put the template object into
	| the request.api.template object.
	| 
	| ## Check 'id'
	| Earlie, we set request.api.id (passed in via POST or GET). If given, we check that the
	| 'id' belongs to that template. If not, we abort and let the client know that the id
	| does not belong to the template.
-->


<cms:if rt_template>
	<cms:set template_found='0' scope='global' />
	<cms:each request.api.templates as='template'>
		<cms:if rt_template=template.basename>
			<cms:incr template_found />
			<cms:put var="request.api.template" value=template scope='global' />
		</cms:if>
	</cms:each>
	<cms:if template_found gt '1'>
		<cms:php>http_response_code(409);</cms:php>
		<cms:call 'api-abort' message='The template name is ambiguous.' />
	</cms:if>
	<cms:if request.api.template.id=''>
		<cms:php>http_response_code(404);</cms:php>
		<cms:call 'api-abort' message="Given template, '<cms:show rt_template />', does not exist." />
	</cms:if>
</cms:if>




<cms:if request.api.id>
	<cms:set resource_exists="<cms:pages masterpage=request.api.template.name id=request.api.id show_future_entries='1' show_unpublished='1' count_only='1' />" />
	<cms:if resource_exists='0'>
		<cms:php>http_response_code(404);</cms:php>
		<cms:call 'api-abort' message='Record not found.' />
	</cms:if>
	<!-- Use Couch's inherited template/folder/page access calculation. -->
	<cms:php>
		global $CTX;
		$template_id = (int)$CTX->get('request.api.template.id');
		$page_id = (int)$CTX->get('request.api.id');
		$access_check = 'error';
		if ($template_id > 0 && $page_id > 0) {
			$page = new KWebpage($template_id, $page_id);
			if (!$page->error) {
				$inherited = false;
				$access_check = $page->get_access_level($inherited) <= K_ACCESS_LEVEL_ADMIN ? 'allowed' : 'denied';
			}
			$page->destroy();
			unset($page);
		}
		$CTX->set('api_page_access_check', $access_check, 'global');
	</cms:php>
	<cms:if api_page_access_check='error'>
		<cms:php>http_response_code(503);</cms:php>
		<cms:call 'api-abort' message='Unable to check record access.' />
	</cms:if>
	<cms:if api_page_access_check='denied'>
		<cms:php>http_response_code(404);</cms:php>
		<cms:call 'api-abort' message='Record not found.' />
	</cms:if>
</cms:if>





<!-- - - - - - - - - - - - - - - - -->




<!--
	:: REQUEST TEMPLATE VARIABLES
	| Here, we capture the variables specifically related to the request.api.template object
-->


<cms:call 'print-r-to-array' string="<cms:dump_routes />" into='routes' />
<cms:php>
	global $CTX;
	$arr = $CTX->get('routes')['<cms:show request.api.template.name />'];
	$CTX->set('routes', $arr, 'global');
</cms:php>





<!-- - - - - - - - - - - - - - - - -->





<!--
	:: RESPONSE BASICS
	| Here, we fill the response object with basic information that will be used
	| in the API response, including the 'route' name and the 'template' object.
-->


<cms:set response.apiEndpoint=request.endpoint />
<cms:set repsonse.template=request.api.template scope='global' />





<!-- - - - - - - - - - - - - - - - -->


<!--
	:: RESPONSE FIELDS
	| Here, we capture the fields from the template and put them into the response object.
	| We also capture the field keys and put them into the response object.
	| A special variable request.postables is created to hold the fields that are permitted
	| to be posted to the API (particularly useful in the API 'create' and 'edit' routes).
-->


<cms:capture into='request.resource' is_json='1'>{
	"postables" : [],
	"postings" : {}
}</cms:capture>

<cms:each var="k_page_title | k_page_name | k_page_date">
	<cms:capture into='request.resource.postables.' is_json='1'>{
		"name" : "<cms:show item />",
		"type" : "text"
	}</cms:capture>
</cms:each>

<cms:each request.api.template.fields as='field'>
	<cms:put var="request.resource.postables." value=field scope='global' />
</cms:each>

<!-- Reject unrecognized form fields before attempting a write. -->
<cms:if k_matched_route='v1-alpha.create' || k_matched_route='v1-alpha.edit'>
	<cms:php>
		global $CTX;
		$postables = $CTX->get('request.resource.postables');
		$allowed = array('image_imports' => true);
		if (is_array($postables)) {
			foreach ($postables as $postable) {
				if (isset($postable['name']) && is_string($postable['name'])) {
					$allowed[$postable['name']] = true;
				}
			}
		}
		$unknown = false;
		foreach ($_POST as $name => $value) {
			if (!isset($allowed[$name])) {
				$unknown = true;
				break;
			}
		}
		$CTX->set('api_unknown_post_field', $unknown ? '1' : '0', 'global');
	</cms:php>
	<cms:if api_unknown_post_field='1'>
		<cms:call 'api-abort' message='Request contains an unknown field.' />
	</cms:if>
</cms:if>

<cms:capture into='api_image_warnings' is_json='1' scope='global'>[]</cms:capture>
<cms:capture into='api_mosaic_append' is_json='1' scope='global'>{}</cms:capture>
<cms:capture into='api_mosaic_edit' is_json='1' scope='global'>{}</cms:capture>
<cms:capture into='api_mosaic_remove' is_json='1' scope='global'>{}</cms:capture>
<cms:capture into='api_mosaic_build' is_json='1' scope='global'>{}</cms:capture>
<cms:each request.resource.postables as='postable'>
	<!-- The authentication parameter is reserved and is never a content field. -->
	<cms:if postable.name ne 'api_token'>
	<cms:php>
		global $CTX;
		$name = $CTX->get('postable.name');
		$present = is_string($name) && array_key_exists($name, $_POST);
		if ($present && $CTX->get('postable.type') === 'relation' && is_array($_POST[$name])) {
			$ids = $_POST[$name];
			$_POST[$name] = count($ids) <= 100 && count(array_filter($ids, 'is_string')) === count($ids)
				? implode(',', $ids) : null;
		}
		if ($present && $CTX->get('postable.type') === '__repeatable' && is_array($_POST[$name])) {
			$_POST[$name] = json_encode($_POST[$name]);
		}
		if ($present && $CTX->get('postable.type') === '__mosaic' && (is_array($_POST[$name]) || is_object($_POST[$name]))) {
			$_POST[$name] = json_encode($_POST[$name]);
		}
		$CTX->set('api_posting_present', $present ? '1' : '0');
		$CTX->set('api_posting_scalar', $present && is_string($_POST[$name]) ? '1' : '0');
	</cms:php>
	<cms:if api_posting_present='1'>
		<cms:if api_posting_scalar='0'>
			<cms:php>http_response_code(400);</cms:php>
			<cms:call 'api-abort' message="Field '<cms:show postable.name />' requires a string value." />
		</cms:if>
		<cms:php>
			global $CTX;
			$allowed_types = array('text', 'textarea', 'richtext', 'radio', 'checkbox', 'dropdown', 'datetime');
			$type = $CTX->get('postable.type');
			$cells = $CTX->get('postable.repeatable_cells');
			$CTX->set('api_posting_supported', in_array($type, $allowed_types, true) || $type === 'image' || $type === 'file' || ($type === 'relation' && class_exists('Relation')) || ($type === '__mosaic' && class_exists('KMosaic')) || ($type === '__repeatable' && is_array($cells) && count($cells)) ? '1' : '0');
	</cms:php>
		<cms:if api_posting_supported='0'>
			<cms:php>http_response_code(400);</cms:php>
			<cms:call 'api-abort' message="Writing field '<cms:show postable.name />' is not yet supported." />
		</cms:if>
		<cms:if postable.type='__mosaic'>
			<cms:php>
				global $CTX, $FUNCS, $DB, $Config;
				$name = $CTX->get('postable.name');
				$raw = $_POST[$name];
				$input = strlen($raw) <= 65536 ? json_decode($raw) : null;
				$append = is_object($input) ? get_object_vars($input) : null;
				$ids = is_array($input) ? $input : null;
				$error = '';
				if (is_array($append) && array_key_exists('build', $append)) {
					$spec = $append['build'];
					$tiles = $CTX->get('postable.tiles');
					$position = array_key_exists('position', $append) ? $append['position'] : null;
					$other_mosaic = false;
					foreach ((array)$CTX->get('request.resource.postables') as $other) {
						if (isset($other['name'], $other['type']) && $other['type'] === '__mosaic' && $other['name'] !== $name && array_key_exists($other['name'], $_POST)) $other_mosaic = true;
					}
					if (!in_array($CTX->get('k_matched_route'), array('v1-alpha.create', 'v1-alpha.edit'), true)
						|| !is_array($spec) || !count($spec) || count($spec) > 50
						|| count($append) !== ($position === null ? 1 : 2)
						|| ($position !== null && (!is_int($position) || $position < 0))
						|| ($CTX->get('k_matched_route') === 'v1-alpha.create' && $position !== null && $position !== 0)
						|| !empty($CTX->get('api_mosaic_build')) || $other_mosaic || array_key_exists('image_imports', $_POST) || !is_array($tiles)) {
						$error = 'A mosaic build requires 1 to 50 tiles, an optional nonnegative position, and no image imports.';
					} else {
						$prepared = array();
						foreach ($spec as $index => $item) {
							if (!is_object($item)) { $error = 'Each tile must be an object with type and fields.'; break; }
							$item = get_object_vars($item);
							if (count($item) !== 2 || !isset($item['type'], $item['fields']) || !is_string($item['type']) || !is_object($item['fields'])
								|| !isset($tiles[$item['type']]) || !is_array($tiles[$item['type']])) { $error = 'A tile type or fields object is invalid.'; break; }
							$tile = $tiles[$item['type']];
							if (!isset($tile['fields'], $tile['tpl_id'], $tile['tpl_name']) || !is_array($tile['fields']) || !empty($tile['deleted'])) { $error = 'A tile schema is unavailable.'; break; }
							$allowed = array();
							foreach ($tile['fields'] as $cell) {
								if (!isset($cell['name'], $cell['type']) || !in_array($cell['type'], array('text', 'textarea', 'richtext', 'image', 'file'), true)) { $error = 'A tile contains unsupported fields.'; break; }
								$allowed[$cell['name']] = $cell['type'];
							}
							$values = get_object_vars($item['fields']);
							if (!$allowed || count($values) !== count($allowed) || array_diff_key($values, $allowed)) { $error = 'Every supported tile field must be supplied.'; break; }
							foreach ($values as $key => $value) {
								if (!is_string($value)) { $error = 'Tile field values must be strings.'; break; }
								if ($allowed[$key] === 'image' || $allowed[$key] === 'file') {
									$error = couch_api_file_value_error($value, $allowed[$key]);
									if ($error) break;
								} else {
									$value = $FUNCS->cleanXSS($value);
									$values[$key] = $allowed[$key] === 'richtext' ? $value : strip_tags($value);
								}
							}
							if ($error) break;
							$matches = $DB->select(K_TBL_TEMPLATES, array('id'), "id='".$DB->sanitize($tile['tpl_id'])."' AND name='".$DB->sanitize($tile['tpl_name'])."' AND type='tile' AND deleted='0'");
							if (count($matches) !== 1) { $error = 'A tile template is unavailable.'; break; }
							$prepared[] = array('index'=>$index, 'type'=>$item['type'], 'template'=>$tile['tpl_name'], 'template_id'=>(int)$tile['tpl_id'], 'fields'=>$values);
						}
						if (!$error) {
							$CTX->set('api_mosaic_build', array('field'=>$name, 'tiles'=>$prepared, 'position'=>$position), 'global');
							$CTX->set('api_has_mosaic_build', '1', 'global');
						}
					}
				} elseif ($CTX->get('k_matched_route') !== 'v1-alpha.edit') {
					$error = 'Mosaic writes are supported on edit only.';
				} elseif (is_array($append) && array_key_exists('remove', $append)) {
					$id = $append['remove'];
					if (count($append) !== 1 || count($_POST) !== 1 || !is_string($id)
						|| !preg_match('/^[1-9][0-9]{0,9}$/D', $id) || (float)$id > 2147483647) {
						$error = 'A tile removal must be the only posted field and contain one tile ID string.';
					} else {
						$CTX->set('api_mosaic_remove', array('field'=>$name, 'id'=>$id), 'global');
					}
				} elseif (is_array($append) && isset($append['edit'])) {
					$spec = is_object($append['edit']) ? get_object_vars($append['edit']) : array();
					if (count($append) !== 1 || count($_POST) !== (array_key_exists('image_imports', $_POST) ? 2 : 1) || count($spec) !== 2 || !isset($spec['id'], $spec['fields'])
						|| !is_string($spec['id']) || !preg_match('/^[1-9][0-9]{0,9}$/D', $spec['id']) || (float)$spec['id'] > 2147483647
						|| !is_object($spec['fields']) || !count(get_object_vars($spec['fields']))) {
						$error = 'A tile edit must be the only posted field and contain an ID string and a nonempty fields object.';
					} else {
						$CTX->set('api_mosaic_edit', array('field'=>$name, 'id'=>$spec['id'], 'fields'=>get_object_vars($spec['fields'])), 'global');
					}
				} elseif (is_array($append)) {
					$spec = isset($append['append']) && is_object($append['append']) ? get_object_vars($append['append']) : array();
					$tiles = $CTX->get('postable.tiles');
					if (count($append) !== 1 || count($spec) !== 2 || !isset($spec['type'], $spec['fields']) || !is_string($spec['type']) || !is_object($spec['fields'])
						|| !is_array($tiles) || !isset($tiles[$spec['type']]) || !empty($CTX->get('api_mosaic_append'))) {
						$error = 'A mosaic append requires one available tile type and a fields object; only one append is allowed per request.';
					} else {
						$tile = $tiles[$spec['type']];
						$values = get_object_vars($spec['fields']);
						$allowed = array();
						if (!is_array($tile) || !isset($tile['fields'], $tile['tpl_id'], $tile['tpl_name']) || !is_array($tile['fields'])) {
							$error = 'The tile schema is unavailable.';
						}
						foreach (isset($tile['fields']) ? (array)$tile['fields'] : array() as $tile_field) {
							if (!isset($tile_field['name'], $tile_field['type']) || !in_array($tile_field['type'], array('text', 'textarea', 'richtext', 'image', 'file'), true)) {
								$error = 'This tile type contains unsupported fields.';
								break;
							}
							$allowed[$tile_field['name']] = $tile_field['type'];
						}
						if (!$allowed || !empty($tile['deleted'])) $error = 'The tile type is unavailable or has no supported fields.';
						foreach ($values as $key => $value) {
							if (!isset($allowed[$key]) || !is_string($value)) { $error = 'Tile fields must be known text fields with string values.'; break; }
							if ($allowed[$key] === 'image' || $allowed[$key] === 'file') {
								$error = couch_api_file_value_error($value, $allowed[$key]);
								if ($error) break;
								$values[$key] = $value;
							} else {
								$value = $FUNCS->cleanXSS($value);
								$values[$key] = $allowed[$key] === 'richtext' ? $value : strip_tags($value);
							}
						}
						if (count($values) !== count($allowed)) $error = 'All supported tile fields must be supplied.';
						if (!$error) $CTX->set('api_mosaic_append', array('field'=>$name, 'type'=>$spec['type'], 'template_id'=>(int)$tile['tpl_id'], 'template'=>$tile['tpl_name'], 'fields'=>$values), 'global');
					}
				} elseif (!is_array($ids) || json_last_error() !== JSON_ERROR_NONE || count($ids) > 100) {
					$error = 'A mosaic reorder must be a JSON array of at most 100 existing tile IDs.';
				} else {
					foreach ($ids as $id) {
						if (!is_string($id) || !preg_match('/^[1-9][0-9]{0,9}$/D', $id) || (float)$id > 2147483647 || (string)(int)$id !== $id) {
							$error = 'Mosaic tile IDs must be positive integer strings.';
							break;
						}
					}
					if (!$error && count(array_unique($ids)) !== count($ids)) $error = 'Duplicate mosaic tile IDs are not allowed.';
				}
				if (!$error) {
					$page_id = $CTX->get('k_matched_route') === 'v1-alpha.create' ? -1 : (int)$CTX->get('request.api.id');
					$page = new KWebpage((int)$CTX->get('request.api.template.id'), $page_id);
					if ($page->error || !isset($page->_fields[$name]) || get_class($page->_fields[$name]) !== 'KMosaic') {
						$error = 'Unable to validate this mosaic field.';
					} else {
						$field = $page->_fields[$name];
						$field->resolve_dynamic_params();
						if ($field->not_active && !$FUNCS->resolve_active_without_form($field, $page)) {
							$error = 'This mosaic field is inactive.';
						} else {
							$existing = array_map('strval', $field->items_selected);
							if (!empty($CTX->get('api_mosaic_build'))) {
								$build = $CTX->get('api_mosaic_build');
								$position = $build['position'] === null ? count($existing) : $build['position'];
								if ($position > count($existing) || count($existing) + count($build['tiles']) > 100) {
									$error = 'The build position or resulting mosaic size is out of range.';
								} else {
									$build['position'] = $position;
									$build['existing'] = $existing;
									$CTX->set('api_mosaic_build', $build, 'global');
								}
							} elseif (is_array($ids)) {
								$expected = $ids;
								sort($existing); sort($expected);
								if ($existing !== $expected) $error = 'A mosaic reorder must include each existing tile exactly once; adding or removing tiles is not supported.';
							} elseif (!empty($CTX->get('api_mosaic_remove'))) {
								$remove = $CTX->get('api_mosaic_remove');
								$tiles = $CTX->get('postable.tiles');
								$records = $DB->select(K_TBL_PAGES, array('template_id'), "id='".$DB->sanitize($remove['id'])."'");
								$schema = null;
								if (count($records) === 1 && is_array($tiles)) {
									foreach ($tiles as $tile_type => $candidate) {
										if (isset($candidate['tpl_id'], $candidate['fields']) && empty($candidate['deleted'])
											&& (int)$candidate['tpl_id'] === (int)$records[0]['template_id']) {
											$schema = $candidate;
											$remove['type'] = $tile_type;
											break;
										}
									}
								}
								if (!in_array($remove['id'], $existing, true) || !is_array($schema) || !is_array($schema['fields']) || !count($schema['fields'])) {
									$error = 'The tile does not belong to this mosaic or its schema is unavailable.';
								} else {
									foreach ($schema['fields'] as $cell) {
										if (!isset($cell['type']) || !in_array($cell['type'], array('text', 'textarea', 'richtext', 'image', 'file'), true)) {
											$error = 'This tile type contains unsupported fields.';
											break;
										}
									}
									if (!$error) {
										$rows = array();
										foreach ($existing as $id) if ($id !== $remove['id']) $rows[] = array('pid'=>$id);
										$_POST['_f_'.$name.'_sortorder'] = '';
										$CTX->set('request.resource.postings.'.$name, $rows, 'global');
										$CTX->set('api_mosaic_remove', $remove, 'global');
									}
								}
							} elseif (!empty($CTX->get('api_mosaic_edit'))) {
								$edit = $CTX->get('api_mosaic_edit');
								if (!in_array($edit['id'], $existing, true)) $error = 'The tile does not belong to this mosaic.';
							} elseif (count($existing) >= 100) {
								$error = 'A mosaic append supports at most 100 tiles.';
							} else {
								$pending = $CTX->get('api_mosaic_append');
								$pending['existing'] = $existing;
								$CTX->set('api_mosaic_append', $pending, 'global');
							}
						}
					}
					$page->destroy();
				}
				$CTX->set('api_mosaic_write_error', $error, 'global');
				if (!$error && is_array($ids)) {
					$rows = array();
					foreach ($ids as $id) $rows[] = array('pid' => $id);
					$_POST['_f_'.$name.'_sortorder'] = '';
					$CTX->set('request.resource.postings.'.$name, $rows, 'global');
				}
			</cms:php>
			<cms:if api_mosaic_write_error>
				<cms:php>http_response_code(400);</cms:php>
				<cms:call 'api-abort' message=api_mosaic_write_error />
			</cms:if>
		<cms:else_if postable.type='file' />
			<cms:php>
				global $CTX;
				$name = $CTX->get('postable.name');
				$CTX->set('api_file_error', couch_api_file_value_error($_POST[$name], 'file'), 'global');
			</cms:php>
			<cms:if api_file_error>
				<cms:php>http_response_code(400);</cms:php>
				<cms:call 'api-abort' message=api_file_error />
			</cms:if>
			<cms:set matched_posting="<cms:gpc postable.name method='post' />" />
		<cms:else_if postable.type='image' />
			<cms:php>
				global $CTX, $Config;
				$name = $CTX->get('postable.name');
				$value = $_POST[$name];
				$local_prefix = $Config['k_append_url'] . $Config['UserFilesPath'] . 'image/';
				$error = couch_api_image_value_error($value, null, $local_prefix);
				if (!$error && $CTX->get('k_matched_route') === 'v1-alpha.edit') {
					$page = new KWebpage((int)$CTX->get('request.api.template.id'), (int)$CTX->get('request.api.id'));
					if ($page->error || !isset($page->_fields[$name]) || $page->_fields[$name]->k_type !== 'image') {
						$error = 'Unable to validate the existing image field.';
					} else {
						$existing = (string)$page->_fields[$name]->data;
						$error = couch_api_image_value_error($value, $existing, $local_prefix);
					}
					$page->destroy();
				}
				$CTX->set('api_image_error', $error, 'global');
				if (!$error && $value !== '' && strpos($value, $local_prefix) !== 0) {
					$warnings = $CTX->get('api_image_warnings');
					$warnings[] = array('field' => $name, 'message' => 'Couch thumbnail generation requires an image in the configured uploads image directory; it cannot process this external URL.');
					$CTX->set('api_image_warnings', $warnings, 'global');
				}
			</cms:php>
			<cms:if api_image_error>
				<cms:php>http_response_code(400);</cms:php>
				<cms:call 'api-abort' message=api_image_error />
			</cms:if>
			<cms:set matched_posting="<cms:gpc postable.name method='post' />" />
		<cms:else_if postable.type='relation' />
			<cms:php>
				global $CTX, $FUNCS;
				$name = $CTX->get('postable.name');
				$raw = $_POST[$name];
				$ids = $raw === '' ? array() : explode(',', $raw);
				$error = '';
				if (strlen($raw) > 4096 || count($ids) > 100) $error = 'Too many relation IDs.';
				$ids = array_map('trim', $ids);
				foreach ($ids as $id) {
					if (!preg_match('/^[1-9][0-9]{0,9}$/D', $id) || (float)$id > 2147483647 || (string)(int)$id !== $id) {
						$error = 'Relation values must be page IDs.';
						break;
					}
				}
				if (count(array_unique($ids)) !== count($ids)) $error = 'Duplicate relation IDs are not allowed.';
				$source = null;
				if (!$error) {
					$source_id = $CTX->get('k_matched_route') === 'v1-alpha.edit' ? (int)$CTX->get('request.api.id') : -1;
					$source = new KWebpage((int)$CTX->get('request.api.template.id'), $source_id);
					if ($source->error || !isset($source->_fields[$name]) || get_class($source->_fields[$name]) !== 'Relation') {
						$error = 'Unable to validate this relation field.';
					} else {
						$field = $source->_fields[$name];
						$field->resolve_dynamic_params();
						if ($field->not_active && !$FUNCS->resolve_active_without_form($field, $source)) {
							$error = 'This relation field is inactive.';
						} elseif ($field->has === 'one' && count($ids) > 1) {
							$error = 'This relation accepts only one page ID.';
						} else {
							$target_template = null;
							foreach ((array)$CTX->get('request.api.templates') as $template) {
								if (isset($template['name'], $template['id']) && $template['name'] === $field->masterpage) $target_template = $template;
							}
							if (!$target_template) {
								$error = 'Relation target template is unavailable.';
							} else {
								foreach ($ids as $id) {
									$target = new KWebpage((int)$target_template['id'], (int)$id, null, null, true);
									$inherited = false;
									$allowed = !$target->error && $target->get_access_level($inherited) <= K_ACCESS_LEVEL_ADMIN;
									$target->destroy();
									if (!$allowed) { $error = 'A relation target is unavailable or inaccessible.'; break; }
								}
								if (!$error && $ids) {
									$eligible = $field->_get_rows($ids);
									if ($FUNCS->is_error($eligible) || !is_array($eligible)) {
										$error = 'Unable to validate relation targets.';
									} else {
										$eligible = array_map('strval', $eligible);
										sort($eligible); $expected = $ids; sort($expected);
										if ($eligible !== $expected) $error = 'A relation target is not eligible under Couch relation constraints.';
									}
								}
							}
						}
					}
				}
				if ($source) $source->destroy();
				$CTX->set('api_relation_error', $error, 'global');
				if (!$error) $CTX->set('request.resource.postings.'.$name, implode(',', $ids), 'global');
			</cms:php>
			<cms:if api_relation_error>
				<cms:php>http_response_code(400);</cms:php>
				<cms:call 'api-abort' message=api_relation_error />
			</cms:if>
		<cms:else_if postable.type='__repeatable' />
			<cms:php>
				global $CTX, $FUNCS;
				$name = $CTX->get('postable.name');
				$cells = $CTX->get('postable.repeatable_cells');
				$raw = $_POST[$name];
				$rows = strlen($raw) <= 65536 ? json_decode($raw) : null;
				$valid = is_array($rows) && count($rows) <= 100 && json_last_error() === JSON_ERROR_NONE;
				$values = array();
				if ($valid) {
					foreach ($rows as $row) {
						if (!is_object($row)) { $valid = false; break; }
						$row = get_object_vars($row);
						if (count($row) !== count($cells) || array_diff_key($row, $cells) || array_diff_key($cells, $row)) { $valid = false; break; }
						foreach ($row as $value) {
							if (!is_string($value)) { $valid = false; break 2; }
						}
						$values[] = $row;
					}
				}
				if ($valid && count($values) && count(array_intersect(array_values($cells), array('radio', 'dropdown', 'checkbox')))) {
					$page_id = $CTX->get('k_matched_route') === 'v1-alpha.create' ? -1 : (int)$CTX->get('request.api.id');
					$page = new KWebpage((int)$CTX->get('request.api.template.id'), $page_id);
					$region = !$page->error && isset($page->_fields[$name]) ? $page->_fields[$name] : null;
					if (!$region || !($region instanceof Repeatable)) {
						$valid = false;
					} else {
						$choice_cells = array();
						foreach ($region->cells as $cell) {
							if (isset($cells[$cell->name]) && in_array($cells[$cell->name], array('radio', 'dropdown', 'checkbox'), true)) {
								$cell->resolve_dynamic_params();
								$choice_cells[$cell->name] = $cell;
							}
						}
						foreach ($values as $row) {
							foreach ($cells as $cell_name => $type) {
								if (!in_array($type, array('radio', 'dropdown', 'checkbox'), true)) continue;
								if (!isset($choice_cells[$cell_name])) { $valid = false; break 2; }
								$probe = clone $choice_cells[$cell_name];
								$probe->k_inactive = 0;
								$submitted = $row[$cell_name];
								if ($type === 'checkbox') {
									$separator = $probe->k_separator ? $probe->k_separator : '|';
									$submitted = implode($separator, array_map('trim', explode(',', $submitted)));
								}
								$submitted = trim($submitted);
								$probe->store_posted_changes($submitted);
								if ((string)$probe->data !== (string)$FUNCS->cleanXSS($submitted)) { $valid = false; break 2; }
							}
						}
					}
					$page->destroy();
				}
				$CTX->set('api_repeatable_input_valid', $valid ? '1' : '0', 'global');
				if ($valid) {
					$_POST['_f_'.$name.'_sortorder'] = '';
					$CTX->set('api_repeatable_input', $values, 'global');
				}
			</cms:php>
			<cms:if api_repeatable_input_valid='0'>
				<cms:call 'api-abort' message="Field '<cms:show postable.name />' must contain complete string-valued rows with valid choices (maximum 100 rows and 64 KiB)." />
			</cms:if>
			<cms:put var="request.resource.postings.<cms:show postable.name />" value=api_repeatable_input scope='global' />
		<cms:else_if postable.type='richtext' />
			<cms:set matched_posting="<cms:gpc postable.name method='post' strip_tags='0' />" />
		<cms:else />
			<cms:set matched_posting="<cms:gpc postable.name method='post' />" />
		</cms:if>
		<cms:if postable.type ne '__repeatable' && postable.type ne 'relation' && postable.type ne '__mosaic'>
			<cms:put var="request.resource.postings.<cms:show postable.name />" value=matched_posting scope='global' />
		</cms:if>
	</cms:if>
	</cms:if>
</cms:each>

<!-- An optional import is staged only after all regular input has been validated. -->
<cms:if k_matched_route='v1-alpha.create' || k_matched_route='v1-alpha.edit' || k_matched_route='v1-alpha.image-import' || k_matched_route='v1-alpha.file-import'>
	<cms:php>
		global $CTX, $Config, $DB;
		$import_error = '';
		$import_status = 400;
		$file_import = $CTX->get('k_matched_route') === 'v1-alpha.file-import';
		$standalone_import = $file_import || $CTX->get('k_matched_route') === 'v1-alpha.image-import';
		if ($standalone_import || array_key_exists('image_imports', $_POST)) {
			if ($standalone_import && (count($_POST) !== 2 || !isset($_POST['url'], $_POST['directory']) || !is_string($_POST['url']) || !is_string($_POST['directory']))) {
				$import_error = 'Provide exactly url and directory as strings.';
			}
			$options = $standalone_import ? (object)array('__standalone__'=>isset($_POST['directory']) ? $_POST['directory'] : null) : $_POST['image_imports'];
			$fields = (array)$CTX->get('request.api.template.fields');
			$postings = $CTX->get('request.resource.postings');
			$image_fields = array();
			$reserved_collision = false;
			foreach ($fields as $field) {
				if (isset($field['name']) && $field['name'] === 'image_imports') $reserved_collision = true;
				if (isset($field['name'], $field['type']) && $field['type'] === 'image') $image_fields[$field['name']] = true;
			}
			if ($import_error || $reserved_collision || !is_object($options) || count(get_object_vars($options)) !== 1) {
				$import_error = 'image_imports must specify exactly one image field and its destination directory.';
			} else {
				$entries = get_object_vars($options);
				$name = key($entries);
				$directory = current($entries);
				$tile_import = null;
				$append = $CTX->get('api_mosaic_append');
				$edit = $CTX->get('api_mosaic_edit');
				$operation = !empty($append) ? 'append' : (!empty($edit) ? 'edit' : '');
				$pending_tile = $operation === 'append' ? $append : $edit;
				$url = null;
				if ($standalone_import) {
					$url = $_POST['url'];
				} elseif ($operation && is_array($pending_tile) && strpos($name, $pending_tile['field'].'.') === 0) {
					$tile_field = substr($name, strlen($pending_tile['field']) + 1);
					$template_id = $operation === 'append' ? $pending_tile['template_id'] : 0;
					if ($operation === 'edit') {
						$records = $DB->select(K_TBL_PAGES, array('template_id'), "id='".$DB->sanitize($pending_tile['id'])."'");
						if (count($records) === 1) $template_id = (int)$records[0]['template_id'];
					}
					$is_image = false;
					foreach ($fields as $parent_field) {
						if (!isset($parent_field['name'], $parent_field['tiles']) || $parent_field['name'] !== $pending_tile['field']) continue;
						foreach ((array)$parent_field['tiles'] as $tile_schema) {
							if (!isset($tile_schema['tpl_id'], $tile_schema['fields']) || (int)$tile_schema['tpl_id'] !== $template_id || !empty($tile_schema['deleted'])) continue;
							foreach ((array)$tile_schema['fields'] as $cell) {
								if (isset($cell['name'], $cell['type']) && $cell['name'] === $tile_field && $cell['type'] === 'image') $is_image = true;
							}
						}
					}
					if ($is_image && isset($pending_tile['fields'][$tile_field]) && is_string($pending_tile['fields'][$tile_field])) {
						$url = $pending_tile['fields'][$tile_field];
						$tile_import = array('operation'=>$operation, 'field'=>$pending_tile['field'], 'tileField'=>$tile_field, 'source'=>$url);
					}
				} elseif (!$operation && isset($image_fields[$name]) && is_array($postings) && isset($postings[$name])) {
					$url = $_POST[$name];
				}
				if (!is_string($url) || !is_string($directory)) {
					$import_error = 'An imported image field must have an external URL and a destination directory.';
				} elseif (strlen($directory) > 200 || ($directory !== '' && !preg_match('/^[A-Za-z0-9_-]+(?:\/[A-Za-z0-9_-]+){0,7}$/D', $directory))) {
					$import_error = 'Import directory must be a relative path of letters, numbers, underscores, or hyphens.';
				} else {
					$parts = is_string($url) ? parse_url($url) : false;
					$host = $parts && isset($parts['host']) ? strtolower($parts['host']) : '';
					$hosts = $file_import ? (defined('K_API_FILE_FETCH_HOSTS') ? K_API_FILE_FETCH_HOSTS : '') : (defined('K_API_IMAGE_FETCH_HOSTS') ? K_API_IMAGE_FETCH_HOSTS : '');
					$allowlist = is_string($hosts) ? array_map('strtolower', array_map('trim', explode('|', $hosts))) : array();
					if (!$parts || !isset($parts['scheme']) || strtolower($parts['scheme']) !== 'https'
						|| !$host || !preg_match('/^(?=.{1,253}$)(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?$/D', $host)
						|| filter_var($host, FILTER_VALIDATE_IP) || isset($parts['user']) || isset($parts['pass']) || isset($parts['fragment'])
						|| (isset($parts['port']) && $parts['port'] !== 443) || !in_array($host, $allowlist, true)) {
						$import_error = 'Import URL must use HTTPS and an explicitly allowed hostname.';
					} elseif (PHP_INT_SIZE < 8 || !function_exists('curl_init') || ($file_import && !function_exists('finfo_open')) || (!$file_import && (!function_exists('getimagesize') || !function_exists('imagecreatefromstring')))) {
						$import_error = 'Import dependencies are unavailable.';
						$import_status = 503;
					} else {
						$addresses = @gethostbynamel($host);
						$blocked_ranges = array(
							array('0.0.0.0', 8), array('10.0.0.0', 8), array('100.64.0.0', 10),
							array('127.0.0.0', 8), array('169.254.0.0', 16), array('172.16.0.0', 12),
							array('192.0.0.0', 24), array('192.0.2.0', 24), array('192.88.99.0', 24),
							array('192.168.0.0', 16), array('198.18.0.0', 15), array('198.51.100.0', 24),
							array('203.0.113.0', 24), array('224.0.0.0', 4), array('240.0.0.0', 4)
						);
						$public = function($ip) use ($blocked_ranges) {
							if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 | FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) return false;
							$value = (int)sprintf('%u', ip2long($ip));
							foreach ($blocked_ranges as $range) {
								$mask = (0xffffffff << (32 - $range[1])) & 0xffffffff;
								if (($value & $mask) === (((int)sprintf('%u', ip2long($range[0]))) & $mask)) return false;
							}
							return true;
						};
						if (!is_array($addresses) || !$addresses || count(array_filter($addresses, $public)) !== count($addresses)) {
							$import_error = 'Import host did not resolve exclusively to permitted public IPv4 addresses.';
						} else {
							$tmp = tempnam(sys_get_temp_dir(), 'couch-api-image-');
							$stream = $tmp ? fopen($tmp, 'wb') : false;
							$bytes = 0;
							$too_large = false;
							if (!$stream) {
								$import_error = 'Unable to stage the imported image.';
								$import_status = 503;
							} else {
								$curl = curl_init($url);
								curl_setopt_array($curl, array(
									CURLOPT_FOLLOWLOCATION => false, CURLOPT_CONNECTTIMEOUT => 10, CURLOPT_TIMEOUT => 30,
									CURLOPT_PROXY => '', CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
									CURLOPT_RESOLVE => array($host.':443:'.$addresses[0]),
									CURLOPT_SSL_VERIFYPEER => true, CURLOPT_SSL_VERIFYHOST => 2,
									CURLOPT_PROTOCOLS => CURLPROTO_HTTPS, CURLOPT_HTTPHEADER => array($file_import ? 'Accept: */*' : 'Accept: image/*'),
									CURLOPT_WRITEFUNCTION => function($handle, $chunk) use ($stream, &$bytes, &$too_large) {
										$length = strlen($chunk);
										$bytes += $length;
										if ($bytes > 10 * 1024 * 1024) { $too_large = true; return 0; }
										$written = fwrite($stream, $chunk);
										return $written === false ? 0 : $written;
									}
								));
								$ok = curl_exec($curl);
								$status = (int)curl_getinfo($curl, CURLINFO_HTTP_CODE);
								curl_close($curl);
								fclose($stream);
								if (!$ok || $status !== 200 || $too_large || !$bytes) {
									$import_error = 'Download failed, redirected, or exceeded the 10 MiB limit.';
								} else {
									if ($file_import) {
										$ext = strtolower(pathinfo(isset($parts['path']) ? $parts['path'] : '', PATHINFO_EXTENSION));
										$allowed_mime = array(
											'pdf'=>array('application/pdf'), 'txt'=>array('text/plain'), 'csv'=>array('text/plain','text/csv'),
											'jpg'=>array('image/jpeg'), 'jpeg'=>array('image/jpeg'), 'png'=>array('image/png'),
											'gif'=>array('image/gif'), 'webp'=>array('image/webp')
										);
										$finfo = finfo_open(FILEINFO_MIME_TYPE);
										$mime = $finfo ? finfo_file($finfo, $tmp) : false;
										if ($finfo) finfo_close($finfo);
										if (!isset($allowed_mime[$ext]) || !in_array($mime, $allowed_mime[$ext], true)) {
											$import_error = 'File extension and detected type must match an allowed PDF, text, CSV, JPEG, PNG, GIF, or WebP file.';
										}
									} else {
										$info = @getimagesize($tmp);
										$types = array(IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif');
										if (defined('IMAGETYPE_WEBP')) $types[IMAGETYPE_WEBP] = 'webp';
										if (!$info || !isset($types[$info[2]]) || $info[0] < 1 || $info[1] < 1 || $info[0] * $info[1] > 16000000) {
											$import_error = 'Downloaded file must be a JPEG, PNG, GIF, or WebP image of at most 16 megapixels.';
										} else {
											$decoded = @imagecreatefromstring(file_get_contents($tmp));
											if (!$decoded) $import_error = 'Downloaded image could not be decoded by GD.';
											else imagedestroy($decoded);
											$ext = $types[$info[2]];
										}
									}
									if (!$import_error) {
										$storage_kind = $file_import ? 'file' : 'image';
										$root = realpath($Config['UserFilesAbsolutePath'].$storage_kind);
										if (!$root || !is_dir($root) || !is_writable($root)) {
											$import_error = 'The configured image uploads directory is unavailable.';
											$import_status = 503;
										} else {
											$target_dir = $root;
											foreach ($directory === '' ? array() : explode('/', $directory) as $segment) {
												$next = $target_dir.DIRECTORY_SEPARATOR.$segment;
												if (is_link($next) || (!is_dir($next) && !@mkdir($next, 0755) && !is_dir($next))
													|| is_link($next) || realpath($next) !== $next) {
													$import_error = 'Unable to create a safe import directory.';
													break;
												}
												$target_dir = $next;
											}
											if (!$import_error) {
												try { $filename = 'api-'.bin2hex(random_bytes(16)).'.'.$ext; }
												catch (Exception $e) { $filename = ''; }
												$destination = $target_dir.DIRECTORY_SEPARATOR.$filename;
												$out = $filename ? @fopen($destination, 'x+b') : false;
												if (!$out) {
													$import_error = 'Unable to create a new upload file.';
													$import_status = 503;
												} else {
													$in = fopen($tmp, 'rb');
													$copied = $in ? stream_copy_to_stream($in, $out) : false;
													if ($in) fclose($in);
													fclose($out);
													if ($copied !== $bytes) {
														@unlink($destination);
														$import_error = 'Unable to finish writing the upload.';
														$import_status = 503;
													} elseif (!@chmod($destination, 0644)) {
														@unlink($destination);
														$import_error = 'Unable to set upload file permissions.';
														$import_status = 503;
													} else {
														$GLOBALS['api_import_file'] = $destination;
														$GLOBALS['api_import_persistence_started'] = false;
														register_shutdown_function(function() {
															if (empty($GLOBALS['api_import_persistence_started']) && !empty($GLOBALS['api_import_file'])) @unlink($GLOBALS['api_import_file']);
														});
														$relative = ($directory === '' ? '' : $directory.'/').$filename;
														$local_url = $Config['k_append_url'].$Config['UserFilesPath'].$storage_kind.'/'.$relative;
														if ($standalone_import) {
															$GLOBALS['api_import_persistence_started'] = true;
														} elseif ($tile_import) {
															$pending_tile['fields'][$tile_import['tileField']] = $local_url;
															$CTX->set('api_mosaic_'.$tile_import['operation'], $pending_tile, 'global');
															$CTX->set('api_tile_image_import', $tile_import, 'global');
														} else {
															$CTX->set('request.resource.postings.'.$name, $local_url, 'global');
														}
														$CTX->set('api_image_import', array('field' => $name, 'url' => $local_url, 'path' => $storage_kind.'/'.$relative, 'thumbnail' => 'Generation depends on Couch field configuration and image-processing support; verify the saved record.'), 'global');
														$warnings = array();
														foreach ((array)$CTX->get('api_image_warnings') as $warning) if ($warning['field'] !== $name) $warnings[] = $warning;
														$CTX->set('api_image_warnings', $warnings, 'global');
													}
												}
											}
										}
									}
								}
							}
							if ($tmp) @unlink($tmp);
						}
					}
				}
			}
		}
		$CTX->set('api_import_error', $import_error, 'global');
		$CTX->set('api_import_error_status', $import_status, 'global');
	</cms:php>
	<cms:if api_import_error>
		<cms:php>global $CTX; http_response_code((int)$CTX->get('api_import_error_status'));</cms:php>
		<cms:call 'api-abort' message=api_import_error />
	</cms:if>
</cms:if>





<!-- - - - - - - - - - - - - - - - -->





<!--
	:: v1-alpha.INDEX
	| For the index route, we simply list all of the available routes.
-->

<cms:if k_matched_route='v1-alpha.index'>

	<cms:capture into='response.data' is_json='1'>{}</cms:capture>
	<cms:set response.message='Listing API routes.' scope='global' />

	<cms:capture into='response.data.usage' is_json='1'>
		{
			"synopsis" : "The GroveOS API uses the X-Couch-API-Token request header for authentication. Send it over HTTPS. Responses are JSON.",
			"keyConcepts" : {
				"templates" : {
					"synopsis" : "Templates are representations of record types. Each template has its own set of system fields and custom fields. For instance, the People template has (1) system fields of k_page_title, k_page_date, and k_page_name and (2) custom fields of first_name and last_name whereas the Blog Posts template has (1) system fields of k_page_title, k_page_date, and k_page_name and (2) custom fields of content, tags, and author.",
					"examples" : [
						{
							"name" : "blog-posts.php",
							"title" : "Blog Posts",
							"exampleEnpoint" : "https://your-site.com/api.php?q=v1-alpha/blog-posts/edit/&id=242"
						},
						{
							"name" : "products.php",
							"title" : "Products",
							"exampleEnpoint" : "https://your-site.com/api.php?q=v1-alpha/products/&limit=40"
						},
						{
							"name" : "people.php",
							"title" : "People",
							"exampleEnpoint" : "https://your-site.com/api.php?q=v1-alpha/people/&where=first_name.eq.John|age.gt.18"
						},
						{
							"name" : "comments",
							"title" : "Comments",
							"exampleEnpoint" : "https://your-site.com/api.php?q=v1-alpha/comments/delete/&id=212833"
						}
					]
				},
				"systemFields" : {
					"synopsis" : "System fields are fields that are required and optionally automatically created for each record. Each record has a 'k_page_title' (the title), 'k_page_name' (can be a random string or lowercase hyphenated version of the title), and 'k_page_date' (the publish date in Y-m-d H:i:s format). We can declare our own values here or use the default values.",
					"examples" : [
						{
							"name" : "k_page_title",
							"type" : "text",
							"example" : "John Doe",
							"default" : "random_string"
						},
						{
							"name" : "k_page_name",
							"type" : "text",
							"example" : "john-doe",
							"default" : "random_string"
						},
						{
							"name" : "k_page_date",
							"type" : "datetime",
							"example" : "2017-01-01 00:00:00",
							"default" : "current_datetime"
						}
					]
				},
				"customFields" : {
					"synopsis" : "Each record has custom fields defined by the template. These fields are documented in the 'fields' array in the template's documentation endpoint.",
					"examples" : [
						{
							"name" : "content",
							"type" : "richtext",
							"example" : "<h2>About our company</h2><p>Our company delivers innovative solutions and exceptional products/services to meet client needs. With a dedicated team, we prioritize customer satisfaction, building strong relationships based on trust. Our passion for innovation drives positive market impact.</p>"
						},
						{
							"name" : "tags",
							"type" : "relation",
							"template" : "tags",
							"example" : "8322,3882,1434"
						},
						{
							"name" : "author",
							"type" : "relation",
							"template" : "people",
							"example" : "7234"
						}
					]
				},
				"records" : {
					"synopsis" : "Records are instances of templates. For instance, a record of the People template might be John Doe with k_page_title of 'John Doe', a first_name of 'John', and a last_name of 'Doe'. A record of the Blog Posts template might be a blog post with k_page_title of 'About our company', content of '<p>This is a post about our company.</p>', and tags of '242,288'."
				},
				"endpoints" : {
					"synopsis" : "Endpoints are URLs used to interact with the API. The available routes include index, templates, standalone image import, doc, list, create, edit, and delete.",
					"actions" : {
						"doc" : {
							"synopsis" : "Inspect a template's fields using its documentation endpoint, for example https://your-site.com/api.php?q=v1-alpha/blog-posts/doc/.",
							"examples" : [
								{
									"url" : "https://your-site.com/api.php?q=v1-alpha/blog-posts/doc/",
									"description" : "Document the blog-posts.php template."
								},
								{
									"url" : "https://your-site.com/api.php?q=v1-alpha/people/doc/",
									"description" : "Document the people.php template."
								}
							]
						},
						"list" : {
							"synopsis" : "List records using a template route such as https://your-site.com/api.php?q=v1-alpha/blog-posts/. Use limit and nextOffset for pagination.",
							"examples" : [
								{
									"url" : "https://your-site.com/api.php?q=v1-alpha/blog-posts/",
									"description" : "List the first 10 blog posts."
								},
								{
									"url" : "https://your-site.com/api.php?q=v1-alpha/blog-posts/&limit=40",
									"description" : "List the first 40 blog posts."
								},
								{
									"url" : "https://your-site.com/api.php?q=v1-alpha/blog-posts/&limit=40&offset=40",
									"description" : "List the next set of 40 blog posts."
								},
								{
									"url" : "https://your-site.com/api.php?q=v1-alpha/blog-posts/&id=243",
									"description" : "List the blog post with ID 243."
								},
								{
									"url" : "https://your-site.com/api.php?q=v1-alpha/blog-posts/&id=244",
									"description" : "List the blog post with ID 244."
								},
								{
									"url" : "https://your-site.com/api.php?q=v1-alpha/blog-posts/&where=tags.eq.242",
									"description" : "List all blog posts with the tag '242'."
								},
								{
									"url" : "https://your-site.com/api.php?q=v1-alpha/blog-posts/&where=tags.eq.242&limit=40",
									"description" : "List the blog posts with the tag '242', but limit to the first 40."
								}
							]
						},
						"create" : {
							"synopsis" : "Create a record with a JSON POST and the X-Couch-API-Token header. Set Content-Type to application/json and send fields in the body.",
							"exampleBody" : {"k_page_title":"About our company"}
						},
						"edit" : {
							"synopsis" : "Edit a record with a token-authenticated JSON POST. Supply its ID in the URL and changed fields in the body.",
							"exampleBody" : {"k_page_title":"An updated title"}
						},
						"delete" : {
							"synopsis" : {}
						}
					},
					"filters" : {
						"synopsis" : "Use the experimental where parameter for custom-field filters. Combine conditions with a pipe and use limit and nextOffset to paginate.",
						"examples" : [
							{
								"name" : "where",
								"type" : "string",
								"example" : "tags.eq.242"
							},
							{
								"name" : "limit",
								"type" : "integer",
								"example" : "10"
							},
							{
								"name" : "offset",
								"type" : "integer",
								"example" : "10"
							}
						]
					}
				}
			}
		}
	</cms:capture>

	<cms:set response.data.endpoints=system.endpoints scope='global' />



<!--
	:: v1-alpha.TEMPLATES
	| For the templates route, we simply list all of the available templates.
	| Note: we strip down the template objects to just the basic info (no field data).
-->

<cms:else_if k_matched_route='v1-alpha.image-import' || k_matched_route='v1-alpha.file-import' />

	<cms:php>
		global $CTX;
		$import = $CTX->get('api_image_import');
		if (is_array($import)) {
			unset($import['field'], $import['thumbnail']);
			$CTX->set('response.data', $import, 'global');
		}
	</cms:php>
	<cms:if k_matched_route='v1-alpha.file-import'>
		<cms:set response.message='Imported file.' scope='global' />
	<cms:else />
		<cms:set response.message='Imported image.' scope='global' />
	</cms:if>

<cms:else_if k_matched_route='v1-alpha.templates' />

	<cms:set response.message='Listing available templates.' scope='global' />
	<cms:each request.api.templates as='template'>
		<cms:capture into='api_field_summaries' is_json='1' scope='global'>[]</cms:capture>
		<cms:each template.fields as='field'>
			<cms:capture into='api_field_summary' is_json='1' scope='global'>{}</cms:capture>
			<cms:put var='api_field_summary.name' value=field.name scope='global' />
			<cms:put var='api_field_summary.type' value=field.type scope='global' />
			<cms:put var='api_field_summaries.' value=api_field_summary scope='global' />
		</cms:each>
		<cms:put var="request.api.templates.<cms:show k_count />.fields" value=api_field_summaries scope='global' />
	</cms:each>
	<cms:set response.data=request.api.templates scope='global' />



<!--
	:: v1-alpha.DOC
	| For the doc route, we show the request.api.template object as documentation.
	| Particularly helpful for use alongside AI LLMs and auto-generated documentation UIs.
-->

<cms:else_if k_matched_route='v1-alpha.doc' />

	<cms:set response.message="Viewing '<cms:show request.api.template.title />' documentation." scope='global' />
	<cms:set response.data=request.api.template scope='global' />



<!--
	:: v1-alpha.CREATE
	| For the create route, we create a new record, if the request is valid.
	| The request is valid if postables are set, and if the postables are valid.
-->
<cms:else_if k_matched_route='v1-alpha.create' />

	<cms:each request.resource.postings as='posting'>
		<cms:set postings_are_present='1' scope='global' />
	</cms:each>
	<cms:if postings_are_present>
		<cms:php>if (!empty($GLOBALS['api_import_file'])) $GLOBALS['api_import_persistence_started'] = true;</cms:php>
		<cms:db_persist
			_masterpage=request.api.template.name
			_mode='create'
			_auto_title='0'
			k_page_name="<cms:if request.resource.postings.k_page_name><cms:show request.resource.postings.k_page_name /><cms:else /><cms:random_name /></cms:if>"
			k_page_title="<cms:if request.resource.postings.k_page_title><cms:show request.resource.postings.k_page_title /><cms:else /><cms:random_name /></cms:if>"
			k_page_date="<cms:if request.resource.postings.k_page_date><cms:show request.resource.postings.k_page_date /><cms:else /><cms:date format='Y-m-d H:i:s' /></cms:if>"
			_fields=request.resource.postings
		>
			<cms:if k_success>
				<cms:set response.message="Created '<cms:show request.api.template.title />' record (<cms:show k_last_insert_id />)." scope='global' />
				<cms:set api_build_parent_id=k_last_insert_id scope='global' />
				<cms:if api_has_mosaic_build='1'>
					<cms:call 'api-build-mosaic' />
					<cms:if api_build_failed='1'>
						<cms:php>http_response_code(409);</cms:php>
						<cms:call 'api-abort' message='Mosaic build did not complete.' />
					</cms:if>
				</cms:if>
				<cms:pages masterpage=request.api.template.name id=api_build_parent_id show_future_entries='1' show_unpublished='1'>
					<cms:call 'api-build-record' />
					<cms:put var='response.data' value=api_record scope='global' />
					<cms:call 'api-verify-relations' />
					<cms:call 'api-verify-mosaic-order' />
					<cms:call 'api-verify-mosaic-build' />
				</cms:pages>
			<cms:else />
				<cms:call 'api-abort' message="<cms:each k_error><cms:show item /><cms:if k_last_item='0'> | </cms:if></cms:each>" />
			</cms:if>
		</cms:db_persist>
	<cms:else />
		<cms:call 'api-abort' message="Valid post values are required. Valid post values include: <cms:each request.resource.postables><cms:show item.name /><cms:if k_last_item='0'> | </cms:if></cms:each>" />
	</cms:if>



<!--
	:: v1-alpha.LIST
	| We start with an empty array, then fill it with the data from the template.
	| If we're in the list route, we limit the results to 10. If request.api.id is given,
	| we limit the results to that resource, and if it isn't given, we limit the results
	| to the first 10 resources and set a 'has_more' variable to let the client know that
	| there are more resources available, if applicable.
-->

<cms:else_if k_matched_route='v1-alpha.list' />

	<cms:set response.message="Listing '<cms:show request.api.template.title />' records." scope='global' />

	<!-- Set possible query params -->
	<cms:put var='request.get.page_name' value="<cms:gpc 'page_name' method='get' />" scope='global' />
	<cms:put var='request.get.page_title' value="<cms:gpc 'page_title' method='get' />" scope='global' />
	<cms:put var='request.get.starts_on' value="<cms:gpc 'starts_on' method='get' />" scope='global' />
	<cms:put var='request.get.stops_before' value="<cms:gpc 'stops_before' method='get' />" scope='global' />
	<cms:put var='request.get.limit' value="<cms:gpc 'limit' method='get' />" scope='global' />
	<cms:put var='request.get.future_entries' value="<cms:gpc 'future_entries' method='get' />" scope='global' />
	<cms:put var='request.get.offset' value="<cms:gpc 'offset' method='get' />" scope='global' />
	<cms:php>
		global $CTX;
		$limit = $CTX->get('request.get.limit');
		$offset = $CTX->get('request.get.offset');
		$valid_limit = $limit === '' || (is_string($limit) && preg_match('/^[0-9]+$/D', $limit) && (int)$limit >= 1 && (int)$limit <= 100);
		$valid_offset = $offset === '' || (is_string($offset) && preg_match('/^[0-9]+$/D', $offset) && strlen(ltrim($offset, '0')) <= 10 && (float)$offset <= 2147483647);
		$CTX->set('api_pagination_valid', $valid_limit && $valid_offset ? '1' : '0', 'global');
		$CTX->set('api_effective_limit', $limit === '' ? 10 : (int)$limit, 'global');
		$CTX->set('api_effective_offset', $offset === '' ? 0 : (int)$offset, 'global');
	</cms:php>
	<cms:if api_pagination_valid='0'>
		<cms:call 'api-abort' message='Limit must be an integer from 1 to 100 and offset must be a non-negative integer.' />
	</cms:if>
	<cms:put var='request.get.order' value="<cms:gpc 'order' method='get' />" scope='global' />
	<cms:put var='request.get.keywords' value="<cms:gpc 'keywords' method='get' />" scope='global' />
	<cms:put var='request.get.where' value="<cms:gpc 'where' method='get' />" scope='global' />
	<!-- These parameters are not implemented by the current pages query. -->
	<cms:php>
		global $CTX;
		$unsupported = false;
		foreach (array('keywords', 'page_name', 'page_title', 'starts_on', 'stops_before') as $name) {
			if (array_key_exists($name, $_GET) && $_GET[$name] !== '') {
				$unsupported = true;
				break;
			}
		}
		$CTX->set('api_unsupported_filter', $unsupported ? '1' : '0', 'global');
	</cms:php>
	<cms:if api_unsupported_filter='1'>
		<cms:call 'api-abort' message='Keyword, page-name, page-title, and date filters are not yet supported.' />
	</cms:if>
	<!-- Validate the where, else it will through an error -->
	<cms:capture into='request.get.formatted_where' is_json='1'>[]</cms:capture>
	<cms:each request.get.where as='statement' sep='|'>
		<cms:capture into='statement_object' is_json='1'>{}</cms:capture>
		<cms:each statement as='part' sep='.'>
			<cms:if k_count='0'><cms:put var="statement_object.key" value=part scope='global' /></cms:if>
			<cms:if k_count='1'><cms:put var="statement_object.operator" value="<cms:if part='eq'>=<cms:else_if part='gt' />><cms:else_if part='lt' /><<cms:else /><cms:call 'api-abort' message='Invalid where parameter operator. Operator must be eq, gt, or lt.' /></cms:if>" scope='global' /></cms:if>
			<cms:if k_count='2'><cms:put var="statement_object.value" value=part scope='global' /></cms:if>
		</cms:each>
		<!-- Validation -->
		<cms:set passed='0' />
		<cms:each request.api.template.fields as='field'>
			<cms:if field.name=statement_object.key>
				<cms:incr passed />
			</cms:if>
		</cms:each>
		<cms:if passed='0'>
			<cms:call 'api-abort' message="GET parameter '<cms:show statement_object.key />' does not exist as custom_field." />
		</cms:if>
		<cms:put var="request.get.formatted_where." value=statement_object is_json='1' scope='global' />
	</cms:each>

	<!-- Scan no more than 1,000 candidates from the requested continuation offset. -->
	<cms:set api_candidate_ids="<cms:pages masterpage=request.api.template.name offset=api_effective_offset order=request.get.order custom_field="<cms:each request.get.formatted_where><cms:show item.key /><cms:show item.operator /><cms:show item.value /><cms:if k_last_item='0'>|</cms:if></cms:each>" limit='1000' id=request.api.id show_future_entries="<cms:if request.api.id>1<cms:else /><cms:show request.get.future_entries /></cms:if>" show_unpublished="<cms:if request.api.id>1<cms:else />0</cms:if>" ids_only='1' />" scope='global' />
	<cms:php>
		global $CTX;
		$raw_ids = trim((string)$CTX->get('api_candidate_ids'));
		$candidates = $raw_ids === '' ? array() : explode(',', $raw_ids);
		$allowed = array();
		$scan_status = count($candidates) > 1000 ? 'error' : 'ok';
		$limit = (int)$CTX->get('api_effective_limit');
		$offset = (int)$CTX->get('api_effective_offset');
		$consumed = 0;
		$has_more = false;
		$template_id = (int)$CTX->get('request.api.template.id');
		if ($scan_status === 'ok') {
			foreach ($candidates as $id) {
				if (!preg_match('/^[1-9][0-9]*$/D', $id) || $template_id < 1) {
					$scan_status = 'error';
					break;
				}
				$page = new KWebpage($template_id, (int)$id, null, null, true);
				if ($page->error) {
					$page->destroy();
					$scan_status = 'error';
					break;
				}
				$inherited = false;
				$level = $page->get_access_level($inherited);
				$page->destroy();
				if ($level <= K_ACCESS_LEVEL_ADMIN) {
					if (count($allowed) >= $limit) {
						$has_more = true;
						break;
					}
					$allowed[] = $id;
				}
				$consumed++;
			}
		}
		if (!$has_more && count($candidates) === 1000 && $consumed === 1000) {
			$has_more = true;
		}
		$CTX->set('api_access_scan_status', $scan_status, 'global');
		$CTX->set('api_allowed_page_ids', implode(',', $allowed), 'global');
		$CTX->set('api_allowed_page_count', count($allowed), 'global');
		$CTX->set('api_candidate_has_more', $has_more ? '1' : '0', 'global');
		$CTX->set('api_next_offset', $offset + $consumed, 'global');
	</cms:php>
	<cms:if api_access_scan_status ne 'ok'>
		<cms:php>http_response_code(503);</cms:php>
		<cms:call 'api-abort' message='Unable to safely paginate this result set.' />
	</cms:if>
	<cms:if api_candidate_has_more='1' && api_next_offset gt '2147483647'>
		<cms:php>http_response_code(503);</cms:php>
		<cms:call 'api-abort' message='Pagination offset exceeds the supported range.' />
	</cms:if>
	<cms:php>
		global $CTX;
		$response = $CTX->get('response');
		$limit = (int)$CTX->get('api_effective_limit');
		$has_more = $CTX->get('api_candidate_has_more') === '1';
		$response['paginateLimit'] = $limit;
		$response['hasMore'] = $has_more;
		$response['nextOffset'] = $has_more ? (int)$CTX->get('api_next_offset') : null;
		$CTX->set('response', $response, 'global');
	</cms:php>
	<cms:capture into='response.data' is_json='1'>[]</cms:capture>

	<cms:if api_allowed_page_count gt '0'>
	<cms:pages masterpage=request.api.template.name offset='0' order=request.get.order custom_field="<cms:each request.get.formatted_where><cms:show item.key /><cms:show item.operator /><cms:show item.value /><cms:if k_last_item='0'>|</cms:if></cms:each>" limit=api_effective_limit id=api_allowed_page_ids show_future_entries="<cms:if request.api.id>1<cms:else /><cms:show request.get.future_entries /></cms:if>" show_unpublished="<cms:if request.api.id>1<cms:else />0</cms:if>">
		
		<cms:call 'api-build-record' />
		<cms:put var='response.data.' value=api_record scope='global' />

	</cms:pages>
	</cms:if>



<!--
	:: v1-alpha.EDIT
	| For the edit route, we edit an existing record, if the request is valid (valid postables).
-->

<cms:else_if k_matched_route='v1-alpha.securefile-upload' />

	<cms:php>
		global $CTX, $FUNCS, $DB;
		$error = '';
		$field_name = isset($_GET['field']) && is_string($_GET['field']) ? $_GET['field'] : '';
		$content_type = isset($_SERVER['CONTENT_TYPE']) ? strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'], 2)[0])) : '';
		if ($content_type !== 'multipart/form-data' || count($_POST) !== 0 || count($_FILES) !== 1 || !isset($_FILES['file'])
			|| !is_array($_FILES['file']) || !isset($_FILES['file']['tmp_name'], $_FILES['file']['error'])
			|| $_FILES['file']['error'] !== UPLOAD_ERR_OK || !is_string($_FILES['file']['tmp_name']) || !is_uploaded_file($_FILES['file']['tmp_name'])) {
			$error = 'Send exactly one multipart file named file, with field and id in the query string.';
		} elseif (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/D', $field_name) || !class_exists('SecureFile') || !defined('K_TBL_ATTACHMENTS')) {
			$error = 'The securefile field or addon is unavailable.';
		} else {
			$page = new KWebpage((int)$CTX->get('request.api.template.id'), (int)$CTX->get('request.api.id'));
			if ($page->error || !isset($page->_fields[$field_name]) || !($page->_fields[$field_name] instanceof SecureFile)) {
				$error = 'The requested securefile field is unavailable.';
			} else {
				$field = $page->_fields[$field_name];
				$field->resolve_dynamic_params();
				if ($field->not_active && !$FUNCS->resolve_active_without_form($field, $page)) {
					$error = 'This securefile field is inactive.';
				}
			}
			$page->destroy();
			// The addon deletes all attachment orphans older than six hours on save.
			// Do not silently trigger unrelated cleanup from this API operation.
			if (!$error) {
				$orphans = $DB->select(K_TBL_ATTACHMENTS, array('attach_id'), "is_orphan='1' AND file_time<'".$DB->sanitize(time()-21600)."' LIMIT 1");
				if (count($orphans)) $error = 'Securefile save would trigger cleanup of existing old attachments; inspect them before retrying.';
			}
		}
		if (!$error) {
			$_FILES['f_'.$field_name] = $_FILES['file'];
			$CTX->set('api_securefile_fields', array($field_name=>''), 'global');
			$CTX->set('api_securefile_name', $field_name, 'global');
		}
		$CTX->set('api_securefile_error', $error, 'global');
	</cms:php>
	<cms:if api_securefile_error>
		<cms:php>http_response_code(400);</cms:php>
		<cms:call 'api-abort' message=api_securefile_error />
	</cms:if>
	<cms:db_persist _masterpage=request.api.template.name _mode='edit' _page_id=request.api.id _fields=api_securefile_fields>
		<cms:if k_success>
			<cms:php>
				global $CTX;
				$page = new KWebpage((int)$CTX->get('request.api.template.id'), (int)$CTX->get('request.api.id'));
				$name = $CTX->get('api_securefile_name');
				$data = !$page->error && isset($page->_fields[$name]) ? $page->_fields[$name]->data : array();
				$ok = is_array($data) && !empty($data['file_id']);
				if ($ok) {
					$CTX->set('response.data', array('id'=>(string)$data['file_id'], 'name'=>(string)$data['file_name'], 'extension'=>(string)$data['file_ext'], 'size'=>(int)$data['file_size'], 'field'=>$name), 'global');
				}
				$page->destroy();
				$CTX->set('api_securefile_readback_ok', $ok ? '1' : '0', 'global');
			</cms:php>
			<cms:if api_securefile_readback_ok='0'>
				<cms:php>http_response_code(409);</cms:php>
				<cms:call 'api-abort' message='Securefile save could not be verified; an attachment may have been created.' />
			</cms:if>
			<cms:set response.message='Uploaded securefile attachment.' scope='global' />
		<cms:else />
			<cms:php>http_response_code(400);</cms:php>
			<cms:call 'api-abort' message='Securefile upload failed; an attachment may have been created. Inspect the record before retrying.' />
		</cms:if>
	</cms:db_persist>

<cms:else_if k_matched_route='v1-alpha.edit' />

	<cms:pages masterpage=request.api.template.name id=request.api.id show_future_entries='1' show_unpublished='1'>
		<cms:php>
			global $CTX;
			$remove = $CTX->get('api_mosaic_remove');
			if (is_array($remove) && !empty($remove)) $GLOBALS['api_removed_mosaic_tile'] = $remove;
		</cms:php>
		<cms:php>
			global $CTX, $FUNCS, $DB, $Config;
			$pending = $CTX->get('api_mosaic_append');
			$error = '';
			$edit = $CTX->get('api_mosaic_edit');
			if (is_array($edit) && !empty($edit)) {
				$tid = (int)$edit['id'];
				$records = $DB->select(K_TBL_PAGES, array('id', 'template_id', 'ref_count'), "id='".$DB->sanitize($tid)."'");
				$refs = $DB->select(K_TBL_RELATIONS, array('pid', 'fid'), "cid='".$DB->sanitize($tid)."'");
				$schema = null;
				foreach ((array)$CTX->get('request.api.template.fields') as $field) {
					if (!isset($field['name'], $field['tiles']) || $field['name'] !== $edit['field']) continue;
					foreach ((array)$field['tiles'] as $tile_type => $candidate) {
						if (isset($candidate['tpl_id']) && count($records) === 1 && (int)$candidate['tpl_id'] === (int)$records[0]['template_id'] && empty($candidate['deleted'])) {
							$schema = $candidate;
							$edit['type'] = $tile_type;
							break;
						}
					}
				}
				if (count($records) !== 1 || (int)$records[0]['ref_count'] !== 1 || count($refs) !== 1
					|| (string)$refs[0]['pid'] !== (string)$CTX->get('request.api.id') || !is_array($schema) || !isset($schema['fields'])) {
					$error = 'The tile is shared, unavailable, or does not match the mosaic schema.';
				} else {
					$allowed = array();
					foreach ((array)$schema['fields'] as $cell) {
						if (!isset($cell['name'], $cell['type']) || !in_array($cell['type'], array('text', 'textarea', 'richtext', 'image', 'file'), true)) {
							$error = 'This tile type contains unsupported fields.';
							break;
						}
						$allowed[$cell['name']] = $cell['type'];
					}
					foreach ($edit['fields'] as $key => $value) {
						if (!isset($allowed[$key]) || !is_string($value)) { $error = 'Tile fields must be known text fields with string values.'; break; }
						if ($allowed[$key] !== 'image' && $allowed[$key] !== 'file') {
							$value = $FUNCS->cleanXSS($value);
							$edit['fields'][$key] = $allowed[$key] === 'richtext' ? $value : strip_tags($value);
						}
					}
					if (!$error) {
						$tile = new KWebpage((int)$records[0]['template_id'], $tid);
						if ($tile->error) {
							$error = 'Unable to open the tile.';
						} else {
							foreach ($edit['fields'] as $key => $value) {
								if (!isset($tile->_fields[$key])) { $error = 'A tile field is unavailable.'; break; }
								$f = $tile->_fields[$key];
								$f->resolve_dynamic_params();
								if ($f->not_active && !$FUNCS->resolve_active_without_form($f, $tile)) { $error = 'An inactive tile field cannot be written.'; break; }
								if ($allowed[$key] === 'image') {
									$tile_import = $CTX->get('api_tile_image_import');
									$check_value = is_array($tile_import) && $tile_import['operation'] === 'edit' && $tile_import['tileField'] === $key ? $tile_import['source'] : $value;
									$error = couch_api_image_value_error($check_value, (string)$f->data, $Config['k_append_url'].$Config['UserFilesPath'].'image/');
									if ($error) break;
								}
								if ($allowed[$key] === 'file') {
									$error = couch_api_file_value_error($value, 'file');
									if ($error) break;
								}
								$f->store_posted_changes($value, 'db_persist');
							}
							if (!$error) {
								$GLOBALS['api_edited_mosaic_tile'] = array('id'=>$edit['id'], 'field'=>$edit['field'], 'type'=>$edit['type']);
								if (!empty($GLOBALS['api_import_file'])) $GLOBALS['api_import_persistence_started'] = true;
								$errors = $tile->save('db_persist');
								if ($errors) $error = 'Unable to save the mosaic tile.';
								$CTX->set('api_mosaic_edit', $edit, 'global');
							}
						}
						$tile->destroy();
					}
				}
			}
			if (is_array($pending) && !empty($pending)) {
				$tpl_id = $pending['template_id'];
				$matches = $DB->select(K_TBL_TEMPLATES, array('id'), "id='".$DB->sanitize($tpl_id)."' AND name='".$DB->sanitize($pending['template'])."' AND type='tile' AND deleted='0'");
				if ($tpl_id <= 0 || count($matches) !== 1) {
					$error = 'The tile template is unavailable.';
				} else {
					$tile = new KWebpage($tpl_id, -1);
					if ($tile->error) {
						$error = 'Unable to open the mosaic tile template.';
					} else {
						foreach ($pending['fields'] as $key => $value) {
							if (!isset($tile->_fields[$key])) { $error = 'A tile field is unavailable.'; break; }
							$f = $tile->_fields[$key];
							$f->resolve_dynamic_params();
							if ($f->not_active && !$FUNCS->resolve_active_without_form($f, $tile)) { $error = 'An inactive tile field cannot be written.'; break; }
							$f->store_posted_changes($value, 'db_persist');
						}
						if (!$error) {
							$unique = 'api-tile-'.bin2hex(random_bytes(12));
							$tile->_fields['k_page_title']->store_posted_changes($unique);
							$tile->_fields['k_page_name']->store_posted_changes($unique);
							$tile->_fields['k_publish_date']->store_posted_changes($FUNCS->get_current_desktop_time());
							$listener = function(&$insert, &$page) use ($tpl_id) {
								if ((int)$page->tpl_id === $tpl_id) {
									$insert['ref_count'] = 0;
									$insert['status'] = K_MOSAIC_STATUS_ORPHAN;
								}
							};
							$FUNCS->add_event_listener('alter_create_insert', $listener);
							if (!empty($GLOBALS['api_import_file'])) $GLOBALS['api_import_persistence_started'] = true;
							$errors = $tile->save('db_persist');
							$FUNCS->remove_event_listener('alter_create_insert', $listener);
							if ((int)$tile->id > 0) $GLOBALS['api_created_mosaic_tile'] = array('id'=>(string)$tile->id, 'field'=>$pending['field'], 'type'=>$pending['type']);
							if ($errors || (int)$tile->id <= 0) {
								$error = 'Unable to save the mosaic tile.';
							} else {
								$rows = array();
								foreach ($pending['existing'] as $id) $rows[] = array('pid'=>$id);
								$rows[] = array('pid'=>(string)$tile->id);
								$_POST['_f_'.$pending['field'].'_sortorder'] = '';
								$CTX->set('request.resource.postings.'.$pending['field'], $rows, 'global');
							}
						}
					}
					$tile->destroy();
				}
			}
			$CTX->set('api_mosaic_append_error', $error, 'global');
		</cms:php>
		<cms:if api_mosaic_append_error>
			<cms:php>http_response_code(409);</cms:php>
			<cms:call 'api-abort' message=api_mosaic_append_error />
		</cms:if>
		<cms:php>if (!empty($GLOBALS['api_import_file'])) $GLOBALS['api_import_persistence_started'] = true;</cms:php>
		<cms:db_persist
			_masterpage=request.api.template.name
			_mode='edit'
			_page_id=request.api.id
			k_page_name="<cms:if request.resource.postings.k_page_name><cms:show request.resource.postings.k_page_name /><cms:else /><cms:show k_page_name /></cms:if>"
			k_page_title="<cms:if request.resource.postings.k_page_title><cms:show request.resource.postings.k_page_title /><cms:else /><cms:show k_page_title /></cms:if>"
			k_page_date="<cms:if request.resource.postings.k_page_date><cms:show request.resource.postings.k_page_date /><cms:else /><cms:date k_page_date format='Y-m-d H:i:s' /></cms:if>"
			_fields=request.resource.postings
		>
			<cms:if k_success>
				<cms:if api_has_mosaic_build='1'>
					<cms:set api_build_parent_id=request.api.id scope='global' />
					<cms:call 'api-build-mosaic' />
					<cms:if api_build_failed='1'>
						<cms:php>http_response_code(409);</cms:php>
						<cms:call 'api-abort' message='Mosaic build did not complete.' />
					</cms:if>
				</cms:if>
				<cms:pages masterpage=request.api.template.name id=request.api.id show_future_entries='1' show_unpublished='1'>
					<cms:set response.message="Edited '<cms:show request.api.template.title />' record." scope='global' />
					<cms:call 'api-build-record' />
					<cms:put var='response.data' value=api_record scope='global' />
					<cms:call 'api-verify-relations' />
					<cms:call 'api-verify-mosaic-order' />
					<cms:call 'api-verify-mosaic-build' />
					<cms:php>
						global $CTX;
						if (!empty($GLOBALS['api_removed_mosaic_tile'])) {
							$response = $CTX->get('response');
							$response['mosaicRemove'] = $GLOBALS['api_removed_mosaic_tile'];
							$CTX->set('response', $response, 'global');
						}
					</cms:php>
					<cms:php>
						global $CTX;
						if (!empty($GLOBALS['api_created_mosaic_tile'])) {
							$pending = $CTX->get('api_mosaic_append');
							$record = $CTX->get('api_record');
							$rows = isset($record['fields'][$pending['field']]['rows']) ? $record['fields'][$pending['field']]['rows'] : array();
							$last = count($rows) ? end($rows) : null;
							$verified = is_array($last) && isset($last['id'], $last['type'], $last['fields'])
								&& (string)$last['id'] === $GLOBALS['api_created_mosaic_tile']['id'] && $last['type'] === $pending['type'];
							foreach ($pending['fields'] as $key => $value) {
								if (!isset($last['fields'][$key]) || $last['fields'][$key] !== $value) $verified = false;
							}
							$CTX->set('api_mosaic_append_verified', $verified ? '1' : '0', 'global');
							$response = $CTX->get('response');
							$response['mosaicAppend'] = $GLOBALS['api_created_mosaic_tile'];
							$CTX->set('response', $response, 'global');
						}
					</cms:php>
					<cms:if api_mosaic_append_verified='0'>
						<cms:php>http_response_code(409);</cms:php>
						<cms:call 'api-abort' message='The saved tile did not match the request.' />
					</cms:if>
					<cms:php>
						global $CTX;
						$edit = $CTX->get('api_mosaic_edit');
						if (!empty($GLOBALS['api_edited_mosaic_tile'])) {
							$record = $CTX->get('api_record');
							$rows = isset($record['fields'][$edit['field']]['rows']) ? $record['fields'][$edit['field']]['rows'] : array();
							$match = null;
							foreach ($rows as $row) if (isset($row['id']) && (string)$row['id'] === $edit['id']) $match = $row;
							$verified = is_array($match) && isset($match['type'], $match['fields']) && $match['type'] === $edit['type'];
							foreach ($edit['fields'] as $key => $value) if (!isset($match['fields'][$key]) || $match['fields'][$key] !== $value) $verified = false;
							$CTX->set('api_mosaic_edit_verified', $verified ? '1' : '0', 'global');
							$response = $CTX->get('response');
							$response['mosaicEdit'] = $GLOBALS['api_edited_mosaic_tile'];
							$CTX->set('response', $response, 'global');
						}
					</cms:php>
					<cms:if api_mosaic_edit_verified='0'>
						<cms:php>http_response_code(409);</cms:php>
						<cms:call 'api-abort' message='The saved tile did not match the request.' />
					</cms:if>
				</cms:pages>
			<cms:else />
				<cms:call 'api-abort' message="<cms:each k_error><cms:show item /><cms:if k_last_item='0'> | </cms:if></cms:each>" />
			</cms:if>
		</cms:db_persist>
	</cms:pages>



<!--
	:: v1-alpha.DELETE
	| For the delete route, we delete an existing record.
	| In the future, we may implement some sort of API-based confirmation step.
	| For now, we just delete the record, so be careful.
-->

<cms:else_if k_matched_route='v1-alpha.delete' />

	<!-- Reverse-relation policies are explicit; omitted fields default to keep. -->
	<cms:php>
		global $CTX;
		$fields = $CTX->get('request.api.template.fields');
		$policies = array();
		if (is_array($fields)) {
			foreach ($fields as $field) {
				if (isset($field['name'], $field['type']) && $field['type'] === 'reverse_relation') {
					$policies[$field['name']] = 'keep';
				}
			}
		}
		$policy_status = 'ok';
		foreach ($_POST as $name => $value) {
			if ($name !== 'reverse_relations') {
				$policy_status = 'invalid';
				break;
			}
		}
		if ($policy_status === 'ok' && array_key_exists('reverse_relations', $_POST)) {
		$raw = $_POST['reverse_relations'];
		if (is_object($raw)) $raw = json_encode($raw);
			$input = is_string($raw) && strlen($raw) <= 65536 ? json_decode($raw) : null;
			if (!is_object($input) || json_last_error() !== JSON_ERROR_NONE || count(get_object_vars($input)) > 100) {
				$policy_status = 'invalid';
			} else {
				foreach (get_object_vars($input) as $name => $action) {
					if (!array_key_exists($name, $policies) || !is_string($action) || !in_array($action, array('keep', 'delete'), true)) {
						$policy_status = 'invalid';
						break;
					}
					$policies[$name] = $action;
				}
			}
		}
		if ($policy_status === 'ok' && in_array('delete', $policies, true)) {
			$policy_status = 'delete_unsupported';
		}
		$CTX->set('api_reverse_policy_status', $policy_status, 'global');
		$CTX->set('api_reverse_policies', (object)$policies, 'global');
	</cms:php>
	<cms:if api_reverse_policy_status='invalid'>
		<cms:call 'api-abort' message='Invalid reverse-relation policy or unknown delete field.' />
	</cms:if>
	<cms:if api_reverse_policy_status='delete_unsupported'>
		<cms:php>http_response_code(409);</cms:php>
		<cms:call 'api-abort' message='Deleting reverse-related records is not yet supported; nothing was deleted.' />
	</cms:if>

	<!-- The admin UI does not offer deletion when drafts still exist. -->
	<cms:set api_delete_draft_count='0' scope='global' />
	<cms:query sql="SELECT COUNT(*) AS draft_count FROM <cms:php>echo K_TBL_PAGES;</cms:php> WHERE parent_id='<cms:show request.api.id />'">
		<cms:set api_delete_draft_count=draft_count scope='global' />
	</cms:query>
	<cms:if api_delete_draft_count gt '0'>
		<cms:php>http_response_code(409);</cms:php>
		<cms:call 'api-abort' message='Cannot delete a record while drafts exist.' />
	</cms:if>
	<!-- Couch gallery deletion can unlink uploaded files; asset safety is not yet established. -->
	<cms:if request.api.template.is_gallery='1'>
		<!-- Return the still-existing record for inspection; no files or pages are deleted. -->
		<cms:pages masterpage=request.api.template.name id=request.api.id show_future_entries='1' show_unpublished='1'>
			<cms:call 'api-build-record' />
			<cms:put var='response.data' value=api_record scope='global' />
		</cms:pages>
		<cms:php>http_response_code(409);</cms:php>
		<cms:call 'api-abort' message='Gallery record deletion is not yet supported; the record and files were not deleted.' />
	</cms:if>

	<!-- Snapshot accessible, explicitly related pages before Couch removes their links. -->
	<cms:capture into='api_related_records' is_json='1' scope='global'>[]</cms:capture>
	<cms:set api_related_scanned='0' scope='global' />
	<cms:set api_related_truncated='0' scope='global' />
	<cms:set api_related_check_failed='0' scope='global' />
	<cms:pages masterpage=request.api.template.name id=request.api.id show_future_entries='1' show_unpublished='1'>
		<cms:each request.api.template.fields as='reverse_field'>
			<cms:if reverse_field.type='reverse_relation'>
				<cms:set api_related_source_valid='0' scope='global' />
				<cms:each request.api.templates as='source_template'>
					<cms:if source_template.name=reverse_field.masterpage>
						<cms:each source_template.fields as='source_field'>
							<cms:if source_field.name=reverse_field.field && source_field.type='relation' && source_field.masterpage=request.api.template.name>
								<cms:set api_related_source_valid='1' scope='global' />
							</cms:if>
						</cms:each>
					</cms:if>
				</cms:each>
				<cms:if api_related_source_valid='1'>
					<cms:set api_related_remaining="<cms:sub '1000' api_related_scanned />" scope='global' />
					<cms:if api_related_remaining gt '0'>
						<cms:reverse_related_pages masterpage=reverse_field.masterpage field=reverse_field.field limit=api_related_remaining show_future_entries='1' show_unpublished='1'>
							<cms:incr api_related_scanned />
							<cms:php>
								global $CTX;
								$template_id = (int)$CTX->get('k_template_id');
								$page_id = (int)$CTX->get('k_page_id');
								$check = 'error';
								if ($template_id > 0 && $page_id > 0) {
									$page = new KWebpage($template_id, $page_id, null, null, true);
									if (!$page->error) {
										$inherited = false;
										$check = $page->get_access_level($inherited) <= K_ACCESS_LEVEL_ADMIN ? 'allowed' : 'denied';
									}
									$page->destroy();
									unset($page);
								}
								$CTX->set('api_related_page_check', $check, 'global');
							</cms:php>
							<cms:if api_related_page_check='error'>
								<cms:set api_related_check_failed='1' scope='global' />
							<cms:else_if api_related_page_check='allowed' />
								<cms:capture into='api_related_record' is_json='1' scope='global'>{}</cms:capture>
								<cms:put var='api_related_record.reverseField' value=reverse_field.name scope='global' />
								<cms:put var='api_related_record.template' value=k_template_name scope='global' />
								<cms:put var='api_related_record.id' value=k_page_id scope='global' />
								<cms:put var='api_related_record.name' value=k_page_name scope='global' />
								<cms:php>
									global $CTX;
									$title = $CTX->get('k_page_title');
									$CTX->set('api_related_record.title', html_entity_decode((string)$title, ENT_QUOTES | ENT_HTML5, K_CHARSET), 'global');
								</cms:php>
								<cms:put var='api_related_record.url' value=k_page_link scope='global' />
								<cms:if k_template_gallery='1'>
									<cms:capture into='api_related_record.assets' is_json='1' scope='global'>{}</cms:capture>
									<cms:put var='api_related_record.assets.imageUrl' value="<cms:get 'gg_image' />" scope='global' />
									<cms:put var='api_related_record.assets.thumbnailUrl' value="<cms:get 'gg_thumb' />" scope='global' />
								</cms:if>
								<cms:put var='api_related_records.' value=api_related_record scope='global' />
							</cms:if>
						</cms:reverse_related_pages>
					</cms:if>
				</cms:if>
			</cms:if>
		</cms:each>
	</cms:pages>
	<cms:if api_related_scanned ge '1000'><cms:set api_related_truncated='1' scope='global' /></cms:if>
	<cms:if api_related_check_failed='1'>
		<cms:php>http_response_code(503);</cms:php>
		<cms:call 'api-abort' message='Unable to check related record access; nothing was deleted.' />
	</cms:if>
	<cms:db_delete
		masterpage=request.api.template.name
		page_id=request.api.id
	/>
	<cms:set response.message="Deleted '<cms:show request.api.template.title />' record." scope='global' />
	<cms:php>
		global $CTX;
		$response = $CTX->get('response');
		$response['reverseRelationPolicy'] = $CTX->get('api_reverse_policies');
		$response['relatedRecords'] = array(
			'records' => $CTX->get('api_related_records'),
			'complete' => false,
			'truncated' => (string)$CTX->get('api_related_truncated') === '1',
			'candidateLimit' => 1000,
			'scope' => 'Accessible records found through configured reverse-relation fields before deletion; not a complete file-reference search.',
		);
		$CTX->set('response', $response, 'global');
	</cms:php>



<!--
	:: ROUTE NOT FOUND
	| If we get here, then we failed to match the request to any of the available API routes.
-->
<cms:else />

	<cms:php>http_response_code(404);</cms:php>
	<cms:call 'api-abort' message='Failed to match request to available API routes.' />

</cms:if>

<cms:if k_matched_route='v1-alpha.create' || k_matched_route='v1-alpha.edit'>
	<cms:php>
		global $CTX;
		$warnings = $CTX->get('api_image_warnings');
		if (is_array($warnings) && count($warnings)) {
			$response = $CTX->get('response');
			$response['imageWarnings'] = $warnings;
			$CTX->set('response', $response, 'global');
		}
		$import = $CTX->get('api_image_import');
		if (is_array($import) && count($import)) {
			$response = $CTX->get('response');
			$response['imageImport'] = $import;
			$CTX->set('response', $response, 'global');
		}
		if (!empty($GLOBALS['api_mosaic_build_result'])) {
			$response = $CTX->get('response');
			$response['mosaicBuild'] = $GLOBALS['api_mosaic_build_result'];
			$CTX->set('response', $response, 'global');
		}
	</cms:php>
</cms:if>
<cms:call 'api-respond' />

<?php COUCH::invoke( K_IGNORE_CONTEXT );?>
