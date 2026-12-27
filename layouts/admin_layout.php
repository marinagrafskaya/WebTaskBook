<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../assets/img/favicon.png" type="image/png">
    <title><?= $this->title ?></title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/admin/style.css">
</head>

<body>

    <header>
        <div class="container">
            <a href="/admin/" class="logo-container">
                <div class="logo"><img src="../assets/img/logo.svg" alt="Лого"></div>
                <div>
                    <div class="logo-title">АСУО</div>
                    <div class="logo-sub">ModTrack</div>
                </div>
            </a>

            <nav class="header-actions">
                <div class="user-info">
                    <span><?= $user['name'] . ' ' . $user['surname'] ?></span>
                    <div class="icon">
                        <img src="../assets/img/header-actions/user.png" alt="user">
                    </div>
                </div>

                <a class="logout icon" href="/admin/">
                    <img src="../assets/img/header-actions/home.png" alt="home">
                </a>
                <a class="logout icon" href="/admin/tasks.php">
                    <img src="../assets/img/header-actions/admin.png" alt="admin">
                </a>
                <a class="logout icon" href="../action/user/logout.php">
                    <img src="../assets/img/header-actions/logout.png" alt="logout">
                </a>
            </nav>
        </div>

        <div class="quick-actions-modal" id="quickActionsModal">
            <div class="modal-content">
                <div class="header-modal">
                    <h4>Быстрые действия</h4>
                    <button class="closure close-btn">&times;</button>
                </div>
                <ul>
                    <li><a href="../action/task/deactivate-old-tasks.php">
                            <div class="icon">
                                <img src="../assets/img/off.png" alt="quick-actions">
                            </div>
                            Отключить неактуальные задачи
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <?= View::renderContent(['message', 'admin_view.php']); ?>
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

    <script src="../assets/js/modal.js"></script>
    <script src="../assets/js/modal/task.js"></script>
    <script src="../assets/js/modal/user-form.js"></script>
    <script src="../assets/js/modal/edit-task.js"></script>
    <script src="../assets/js/modal/quick-actions.js"></script>
    <script src="../assets/js/modal/message.js"></script>
    <script src="../assets/js/search.js"></script>
</body>

</html>