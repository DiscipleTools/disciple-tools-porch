<?php
if ( !defined( 'ABSPATH' ) ) { exit; } // Exit if accessed directly.

/**
 * Porch pages are rendered to anonymous visitors, so blocks in their content must not list
 * D.T records or comments (contact comments are ordinary WordPress comments).
 */
class DT_Porch_Public_Queries {

    public static function restrict() {
        add_action( 'pre_get_posts', [ __CLASS__, 'exclude_dt_post_types' ] );
        add_filter( 'comments_pre_query', [ __CLASS__, 'no_comments' ], 10, 2 );
    }

    public static function exclude_dt_post_types( $query ) {
        $post_types = $query->get( 'post_type' );
        if ( empty( $post_types ) || 'any' === $post_types ) {
            return;
        }
        $post_types = (array) $post_types;
        $allowed = array_values( array_diff( $post_types, DT_Posts::get_post_types() ) );
        if ( count( $allowed ) === count( $post_types ) ) {
            return;
        }
        if ( empty( $allowed ) ) {
            $query->set( 'post__in', [ 0 ] );
        } else {
            $query->set( 'post_type', $allowed );
        }
    }

    public static function no_comments( $comment_data, $query ) {
        return empty( $query->query_vars['count'] ) ? [] : 0;
    }
}
