<h2>Реєстрація</h2>
<p>%message_reg%</p>
<form method="post" action="%address%index.php">
  <input type="hidden" name="action" value="reg">
  <p><input type="text" name="login" placeholder="Логін" value="%login%"></p>
  <p><input type="password" name="password" placeholder="Пароль"></p>
  <p><input type="password" name="password2" placeholder="Повторіть пароль"></p>
  <p><img src="%address%captcha.php" alt="captcha"></p>
  <p><input type="text" name="captcha" placeholder="Код з картинки"></p>
  <p><button type="submit">Зареєструватись</button></p>
</form>
