<?php
include_once('../Classes/User.php');

require '../Modules/users.php';
require '../Modules/database.php';

define("DOC_ROOT", realpath(dirname(__DIR__)));
define("TEMPLATE_ROOT", realpath(DOC_ROOT . "/Templates") . "/");

$request = $_SERVER['REQUEST_URI'];
$params = explode("/", $request);

$title = "Kantine Menu";
$titleSuffix = "";
session_start();
var_dump($params);

switch ($params[1]) {

    case 'contact':
        $titleSuffix = ' | Home';
        include_once TEMPLATE_ROOT . "contact.php";
        break;
    case 'logout':
        session_destroy();
        header("Location: /");
        break;

    case 'home':
    case '':
        $titleSuffix = ' | Home';
        include_once TEMPLATE_ROOT . "home.php";
        break;

    default:
        $titleSuffix = ' | 404';
        include_once TEMPLATE_ROOT . "404.php";
}

function getTitle() {
    global $title, $titleSuffix;
    return $title . $titleSuffix;
}
