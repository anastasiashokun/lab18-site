<?php
// здійснюємо підключення створених раніше класів
require_once "config_class.php";
require_once "article_class.php";
require_once "section_class.php";
require_once "user_class.php";
require_once "menu_class.php";
require_once "banner_class.php";
require_once "message_class.php";

abstract class Modules { // створюємо абстрактний клас Modules з основними функціями для роботи з боками сайту
    // створюємо поля з ідентифікаторами класів, кожен з яких буде доступним в батьківських класах, що відповідатимуть за обробку своєї окремої ключової сторінки
    protected $config;
    protected $article;
    protected $section;
    protected $user;
    protected $menu;
    protected $banner;
    protected $message;
    protected $data;

    public function __construct($db) { // створюємо конструктор, в який передаємо усі об'єкти бази даних
        if (session_status() == PHP_SESSION_NONE) session_start();
        $this->config = new Config();
        $this->article = new Article($db);
        $this->section = new Section($db);
        $this->user = new User($db);
        $this->menu = new Menu($db);
        $this->banner = new Banner($db);
        $this->message = new Message();
        $this->data = $this->secureData($_GET);
    }

    public function getContent() { // створюємо функцію, яка передає значення елементів шаблону сайту main.tpl
        $sr["title"] = $this->getTitle();
        $sr["meta_desc"] = $this->getDescription();
        $sr["meta_key"] = $this->getKeyWords();
        $sr["menu"] = $this->getMenu();
        $sr["auth_user"] = $this->getAuthUser();
        $sr["banners"] = $this->getBanners();
        $sr["top"] = $this->getTop();
        $sr["middle"] = $this->getMiddle();
        $sr["bottom"] = $this->getBottom();
        $sr["search_value"] = isset($this->data["q"]) ? $this->data["q"] : "";
        return $this->getReplaceTemplate($sr, "main");
    }

    // створюємо функції для даних, які присутні в кожному класі, що відповідатимуть за формування контенту цих сторінок
    abstract protected function getTitle();
    abstract protected function getDescription();
    abstract protected function getKeyWords();
    abstract protected function getMiddle();

    protected function getMenu() { // створюємо функцію, що формує всі пункти меню та здійснює з'єднання їх за допомогою шаблону menu_item.tpl
        $menu = $this->menu->getAll();
        $text = "";
        for ($i = 0; $i < count($menu); $i++) {
            $sr["title"] = $menu[$i]["title"];
            $sr["link"] = $menu[$i]["link"];
            $text .= $this->getReplaceTemplate($sr, "menu_item");
        }
        return $text;
    }

    protected function getAuthUser() { // створюємо функцію, що формує форму входу на сайт (або привітання для авторизованого користувача)
        if ($this->isAuth()) {
            $sr["login"] = htmlspecialchars($_SESSION["auth_login"]);
            return $this->getReplaceTemplate($sr, "form_logout");
        }
        $sr["message_auth"] = $this->getMessage("auth_message");
        return $this->getReplaceTemplate($sr, "form_auth");
    }

    protected function isAuth() { // чи увійшов користувач на сайт
        return isset($_SESSION["auth_login"]);
    }

    protected function getBanners() { // створюємо функцію, що здійснює обробку шаблону із банерами
        $banners = $this->banner->getAll();
        $text = "";
        for ($i = 0; $i < count($banners); $i++) {
            $sr["code"] = $banners[$i]["code"];
            $text .= $this->getReplaceTemplate($sr, "banner");
        }
        return $text;
    }

    // створюємо функції getTop та getBottom для контенту, який присутній на окремих сторінках сайту
    protected function getTop() {
        return "";
    }

    protected function getBottom() {
        return "";
    }

    private function secureData($data) { // створюємо функцію, яка здійснює перевірку даних на коректність введення і їх повернення у вигляді $data
        foreach ($data as $key => $value) {
            if (is_array($value)) $data[$key] = $this->secureData($value); // перевіряємо чи не є дані, що надходять масивом
            else $data[$key] = htmlspecialchars($value);
        }
        return $data;
    }


