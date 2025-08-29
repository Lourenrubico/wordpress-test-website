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
define( 'DB_NAME', 'wp-test-website' );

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
define( 'AUTH_KEY',         'D^dgB<CsH_fv2?=)vic1AN;.4O(Rex24hlR:m/@0BijCP7s>_sD^7_Le@6j1BKH3' );
define( 'SECURE_AUTH_KEY',  '=z,k|kB=.GOJ86/&I`n1*+$eK^{K]S1)APpt4$P,cXXT+pwLwN`T3rX.Ts8z|$js' );
define( 'LOGGED_IN_KEY',    'j_3wU9z[4r3n^Kbz)Hfj5CBC7?l&0cH,gW@m{z$cRhyy#] ){4^>o,+,P_-/BPWT' );
define( 'NONCE_KEY',        '1.a!}Fp|&}}l LwsGn<hX%^M!~2Zx%&/GsBV46EChi@ZTi==CWdar?KM+19igyv^' );
define( 'AUTH_SALT',        'M!Q:aahAHq$PIb4ouvR=4K0<RMeU#jI{_PjRG&O7A6knr5u>CYd{:WSX9ED*__ws' );
define( 'SECURE_AUTH_SALT', '2W}zE evG5IDA8hqHc;%L<]9[g/~Lz$ggbj(7`Y@%UXj`XVX@g1XvzgRdjfgHfuQ' );
define( 'LOGGED_IN_SALT',   'c3nR^C/B1e<MoEp(L(f6:,uSPf*Jw1b`5bJlinY}-NUbEkBvV73U/Je9$Z?yrfH}' );
define( 'NONCE_SALT',       'qA0!>!:UC/NXSfLK01feo2>YUjrJ.Gp0Y+wk+ nCWzO[~@xq?TsFTn,?%HJB&O.Q' );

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
