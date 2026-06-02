<?php require_once __DIR__ . '/config/db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Подтверждение — Сияние</title><link rel="stylesheet" href="/assets/css/auth.css"></head>
<body class="auth-page">
<?php require __DIR__ . '/includes/header.php'; ?>
<main>
  <section class="auth-card auth-card--verify">
    <h1>Регистрация</h1>
    <form class="form" id="verifyForm" method="post" action="/api/verify.php">
      <p class="auth-card__note">На вашу почту был отправлен код.<br>Вставьте его в поле</p>
      <label class="field"><input type="text" name="code" placeholder="Код" required></label>
      <button class="btn btn--primary" type="submit">Продолжить</button>
    </form>
  </section>
</main>
<p class="auth-footer">© Сияние 2026 г. Все права защищены.</p>
<script src="/assets/js/script.js"></script>
</body></html>
