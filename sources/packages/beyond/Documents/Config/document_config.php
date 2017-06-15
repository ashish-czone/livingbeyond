<?php

return [
    // allowed_file_size must be in MB
    'user_allowed_file_size' => '75',
    'thumbnails' => [
        'SMALL_IMAGE' => [
        'width' => 150,
        'height' => 150
        ]
    ],

    'MAIL_DRIVER'   =>  'smtp',
    'MAIL_HOST' =>  'smtp.gmail.com',
    'MAIL_USERNAME' =>  'dox-e@livingbeyond.in',
    'MAIL_PASSWORD' =>  'amit@fin1',
    'MAIL_PRETEND'  =>  false,
    'MAIL_PORT' =>  587,
    'MAIL_ENCRYPTION'   =>  'tls',
    'from_name' =>  'Living Beyond'
];