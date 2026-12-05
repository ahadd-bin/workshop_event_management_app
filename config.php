<?php
// Local defaults work with a standard XAMPP install. For real deployments, set
// DB_HOST, DB_NAME, DB_USER and DB_PASS in the server environment instead.
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_NAME', getenv('DB_NAME') ?: 'workshop_event_management');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
