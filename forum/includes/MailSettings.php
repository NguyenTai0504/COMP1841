<?php
// Use "mail" with a real administrator and your configured XAMPP mail transport for live delivery.
return [
    'mode' => getenv('COMP1841_MAIL_MODE') ?: 'local',
    'administrator' => getenv('COMP1841_ADMIN_EMAIL') ?: 'administrator@campus.example',
    'sender' => getenv('COMP1841_FROM_EMAIL') ?: 'forum@campus.example',
    'outbox' => getenv('COMP1841_OUTBOX') ?: sys_get_temp_dir() . '/comp1841-local-mail',
];
