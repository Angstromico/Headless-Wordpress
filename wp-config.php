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
define( 'DB_USER', 'wpuser' );

/** Database password */
define( 'DB_PASSWORD', 'yourpassword' );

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
define( 'AUTH_KEY',         ']OMQOcVaD5XUooO1R;?bn|XQ[8R)cvtCu,bm{R!1eD{lh hYXbFB2db%|x+NHt9_' );
define( 'SECURE_AUTH_KEY',  'DS[f>r}5GY{b3,$]It@)6c<d4S$*wQO><ekcONj_^j(m1dE9{T@=LX#0LAGOqe5,' );
define( 'LOGGED_IN_KEY',    'o.fx/nbybUZ?ry/[WY.Z(q42i_I|*QUl0V_xMn)ZN]#PB#amO~Lp*CTy8Q~4?0nx' );
define( 'NONCE_KEY',        'FoV`E&1B$}fN{m4Dri5}qcTj/}d@jhbD GKN-&NC:!V3DNJv;9Rc:,<.K?A8QC`&' );
define( 'AUTH_SALT',        'wf=NGgf{Y2&(rb4fM{!<gifoR}~kkTx<;p1i~4#qd:[YO/c<]MIp!qNJLu&t<TQ~' );
define( 'SECURE_AUTH_SALT', '0-yEYkGIoGpz^l6/w=U+bz+NvG=fq=y!2,++I;u$qX_%^;y.}~NDlWa8YWJhd 3Z' );
define( 'LOGGED_IN_SALT',   '&t)v*p?#*d%(*um_$-1{Pi6p~YnU:A-wb(I__kIy}vA@i_w:X@$9+M/5GM2g_RcQ' );
define( 'NONCE_SALT',       'QjEGLG8#&_)/g#*4EvE)KwK+6=8(o(kHY(2f-.smHU-,|Lc@k:IO3PGRw+0(< ?$' );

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
