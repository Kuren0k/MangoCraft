<?php
declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';
use App\Controllers\AdminController;

$admin = new AdminController();
$admin->handle();
