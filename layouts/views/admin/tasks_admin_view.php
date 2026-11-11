<div class="container">
    <main>
        <div class="section-group">
            <section class="section-group vertical">
                <form class="wrapper-fields" action="../action/group/add-group.php" method="POST">
                    <h2>Добавить новый раздел</h2>
                    <input type="text" name="title" placeholder="Название раздела">
                    <button class="btn">Создать раздел</button>
                </form>
                <form class="wrapper-fields" action="../action/group/delete-group.php" method="POST">
                    <h2>Удалить раздел</h2>
                    <select name="id" required>
                        <option disabled>Выберите раздел</option>
                        <?php if (!empty($groups)): ?>
                            <?php foreach ($groups as $group): ?>
                                <option value="<?= $group['id'] ?>"><?= $group['title'] ?></option>
                            <?php endforeach; ?>
                        <?php endif ?>
                    </select>
                    <button class="btn btn-red">Удалить</button>
                </form>
            </section>

            <section>
                <form method="POST" action="../action/task/add-task.php" class="wrapper-fields"
                    enctype="multipart/form-data">
                    <h2>Добавить задание</h2>
                    <select name="id_group" required>
                        <option disabled>Выберите раздел</option>
                        <?php if (!empty($groups)): ?>
                            <?php foreach ($groups as $group): ?>
                                <option value="<?= $group['id'] ?>"><?= $group['title'] ?></option>
                            <?php endforeach; ?>
                        <?php endif ?>
                    </select>
                    <input type="text" name="title" placeholder="Название задания">
                    <select name="type">
                        <option value="Тест">Тест</option>
                        <option value="Практическая работа">Практическая работа</option>
                        <option value="Теоретический материал">Теоретический материал</option>
                    </select>
                    <div>
                        <input type="file" name="file" accept=".pdf">
                    </div>
                    <label>
                        <input type="checkbox" name="status" value="true"> Активно
                    </label>
                    <button class="btn">Добавить задание</button>
                </form>
            </section>
        </div>

        <section class="search-section">
            <div class="search-box">
                <input type="text" id="searchInput" placeholder="Поиск заданий...">
            </div>
        </section>

        <section id="groupsList">

            <?php if (empty($tasks)): ?>
                <p>Нет доступных групп с задачами.</p>
            <?php else: ?>
                <?php foreach ($tasks as $group): ?>
                    <div class="group">
                        <h3><?= $group['group_title'] ?></h3>

                        <?php if (!empty($group['tasks'])): ?>
                            <?php foreach ($group['tasks'] as $task): ?>
                                <div class="task <?= $task['status'] ? 'inactive' : '' ?>">
                                    <h4 class="search-text"><?= $task['title'] ?></h4>
                                    <p>Тип: <?= $task['type'] ?></p>

                                    <?php if (!empty($task['file'])): ?>
                                        <p>
                                            Файл:
                                            <a href="<?= $task['file'] ?>">Открыть</a>
                                        </p>
                                    <?php else: ?>
                                        <p>Файл не прикреплён</p>
                                    <?php endif; ?>

                                    <p>
                                        Статус:
                                        <?= $task['status'] ? 'Активно' : 'Неактивно' ?>
                                    </p>

                                    <button data-id="<?= $task['id'] ?>" data-groups='<?= json_encode($groups) ?>'
                                        class="btn btn-edit-task">Редактировать</button>
                                    <form class="btn-form" method="POST" action="../action/task/delete-task.php">
                                        <input type="hidden" name="id" value="<?= $task['id'] ?>">
                                        <button type="submit" class="btn btn-red">Удалить</button>
                                    </form>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </section>

        <div id="editModal" class="modal">
            <div class="modal-content">
                <form class="wrapper-fields" action="../action/task/edit-task.php" method="POST"
                    enctype=multipart/form-data>
                </form>
            </div>
        </div>
    </main>
</div>