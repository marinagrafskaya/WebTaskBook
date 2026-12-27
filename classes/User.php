<?php

use Classes\Traits\DataBase;
class User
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

    public function getUser($request)
    {
        $sql = $this::$db->prepare("SELECT `name`, `surname`, `progress` FROM users WHERE id = :id_user");
        $sql->execute(['id_user' => $request['id']]);

        $user = $sql->fetch();

        if ($user) {
            $stats = $this->getUserCourseStats($request['id']);
            $user['active_courses'] = $stats['active'];
            $user['completed_courses'] = $stats['completed'];
        }

        return $user;
    }

    private function getUserCourseStats($userId)
    {
        $sqlCompleted = $this::$db->prepare("
        SELECT COUNT(DISTINCT id_task)
        FROM completed_tasks
        WHERE id_user = :id_user");

        $sqlCompleted->execute(['id_user' => $userId]);
        $completed = $sqlCompleted->fetchColumn();

        $sqlActive = $this::$db->prepare("
        SELECT COUNT(*)
        FROM tasks t
        WHERE t.status = 1
          AND NOT EXISTS (
              SELECT 1
              FROM completed_tasks ct
              WHERE ct.id_task = t.id
                AND ct.id_user = :id_user
          )");

        $sqlActive->execute(['id_user' => $userId]);
        $active = $sqlActive->fetchColumn();

        return [
            'active' => $active,
            'completed' => $completed,
        ];
    }
    
    public function authorization($request)
    {
        $sql = $this::$db->prepare("SELECT * FROM `users` WHERE `login`= :login_value AND `password` = :password_value");
        $sql->execute(['login_value' => $request['login'], 'password_value' => $request['password']]);

        $user = $sql->fetch();

        if ($user) {
            $_SESSION['user'] = [
                'id_user' => $user['id'],
                'role' => $user['role']
            ];
            return true;
        }

        $this->message[] = "Неверный <b class='error'>логин</b> или <b class='error'>пароль</b>";
        return false;
    }

    public function registration($request)
    {
        $sql = $this::$db->prepare("INSERT INTO `users`(`name`, `surname`, `login`, `password`) VALUES (:name_user, :surname, :login_value, :password_user)");
        $res = $sql->execute(["name_user" => $request['name'], "surname" => $request['surname'], "login_value" => $request['login'], "password_user" => $request['password']]);
        if ($res) {
            $this->message[] = "Пользователь <b class='successfully'>{$request['name']} {$request['surname']}</b> добавлен!";
            return true;
        }
        $this->message[] = "<b class='error'>Ошибка!</b> Попробуйте ещё раз";
        return false;
    }

    public function getUserList()
    {
        $sql = $this::$db->query("SELECT * FROM `users` WHERE role = 'user';");
        $result = $sql->fetchAll();
        return $result;
    }

    public function delete($request)
    {
        $sql = $this::$db->prepare("DELETE FROM `users` WHERE id = :id");
        $res = $sql->execute(['id' => $request['id']]);
        if ($res && $sql->rowCount() > 0) {
            $this->message[] = "<b class='successfully'>Пользователь удален!</b>";
            return true;
        }
        $this->message[] = !$res ? "<b class='error'>Ошибка выполнения запроса!</b> Попробуйте ещё раз"
            : "<b class='error'>Пользователь не найден!</b>";
        return false;
    }
}
