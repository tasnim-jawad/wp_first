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
define( 'DB_NAME', 'wordpress_db' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '12345678' );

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
define( 'AUTH_KEY',         'vW@,7<-P}0~pE%h:>z~)j#!jXYr|I[RsmchDd:WF9z%BRwKTv!feF?_xD 9_{+K=' );
define( 'SECURE_AUTH_KEY',  'xv0w0kJhe9!?>u{O[d&;tZ[U?Zr1YNVIdnU}p&s(490u9=AeK%|eiF:yL5cRBLj>' );
define( 'LOGGED_IN_KEY',    'h^Kun[&_B4)+NxI$44_u9p7-WbE7RA$r0D=1v|7eJ>==y+zQ^uBO9t06nZ1)_UQj' );
define( 'NONCE_KEY',        '|:g^_:t:,qW#n:.[J3:,nT32{^zo0TogS!2e/=0}~9[dmBL>Ti<w>l*}9v)LTrb6' );
define( 'AUTH_SALT',        'c)3U-N/AiUO=W#PK|p1eyalc.rbLeN]<|XQLfjdRX03c}%1Vp8+N`4l2%SQF(gu:' );
define( 'SECURE_AUTH_SALT', '+PzYiVMdu4en$4r=flI2j<YoTDHYTSFD),4X#Y}#5^v!d/(UjMHD&$  @~c:k`Yf' );
define( 'LOGGED_IN_SALT',   'razMz{1:ouZ)!.<Fr`0Q6nF@ELoWh<gByO9nbn#QwP?bTy ~Tn.r1Z75pJY?Vc=n' );
define( 'NONCE_SALT',       'vj]tH7ARco:.[VQC]`&i_6febew!z@uckqyY9a9u*],rj?A3.~$A;Q==ErUab{Tu' );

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
