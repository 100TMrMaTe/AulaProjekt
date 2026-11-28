<?php
return [
    'domains' => [
        'regemail'      => 'https://'.$_SERVER['SERVER_NAME'].'/suc_reg/index.html?email_token=',
        'passwordemail' => 'https://'.$_SERVER['SERVER_NAME'].'/forgot/index.html?token=',
    ],
    'admin' => [
        'id' => 96,
    ],
    'mail' => [
        'username' => 'email',
        'password' => '', // ideálisan .env-ből
        'from'     => '',
    ],
    'db' => [
        'host' => 'localhost',
        'dbname' => 'projekt',
        'username' => 'root',
        'password' => 'admin',
    ],
];
