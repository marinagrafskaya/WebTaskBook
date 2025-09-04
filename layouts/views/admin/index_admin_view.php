<main>
    <section id="user">
        <h1>Ученики</h1>
        <div class="header-section">
            <div class="search-box">
                <input type="text" id="searchInput" placeholder="Поиск пользователей...">
            </div>
            <button class="btn user-form-btn">+ Добавить пользователя</button>
        </div>

        <form class="add-user-form" id="addUserForm" method="POST" action="../action/user/register.php">
            <div class="form-row">
                <div class="input-group">
                    <label>Имя</label>
                    <input type="text" name="name" required>
                </div>
                <div class="input-group">
                    <label>Фамилия</label>
                    <input type="text" name="surname" required>
                </div>
            </div>
            <div class="form-row">
                <div class="input-group">
                    <label>Логин</label>
                    <input type="text" name="login" required>
                </div>
                <div class="input-group">
                    <label>Пароль</label>
                    <input type="text" name="password" required>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn">Сохранить</button>
                <a class="btn btn-red close-btn">Отмена</a>
            </div>
        </form>

        <div class="wrapper-table">
            <table class="users-table">
                <thead>
                    <tr>
                        <th>Имя</th>
                        <th>Фамилия</th>
                        <th class="progress-cell">Прогресс</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody id="usersBody">
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $user): ?>
                            <tr class="search-row">
                                <td class="search-text"><?= $user['name'] ?></td>
                                <td class="search-text"><?= $user['surname'] ?></td>
                                <td>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="--width: <?= $user['progress'] ?>%"></div>
                                    </div>
                                    <?= $user['progress'] ?>%
                                </td>
                                <td class="actions">
                                    <div class="btn btn-task" data-user="<?= $user['id'] ?>">Отметить задания</div>
                                    <form method="POST" action="../action/user/delete-user.php">
                                        <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                        <button type="submit" class="btn btn-red">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>Пользователей нет</p>
                    <?php endif ?>
                </tbody>
            </table>
        </div>
    </section>

    <div id="taskModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Статус тестов <span class="name"></span></h2>
                <button class="closure close-btn">&times;</button>
            </div>

            <div class="search-box">
                <input type="text" id="taskSearch" placeholder="Поиск по названию задания..." />
            </div>

            <form method="POST" action="../action/task/update-task-status.php" class="tests-container tasksList">
                <div class="wrapper-scroll" id="container2"></div>
                <button class="btn btn-task-status">Сохранить</button>
            </form>
        </div>
    </div>
</main>