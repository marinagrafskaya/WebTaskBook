<?php

use Classes\Traits\DataBase;

class Validator
{
    use DataBase;
    protected $value;
    protected $field;
    public $errors = [];

    public function validate($value, $field)
    {
        $this->value = $value;
        $this->field = $field;
        return $this;
    }

    public function getErrors()
    {
        return $this->errors;
    }

    public function required()
    {
        if (empty(trim($this->value))) {
            $this->errors[] = "<b class='error'>Поле ({$this->field}) не заполнено</b>";
        }

        return $this;
    }

    public function number()
    {
        if (!filter_var($this->value, FILTER_VALIDATE_INT)) {
            $this->errors[] = "<b class='error'>Поле ({$this->field}) должно содержать целое число</b>";
        }

        return $this;
    }

    public function bool()
    {
        $validValues = [true, false, 1, 0, '1', '0', 'true', 'false'];

        $value = $this->value;
        $normalized = is_string($value) ? strtolower(trim($value)) : $value;

        if (!in_array($normalized, $validValues, true)) {
            $this->errors[] = "<b class='error'>Поле ({$this->field}) должно содержать логическое значение</b>";
        }

        return $this;
    }

    public function login()
    {
        $this->connection();

        $sql = $this::$db->prepare("SELECT COUNT(*) FROM `users` WHERE `login` = :login_value");
        $sql->execute(['login_value' => $this->value]);
        $count = $sql->fetchColumn();

        if ($count > 0) {
            $this->errors[] = "<b class='error'>Логин уже используется</b>";
        }

        return $this;
    }

    public function password()
    {
        if (strlen($this->value) < 3) {
            $this->errors[] = "<b class='error'>Очень короткий пароль(минимум из 3 символов)</b>";
        }

        return $this;
    }

    public function text()
    {
        if (strlen($this->value) > 1000) {
            $this->errors[] = "<b class='error'>Текст поля ({$this->field}) превышает допустимую длину. Пожалуйста, сократите до 1000 символов</b>";
        }

        return $this;
    }

    public function string()
    {
        if (strlen($this->value) > 200) {
            $this->errors[] = "<b class='error'>Строка поля ({$this->field}) превышает допустимую длину. Пожалуйста, сократите до 200 символов</b>";
        }

        return $this;
    }

    public function pdfFile()
    {
        $ext = strtolower(pathinfo($this->value, PATHINFO_EXTENSION));
        if ($ext !== 'pdf') {
            $this->errors[] = "<b class='error'>Файл не является PDF</b>";
        }

        return $this;
    }

}
