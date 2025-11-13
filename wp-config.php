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
define( 'DB_NAME', 'sql_staging_ngo' );

/** Database username */
define( 'DB_USER', 'sql_staging_ngo' );

/** Database password */
define( 'DB_PASSWORD', 'b9f49e30a08c4' );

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
define( 'AUTH_KEY',         'L6[k%Lx;F,T<){Rk`#AW4o3JBWcvc(C#:T]AgZb7~<yUtE{Ji`OZO<CQ<`O%|C{I' );
define( 'SECURE_AUTH_KEY',  '7Nx.y.6ihQl>:qi>7ecec6VpuHx}z&%pr 2Vl6Rb}|_z)_TNAY3/Gy*BR3CG$4bp' );
define( 'LOGGED_IN_KEY',    'w%%{cQW?lbe4fmff!czO&O=Nya$p2&$9m`X_c~+r_CUrHvgdg{C26wbyg>3iFL9Z' );
define( 'NONCE_KEY',        'FWmQUKIhUv(o;Dy?jl<oaFP@jP8@P*>-N{CiI[q9En.-V?5;0/**KIlM1qQ,7B[K' );
define( 'AUTH_SALT',        '#?#}wb:k49V0V0cNvDH|#}|B^pd=wytMv9Oi; {y[{#vIK_ysEED(G;@)j&x;ngb' );
define( 'SECURE_AUTH_SALT', 'Vcx.f9fT$=+r}_*`f]|D`yR|(nw,EW,H[STgzmdja--nf&G{P8iy$)pH{keJ*zjg' );
define( 'LOGGED_IN_SALT',   'j81D,obnL}7TtN|#o1d>HS|:S:xgWcy2|$1<N:VXP/k7k0#LLW4/;n;W/l3hQC%]' );
define( 'NONCE_SALT',       '+E^9MJs5sR6w=c!/5H@JBf/@`z/5Y D[lWto6VwDt~gh>5e7!OZnJB)UaHM<;OXg' );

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
$table_prefix = 'aso_';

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
