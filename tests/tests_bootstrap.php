<?php

declare(strict_types=1);

require_once (getenv('COMPOSER_VENDOR_DIR') ?: __DIR__ . '/../vendor') . '/autoload.php';

error_reporting(-1);
ini_set('display_errors', '1');

ini_set('xdebug.max_nesting_level', '100');
