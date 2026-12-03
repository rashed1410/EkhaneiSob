<?php
declare(strict_types=1);
if(session_status()!==PHP_SESSION_ACTIVE){session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off']);session_start();}
define('BASE_PATH', '/multi-vendor-marketplace'); // Update if deployed under a different URL path.
require_once __DIR__.'/database.php';require_once __DIR__.'/functions.php';
