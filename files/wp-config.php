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
define( 'DB_USER', 'wordpress' );

/** Database password */
define( 'DB_PASSWORD', 'wordpress' );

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
define( 'AUTH_KEY',         'MOjdGT03%lUQ,3aeYKV2V&5YqMnK[.Zdob,>:O%3SR|r+h-qYCY71DO2g5x-=(UD' );
define( 'SECURE_AUTH_KEY',  ' #Mo;>a{R+}Yo;v[_Q6*oGp8Bh5]LdhZnO1KJ(BW=S>1^iGt^]7)6U&^,7Ogm|3H' );
define( 'LOGGED_IN_KEY',    '4eXijSdk8+<XOfr5KE<R6v&CD50(f~Z^=6;H~tKh.:0LqxKTD$KRjI{ moP< wF1' );
define( 'NONCE_KEY',        ' lqz)OAl#didlf?5rhyKV7.xN+Q;bG_K,}9v#io9Wb[+9sNO~;[`(;cp{[ 0:KE$' );
define( 'AUTH_SALT',        '?u&7.Yl7J*@d%Oboztu36B7fr:.8|{6fW2+$Z)#l4,pI2#)SMfCE>J`YvF3`A>/Y' );
define( 'SECURE_AUTH_SALT', '{0fPu$(~rS.aM^$$ {E9B0kx(:yn//#@ke;ZR0|N,*r&PkLY|tjB-GuQ6pz)8m%M' );
define( 'LOGGED_IN_SALT',   'n}iDW=TcG?=-B;5y8nlhk:f@z` y*oo67OM($CN;X<Db#P622*P;m)SlRt#pj|=K' );
define( 'NONCE_SALT',       '5h60v8991PW2VuLOyG3T`j4O8 wr#S8d;L54-rx|W)e/)&MQi!3oE1C0}oW?YK/R' );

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
