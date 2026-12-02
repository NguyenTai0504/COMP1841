<h2>Contact the administrator</h2>
<?php if ($settings['mode'] === 'local'): ?><p>Local email demonstration. Messages are saved as email files on this computer.</p><?php endif; ?>
<?php if ($settings['mode'] === 'capture'): ?><p>XAMPP captures outgoing mail on this computer.</p><?php endif; ?>
<?php if ($notice): ?><p role="status"><?=$notice?></p><?php endif; ?>
<?php if ($error): ?><p role="alert"><?=$error?></p><?php endif; ?>
<form method="post">
    <label for="email">Your email</label>
    <input type="email" id="email" name="email" autocomplete="email" required value="<?=htmlspecialchars($email, ENT_QUOTES, 'UTF-8')?>">
    <label for="message">Message</label>
    <textarea id="message" name="message" rows="6" maxlength="3000" required><?=htmlspecialchars($message, ENT_QUOTES, 'UTF-8')?></textarea>
    <input type="submit" value="Send message">
</form>
