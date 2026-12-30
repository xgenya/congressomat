<?php
namespace Congressomat\Backend;



/** Prevent direct access */
defined( 'ABSPATH' ) or exit;



const EDITOR_POST_TYPES = [
    'speaker',
    'partner',
    'session',
    'exhibition_space'
];



/**
 * Hides the publishing actions.
 *
 * @since   3.0.0
 *
 * @param   void
 *
 * @return  void
 */
function hide_publishing_actions() {
    global $post;

    if ( in_array( $post->post_type, EDITOR_POST_TYPES, true ) ) {
        echo '
            <style type="text/css">
            #edit-slug-box, #minor-publishing-actions { display:none; }
            </style>
        ';
    }
}

add_action( 'admin_head-post.php', __NAMESPACE__ . '\hide_publishing_actions' );
add_action( 'admin_head-post-new.php', __NAMESPACE__ . '\hide_publishing_actions' );



/**
 * Use the localized update and publish notices without a link to the post.
 *
 * @see     https://developer.wordpress.org/reference/hooks/post_updated_messages/
 *
 * @param   array $messages
 *
 * @return  array
 */
function remove_view_link_from_notices( $messages ) {
    $post_type = get_post_type();

    if ( in_array( $post_type, EDITOR_POST_TYPES, true ) ) {
        $labels = get_post_type_object( $post_type )->labels;

        // WordPress only falls back to the default notices if the entire type is absent.
        $messages[ $post_type ]    = $messages[ $post_type ] ?? $messages['post'];
        $messages[ $post_type ][1] = $labels->item_updated;
        $messages[ $post_type ][6] = $labels->item_published;
    }

    return $messages;
}

add_filter( 'post_updated_messages', __NAMESPACE__ . '\remove_view_link_from_notices' );



/**
 * Removes unused metabox from edit screens.
 *
 * @since   3.0.0
 *
 * @param   void
 *
 * @return  void
 */
function remove_unused_meta_boxes() {
    remove_meta_box( 'slugdiv', EDITOR_POST_TYPES, 'normal' );
    remove_meta_box( 'tagsdiv-event', EDITOR_POST_TYPES, 'normal' );
    remove_meta_box( 'tagsdiv-location', EDITOR_POST_TYPES, 'normal' );
    remove_meta_box( 'tagsdiv-exhibition_package', EDITOR_POST_TYPES, 'normal' );
}

add_action( 'admin_menu', __NAMESPACE__ . '\remove_unused_meta_boxes' );



/**
 * Creates a sortable value for the session post type.
 *
 * @since   3.0.0
 *
 * @param   $post_id
 * @param   $post
 * @param   $update
 *
 * @return  void
 */
function make_it_sortable( $post_id, $post, $update ) {
    $date  = get_field( 'programmpunkt-datum', $post_id );
    $begin = get_field( 'programmpunkt-von', $post_id );
    $time  = '';

    if ( !empty( $date ) and !empty( $begin ) ) {
        $time = strtotime( $date . ' ' . $begin );
    }

    add_post_meta( $post_id, 'CONGRESSOMAT_SESSION_DATE_SORTKEY', $time );
}

add_action( 'save_post_session', __NAMESPACE__ . '\make_it_sortable', 10, 3 );
