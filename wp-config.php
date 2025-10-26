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
define( 'AUTH_KEY',         '[uv@j^A|N>zCj}cU<d!;bA.M$%I!PHjAHd4,!1E=@@0Ka<c!l[k^~ZO|%7||zCn$' );
define( 'SECURE_AUTH_KEY',  '80[,pE$4?9WsWep|immD&JA]D5@3M%&d).ljQoV>b%*V>gW{Xni<!O#Mj_c/$&Pi' );
define( 'LOGGED_IN_KEY',    'rDe!i^GlAIyE:VSipCi1_+o@[|5.xD:. SVkTaIP,x*e4<fU V6jm_o&?96%Z^!F' );
define( 'NONCE_KEY',        'HSU-*(y#5T*Xuu6Q95JyxAe^Gye`2K,)@|[mY|_a=qxirfo2@eIw5Lb_4:kqtK`b' );
define( 'AUTH_SALT',        '+_wjjm2VL84mBIwGYL-Ay:E.-s)_3i1YO}B-x>!(o lzY62HzE*Z7{IJQ:F}UIt3' );
define( 'SECURE_AUTH_SALT', '~@RI}}2aA1#V]dmPvm;3C~Z?>OAyT<3e7bPwZovWX:Zy p[x1|+RvlAw,*pf[Pl/' );
define( 'LOGGED_IN_SALT',   'uRGiX|i|{8~e5=4r?=Z{dp]o@hz}[Mj7t?1B1aL06hRIYmakV2I!E0D^@~5qr92.' );
define( 'NONCE_SALT',       'L(4C#?pGFe8^yA=%U+[jI<f#U?bO~cj-1FNhc&vX@jZHwWL;awqc1/b_ea5|G:p^' );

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
