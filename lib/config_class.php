<?php
// Клас з налаштуваннями сайту
class Config {
    public $sitename = "Test.Local";          // Назва сайту
    public $address = "http://localhost:8018/"; // Адреса сайту
    public $secret = "it_profi";              // Секретне слово для захисту
    public $host = "127.0.0.1";               // Адреса хосту
    public $db = "site17";                    // Ім'я створеної бази даних
    public $user = "root";                    // Логін адміністратора
    public $password = "";                    // Пароль адміністратора
    public $admname = "Анастасія Шокун";      // Ім'я адміністратора
    public $admemail = "admin@test.local";    // e-mail адміністратора

    public $dir_text = "lib/text/";           // Папка для повідомлень про роботу сайту
    public $dir_temp = "temp/";               // Шлях до папки з шаблонами
    public $count_blog = 3;                   // Кількість статей на одній сторінці
    public $min_login = 5;                    // Мінімальна кількість символів логіну
    public $max_login = 70;                   // Максимальна довжина логіну
    public $min_password = 5;                 // Мінімальна довжина пароля
    public $min_search = 3;                   // Мінімальна довжина слова для пошуку
}
?>
