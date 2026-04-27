<?php
/**
 * The base configurations of the WordPress.
 *
 * This file has the following configurations: MySQL settings, Table Prefix,
 * Secret Keys, WordPress Language, and ABSPATH. You can find more information
 * by visiting {@link http://codex.wordpress.org/Editing_wp-config.php Editing
 * wp-config.php} Codex page. You can get the MySQL settings from your web host.
 *
 * This file is used by the wp-config.php creation script during the
 * installation. You don't have to use the web site, you can just copy this file
 * to "wp-config.php" and fill in the values.
 *
 * @package WordPress
 */

// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define('DB_NAME', 'titioshodi_com');

/** MySQL database username */
define('DB_USER', 'titioshodicom');

/** MySQL database password */
define('DB_PASSWORD', 'JDr4*bbs');

/** MySQL hostname */
define('DB_HOST', 'mysql.titioshodi.com');

/** Database Charset to use in creating database tables. */
define('DB_CHARSET', 'utf8');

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
define('AUTH_KEY',         'aI!82KO&W*c9/B:UP7ChpyOnEh!mzN9+%hEZVDtc1C+p:av4wHa/0x7EJOe|Y&1+');
define('SECURE_AUTH_KEY',  '2fEYopJvs|1Ti`BHxK7_sbfKi3Z~(3YX3p`3Six|E293%P*wn9Xhxt`l_qg3*sL`');
define('LOGGED_IN_KEY',    '6cEGFT/VlNc&/cQNMqx8LJY!O!O*tB7cl(Y*)Gta::kTX|Y!sp0Co%I+X1uG_w5f');
define('NONCE_KEY',        'b4|q0Z40v(jONptImb033bv!UV)zS+oSxS_!abDUE&lv#VMLHQLKiC8A%wUBVy1i');
define('AUTH_SALT',        'pI47ne_m+_jWtho*Z%Gu)YIyu"QAZT^lg7~pLuGc%L(JrW?()Qd7!Og2iX5"P@MX');
define('SECURE_AUTH_SALT', 'o*7PHwU&8q5|6N7x04BAD?hW5I$U|1kekN)4EdWxW&`($^_MQjOWb)KbnB/fWI:&');
define('LOGGED_IN_SALT',   '@4Gep;%o/p;Q;Np$WM0qovj1$4bWZA5KBMob%ryRSWcFWdDIvRI:Ou&oBmzpdXBu');
define('NONCE_SALT',       '6AfcGx%Om1:/!:9k_@P?Z02LAg(I!&g0g"ul%Y|y`TP|+Gc7`JKbVIVt5qOP!Xe@');

/**#@-*/

/**
 * WordPress Database Table prefix.
 *
 * You can have multiple installations in one database if you give each a unique
 * prefix. Only numbers, letters, and underscores please!
 */
$table_prefix  = 'wp_i7x6t8_';

/**
 * Limits total Post Revisions saved per Post/Page.
 * Change or comment this line out if you would like to increase or remove the limit.
 */
define('WP_POST_REVISIONS',  10);

/**
 * WordPress Localized Language, defaults to English.
 *
 * Change this to localize WordPress. A corresponding MO file for the chosen
 * language must be installed to wp-content/languages. For example, install
 * de_DE.mo to wp-content/languages and set WPLANG to 'de_DE' to enable German
 * language support.
 */
define('WPLANG', '');

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 */
define('WP_DEBUG', false);

/**
 * Removing this could cause issues with your experience in the DreamHost panel
 */

if (isset($_SERVER['HTTP_HOST']) && preg_match("/^(.*)\.dream\.website$/", $_SERVER['HTTP_HOST'])) {
        $proto = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
        define('WP_SITEURL', $proto . '://' . $_SERVER['HTTP_HOST']);
        define('WP_HOME',    $proto . '://' . $_SERVER['HTTP_HOST']);
        define('JETPACK_STAGING_MODE', true);
}

/* That's all, stop editing! Happy blogging. */

/** Absolute path to the WordPress directory. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

/** Sets up WordPress vars and included files. */
require_once(ABSPATH . 'wp-settings.php');
