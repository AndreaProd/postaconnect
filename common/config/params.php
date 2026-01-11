<?php

return [
    'adminEmail' => 'admin@example.com',
    'supportEmail' => 'support@example.com',
    'senderEmail' => 'noreply@example.com',
    'senderName' => 'Example.com mailer',
    // URL base del backend (usato per redirect post-login admin).
    // Adatta questo path al tuo setup (vhost, sottocartella, ecc.).
    'backendUrl' => '/postaconnect/prod/postaconnect/backend/web',
    'user.passwordResetTokenExpire' => 3600,
    'user.passwordMinLength' => 8,
];
