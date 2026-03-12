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
define( 'DB_NAME', 'fyodorsite' );

/** Database username */
define( 'DB_USER', 'Fyodor' );

/** Database password */
define( 'DB_PASSWORD', 'nah' );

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
define( 'AUTH_KEY',         'OF4H@EV=KbMd5N8no:4Oi_by]em?>+;*|n%$G(J_W^yS].iOb1%_4Yi1+.nJH=u=' );
define( 'SECURE_AUTH_KEY',  '8/xXf*1Q.1YC1UGjiWxc<B[!{OOZuY4|$iJOq2[m6qK.`iAv{UvA|{(1,=;:y9v}' );
define( 'LOGGED_IN_KEY',    '%{9,Tp+`B$rs)O-y/u4fa`nqTDX8b+m9aj9rXz_9p</!QH0DTKCs@^PSQLbmj{*z' );
define( 'NONCE_KEY',        'C 07SL,.fBFeTy}h%9G<5m{VX{L#-~{I$:_h]F^ho]=_&ic3j_w8y Uu^C}ms3Z]' );
define( 'AUTH_SALT',        ';B,@H(# 0q<}}>e*X^ZdkDG`Z`V,WuzPih=z`1J{C{V4bm] T>Z0Iahp)kTQk>s;' );
define( 'SECURE_AUTH_SALT', 'Ez)@W6t7|l#pCqrI8&D+{}%hj@W_x2=:A6wh3K4L_8b,k|H~#Mf(I{3t|F`#vdYu' );
define( 'LOGGED_IN_SALT',   't9v/N F}AYxt]uPT#(nC4B3j?ygO#yN8,414-bfUkVBFPW1zZ@N[$y}f6_) FM+0' );
define( 'NONCE_SALT',       '2s))i^Ns4 ?ZJzm<&3uXonkXc$~AE;XF;w~nTv?Du,PXZy^f;4Z]8_7+I`A  C[6' );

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
