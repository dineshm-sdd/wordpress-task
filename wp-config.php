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
define( 'DB_NAME', 'truffles' );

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
define( 'AUTH_KEY',         'sw*}rL(;O4@^X+)<J{q+c)?IyR2#l=6CL@XK./Hkme4W-2FT/(`:R>]wQt!<PE V' );
define( 'SECURE_AUTH_KEY',  '0;@I m/sT+f)pD[_ha+p9t#9r&Wt1=&%g:z,s{qzzM-/R>Kp;b@?&HaTu8/RR^E;' );
define( 'LOGGED_IN_KEY',    'oh.r5c:ZUwuic9)?k2<T-?n-8T@U9id#K;7}{5C{MdRY&Zp4u=mKy9V.Re_6>zI3' );
define( 'NONCE_KEY',        'bSfIr@IAT9XRAvkzV5tc u}qYP=/[p_!.R{(%Rr^d:rI2|)<V/O3E rM/ZrS;e B' );
define( 'AUTH_SALT',        '*r[]0}RKrt*!FfY&OuE2[{]~Y3cOo~/qM|)$[Hc<ChYc<zvxvtWBOUEtP#+1#lc4' );
define( 'SECURE_AUTH_SALT', 'NlaxBZ>I I_:c=Fm0P|?B![wR8*g|muUo+OAekIvFxt[wzalJ7#y-@ wGaF>zgYR' );
define( 'LOGGED_IN_SALT',   'TK>?k=P!4+xU}1YgUX~dU<P*!MP NuFSs.&#7Wrv$(KOgnV<=@XI{ca6-Xz-[WRr' );
define( 'NONCE_SALT',       'bU=,BL?$G[9@8FPxc%s[l3h@Xq0ll<mO|t#8Hjza<)[CHeCY#oM^z3m0@;GYKa3^' );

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
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', true);

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';


/* That's all, stop editing! Happy publishing. */
define('WP_HOME', 'http://localhost/mysites/');
define('WP_SITEURL', 'http://localhost/mysites/');

define('CONCATENATE_SCRIPTS', false);
define('COMPRESS_SCRIPTS', false);
define('COMPRESS_CSS', false);

define('WP_ENVIRONMENT_TYPE', 'development');


