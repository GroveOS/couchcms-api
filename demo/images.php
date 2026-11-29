<?php require_once('couch/cms.php'); ?>
<cms:template title='Images' clonable='1' gallery='1' icon='image'>
    <cms:config_list_view exclude='default' searchable='1' />
    <cms:config_form_view>
        <cms:field 'k_page_name' label='Slug' group='_advanced_settings_' order='99' />
    </cms:config_form_view>
    <cms:editable name='gg_image' label='Image' type='image' width='1200' show_preview='1' preview_height='120' />
    <cms:editable name='gg_thumb' label='Thumbnail' type='thumbnail' assoc_field='gg_image' width='115' height='115' enforce_max='1' />
    <cms:editable name='post' label='Post' type='relation' masterpage='posts.php' has='one' />
</cms:template>
<?php COUCH::invoke(); ?>
