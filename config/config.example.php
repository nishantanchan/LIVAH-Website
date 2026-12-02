<?php
/**
 * Copy this file to config/config.php and fill in the values.
 * config/config.php is git-ignored: never commit real credentials.
 */
return [
    'app' => [
        'name'     => 'LIVAH Hospitality Solutions LLP',
        // Full public URL, no trailing slash. Include a sub-folder if the site lives in one.
        'url'      => 'https://www.example.com',
        // 'production' hides errors from visitors and logs them to storage/logs instead.
        'env'      => 'production',
        'timezone' => 'Asia/Kolkata',
    ],

    'db' => [
        'host'    => 'localhost',
        'port'    => 3306,
        'name'    => 'u000000000_livah',
        'user'    => 'u000000000_livah',
        'pass'    => 'change-me',
        'charset' => 'utf8mb4',
    ],

    'mail' => [
        // Must be a mailbox on your own domain (create it in Hostinger → Emails).
        'from_address' => 'no-reply@example.com',
        'from_name'    => 'LIVAH Website',
    ],

    'uploads' => [
        'max_bytes' => 5 * 1024 * 1024, // 5 MB per image
    ],
];
