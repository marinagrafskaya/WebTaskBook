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
                <div class="search-box-result"></div>
            </div>

            <nav class="header-actions">
                <div class="user-info">
                    <span><?= $user['name'] . ' ' . $user['surname'] ?></span>
                    <div class="icon">
                        <img src="../assets/img/header-actions/user.png" alt="user">
                    </div>
                </div>

                <a class="logout icon" href="../action/user/logout.php">
                    <img src="../assets/img/header-actions/logout.png" alt="logout">
                </a>
            </nav>
        </div>
    </header>

    <?= View::renderContent($this->view, $this->data); ?>

    <footer>
        <div class="container">
            <a href="/" class="logo-container">
                <div class="logo"><img src="../assets/img/logo.svg" alt="Лого"></div>
                <div>
                    <div class="logo-title">АСУО</div>
                    <div class="logo-sub">ModTrack</div>
                </div>
            </a>
            <p>
                Данное веб-приложение создано исключительно в образовательных целях
                для использования на учебных занятиях
            </p>
        </div>
    </footer>

    <script src="assets/js/icon.js"></script>
    <script src="assets/js/modal/search-task.js"></script>
    <script src="assets/js/analytics-charts.js"></script>

</body>

</html>