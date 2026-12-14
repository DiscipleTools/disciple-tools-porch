<?php
if ( ! defined( 'ABSPATH' ) ) { exit; } // Exit if accessed directly

/**
 * Class DT_Porch_Menu
 */
class DT_Porch_Landing_Media_Tab {

    public $token = 'disciple_tools_porch';
    public $title = 'Porch';

    private static $_instance = null;
    public static function instance() {
        if ( is_null( self::$_instance ) ) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    public function __construct() {
        if ( ! is_admin() ) {
            return;
        }

        // Adds back Media to Disciple Tools system
        add_filter( 'dt_remove_menu_pages', [ $this, 'add_media_tab' ], 10, 1 );
        if ( isset( $_SERVER['REQUEST_URI'] ) && '/wp-admin/upload.php' === $_SERVER['REQUEST_URI'] ) {
            add_action( 'admin_notices', [ $this, 'admin_notices' ] );
        }
        add_filter( 'upload_mimes', [ $this, 'add_additional_mime_types' ], 1, 1 );
        add_filter( 'upload_mimes', [ $this, 'remove_svg_mime_types' ], 999, 1 );
        add_filter( 'wp_check_filetype_and_ext', [ $this, 'reject_svg_filetype' ], 999, 3 );
    } // End __construct()

    public function add_media_tab( $list ) {
        if ( isset( $list['media'] ) ) {
            unset( $list['media'] );
        }
        return $list;
    }
    public function add_additional_mime_types( $mime_types ){
        $mime_types['svg'] = 'image/svg+xml'; //Adding svg extension
        $mime_types['psd'] = 'image/vnd.adobe.photoshop'; //Adding photoshop files
        $mime_types['pdf'] = 'application/pdf'; //Adding photoshop files
        $mime_types['docx'] = 'application/vnd.openxmlformats-'; //Adding photoshop files
        $mime_types['doc'] = 'application/msword'; //Adding photoshop files
        $mime_types['csv'] = 'text/csv'; //Adding photoshop files
        $mime_types['zip'] = 'application/zip'; //Adding photoshop files
        return $mime_types;
    }

    // SVG files can carry script that runs on the site origin, so only users trusted with unfiltered HTML may upload them.
    public function remove_svg_mime_types( $mime_types ) {
        if ( ! current_user_can( 'unfiltered_html' ) ) {
            unset( $mime_types['svg'], $mime_types['svgz'] );
        }
        return $mime_types;
    }

    public function reject_svg_filetype( $data, $file, $filename ) {
        $ext = strtolower( pathinfo( (string) $filename, PATHINFO_EXTENSION ) );
        if ( in_array( $ext, [ 'svg', 'svgz' ], true ) && ! current_user_can( 'unfiltered_html' ) ) {
            $data['ext'] = false;
            $data['type'] = false;
        }
        return $data;
    }

    public function admin_notices() {
        ?>
        <div class="notice notice-warning is-dismissible">
            <p>SECURITY WARNING: <BR>ALL IMAGES AND MEDIA FILES ADDED HERE ARE PUBLICLY ACCESSIBLE TO THE INTERNET. <BR>DO NOT STORE SENSITIVE FILES!</p>
        </div>
        <?php
    }
}
DT_Porch_Landing_Media_Tab::instance();
