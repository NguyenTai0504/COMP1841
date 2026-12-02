<section class="narrow"><a class="back" href="index.php">← Question board</a>
    <h1>Contact the administrator</h1>
    <p class="intro">Send a private message about a forum entry or a problem using the site.</p>
    <?php if ($settings['mode'] === 'local'): ?><p class="mail-note">On this demo, messages go to the administrator’s local mailbox.</p><?php endif; ?>
    <?php if ($settings['mode'] === 'capture'): ?><p class="mail-note">On this demo, XAMPP captures the administrator’s email on this computer.</p><?php endif; ?>
    <?php require __DIR__ . '/errors.html.php'; ?>
    <?php if ($deliveryError): ?><p role="alert" class="errors"><?=h($deliveryError)?></p><?php endif; ?>
    <form method="post" class="panel form">
        <input type="hidden" name="token" value="<?=h($_SESSION['form_token'])?>">
        <label for="email">Your email</label>
        <input type="email" autocomplete="email" id="email" name="email" maxlength="254" required value="<?=h($email)?>"<?=fieldState($errors, 'email')?>>
        <label for="message">Message</label>
        <textarea id="message" name="message" rows="6" maxlength="3000" required<?=fieldState($errors, 'message')?>><?=h($message)?></textarea>
        <div class="actions"><button>Send message</button></div>
    </form>
</section>
