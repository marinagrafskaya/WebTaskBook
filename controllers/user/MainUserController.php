<?php

class MainUserController extends Controller
{
    protected function index()
    {
        Auth::redirectIfNotAuthorized('user');

        $this->setLayout(["user_layout.php"]);
        $this->setTitle("Платформа для практического обучения web-разработке");
        $this->setView(["user", "index_user_view.php"]);

        $request = [
            'id' => Auth::getUserId(),
            'group' => true
        ];

        $task = new Task();
        $tasks = $task->getUserTasks($request);

        $user = new User();
        $user = $user->getUser($request);

        $this->setData([
            'user' => $user,
            'tasks' => $tasks,
        ]);
    }

}