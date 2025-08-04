<?php

return [
    'nm_errors' => [
        'handle_types' => [
            E_ERROR,
            E_PARSE,
            E_CORE_ERROR,
            E_COMPILE_ERROR,
            E_USER_ERROR,
            E_RECOVERABLE_ERROR,
        ],
        'view' => [
            'html_template' => __DIR__.'/../view/template.php',
            'mail_template' => __DIR__.'/../view/mail/template.php',
        ],
        'report' => [
            'send' => true,
            'email' => 'support@nomonday.pl',
            'subject' => 'ERROR on %s: type %s',
        ],
    ],
];
