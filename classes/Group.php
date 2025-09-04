<?php

use Classes\Traits\DataBase;
class Group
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
        $sql = $this::$db->prepare("INSERT INTO `groups`(`title`) VALUES (:title)");
        $res = $sql->execute(["title" => $request['title']]);
        if ($res) {
            $this->message[] = "Группа <b class='successfully'>{$request['title']}</b> добавлена!";
            return true;
        }
        $this->message[] = "<b class='error'>Ошибка!</b> Попробуйте ещё раз";
        return false;
    }

    public function getGroupList()
    {
        $sql = $this::$db->query('SELECT * FROM `groups`');
        return $sql->fetchAll();
    }

    public function delete($request)
    {
        $sql = $this::$db->prepare("DELETE FROM `groups` WHERE id = :id");
        $res = $sql->execute(['id' => $request['id']]);
        if ($res && $sql->rowCount() > 0) {
            $this->message[] = "<b class='successfully'>Группа удалена!</b>";
            return true;
        }
        $this->message[] = !$res ? "<b class='error'>Ошибка выполнения запроса!</b> Попробуйте ещё раз"
            : "<b class='error'>Группа не найдена!</b>";
        return false;
    }

}
