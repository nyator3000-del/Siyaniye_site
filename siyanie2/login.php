<?php require_once __DIR__ . '/config/db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Авторизация — Сияние</title><link rel="stylesheet" href="/assets/css/auth.css"></head>
<body class="auth-page">
<?php require __DIR__ . '/includes/header.php'; ?>
<main>
  <section class="auth-card">
    <h1>Авторизация</h1>
    <form class="form" id="loginForm" method="post" action="/api/login.php">
      <label class="field"><input type="email" name="email" placeholder="Email" required></label>
      <label class="field"><input type="password" name="password" placeholder="Пароль" required><button type="button" data-toggle-password aria-label="Показать пароль">⊘</button></label>
      <div class="auth-links">Нет аккаунта?<br><a href="/register.php">Зарегистрироваться</a></div>
      <button class="btn btn--primary" type="submit">Войти</button>
    </form>
  </section>
</main>
<p class="auth-footer">© Сияние 2026 г. Все права защищены.</p>
<script src="/assets/js/auth.js"></script>
<script src="/assets/js/script.js"></script>
</body></html>
