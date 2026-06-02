<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLogged = isset($_SESSION['user_id']);
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$isHome = $currentPath === '/' || basename($currentPath) === 'index.php';
function navHref(string $anchor): string {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $isHome = $path === '/' || basename($path) === 'index.php';
    return $isHome ? $anchor : '/'.$anchor;
}
?>
<header class="site-header" id="siteHeader">
    <a class="header-logo" href="/" aria-label="Сияние — главная">
        <img src="/assets/img/logo.png" alt="Сияние">
    </a>

    <nav class="header-nav" aria-label="Основная навигация">
        <a href="/" class="<?= $isHome ? 'is-active' : ''; ?>">Главная</a>
        <a href="<?= navHref('#about'); ?>">О нас</a>
        <a href="/catalog.php" class="<?= basename($currentPath) === 'catalog.php' ? 'is-active' : ''; ?>">Каталог</a>
        <a href="<?= navHref('#contacts'); ?>">Контакты</a>
        <a href="<?= $isLogged ? '/account.php' : '/login.php'; ?>"><?= $isLogged ? 'Профиль' : 'Войти'; ?></a>
    </nav>

    <div class="header-actions" aria-label="Быстрые действия">
        <a href="<?= $isLogged ? '/account.php' : '/login.php'; ?>" aria-label="Аккаунт" class="icon-link">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12.6a4.8 4.8 0 1 0 0-9.6 4.8 4.8 0 0 0 0 9.6Zm0 2.1c-4.15 0-7.7 2.25-7.7 5v1.05h15.4V19.7c0-2.75-3.55-5-7.7-5Z"/></svg>
        </a>
        <a href="/favorites.php" aria-label="Избранное" class="icon-link">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20.4S3.4 15.25 3.4 8.85A4.65 4.65 0 0 1 12 6.35a4.65 4.65 0 0 1 8.6 2.5c0 6.4-8.6 11.55-8.6 11.55Z"/></svg>
        </a>
        <a href="/cart.php" aria-label="Корзина" class="icon-link">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 8h10l.75 12.1H6.25L7 8Zm3-2a2 2 0 1 1 4 0v2h1.7V6a3.7 3.7 0 0 0-7.4 0v2H10V6Z"/></svg>
        </a>
    </div>

    <button class="burger" id="burgerBtn" type="button" aria-label="Открыть меню" aria-controls="mobileMenu" aria-expanded="false">
        <span></span><span></span><span></span>
    </button>
</header>

<nav class="mobile-menu" id="mobileMenu" aria-label="Мобильное меню" aria-hidden="true">
    <img src="/assets/img/logo.png" alt="" class="mobile-menu__logo">
    <a href="/">Главная</a>
    <a href="<?= navHref('#about'); ?>">О нас</a>
    <a href="/catalog.php">Каталог</a>
    <a href="<?= navHref('#contacts'); ?>">Контакты</a>
    <a href="<?= $isLogged ? '/account.php' : '/login.php'; ?>"><?= $isLogged ? 'Профиль' : 'Войти'; ?></a>
    <div class="mobile-menu__bottom">
        <a href="#">доставка<br>и возврат</a>
        <a href="<?= navHref('#contacts'); ?>">контакты</a>
    </div>
</nav>
<div class="menu-backdrop" id="menuBackdrop"></div>
