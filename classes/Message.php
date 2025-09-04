<?php

class Message
{
    public static function add(array $message): void
    {
        $_SESSION['messages'] = $message;
    }

    public static function get(): array
    {
        $messages = $_SESSION['messages'] ?? [];
        $_SESSION['messages'] = [];
        return $messages;
    }
}
