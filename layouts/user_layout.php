<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="favicon.ico" type="image/x-icon">
    <title>WebTaskBook | <?= $this->title ?></title>
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <header>
        <div class="container">
            <a href="/" class="logo-container">
                <div class="logo"><img src="../assets/img/logo.svg" alt="Лого"></div>
                <div>
                    <div class="logo-title">АСУО</div>
                    <div class="logo-sub">ModTrack</div>
                </div>
            </a>
            <div class="search-box">
                <input type="text" id="searchTask" placeholder="Поиск заданий..." />
                <ul class="search-box-result">
                </ul>
            </div>
            <div class="user-info">
                <div class="icon">
                    <img src="assets/img/user.png" alt="user">
                </div>
                <span><?= $user['name'] . ' ' . $user['surname'] ?></span>
                <a class="logout icon" href="action/user/logout.php">
                    <img src="assets/img/logout.png" alt="logout">
                </a>
            </div>
        </div>
        <nav>
            <?php if (!empty($tasks)): ?>
                <?php foreach ($tasks as $group): ?>
                    <div><a href="#category_<?= $group['group_id'] ?>"><?= $group['group_title'] ?></a></div>
                <?php endforeach; ?>
            <?php endif; ?>
        </nav>
    </header>

    <?= View::renderContent($this->view, $this->data); ?>

    <footer>
        <div class="container">
            <p>
                Данное веб-приложение создано исключительно в образовательных целях
                для использования на учебных занятиях
            </p>
        </div>

    </footer>

    <script src="assets/js/icon.js"></script>
    <script src="assets/js/modal/search-task.js"></script>

</body>

</html>