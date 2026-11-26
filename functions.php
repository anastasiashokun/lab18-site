<?php
// Контролер: приймає всі дані, що надходять методом POST, і викликає потрібну дію
require_once "lib/manage_class.php";

function actionHandler($db) {
    if (session_status() == PHP_SESSION_NONE) session_start();
    if ($_SERVER["REQUEST_METHOD"] != "POST" || !isset($_POST["action"])) return;
    $manage = new Manage($db);
    switch ($_POST["action"]) {
        case "reg":    // форма реєстрації
            $manage->regUser();
            break;
        case "login":  // форма входу
            $manage->login();
            break;
        case "logout": // кнопка виходу
            $manage->logout();
            break;
        case "search": // форма пошуку: переходимо на сторінку результатів
            $q = isset($_POST["q"]) ? trim($_POST["q"]) : "";
            header("Location: index.php?view=search&q=" . urlencode($q));
            exit;
    }
}
?>
