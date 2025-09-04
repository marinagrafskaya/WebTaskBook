<?php

class TasksAdminController extends Controller
{
    protected function index()
    {
        Auth::redirectIfNotAuthorized('admin');

        $this->setLayout(["admin_layout.php"]);
        $this->setTitle("Задания");
        $this->setView(["admin", "tasks_admin_view.php"]);

        $request = [
            'id' => Auth::getUserId(),
        ];

        $user = new User();
        $userInfo = $user->getUser($request);

        $group = new Group();
        $groups = $group->getGroupList();

        $task = new Task();
        $tasks = $task->getTaskList();

        $this->setData([
            'user' => $userInfo,
            'groups' => $groups,
            'tasks' => $tasks
        ]);
    }

    public function add()
    {
        $id_group = $_POST["id_group"];
        $title = $_POST["title"];
        $type = $_POST["type"];
        $status = $_POST["status"] ?? false;
        $file = $_FILES["file"];

        $validator = new Validator();

        $validator->validate($id_group, "Раздел")->required()->number();
        $validator->validate($title, "Название задания")->required()->string();
        $validator->validate($type, "Вид задания")->required()->string();
        $validator->validate($status, "Активность")->bool();
        $validator->validate($file['name'], "Файл")->required()->string()->pdfFile();

        $errors = $validator->getErrors();

        if (!empty($errors)) {
            Message::add($errors);
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit();
        }

        $dir = 'task';
        $uploadedFile = new File();
        $path = $uploadedFile->save($file, $dir);
        if (!$path) {
            Message::add($uploadedFile->getMessage());
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit();
        }
        ;

        $request = [
            'id_group' => $id_group,
            'title' => $title,
            'type' => $type,
            'file' => $path,
            'status' => $status ? 1 : 0
        ];

        $task = new Task();
        $task->add($request);

        Message::add($task->getMessage());
        header("Location: " . $_SERVER['HTTP_REFERER']);
    }

    public function deactivate()
    {
        $task = new Task();
        $task->deactivateOldTasks();

        Message::add($task->getMessage());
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

        $task = new Task();

        $filePath = $task->getFileTask($request);

        if ($filePath) {
            $file = new File();
            if (!$file->delete($filePath)) {
                Message::add($file->getMessage());
                header("Location: " . $_SERVER['HTTP_REFERER']);
                exit();
            }
        }

        $task->delete($request);

        Message::add($task->getMessage());
        header("Location: " . $_SERVER['HTTP_REFERER']);
    }

    public function edit()
    {
        $id = $_POST["id"];
        $id_group = $_POST["id_group"];
        $title = $_POST["title"];
        $type = $_POST["type"];
        $status = $_POST["status"] ?? false;
        $fileValue = $_FILES["file"];

        $validator = new Validator();

        $validator->validate($id_group, "Раздел")->required()->number();
        $validator->validate($title, "Название задания")->required()->string();
        $validator->validate($type, "Вид задания")->required()->string();
        $validator->validate($status, "Активность")->bool();
        if (!empty($fileValue['name'])) {
            $validator->validate($fileValue['name'], "Файл")->string()->pdfFile();
        }

        $errors = $validator->getErrors();

        if (!empty($errors)) {
            Message::add($errors);
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit();
        }

        $request = [
            'id' => $id,
        ];

        $task = new Task();

        $filePath = $task->getFileTask($request);
        $request['file'] = $filePath;

        if (!empty($fileValue['name'])) {
            $file = new File();

            if ($filePath) {
                if (!$file->delete($filePath)) {
                    Message::add($file->getMessage());
                    header("Location: " . $_SERVER['HTTP_REFERER']);
                    exit();
                }
            }

            $dir = 'task';
            $path = $file->save($fileValue, $dir);
            if (!$path) {
                Message::add($file->getMessage());
                header("Location: " . $_SERVER['HTTP_REFERER']);
                exit();
            }

            $request['file'] = $path;
        }

        $request['title'] = $title;
        $request['type'] = $type;
        $request['id_group'] = $id_group;
        $request['status'] = $status ? 1 : 0;

        $task->edit($request);

        Message::add($task->getMessage());
        header("Location: " . $_SERVER['HTTP_REFERER']);
    }

    public function getTasks()
    {
        $task = new Task();
        $tasks = $task->getTaskList();

        echo json_encode($tasks);
    }

    public function task()
    {
        $taskId = $_GET['id'];

        $validator = new Validator();

        $validator->validate($taskId, "ID")->required()->number();

        $errors = $validator->getErrors();

        if (!empty($errors)) {
            echo json_encode(['success' => false, 'error' => 'Неверный ID']);
            exit();
        }

        $request = [
            'id' => $taskId,
        ];

        $task = new Task();
        $task = $task->getTask($request);

        if (!$task || empty($task)) {
            echo json_encode(['success' => false, 'error' => 'Задача не найдена']);
            exit();
        }

        $group = new Group();
        $groups = $group->getGroupList();


        echo json_encode([
            'success' => true,
            'groups' => $groups,
            'task' => $task
        ]);
    }

    public function updateStatus()
    {
        $id_user = $_POST["id_user"];
        $tasks = $_POST['tasks'];

        $validator = new Validator();

        $validator->validate($id_user, "ID Пользователя")->required()->number();

        foreach ($tasks as $value) {
            $validator->validate($value['id_task'], "ID Задания")->required()->number();
            $validator->validate($value['status'], "Активность")->bool();
        }

        $errors = $validator->getErrors();

        if (!empty($errors)) {
            Message::add($errors);
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit();
        }

        $request = [
            'id_user' => $id_user,
            'tasks' => $tasks,
        ];

        $task = new CompletedTasks();
        $task->toggle($request);

        Message::add($task->getMessage());
        header("Location: " . $_SERVER['HTTP_REFERER']);

    }

    public function userTask()
    {
        $idUser = $_GET['id'];

        $validator = new Validator();

        $validator->validate($idUser, "ID")->required()->number();

        $errors = $validator->getErrors();

        if (!empty($errors)) {
            echo json_encode(['success' => false, 'error' => 'Неверный ID']);
            exit();
        }

        $request = [
            'id' => $idUser,
            'group' => false,
            'status' => true
        ];

        $task = new Task();
        $user = new User();
        $tasks = $task->getUserTasks($request);
        $user = $user->getUser($request);

        if (!$tasks || empty($tasks)) {
            echo json_encode(['success' => false, 'error' => 'Произошла ошибка или активные задачи не найдены']);
            exit();
        }

        echo json_encode([
            'success' => true,
            'tasks' => $tasks,
            'full_name' => "{$user['name']} {$user['surname']}",
        ]);
    }

    public function addGroup()
    {
        $title = $_POST["title"];

        $validator = new Validator();

        $validator->validate($title, "Название раздела")->required()->string();

        $errors = $validator->getErrors();

        if (!empty($errors)) {
            Message::add($errors);
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit();
        }

        $request = [
            'title' => $title,
        ];

        $group = new Group();
        $group->add($request);

        Message::add($group->getMessage());
        header("Location: " . $_SERVER['HTTP_REFERER']);

    }

    public function deleteGroup()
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

        $group = new Group();
        $group->delete($request);

        Message::add($group->getMessage());
        header("Location: " . $_SERVER['HTTP_REFERER']);
    }

}
