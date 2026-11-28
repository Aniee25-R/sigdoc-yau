<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Session;

class SessionController extends Controller {
    public static function setFlash(string $key, string $value): void {
        Session::setFlash($key, $value);
    }
}
