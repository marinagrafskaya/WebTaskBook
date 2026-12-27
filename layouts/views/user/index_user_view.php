<main>
    <section class="analytics-section" id="analytics-block">
        <div>
            <h1 class="analytics-title">Аналитика</h1>
            <p class="analytics-desc">Сводная статистика обучения по всем дисциплинам: общий прогресс, активные и завершённые курсы.</p>
        </div>
    </section>

    <section id="category">
        <?php if (empty($tasks)): ?>
            <p>Нет доступных заданий</p>
        <?php else: ?>
            <?php foreach ($tasks as $group): ?>
                <div class="category-container" id="category_<?= $group['group_id'] ?>">
                    <h2 class="category-title">
                        <div class="icon"></div> <?= $group['group_title'] ?>
                    </h2>

                    <?php if (!empty($group['tasks'])): ?>

                        <div class="tests-grid">

                            <?php foreach ($group['tasks'] as $task): ?>

                                <a class="test-card <?= $task['is_completed'] ? 'completed' : ($task['status'] === 0 ? 'closed' : '') ?>"
                                    <?= $task['is_completed'] || $task['status'] === 1 ? "href='{$task['file']}'" : '' ?>>
                                    <div class="test-activity"><?= $task['type'] ?></div>
                                    <h3 class="test-title"><?= $task['title'] ?></h3>
                                </a>
                            <?php endforeach; ?>

                        </div>

                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</main>