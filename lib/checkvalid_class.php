<?php
require_once "config_class.php";

// Клас для перевірки коректності даних
class CheckValid {

    private $config;

    public function __construct() {
        $this->config = new Config();
    }

    // Перевірка ідентифікатора запису
    public function validID($id) {
        if (!$this->isIntNumber($id)) return false; // Викликаємо функцію, що здійснює перевірку, чи є число цілим
        if ($id <= 0) return false;
        return true;
    }

    public function validLogin($login) {
        if ($this->isContainQuotes($login)) return false;
        if (preg_match("/^\d*$/", $login)) return false;
        return $this->validString($login, $this->config->min_login, $this->config->max_login);
    }

    public function validHash($hash) {
        if (!$this->validString($hash, 32, 32)) return false;
        if (!$this->isOnlyLettersAndDigits($hash)) return false;
        return true;
    }

    public function validTimeStamp($time) {
        return $this->isNoNegativeInteger($time);
    }

    private function isIntNumber($number) { // функція перевірки чи є число цілим
        if (!is_int($number) && !is_string($number)) return false; // якщо число не є цілим і не є стрічковим повертаємо значення false
        if (!preg_match("/^-?(([1-9][0-9]*|0))$/", $number)) return false; // регулярний вираз, що перевіряє число на цілісність числа
        return true;
    }

    private function isNoNegativeInteger($number) { // функція перевірки чи не є число від'ємним
        if (!$this->isIntNumber($number)) return false;
        if ($number < 0) return false;
        return true;
    }

    private function isOnlyLettersAndDigits($string) { // функція перевірки на склад строки лише із букв і цифр
        if (!is_int($string) && !is_string($string)) return false;
        if (!preg_match("/^[a-z0-9]*$/i", $string)) return false;
        return true;
    }

    private function validString($string, $min_length, $max_length) { // функція перевірки на валідність певної стрічки
        if (!is_string($string)) return false;
        if (strlen($string) < $min_length) return false;
        if (strlen($string) > $max_length) return false;
        return true;
    }

    private function isContainQuotes($string) { // функція перевірки на наявність в стрічці лапок
        $array = array("\"", "'", "&quot;", "&apos;");
        foreach ($array as $key => $value) {
            if (strpos($string, $value) !== false) return true;
        }
        return false;
    }
}
?>
