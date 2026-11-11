<?php

use Classes\Traits\DataBase;
class CompletedTasks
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

    public function toggle($request)
    {
        foreach ($request['tasks'] as $task) {
            $check = $this::$db->prepare("SELECT id FROM completed_tasks WHERE id_user = :id_user AND id_task = :id_task");
            $check->execute(["id_user" => $request['id_user'], "id_task" => $task['id_task']]);

            $exists = $check->rowCount() > 0;

            if ($exists && $task['status'] == 0) {
                $sql = $this::$db->prepare("DELETE FROM completed_tasks WHERE id_user = :id_user AND id_task = :id_task");
                $sql->execute(["id_user" => $request['id_user'], "id_task" => $task['id_task']]);
            } else if (!$exists && $task['status'] == 1) {
                $sql = $this::$db->prepare("INSERT INTO completed_tasks (id_user, id_task) VALUES (:id_user, :id_task)");
                $sql->execute(["id_user" => $request['id_user'], "id_task" => $task['id_task']]);
            }
        }


        $this->progress($request['id_user']);
        $this->message[] = "<b class='successfully'>Изменения успешно сохранены!</b>";
        return true;
    }

    private function progress($id)
    {
        $sql = $this::$db->prepare("UPDATE users u SET progress = (SELECT 
         ROUND(COALESCE((completed.completed_count * 100.0) / total.total_count, 0), 2)
         FROM  (SELECT COUNT(*) AS total_count FROM tasks) AS total,
         (SELECT COUNT(*) AS completed_count 
         FROM completed_tasks ct
         JOIN tasks t ON t.id = ct.id_task 
         WHERE ct.id_user = u.id) AS completed)
        WHERE u.id = :id_user;");

        $sql->execute(["id_user" => $id]);
    }
}
