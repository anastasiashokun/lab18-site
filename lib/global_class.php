<?php
require_once "config_class.php"; // зміщуємо підключення класу config_class.php
require_once "checkvalid_class.php"; // додаємо підключення класу checkvalid_class.php
require_once "database_class.php"; // додаємо підключення класу для роботи з базою даних

abstract class GlobalClass {
    // створюємо абстрактний клас з ім'ям GlobalClass та оголошуємо змінні
    private $db; // $db та $table_name робимо недоступними іншим класам для наслідування, а $config та $valid навпаки - доступними
    private $table_name;
    protected $config;
    protected $valid;

    // створюємо конструктор, що буде доступним усім спадкоємцям класу GlobalClass
    protected function __construct($table_name, $db) { // передаємо на вхід ім'я таблиці та об'єкт класу database_class.php - $db
        $this->db = $db;
        $this->table_name = $table_name;
        $this->config = new Config();
        $this->valid = new CheckValid();
    }

    protected function add($new_values) { // функція додавання нового запису до таблиці БД
        return $this->db->insert($this->table_name, $new_values);
    }

    protected function edit($id, $upd_fields) { // функція для оновлення даних таблиці по ідентифікатору id
        return $this->db->updateOnID($this->table_name, $id, $upd_fields);
    }

    public function delete($id) { // функція для видалення запису по id
        return $this->db->deleteOnID($this->table_name, $id);
    }

    public function deleteAll() { // функція для видалення усіх записів таблиці БД
        return $this->db->deleteAll($this->table_name);
    }

    // створюємо функцію, що здійснює вибірку поля по цьому унікальному ідентифікатору
    protected function getField($field_out, $field_in, $value_in) {
        return $this->db->getField($this->table_name, $field_out, $field_in, $value_in);
    }

    // створюємо функцію, що здійснює перевірку на коректність та наявність ідентифікатора ID в таблиці
    protected function getFieldOnID($id, $field) {
        return $this->db->getFieldOnID($this->table_name, $id, $field);
    }

    // створюємо функцію, що здійснює вибірку поля по наявному ідентифікатору ID таблиці
    protected function setFieldOnID($id, $field, $value) {
        return $this->db->setFieldOnID($this->table_name, $id, $field, $value);
    }

    public function get($id) { // створюємо функцію, що здійснює формування цілісного запису таблиці по id
        return $this->db->getElementOnID($this->table_name, $id);
    }

    public function getAll($order = "", $up = true) { // створюємо функцію, що здійснює вибирання всіх записів із таблиці
        return $this->db->getAll($this->table_name, $order, $up); // з сортуванням по замовчуванню - за зростанням
    }

    protected function getAllOnField($field, $value, $order = "", $up = true) { // створюємо функцію, що отримує всі записи по відповідному полю із значенням
        return $this->db->getAllOnField($this->table_name, $field, $value, $order, $up);
    }

    public function getRandomElement($count) { // створюємо функцію, що виводить число випадкових елементів, отримане шляхом випадкового вибору
        return $this->db->getRandomElements($this->table_name, $count);
    }

    public function getLastID() { // створюємо функцію, що виводить ID останнього вставленого запису
        return $this->db->getLastID($this->table_name);
    }

    public function getCount() { // створюємо функцію, що здійснює повернення кількості елементів таблиці
        return $this->db->getCount($this->table_name);
    }

    // створюємо функцію пошуку: $words - масив слів, $fields - поля таблиці, по яких шукаємо
    public function search($words, $fields) {
        return $this->db->search($this->table_name, $words, $fields);
    }

    protected function isExists($field, $value) { // створюємо функцію, що здійснює перевірку існування поля по значенню
        return $this->db->isExists($this->table_name, $field, $value);
    }
}
?>
