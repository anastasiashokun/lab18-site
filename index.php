<?php
// Головна сторінка сайту: маршрутизатор. Залежно від параметра view підключає потрібний клас
require_once "lib/frontpagecontent_class.php";
require_once "lib/sectioncontent_class.php";
require_once "lib/articlecontent_class.php";
require_once "lib/regcontent_class.php";
require_once "lib/messagecontent_class.php";
require_once "lib/searchcontent_class.php";
require_once "functions.php";

$db = new DataBase();
$db->install(); // створює таблиці й тестові дані, якщо їх ще немає

actionHandler($db); // обробляємо форми (реєстрація, вхід, вихід, пошук)

$view = isset($_GET["view"]) ? $_GET["view"] : "";
switch ($view) {
    case "":
        $page = new FrontPageContent($db);
        break;
    case "section":
        $page = new SectionContent($db);
        break;
    case "article":
        $page = new ArticleContent($db);
        break;
    case "reg":
        $page = new RegContent($db);
        break;
    case "message":
        $page = new MessageContent($db);
        break;
    case "search":
        $page = new SearchContent($db);
        break;
    default:
        $page = new FrontPageContent($db);
}
echo $page->getContent();
?>
