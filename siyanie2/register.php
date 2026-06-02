<?php require_once __DIR__ . '/config/db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Регистрация — Сияние</title><link rel="stylesheet" href="/assets/css/auth.css"></head>
<body class="auth-page">
<?php require __DIR__ . '/includes/header.php'; ?>
<main>
  <section class="auth-card auth-card--register">
    <h1>Регистрация</h1>
    <form class="form" id="registerForm" method="post" action="/api/register.php">
      <label class="field"><input type="email" name="email" placeholder="Email*" required></label>
      <label class="field"><input type="text" name="name" placeholder="Имя*" required></label>
      <label class="field"><input type="text" name="surname" placeholder="Фамилия"></label>
      <label class="field"><input type="password" name="password" placeholder="Пароль" required><button type="button" data-toggle-password aria-label="Показать пароль">⊘</button></label>
      <p class="form__small">* - обязательно для заполнения<br>Нажимая кнопку Зарегистрироваться вы соглашаетесь на обработку персональных данных</p>
      <button class="btn btn--primary" type="submit">Зарегистрироваться</button>
    </form>
  </section>
</main>
<p class="auth-footer">© Сияние 2026 г. Все права защищены.</p>
<script src="/assets/js/auth.js"></script>
<script src="/assets/js/script.js"></script>
</body></html>
