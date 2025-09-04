<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="favicon.ico" type="image/x-icon">
    <title>WebTaskBook | <?= $this->title ?></title>
    <link rel="stylesheet" href="assets/css/login.css">
</head>

<body>

    <?= View::renderContent($this->view, $this->data); ?>

</body>

</html>