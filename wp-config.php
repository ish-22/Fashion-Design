<?php
/**
 * The base configuration for WordPress
 * Ladies Fashion Company Website
 * Database: ladies_fashion_db
 */

// ** Database settings ** //
define( 'DB_NAME', 'ladies_fashion_db' );
define( 'DB_USER', 'root' );
define( 'DB_PASSWORD', '' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 */
define('AUTH_KEY',         'eL3q#mK8pX!vN2sQ@wR7yT5uO1iA6jD9cF4gH0bJ');
define('SECURE_AUTH_KEY',  'rP6nM2kS8vQ!xL4wO9yT3uI7eA1jD5cF0gH8bK2');
define('LOGGED_IN_KEY',    'nS4pL8mK2vQ!xR6wO1yT5uI9eA3jD7cF2gH4bJ0');
define('NONCE_KEY',        'kQ2rN6mL4vS!xP8wO3yT7uI1eA5jD9cF6gH2bJ4');
define('AUTH_SALT',        'mR8sP4kL6vQ!xN2wO5yT9uI3eA7jD1cF8gH6bK0');
define('SECURE_AUTH_SALT', 'pL6rN2mK8vS!xQ4wO7yT1uI5eA9jD3cF4gH8bJ2');
define('LOGGED_IN_SALT',   'qN4sP8kL2vQ!xR6wO9yT3uI7eA1jD5cF0gH4bK8');
define('NONCE_SALT',       'sP2rM6kL8vQ!xN4wO1yT5uI9eA3jD7cF2gH0bJ6');

$table_prefix = 'wp_';

define( 'WP_DEBUG', false );
define( 'WP_SITEURL', 'http://localhost/ladies-fashion' );
define( 'WP_HOME', 'http://localhost/ladies-fashion' );

/* That's all, stop editing! Happy publishing. */

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
