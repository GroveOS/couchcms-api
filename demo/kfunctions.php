<?php
if ( !defined('K_COUCH_DIR') ) die();

require_once( K_COUCH_DIR . 'addons/routes/routes.php' );
require_once( K_COUCH_DIR . 'addons/data-bound-form/data-bound-form.php' );

// Save and return to the list view for clonable templates.
// Source: https://www.couchcms.com/forum/viewtopic.php?f=8&t=10352
if( defined('K_ADMIN') ){
    $my_target_action = 'page';

    $FUNCS->add_event_listener( 'alter_pages_form_'.$my_target_action.'_actions', 'my_add_button' );
    function my_add_button( &$arr_actions, &$obj ){
        global $FUNCS, $PAGE;

        $route = $FUNCS->current_route;
        if( is_object($route) && $route->module=='pages' ){
            if( $PAGE->tpl_is_clonable ){
                $arr_actions['btn_save_and_back'] =
                    array(
                        'title'=>'Save and go back',
                        'onclick'=>array(
                            "$('#btn_submit').trigger('my_submit');",
                            "var form = $('#".$obj->form_name."');",
                            "form.find('#k_custom_action').val('save_and_back');",
                            "form.submit();",
                            "return false;",
                        ),
                        'icon'=>'collapse-left',
                        'weight'=>15,
                    );
            }
        }
    }

    $FUNCS->add_event_listener( 'pages_form_custom_action', 'my_add_button_action' );
    function my_add_button_action( $custom_action, &$redirect_dest, &$pg, $_mode ){
        global $FUNCS, $PAGE;

        $route = $FUNCS->current_route;
        if( is_object($route) && $route->module=='pages' ){
            if( $custom_action === 'save_and_back' ){
                if( $PAGE->tpl_is_clonable ){
                    $link = $FUNCS->generate_route( $PAGE->tpl_name, 'list_view' );
                    $link = $FUNCS->get_qs_link( $link );
                    $redirect_dest = $link;
                }
            }
        }
    }
}
