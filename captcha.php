<?php
// Генерує картинку з кодом для перевірки користувача, що реєструється
session_start();
$code = (string)rand(10000, 99999);
$_SESSION["rand"] = $code; // зберігаємо код в сесії, щоб порівняти його з введеним

$img = imagecreatetruecolor(120, 40);
$bg = imagecolorallocate($img, 255, 233, 168);
$text_color = imagecolorallocate($img, 40, 40, 40);
$noise = imagecolorallocate($img, 200, 150, 80);
imagefilledrectangle($img, 0, 0, 120, 40, $bg);
for ($i = 0; $i < 6; $i++) { // шумові лінії
    imageline($img, rand(0, 120), rand(0, 40), rand(0, 120), rand(0, 40), $noise);
}

$font = __DIR__ . "/fonts/arial.ttf"; // шрифт, який потрібно покласти в папку fonts
if (function_exists("imagettftext") && file_exists($font)) {
    imagettftext($img, 22, rand(-8, 8), 10, 30, $text_color, $font, $code);
} else {
    imagestring($img, 5, 30, 12, $code, $text_color); // запасний варіант, якщо шрифту немає
}

header("Content-Type: image/png");
header("Cache-Control: no-store");
imagepng($img);
imagedestroy($img);
?>
