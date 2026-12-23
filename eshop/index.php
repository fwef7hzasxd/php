<?php
error_reporting(E_ALL);

ob_start();

require_once __DIR__ . '/core/init.php';

require_once __DIR__ . '/app/__header.php';
require_once __DIR__ . '/app/__router.php';
require_once __DIR__ . '/app/__footer.php';

ob_end_flush();