    // функція виведення статей розділу (з пагінацією): показуємо лише ті статті, що належать до поточної сторінки
    protected function getBlogArticles($articles, $page) {
        $text = "";
        $start = ($page - 1) * $this->config->count_blog;
        $end = (count($articles) > $start + $this->config->count_blog) ? $start + $this->config->count_blog : count($articles);
        for ($i = $start; $i < $end; $i++) {
            $sr["title"] = $articles[$i]["title"];
            $sr["intro_text"] = $articles[$i]["intro_text"];
            $sr["date"] = $this->formatDate($articles[$i]["date"]);
            $sr["link_article"] = $this->config->address . "?view=article&id=" . $articles[$i]["id"];
            $text .= $this->getReplaceTemplate($sr, "article_intro");
        }
        return $text;
    }

    protected function formatDate($time) { // функція виведення дати в зручному для читання вигляді
        return date("d.m.Y H:i", $time);
    }

    // функція виведення системного повідомлення, збереженого в сесії під ключем $key
    protected function getMessage($key = "message") {
        if (!isset($_SESSION[$key])) return "";
        $name = $_SESSION[$key];
        unset($_SESSION[$key]);
        $sr["message"] = $this->message->getText($name);
        return $this->getReplaceTemplate($sr, "message_string");
    }

    // функція програмування номерів сторінок та можливості переходу між ними: 1-ша, 2-га чи 3-тя сторінки
    protected function getPagination($count, $count_on_page, $link) {
        $count_pages = ceil($count / $count_on_page);
        if ($count_pages <= 1) return "";
        $page = isset($this->data["page"]) ? (int)$this->data["page"] : 1;
        $text = "";
        for ($i = 1; $i <= $count_pages; $i++) {
            $sr["number"] = $i;
            $sr["link"] = ($i == 1) ? $link : $link . "&page=" . $i;
            $sr["class"] = ($i == $page) ? "active" : "";
            $text .= $this->getReplaceTemplate($sr, "number_page");
        }
        $sr2["pages"] = $text;
        return $this->getReplaceTemplate($sr2, "pagination");
    }

    protected function redirect($link) { // перенаправлення на іншу сторінку
        header("Location: " . $link);
        exit;
    }

    protected function notFound() { // сторінка не знайдена
        header("HTTP/1.0 404 Not Found");
        $sr["title"] = "Помилка 404";
        $sr["meta_desc"] = "Сторінку не знайдено";
        $sr["meta_key"] = "";
        $sr["menu"] = $this->getMenu();
        $sr["auth_user"] = $this->getAuthUser();
        $sr["banners"] = "";
        $sr["top"] = "";
        $sr["middle"] = "<h2>Помилка 404</h2><p>Такої сторінки не існує.</p>";
        $sr["bottom"] = "";
        $sr["search_value"] = "";
        echo $this->getReplaceTemplate($sr, "main");
        exit;
    }

    protected function getTemplate($name) { // створюємо функцію, в яку передаємо назву шаблону обробки адресної сторінки
        $text = file_get_contents($this->config->dir_temp . $name . ".tpl");
        return str_replace("%address%", $this->config->address, $text);
    }

    protected function getReplaceTemplate($sr, $template) { // створюємо функцію, яка дозволяє перетворити всі tpl-файли та подати їх у вигляді масиву даних
        return $this->getReplaceContent($sr, $this->getTemplate($template));
    }

    private function getReplaceContent($sr, $content) {
        $search = array();
        $replace = array();
        $i = 0;
        foreach ($sr as $key => $value) {
            $search[$i] = "%$key%";
            $replace[$i] = $value;
            $i++;
        }
        return str_replace($search, $replace, $content);
    }
}
?>
