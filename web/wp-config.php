<?php
/**
 * #ddev-generated: Automatically generated WordPress settings file.
 * ddev manages this file and may delete or overwrite the file unless this comment is removed.
 * It is recommended that you leave this file alone.
 *
 * @package ddevapp
 */

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/** Authentication Unique Keys and Salts. */
define( 'AUTH_KEY', 'NVsORqEvZQBHKlofmCGOppLmuyxkXIUgIlEnaRXqIHUwyAfiLJKGoTSBMZxxngKN' );
define( 'SECURE_AUTH_KEY', 'papuqMecmTiaotuAkJgDUgUIPRQACGgqdCkLFLLXgKRElOOdudoTaUHGLbwePtoo' );
define( 'LOGGED_IN_KEY', 'lOpUqakodBcxDYzgaAYsmtIiiyXHwaxYXqPCyuTnnPOtxdyVxfykkcsfMTmVfTCI' );
define( 'NONCE_KEY', 'XWNIukbYwcxJzDsJlOiaUVMqolGyYNuVQSHvWxpBvHTtckRgksnVauGFLXYfVllM' );
define( 'AUTH_SALT', 'NgPYpizlHigDjoBKXbvcUDqSyeqqcJkoEUvGQfoGLIdARrNeDkLwUGxahQpgCzJX' );
define( 'SECURE_AUTH_SALT', 'pHGYqizXYRGhSHnOmPALlQNizCZIaOoqoFGxZGCIVAjBTNaCxusvIcUouRcCARZX' );
define( 'LOGGED_IN_SALT', 'JltQckHqMMZlMfzEYGhiXqQsXkQkHIgyHoWABUvYrGDbMzTuYZZAoWJIxbnHUIQy' );
define( 'NONCE_SALT', 'JQzDVPrEHHXQVAiVqSesWTFWbInMGUgOnFwXntWxxathSheriqqApLehbCICkpts' );

/* Add any custom values between this line and the "stop editing" line. */

define( 'WP_DEBUG',         true );
define( 'WP_DEBUG_LOG',     true );  // ghi vào web/wp-content/debug.log
define( 'WP_DEBUG_DISPLAY', false ); // không hiện lỗi ra màn hình

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
defined( 'ABSPATH' ) || define( 'ABSPATH', dirname( __FILE__ ) . '/' );

// Include for settings managed by ddev.
$ddev_settings = __DIR__ . '/wp-config-ddev.php';
if ( ! defined( 'DB_USER' ) && getenv( 'IS_DDEV_PROJECT' ) == 'true' && is_readable( $ddev_settings ) ) {
	require_once( $ddev_settings );
}

/** Include wp-settings.php */
if ( file_exists( ABSPATH . '/wp-settings.php' ) ) {
	require_once ABSPATH . '/wp-settings.php';
}
