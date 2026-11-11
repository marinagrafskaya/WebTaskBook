<?php

use Classes\Traits\DataBase;
class Task
{
    use DataBase;

    public $message = [];

    public function __construct()
    {
        $this->connection();
    }

    public function getMessage()
    {
        return $this->message;
    }
    public function add($request)
    {
        $sql = $this::$db->prepare("
        INSERT INTO `tasks`(`id_group`, `title`, `type`, `file`, `status`) 
        VALUES (:id_group, :title, :type_value, :file_value, :status_value)");
        $res = $sql->execute([
            "id_group" => $request['id_group'],
            "title" => $request['title'],
            "type_value" => $request['type'],
            "file_value" => $request['file'],
            "status_value" => $request['status']
        ]);
        if ($res) {
            $this->message[] = "Задание <b class='successfully'>{$request['title']}</b> добавлено!";
            $this->progress();
            return true;
        }
        $this->message[] = "<b class='error'>Ошибка!</b> Попробуйте ещё раз";
        return false;
    }

    public function edit($request)
    {
        $sql = $this::$db->prepare("
        UPDATE `tasks` SET  `id_group` = :id_group, `title` = :title, `type` = :type, `file` = :file, `status` = :status WHERE `id` = :id");
        $res = $sql->execute([
            "id" => $request['id'],
            "id_group" => $request['id_group'],
            "title" => $request['title'],
            "type" => $request['type'],
            "file" => $request['file'],
            "status" => $request['status']
        ]);
        if ($res) {
            $this->message[] = "Задание <b class='successfully'>{$request['title']}</b> обновлено!";
            return true;
        }
        $this->message[] = "<b class='error'>Ошибка!</b> Попробуйте ещё раз";
        return false;
    }

    public function getTaskList()
    {
        $sql = $this::$db->query('
        SELECT t.*, g.title AS group_title 
        FROM `tasks` t
        LEFT JOIN `groups` g ON t.id_group = g.id
        ORDER BY t.id_group, t.id DESC');

        $tasks = $sql->fetchAll();

        $grouped = [];

        foreach ($tasks as $task) {
            $groupKey = $task['id_group'];

            if (!isset($grouped[$groupKey])) {
                $grouped[$groupKey] = [
                    'group_id' => $task['id_group'],
                    'group_title' => $task['group_title'],
                    'tasks' => []
                ];
            }

            $grouped[$groupKey]['tasks'][] = [
                'id' => $task['id'],
                'title' => $task['title'],
                'type' => $task['type'],
                'file' => $task['file'],
                'status' => $task['status']
            ];
        }

        return $grouped;
    }

    public function getUserTasks($request)
    {
        $sql = $this::$db->prepare("
        SELECT t.*, g.title AS group_title, IF(ct.id_user IS NOT NULL, 1, 0) AS is_completed
        FROM tasks t
        LEFT JOIN `groups` g ON t.id_group = g.id
        LEFT JOIN `completed_tasks` ct 
        ON t.id = ct.id_task 
        AND ct.id_user = :id_user
        WHERE (:status IS NULL OR t.status = :status)
        ORDER BY t.id DESC
        ");

        $sql->execute(['id_user' => $request["id"], 'status' => $request["status"] ?? null]);
        $res = $sql->fetchAll();

        if ($request["group"]) {
            $grouped = [];

            foreach ($res as $task) {
                $groupKey = $task['id_group'];

                if (!isset($grouped[$groupKey])) {
                    $grouped[$groupKey] = [
                        'group_id' => $task['id_group'],
                        'group_title' => $task['group_title'],
                        'tasks' => []
                    ];
                }

                $grouped[$groupKey]['tasks'][] = [
                    'id' => $task['id'],
                    'title' => $task['title'],
                    'type' => $task['type'],
                    'file' => $task['file'],
                    'status' => $task['status'],
                    'is_completed' => $task['is_completed']
                ];
            }

            return $grouped;
        }

        return $res;
    }

    public function getFileTask($request)
    {
        $sql = $this::$db->prepare("SELECT `file` FROM `tasks` WHERE id = :id");
        $sql->execute([':id' => $request['id']]);
        $task = $sql->fetch();

        if (!$task || empty($task['file'])) {
            return false;
        }

        return $task['file'];
    }

    public function getTask($request)
    {
        $sql = $this::$db->prepare("SELECT * FROM `tasks` WHERE id = :id");
        $sql->execute([':id' => $request['id']]);
        $task = $sql->fetch();

        if (!$task || empty($task)) {
            return false;
        }

        return $task;
    }

    public function delete($request)
    {
        $sql = $this::$db->prepare("DELETE FROM `tasks` WHERE id = :id");
        $res = $sql->execute(['id' => $request['id']]);
        if ($res && $sql->rowCount() > 0) {
            $this->message[] = "<b class='successfully'>Задание удалено!</b>";
            $this->progress();
            return true;
        }
        $this->message[] = !$res ? "<b class='error'>Ошибка выполнения запроса!</b> Попробуйте ещё раз"
            : "<b class='error'>Задание не найдено!</b>";
        return false;
    }

    public function deactivateOldTasks()
    {
        $sql = "
            UPDATE tasks t
            JOIN completed_tasks ct ON t.id = ct.id_task
            SET 
                t.status = 0
            WHERE t.updated_at < DATE_SUB(NOW(), INTERVAL 1 WEEK)
            AND t.status = 1
        ";

        $res = $this::$db->query($sql);

        if ($res) {
            $count = $res->rowCount();
            $this->message[] = "Количество деактивированных заданий - {$count}";
        } else {
            $this->message[] = "Ошибка при деактивации заданий";
        }
    }

    private function progress()
    {
        $sql = $this::$db->prepare("
        UPDATE users u SET progress = (SELECT ROUND( COALESCE((CASE WHEN total.total_count > 0 THEN (completed.completed_count * 100.0) / total.total_count ELSE 0 END), 0), 2)
            FROM (SELECT COUNT(*) AS total_count FROM tasks) AS total,
            (SELECT COUNT(*) AS completed_count 
             FROM completed_tasks ct
             JOIN tasks t ON t.id = ct.id_task 
             WHERE ct.id_user = u.id) AS completed)");
        $sql->execute();
    }


}
