<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          'V8 xL<qZY$L5=H0P6znJlk2j#%7[P4:Zp2YU*s0gqf4snea2$.?9AF~{JF[!)3M^' );
define( 'SECURE_AUTH_KEY',   'Mj=4:dW%MzR}72Mx!2Rhpch8K}Xe_,Nr0bwxAXQb$m%H4bQDx(rc]~C$__Z[96r`' );
define( 'LOGGED_IN_KEY',     '/7ixhnO2nGwK=%:KdeDOCN1fAOl>xRyW73%VD=xd-luXV(H!5.]L!]0ca_OQj6cX' );
define( 'NONCE_KEY',         'ROFhnY;XRBY6U`Yq8//~oD5|roV{4Q|MaqP^fU$,~`NOqjS=[rpH[$~{yux2_ahR' );
define( 'AUTH_SALT',         'I{<HV$^P&kdd;Tn)pj5p~7ouFG)]4( ?2Fy8=NpzG>w`Z-R/[rQ`ed04HQ5?1Kn[' );
define( 'SECURE_AUTH_SALT',  'B{v]>RwrE3G[)$gT5</uAW7 Vn+h$py1MKQ:wB..;YHL,|:x!P+;$iGral5Hj8$T' );
define( 'LOGGED_IN_SALT',    '5XC|u=:!-So?r%XLt<~:Pl}Hzn!p~p|wnW%fvw?eyKR6M(2a&1X~hd`kjefv9bVl' );
define( 'NONCE_SALT',        'gr#e4q4cR/yq[*e)jv|pE`T&#a m (| Zr8od^Gw>$H2DS1+Q`PUm7m>T]FfScJ7' );
define( 'WP_CACHE_KEY_SALT', '33R/%}VEK_ETRGlx5 /}Q{POFj|&,7JSyG>)Zh=8X#k}g-|cOsKXEg$E&8x3EhL/' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
