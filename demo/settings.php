<?php require_once('couch/cms.php'); ?>
<cms:template title='Settings' icon='cog'>
    <cms:editable name='site_name' label='Site name' type='text' />
    <cms:editable name='site_email' label='Email' type='text' validator='email' />
    <cms:editable name='logo' label='Logo' type='image' width='1200' show_preview='1' preview_height='120' />
    <cms:editable name='favicon' label='Favicon' type='file' />
</cms:template>
<?php COUCH::invoke(); ?>
