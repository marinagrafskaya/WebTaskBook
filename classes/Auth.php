<?php

class Auth
{
    public static function isAuthorized()
    {
        return isset($_SESSION['user']);
    }

    public static function getRole()
    {
        return $_SESSION['user']['role'] ?? null;
    }

    public static function getUserId()
    {
        return $_SESSION['user']['id_user'] ?? null;
    }

    public static function redirectIfNotAuthorized($role = null)
    {
        if (!self::isAuthorized()) {
            header("Location: login.php");
            exit();
        }

        if($role != self::getRole()) {
            http_response_code(403);
            exit();
        }

    }


}
