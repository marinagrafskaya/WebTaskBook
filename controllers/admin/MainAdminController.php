<?php

class MainAdminController extends Controller
{
    protected function index()
    {
        Auth::redirectIfNotAuthorized('admin');

        $this->setLayout(["admin_layout.php"]);
        $this->setTitle("Ученики");
        $this->setView(["admin", "index_admin_view.php"]);

        $request = [
            'id' => Auth::getUserId(),
        ];

        $user = new User();
        $userInfo = $user->getUser($request);
        $users = $user->getUserList();

        $this->setData([
            'user' => $userInfo,
            'users' => $users
        ]);
    }

    public function register()
    {
        $name = $_POST["name"];
        $surname = $_POST["surname"];
        $login = $_POST["login"];
        $password = $_POST["password"];

        $validator = new Validator();

        $validator->validate($name, "Имя")->required();
        $validator->validate($surname, field: "Фамилия")->required();
        $validator->validate($login, "Логин")->required()->login();
        $validator->validate($password, "Пароль")->required()->password();

        $errors = $validator->getErrors();

        if (!empty($errors)) {
            Message::add($errors);
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit();
        }

        $request = [
            'name' => $name,
            'surname' => $surname,
            'login' => $login,
            'password' => md5($password),
        ];

        $user = new User();

        $user->registration($request);
        Message::add($user->getMessage());
        header("Location: " . $_SERVER['HTTP_REFERER']);
    }

    public function delete()
    {
        $id = $_POST["id"];

        $validator = new Validator();

        $validator->validate($id, "ID")->required();

        $errors = $validator->getErrors();

        if (!empty($errors)) {
            Message::add($errors);
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit();
        }

        $request = [
            'id' => $id,
        ];

        $user = new User();
        $user->delete($request);

        Message::add($user->getMessage());
        header("Location: " . $_SERVER['HTTP_REFERER']);
    }

}
