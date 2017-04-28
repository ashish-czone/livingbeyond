<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the
 * installation. You don't have to use the web site, you can
 * copy this file to "wp-config.php" and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * MySQL settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://codex.wordpress.org/Editing_wp-config.php
 *
 * @package WordPress
 */

// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define('DB_NAME', 'living_blog');

/** MySQL database username */
define('DB_USER', 'root');

/** MySQL database password */
define('DB_PASSWORD', 'root');

/** MySQL hostname */
define('DB_HOST', '172.16.0.136');

/** Database Charset to use in creating database tables. */
define('DB_CHARSET', 'utf8mb4');

/** The Database Collate type. Don't change this if in doubt. */
define('DB_COLLATE', '');

/**#@+
 * Authentication Unique Keys and Salts.
 *
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 * You can change these at any point in time to invalidate all existing cookies. This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define('AUTH_KEY',         '@EVu&WniAn>gI6*4*spD:w|v4|T[dSOYWO?k4H{(}^ (XZm%!X>{)kS%bx*&@%Bt');
define('SECURE_AUTH_KEY',  '2FA;6^fxY8MA))BHdhUCC|)q zr:Tn;8UUNQCd|1QF^&gQ8|+:H:zb|6B9IgH6@d');
define('LOGGED_IN_KEY',    'I*6k5p.-.*NDKzI2:pf%]^npLiG0V~Or3c1h_nvaCYliOqXD.s~1*04S^3:+xzsf');
define('NONCE_KEY',        'g6qrh|/+DOm1)_EM?eQNUWXs:V+oYA;^G!CTq]8M@vY/m]3^&&v[Ms2y2F`O[NgJ');
define('AUTH_SALT',        '^m|^UEP8A=X<5n6[98?9LMd|pU|WrVbZg@T_XJ0~69Ii~pu6:G.PTqJ1GSk)t5QI');
define('SECURE_AUTH_SALT', 'shCYhFErh6Q5_CS/7UKu`aK/K4b;DySen!b9@)4)`{uEC#gx$Wm1{%> p[.(5`OV');
define('LOGGED_IN_SALT',   'X=k+0_d@Y~>qqQF9w1[ ANQ[r2NdGdYLV?+4%~4:))U-D6xs5.Ss<C!sP>ia_:L,');
define('NONCE_SALT',       '/B|])E(nWlbv0J)*Xh$8!nytR=|H^<X=5ysA9e.V!A)j=dnu|ZTtHL&[/[iG<gN?');

/**#@-*/

/**
 * WordPress Database Table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix  = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the Codex.
 *
 * @link https://codex.wordpress.org/Debugging_in_WordPress
 */
define('WP_DEBUG', false);

/* That's all, stop editing! Happy blogging. */

/** Absolute path to the WordPress directory. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

/** Sets up WordPress vars and included files. */
require_once(ABSPATH . 'wp-settings.php');
