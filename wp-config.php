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
define( 'DB_NAME', 'wprealstate' );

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
define( 'AUTH_KEY',         '&JXwH`!)uE%N8oE3~9uaa*xRSV}Itko+<_j=ANM_>}I,Ze2j#zt;_>$7CkJpZTnO' );
define( 'SECURE_AUTH_KEY',  '@AW0>To:l*vS~.,cH()6C#X(EQ6I4Uxqmo=&+#+OERQs!d2d%!7&lEx4y<N1;@vd' );
define( 'LOGGED_IN_KEY',    'lSViiZr+svaP,Qix-Ah!g*|O[0?NzuY.2@r(nu.5H?58F1H+)IkF,)K.nK-d5:2J' );
define( 'NONCE_KEY',        'VFe^;`OR-A=*M%e5#GXS,bo#`_?sVH)<63])`%k_+Q18rWxH]z;`-vay4_S;)W/6' );
define( 'AUTH_SALT',        '0R&f}<KlCe#UXeN5T9?)ar7RCXS#>{o,J$1B*y){m2:q22*x (-1O81I,inC1`tE' );
define( 'SECURE_AUTH_SALT', 'SB4#Q,*S1+7WOCfRFq{!Vz5C7Kuy!l<u<X0Y.8^D:8bNKE0X=hG(x=6(vF0JBp]o' );
define( 'LOGGED_IN_SALT',   '5 2#v9m$Tl+[EgAu(LUj#n/ik?_=<b9uY5E2[X/2g.wZcGvvy5sxRv=FM/;w{9a:' );
define( 'NONCE_SALT',       '=!ggA`$IHP8NwnwnDD|C@K8wG`pBceBVF7C-8LXQfiVFBxhQ;E%JoVX$[C[+H[!5' );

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
// define( 'WP_DEBUG', false );
/**
 * For developers: WordPress debugging mode.
 */
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );

/* Custom values to fix Media Library loading */
define( 'WP_MEMORY_LIMIT', '512M' );
define( 'WP_MAX_MEMORY_LIMIT', '512M' );
define( 'CONCATENATE_SCRIPTS', false );

/* That's all, stop editing! Happy publishing. */

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
