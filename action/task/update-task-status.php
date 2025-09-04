<?php
require_once implode(DIRECTORY_SEPARATOR, [$_SERVER['DOCUMENT_ROOT'], 'config', 'init.php']);

(new TasksAdminController())->updateStatus();
