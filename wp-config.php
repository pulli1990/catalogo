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
define( 'DB_NAME', 'apex_products' );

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
define( 'AUTH_KEY',         'ot;lDTR)`.vDe(o^IRiM-I_A23Rs+H=2|^B3O?_1 nRfuwhRXbrFK%oZ4dQn9i]a' );
define( 'SECURE_AUTH_KEY',  'vlImr)uY|LhA,#+)Ak(f-24&B*TsOI$,9Ln o,3eei5*TD)k`y^Ue<_dqV*/>P0H' );
define( 'LOGGED_IN_KEY',    '6nd9*bJ`tBdw|<9M[!qce+G[I*m0LNLT.y0(2SiW*o/,pW$<OkCRDM-Gt^-Y,0m/' );
define( 'NONCE_KEY',        '}:YMmEvRTE_$U(q`hbafbOW2Cq>YDvLhe)=0@BYOpS3O31,+9r3y@$`/h3NE;}CQ' );
define( 'AUTH_SALT',        '=[=Jc<@}g:gFx$+a)1!*IF<I_jXtLm>,I-q+#FN L8l?LmRf~m`oW!h,U.(PFZ.+' );
define( 'SECURE_AUTH_SALT', '4}jF cJIw=WQQeQZ,_%1;9.G26([f2~9^-t}r{U|lUg>g$v/Dyx~l(T;cqpLNKsx' );
define( 'LOGGED_IN_SALT',   'n*)`rBy]X;.w:HWl*7kog!C:2Ng7u>|x4:t~n*Wo0h#/V{xVxk)0of9`8_k6o^W_' );
define( 'NONCE_SALT',       'Wd^U.RCuOVoG9&&I]+@3XB]%.KG$(4>= C{F[Z LZ|-:LUt2^[*xXckh%)6fQ&HR' );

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

if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
    $_SERVER['AUTHORIZATION'] = $_SERVER['HTTP_AUTHORIZATION'];
} elseif (isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
    $_SERVER['AUTHORIZATION'] = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
}

// Para entorno local sin HTTPS
define('WP_ENVIRONMENT_TYPE', 'local');


/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
