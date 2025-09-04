<div class="login-container">
    <h2>Вход</h2>

    <form method="POST" action="action/user/aut.php">
        <input type="text" id="login" name="login" required placeholder="Введите логин:">
        <input type="password" id="password" name="password" required placeholder="Введите пароль:">
        <button type="submit">Войти</button>
    </form>

   <?= View::renderContent(['message', 'login_view.php']); ?>

</div>