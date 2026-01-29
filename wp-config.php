<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'wp-2026-proyecto-u1' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'wKfQAwUZD0y:OiJ{weMQ,6LEUd7PFE%o+Hq_u}EqZm(2-$&%,ltGnB{^@0cHICDp' );
define( 'SECURE_AUTH_KEY',  '8_pTX.%wTTEDYT$5HnkiJm;nZ-kfN@?QH%K|gtg4M<?:<p&j=Q8TJ@Y1 kwM(u{r' );
define( 'LOGGED_IN_KEY',    '$`OzCL%A*.7C`#E w$Vv@pSdS%6FnB:cL$L*mcH_XL|2x4q?*hEEa.<sjG*=Z`j7' );
define( 'NONCE_KEY',        'ztDs!o|8&].TU(/y.hov<6=}5hjz(:Du*Irt}bCoyLp#$tm^E@EVpe<@xi)#h&=0' );
define( 'AUTH_SALT',        '2D5R gRUp&{MK,sWmT(PU2f4$$hxO&riGi?dzqGXN1B:#5M0QrUN[`9/Z?k}^5J9' );
define( 'SECURE_AUTH_SALT', 'I}j.s*F)l/kv`=f5tYE>M{]-i|<WKpgu(1qbp2%O+`6}bwx+bD:*H-<IP83Z*e,3' );
define( 'LOGGED_IN_SALT',   'rOvcLAI_mEdhZe$Xm@#w,51:]H(Wa@?KH=iVr$;@#b%VG=/){HB(pA7&3ondc`2|' );
define( 'NONCE_SALT',       '%_l7&3;4$;w[Y[ZtlvJwy#:]?0CRkbq<t96i,c`/MG~P!0x A9&+^>5[UrTn?5lG' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
