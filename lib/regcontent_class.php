<?php
require_once "shablon_class.php";

// Клас, що виводить форму реєстрації нових користувачів
class RegContent extends Modules {

    protected function getTitle() {
        return "Реєстрація";
    }

    protected function getDescription() {
        return "Реєстрація нового користувача на сайті";
    }

    protected function getKeyWords() {
        return "реєстрація, логін, пароль";
    }

    protected function getMiddle() {
        $sr["message_reg"] = $this->getMessage("reg_message");
        // запам'ятовуємо логін, який користувач ввів у форму (щоб не вводити заново після помилки)
        $sr["login"] = isset($_SESSION["reg_login"]) ? htmlspecialchars($_SESSION["reg_login"]) : "";
        unset($_SESSION["reg_login"]);
        return $this->getReplaceTemplate($sr, "form_reg");
    }
}
?>
