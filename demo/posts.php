<?php require_once('couch/cms.php'); ?>
<cms:template title='Posts' clonable='1' icon='document'>
    <cms:config_list_view exclude='default' searchable='1' />
    <cms:config_form_view>
        <cms:field 'k_page_name' label='Slug' group='_advanced_settings_' order='99' />
    </cms:config_form_view>
    <cms:editable name='summary' label='Summary' type='richtext' toolbar='basic' />
    <cms:editable name='image' label='Featured image' type='image' width='1200' show_preview='1' preview_height='120' />
    <cms:editable name='gallery' label='Gallery' type='reverse_relation' masterpage='images.php' field='post' anchor_text='Manage gallery images' />
</cms:template>
<?php COUCH::invoke(); ?>
