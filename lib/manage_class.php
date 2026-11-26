<?php
require_once "config_class.php";
require_once "user_class.php";
require_once "checkvalid_class.php";

// Клас, що реалізує модель реєстрації та авторизації користувачів
class Manage {

    private $config;
    private $user;
    private $valid;
    private $data;

    public function __construct($db) {
        $this->config = new Config();
        $this->user = new User($db);
        $this->valid = new CheckValid();
    }

    // хешування пароля із додаванням секретного слова
    private function hashPassword($password) {
        return md5($password . $this->config->secret);
    }

    // реєстрація нового користувача
    public function regUser() {
        $login = trim($_POST["login"]);
        $password = $_POST["password"];
        $_SESSION["reg_login"] = $login; // запам'ятовуємо логін для повторного виведення у формі
        if (!isset($_SESSION["rand"]) || $_POST["captcha"] != $_SESSION["rand"]) {
            return $this->returnMessage("ERROR_CAPTCHA", "?view=reg");
        }
        unset($_SESSION["rand"]);
        if (!$this->valid->validLogin($login)) {
            return $this->returnMessage("ERROR_LOGIN", "?view=reg");
        }
        if (strlen($password) < $this->config->min_password) {
            return $this->returnMessage("ERROR_PASSWORD", "?view=reg");
        }
        if ($password != $_POST["password2"]) {
            return $this->returnMessage("ERROR_PASSWORD2", "?view=reg");
        }
        if ($this->user->isExistsUser($login)) {
            return $this->returnMessage("EXISTS_LOGIN", "?view=reg");
        }
        $this->user->addUser($login, $this->hashPassword($password), time());
        unset($_SESSION["reg_login"]);
        return $this->returnPageMessage("SUCCESS_REG", "?view=message");
    }

    // вхід на сайт
    public function login() {
        $login = trim($_POST["login"]);
        if (!$this->user->isExistsUser($login)) {
            return $this->returnMessage("ERROR_AUTH", "", "auth_message");
        }
        $user = $this->user->getUserOnLogin($login);
        if (!$user || $user["password"] != $this->hashPassword($_POST["password"])) {
            return $this->returnMessage("ERROR_AUTH", "", "auth_message");
        }
        $_SESSION["auth_login"] = $user["login"];
        return $this->redirect("");
    }

    // вихід із сайту
    public function logout() {
        unset($_SESSION["auth_login"]);
        return $this->redirect("");
    }

    // повертає повідомлення в тому ж місці (форма) і переходить на сторінку $link
    private function returnMessage($message, $link, $key = "reg_message") {
        $_SESSION[$key] = $message;
        return $this->redirect($link);
    }

    // повертає повідомлення на окрему сторінку повідомлень
    private function returnPageMessage($message, $link) {
        $_SESSION["page_message"] = $message;
        return $this->redirect($link);
    }

    private function redirect($link) {
        header("Location: " . $this->config->address . $link);
        exit;
    }
}
?>
