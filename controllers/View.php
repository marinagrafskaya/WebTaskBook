<?php

class View
{
    public static function renderContent(array $view, array $data = [])
    {
        $filePath = self::getViewFilePath($view);
        
        if (!file_exists($filePath)) {
            throw new Exception("Файл представления не найден: $filePath");
        }

        extract($data);
        require_once $filePath;
    }
    private static function getViewFilePath(array $view)
    {
        return implode(DIRECTORY_SEPARATOR, 
        array_merge(
            [$_SERVER['DOCUMENT_ROOT'], 'layouts', 'views'], $view
        ));
    }
}
