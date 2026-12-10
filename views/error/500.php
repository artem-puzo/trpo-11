<section class="error">
    <h1>500</h1>
    <p>Внутренняя ошибка сервера. Попробуйте позже.</p>
    <?php if ($message !== null): ?>
        <p class="notice notice--error"><?= e($message) ?></p>
    <?php endif; ?>
    <a class="button" href="/">На главную</a>
</section>
