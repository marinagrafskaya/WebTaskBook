<?php
namespace Classes\Traits;
trait DataBase
{
    protected static $db;
    protected static function connection()
    {
        self::$db = new \PDO("mysql:host=localhost;dbname=webtaskbook", "root", "");
    }
}