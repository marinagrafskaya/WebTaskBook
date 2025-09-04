<?php

class File
{

    public $message = [];

    public function getMessage()
    {
        return $this->message;
    }

    public function save($file, $dir = 'uploads')
    {
        $tmpPath = $file['tmp_name'];
        $originalName = $file['name'];

        $fileName = pathinfo($originalName, PATHINFO_FILENAME);
        $fileExtension = pathinfo($originalName, PATHINFO_EXTENSION);

        $now = new DateTime();
        $year = $now->format('Y');
        $month = $now->format('m');
        $day = $now->format('d');
        $hour = $now->format('H');
        $minute = $now->format('i');
        $second = $now->format('s');

        $fileName = sprintf('%s_%s%s%s_%s%s%s', $fileName, $year, $month, $day, $hour, $minute, $second) . '.' . $fileExtension;

        $path = DIRECTORY_SEPARATOR . $dir . DIRECTORY_SEPARATOR . $fileName;

        if (move_uploaded_file($tmpPath, $_SERVER['DOCUMENT_ROOT'] . $path)) {
            return $path;
        }

        $this->message[] = "Файл не загружен";
        return false;
    }

    public function delete($filePath)
    {
        $filePath =  $_SERVER['DOCUMENT_ROOT'] . $filePath;
        if (file_exists($filePath)) {
            unlink($filePath);
            return true;
        } else {
            $this->message[] = "<b class='error'>Не удалось удалить файл</b>";
            return false;
        }
    }
}
