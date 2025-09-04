<?php $messages = Message::get(); ?>
<?php if (!empty($messages)): ?>
    <ul class="messages">
        <?php foreach ($messages as $message): ?>
            <li class="message">
                <?= $message ?>
            </li>
        <?php endforeach ?>
    </ul>
<?php endif ?>