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
define( 'DB_NAME', 'chateau_db' );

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
define( 'AUTH_KEY',         '$@~k~c`g,60.<_OYK}W[mdbECCYoG^ryCP1Oz_O~m?h3e4o}<(9fE:D5]4[@in)-' );
define( 'SECURE_AUTH_KEY',  ';M*9*6M|-F((Hg.$DC)q d[97^7&ieJ$Mrca~yX<67!rhQL eCL_ntbI.M 6<ugW' );
define( 'LOGGED_IN_KEY',    'XZx&>2/n6x|4=P0S>SvPzyTk5QXPba+@hh1QA%x,ljl4O^Fr= }wBgj-|EbsBG<E' );
define( 'NONCE_KEY',        '`t{B<fA>[UhGp,_nX.Ly<U?^v#GlDL1_z5M-_RRSqbUhA_D=>dsHY!bj!C/2~$Q7' );
define( 'AUTH_SALT',        'H=8lp:GRR`t%^cM_#-?)zRc%VpR+_uahIT]Iyyq=<(px%F<2xZPrixg4X_>0ew^3' );
define( 'SECURE_AUTH_SALT', '&Q#8!jEd^zZ2c<n:SCmEXb!aN0-aEHTrdht<t!s_*<ShiZ5H#~*x~:Wyqt#q`wK0' );
define( 'LOGGED_IN_SALT',   'bZ)Sm[!QTioIO{K0tU_lDovSD!&+B[Bg*AGJngx:ip Z~2G0o:`U>3^0U&]@1Xli' );
define( 'NONCE_SALT',       'hDU2fE!%cSaL{1:hI{r,j61QQob^J*@Cr4-%c<@YJ^{IX{jYh/M+I6n;/5}WGsLE' );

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
