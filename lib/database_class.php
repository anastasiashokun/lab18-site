<?php
require_once "config_class.php";

// Клас для роботи з базою даних MySQL (через PDO)
class DataBase {

    private $config;
    private $pdo;

    public function __construct() {
        $this->config = new Config();
        $this->pdo = new PDO("mysql:host=" . $this->config->host . ";charset=utf8mb4",
            $this->config->user, $this->config->password);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        // створюємо базу даних, якщо її ще немає, і обираємо її
        $this->pdo->exec("CREATE DATABASE IF NOT EXISTS `" . $this->config->db . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $this->pdo->exec("USE `" . $this->config->db . "`");
    }

    // Екранування значення для підстановки в SQL-запит
    private function q($value) {
        return $this->pdo->quote((string)$value);
    }

    // Універсальна вибірка з таблиці
    public function select($table_name, $fields, $where = "", $order = "", $up = true) {
        $fields = implode(", ", $fields);
        $sql = "SELECT $fields FROM `$table_name`";
        if ($where != "") $sql .= " WHERE $where";
        if ($order != "") {
            $sql .= " ORDER BY `$order`";
            $sql .= $up ? " ASC" : " DESC";
        }
        return $this->pdo->query($sql)->fetchAll();
    }

    // Додавання запису
    public function insert($table_name, $new_values) {
        $keys = "`" . implode("`, `", array_keys($new_values)) . "`";
        $vals = implode(", ", array_map(array($this, "q"), array_values($new_values)));
        $this->pdo->exec("INSERT INTO `$table_name` ($keys) VALUES ($vals)");
        return true;
    }

    // Оновлення запису за ID
    public function updateOnID($table_name, $id, $upd_fields) {
        if (!$this->existsID($table_name, $id)) return false;
        $set = array();
        foreach ($upd_fields as $key => $value) $set[] = "`$key` = " . $this->q($value);
        $this->pdo->exec("UPDATE `$table_name` SET " . implode(", ", $set) . " WHERE `id` = " . $this->q($id));
        return true;
    }

    // Видалення за умовою
    public function delete($table_name, $where = "") {
        $sql = "DELETE FROM `$table_name`";
        if ($where != "") $sql .= " WHERE $where";
        $this->pdo->exec($sql);
        return true;
    }

    public function deleteAll($table_name) {
        return $this->delete($table_name);
    }

    // Видалення запису за ID
    public function deleteOnID($table_name, $id) {
        if (!$this->existsID($table_name, $id)) return false;
        return $this->delete($table_name, "`id` = " . $this->q($id));
    }

    // Отримати значення поля за іншим полем
    public function getField($table_name, $field_out, $field_in, $value_in) {
        $data = $this->select($table_name, array($field_out), "`$field_in` = " . $this->q($value_in));
        if (count($data) != 1) return false;
        return $data[0][$field_out];
    }

    public function getFieldOnID($table_name, $id, $field) {
        if (!$this->existsID($table_name, $id)) return false;
        return $this->getField($table_name, $field, "id", $id);
    }

    public function setFieldOnID($table_name, $id, $field, $value) {
        return $this->updateOnID($table_name, $id, array($field => $value));
    }

    // Запис цілком за ID
    public function getElementOnID($table_name, $id) {
        if (!$this->existsID($table_name, $id)) return false;
        $data = $this->select($table_name, array("*"), "`id` = " . $this->q($id));
        return $data[0];
    }

    // створюємо функцію, за допомогою якої можна отримати всі записи із таблиці
    public function getAll($table_name, $order, $up) {
        return $this->select($table_name, array("*"), "", $order, $up);
    }

    public function getAllOnField($table_name, $field, $value, $order, $up) {
        return $this->select($table_name, array("*"), "`$field` = " . $this->q($value), $order, $up);
    }

    // Пошук по таблиці: шукаємо кожне слово в усіх вказаних полях (LIKE),
    // результати сортуємо за релевантністю (скільки разів слова знайдено)
    public function search($table_name, $words, $fields) {
        $conditions = array();
        $relevance = array();
        foreach ($words as $word) {
            $word = str_replace(array("\\", "%", "_"), array("\\\\", "\\%", "\\_"), $word); // екрануємо спецсимволи LIKE
            $like = $this->q("%" . $word . "%");
            foreach ($fields as $field) {
                $conditions[] = "`$field` LIKE $like";
                $relevance[] = "(CASE WHEN `$field` LIKE $like THEN 1 ELSE 0 END)";
            }
        }
        if (count($conditions) == 0) return array();
        $sql = "SELECT *, (" . implode(" + ", $relevance) . ") AS relevance FROM `$table_name`"
             . " WHERE " . implode(" OR ", $conditions) . " ORDER BY relevance DESC, `id` DESC";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function getRandomElements($table_name, $count) {
        $count = (int)$count;
        return $this->pdo->query("SELECT * FROM `$table_name` ORDER BY RAND() LIMIT $count")->fetchAll();
    }

    public function getLastID($table_name) {
        $data = $this->select($table_name, array("MAX(`id`) AS max_id"));
        return $data[0]["max_id"];
    }

    public function getCount($table_name) {
        $data = $this->select($table_name, array("COUNT(*) AS cnt"));
        return (int)$data[0]["cnt"];
    }

    public function isExists($table_name, $field, $value) {
        $data = $this->select($table_name, array("id"), "`$field` = " . $this->q($value));
        return count($data) > 0;
    }

    // Перевірка існування ID
    public function existsID($table_name, $id) {
        if (!preg_match("/^[1-9][0-9]*$/", (string)$id)) return false;
        return $this->isExists($table_name, "id", $id);
    }

    // Створення таблиць і початкових даних (для демонстрації)
    public function install() {
        $opt = "ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS sections (id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(255), description TEXT, meta_desc VARCHAR(255), meta_key VARCHAR(255)) $opt");
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS articles (id INT AUTO_INCREMENT PRIMARY KEY, section_id INT, title VARCHAR(255), intro_text TEXT, full_text TEXT, `date` INT) $opt");
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS banners (id INT AUTO_INCREMENT PRIMARY KEY, code TEXT) $opt");
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS menu (id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(255), link VARCHAR(255)) $opt");
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS users (id INT AUTO_INCREMENT PRIMARY KEY, login VARCHAR(100), password VARCHAR(32), regdate INT) $opt");

        // якщо база лишилась від лабораторної 17 (без нових полів) - додаємо їх і оновлюємо тестові дані
        $reset = false;
        if (!$this->hasColumn("articles", "intro_text")) {
            $this->pdo->exec("ALTER TABLE articles ADD COLUMN intro_text TEXT AFTER title");
            $reset = true;
        }
        if (!$this->hasColumn("sections", "description")) {
            $this->pdo->exec("ALTER TABLE sections ADD COLUMN description TEXT AFTER title");
            $reset = true;
        }
        if ($reset) {
            $this->pdo->exec("DELETE FROM articles");
            $this->pdo->exec("DELETE FROM sections");
            $this->pdo->exec("DELETE FROM menu");
        }

        if ($this->getCount("menu") == 0) {
            $this->insert("menu", array("title" => "Головна", "link" => "index.php"));
            $this->insert("menu", array("title" => "Рядкові функції", "link" => "index.php?view=section&id=1"));
            $this->insert("menu", array("title" => "Математичні функції", "link" => "index.php?view=section&id=2"));
        }
        if ($this->getCount("sections") == 0) {
            $this->insert("sections", array("title" => "Рядкові функції PHP", "description" => "Функції для роботи з текстом: довжина, регістр, пошук і заміна.", "meta_desc" => "Рядкові функції PHP", "meta_key" => "php, рядки, strlen, str_replace"));
            $this->insert("sections", array("title" => "Математичні функції PHP", "description" => "Функції для обчислень: округлення, степені, випадкові числа.", "meta_desc" => "Математичні функції PHP", "meta_key" => "php, математика, round, rand"));
        }
        if ($this->getCount("articles") == 0) {
            $str = array(
                array("Функція strlen()", "strlen() повертає довжину рядка в байтах.", "Функція strlen() повертає довжину рядка в байтах. Приклад: strlen(\"Hello\") поверне 5. Для рядків з кирилицею краще використовувати mb_strlen()."),
                array("Функція strtoupper()", "strtoupper() перетворює всі літери рядка у верхній регістр.", "Функція strtoupper() перетворює всі літери рядка у верхній регістр. Приклад: strtoupper(\"php\") поверне PHP. Для кирилиці використовують mb_strtoupper()."),
                array("Функція strtolower()", "strtolower() перетворює всі літери рядка у нижній регістр.", "Функція strtolower() перетворює всі літери рядка у нижній регістр. Приклад: strtolower(\"PHP\") поверне php."),
                array("Функція str_replace()", "str_replace() замінює всі входження підрядка на інший підрядок.", "Функція str_replace(search, replace, subject) замінює всі входження підрядка. Приклад: str_replace(\"a\", \"o\", \"banana\") поверне bonono. Саме вона використовується в нашому шаблонізаторі."),
                array("Функція substr()", "substr() повертає частину рядка, починаючи із заданої позиції.", "Функція substr(string, start, length) повертає частину рядка. Приклад: substr(\"Hello\", 1, 3) поверне ell."),
                array("Функція strpos()", "strpos() шукає позицію першого входження підрядка.", "Функція strpos(haystack, needle) повертає позицію першого входження підрядка або false, якщо його не знайдено. Приклад: strpos(\"Hello\", \"l\") поверне 2."),
                array("Функція trim()", "trim() видаляє пробіли з початку і кінця рядка.", "Функція trim() видаляє пробіли та інші службові символи з початку й кінця рядка. Корисна при обробці даних із форм."),
            );
            $math = array(
                array("Функція round()", "round() округлює число до заданої кількості знаків.", "Функція round(number, precision) округлює дробове число. Приклад: round(3.14159, 2) поверне 3.14."),
                array("Функція floor() та ceil()", "floor() округлює вниз, а ceil() - вгору до цілого.", "Функція floor() округлює число вниз, а ceil() - вгору. Приклад: floor(4.7) поверне 4, а ceil(4.2) поверне 5. Саме ceil() використовується для підрахунку кількості сторінок у пагінації."),
                array("Функція pow()", "pow() підносить число до степеня.", "Функція pow(base, exp) підносить число до степеня. Приклад: pow(2, 10) поверне 1024. Те саме можна записати як 2 ** 10."),
                array("Функція sqrt()", "sqrt() обчислює квадратний корінь числа.", "Функція sqrt() повертає квадратний корінь. Приклад: sqrt(144) поверне 12."),
                array("Функція rand()", "rand() повертає випадкове ціле число в заданому діапазоні.", "Функція rand(min, max) повертає випадкове ціле число. Приклад: rand(1, 6) імітує кидок кубика. Саме її ми використовуємо для генерації коду каптчі."),
            );
            $t = time();
            $n = 0;
            foreach ($str as $a) {
                $this->insert("articles", array("section_id" => 1, "title" => $a[0], "intro_text" => $a[1], "full_text" => $a[2], "date" => $t - 86400 * (20 - $n++)));
            }
            foreach ($math as $a) {
                $this->insert("articles", array("section_id" => 2, "title" => $a[0], "intro_text" => $a[1], "full_text" => $a[2], "date" => $t - 86400 * (20 - $n++)));
            }
        }
        if ($this->getCount("banners") == 0) {
            $this->insert("banners", array("code" => "<div class='banner'>Банер: вивчай PHP!</div>"));
        }
    }

    // Чи існує стовпець у таблиці
    private function hasColumn($table_name, $column) {
        $data = $this->pdo->query("SHOW COLUMNS FROM `$table_name` LIKE " . $this->q($column))->fetchAll();
        return count($data) > 0;
    }
}
?>
