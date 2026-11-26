<?php
require_once "global_class.php"; // змінюємо підключення класу global_class.php

class User extends GlobalClass { // даний клас буде нащадком створеного нами класу GlobalClass

    public function __construct($db) { // створюємо конструктор, що буде "витягувати" з бази даних дані таблиці users
        parent::__construct("users", $db);
    }

    public function addUser($login, $password, $regdate) { // функція додавання нового користувача
        if (!$this->checkValid($login, $password, $regdate)) return false;
        return $this->add(array("login" => $login, "password" => $password, "regdate" => $regdate));
    }

    public function editUser($id, $login, $password, $regdate) { // функція для редагування даних користувачів БД
        if (!$this->checkValid($login, $password, $regdate)) return false;
        return $this->edit($id, array("login" => $login, "password" => $password, "regdate" => $regdate));
    }

    public function isExistsUser($login) { // функція, що перевіряє чи існує ідентичний логін
        return $this->isExists("login", $login);
    }

    public function getUserOnLogin($login) { // функція отримання усіх даних про користувачів по логіну
        $id = $this->getField("id", "login", $login);
        return $this->get($id);
    }

    private function checkValid($login, $password, $regdate) { // функція, що здійснює перевірку валідності логіна і пароля
        if (!$this->valid->validLogin($login)) return false;
        if (!$this->valid->validHash($password)) return false;
        if (!$this->valid->validTimeStamp($regdate)) return false;
        return true;
    }
}
?>
