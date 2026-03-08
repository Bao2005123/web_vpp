<?php
/** Enable W3 Total Cache */
define('WP_CACHE', true); // Added by W3 Total Cache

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
define( 'DB_NAME', 'web_vpp' );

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
define( 'AUTH_KEY',         'sJm<p1GLRdtMu2:mE!|l{kF3:^{P{?p@!0vYg9GK,!bEBY G;b<tkn+.Qm~iX[ud' );
define( 'SECURE_AUTH_KEY',  '7M)<HH83IJ4_a@M{uuK^XcWM[{p]4 |9v&Y5vPkp&:bKDbWm8A6cQ*I_q$<N^(j4' );
define( 'LOGGED_IN_KEY',    'F;=?A::I}#JXum=mj]pGl#Lz:i<vkC^-]B9R^x4,c.TAF >i-D,fluAw~>(KC0s)' );
define( 'NONCE_KEY',        '?VWF#j)=|e2kq/<*ws/7HzC$|d: E5`r(8i_Bt.,$wME[K1aY-oRPP6{,?LhNf5$' );
define( 'AUTH_SALT',        '~.Je&1@)kj|_RU^A&6+ft5=)D#IJxAlk+P{j=Mmp`N.Sv!E+g>K_+)jbg%V1?d*5' );
define( 'SECURE_AUTH_SALT', 'zd<3]Lv2DHPV7-ZoW:bf9I%yWiNIZU{[?(_1?+`d#kL!%F]A>i(r/<r<]/F:t(O ' );
define( 'LOGGED_IN_SALT',   ',<I/L8f50?naR;$IvwLw@#@%{H-EA4&ZaH$|~]X%{1QTt:Lo*A%*Jw?@Gx%$=max' );
define( 'NONCE_SALT',       'a%xGr60NO;J#5tQ7jAH-OBHga[E0NZ VZ|w .sU?0XaDW6sVz2!_$w_IuNi<7M(>' );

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
