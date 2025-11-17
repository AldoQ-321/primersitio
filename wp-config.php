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
define( 'DB_NAME', 'wordpress' );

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
define( 'AUTH_KEY',         ']gK.c6`RQ/wi8QKl`f7a4v]q^HD7]!SU{u<%PvE`-O/ysfYy]tDk5;C)D`K^zVgL' );
define( 'SECURE_AUTH_KEY',  ',5+Q[AQ9o>VL9Kf&US5,!~=!ZjQc,N>q(LDBU>DD)4Hn5Vu2G_{C8<0 sCuE.HC^' );
define( 'LOGGED_IN_KEY',    '7Lq2ipEcViYR~}o~2|$L,0`:j-XV0l4lhF;,n<)D.:^z{7weQ(^%NDtSi=X2BzkT' );
define( 'NONCE_KEY',        '#roVMg_a~.OfNZ](5Bz@*h;}87.,8[]/PSv@|j.ot<8FqC&PI+k{ rS_/},rwov ' );
define( 'AUTH_SALT',        '[zH?`7 D#^,}5/PG-H7N,^/7XqJkN:ye]EOxgh>?X1x6n OU^5{VS1~]BCMCKmWG' );
define( 'SECURE_AUTH_SALT', '_jb(6Fuifj,ly:s)ACRYh[Mg{JO:qMC>qG8mRzp/S=QBp]1[he977*,|hn`L?=zX' );
define( 'LOGGED_IN_SALT',   'gob8}@{r_K0wC3]DXKK~:(zk,&O-j|Zek>UwGHo-t[=qfAqh=X E!p^9N~xH/4LI' );
define( 'NONCE_SALT',       ']1IUlKr#4v|F=>|NGoAoa`Np(XaJq-y%R|TBAW,RbZcR>*[/ (rKKo?3Z?AYKKw+' );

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
