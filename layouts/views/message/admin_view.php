<?php $messages = Message::get(); ?>
<?php if (!empty($messages)): ?>
    <div class="message">
        <div class="message-header">
            <button class="closure close-btn">&times;</button>
        </div>
        <?php foreach ($messages as $message): ?>
            <p><?= $message ?></p>
        <?php endforeach ?>
    </div>
<?php endif ?>