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
define( 'DB_NAME', 'sheikh-sadman' );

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
define( 'AUTH_KEY',         '|>?QZNBGdo#IfZN>ZK436^dtYh!WB>43Or?vgI[eG^q<3?io$NA #&^{x-ME$m6T' );
define( 'SECURE_AUTH_KEY',  '9 n$|<$+dRLA?kP]diBzT.&b@X!iIw9v:R.3zeNi:uAXxY+G%taHp)pgIK>~gPT5' );
define( 'LOGGED_IN_KEY',    '<9fM?}Y+#XzdJf<pgF~R4jUomAkTB?6V4I0gYQJVs6F++9b+kd_^N-K%<uI%pv5d' );
define( 'NONCE_KEY',        'PUs(DvM?AD5y~otL@gg}+19!ba9D!BKg3Ap,1Q`wkY_|AUgwy@1 Yp{TB[@} |WN' );
define( 'AUTH_SALT',        '?_pkXT-c7mKq[aWMiiQ: f[^QkUrDLvy!twPRrmR~}rIa:_lBU.^|N8+xxn?RU?&' );
define( 'SECURE_AUTH_SALT', 'B_yC|UrXQ~1NrDv?xCUlTHv2^EI8iBEGH9e_V>v?Q?W;d1$ugDke|P0_?9((PiNv' );
define( 'LOGGED_IN_SALT',   'ZwO?%~|8nUk9OjhlQmylOHv!@~VBDe;n R9@^VeMxmb8[jih2%4}>-7NGq;KF0R]' );
define( 'NONCE_SALT',       '/2-E6#>v-^+Kr&Fvq-*zKd]ts/z3L3TT]c .Qp|&yQ~t{|% 8%]){U8a_/V5Lx35' );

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
