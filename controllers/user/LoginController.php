<?php

class LoginController extends Controller
{
    protected function index()
    {
        $this->setLayout(["login_layout.php"]);
        $this->setTitle("Вход в систему");
        $this->setView(["user", "login_view.php"]);
    }

    public function aut()
    {
        $login = $_POST["login"];
        $password = $_POST["password"];

        $validator = new Validator();

        $validator->validate($login, "Логин")->required();
        $validator->validate($password, "Пароль")->required();

        $errors = $validator->getErrors();

        if (!empty($errors)) {
            Message::add($errors);
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit();
        }

        $user = new User();

        $request = [
            'login' => $login,
            'password' => md5($password),
        ];

        if ($user->authorization($request)) {
            if (Auth::getRole() === 'admin') {
                header('Location: ../../admin/index.php');
            } else {
                header('Location: ../../index.php');
            }
        } else {
            Message::add($user->getMessage());
            header("Location: " . $_SERVER['HTTP_REFERER']);
        }

    }

    public function logout()
    {
        unset($_SESSION['user']);
        header("Location: /login.php");
    }

}
