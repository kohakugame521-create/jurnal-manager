<?php
declare(strict_types=1);

// Ganti dengan URL Web App Apps Script kamu (atau baca dari environment variable)
define('APPS_SCRIPT_URL', getenv('APPS_SCRIPT_URL') ?: 'https://script.google.com/macros/s/AKfycbyGUtAdou2u-VjWeYiif02jiOKJupn8-Yc9BDTV3o7lKXsQs95qCUpLC-zLmIVfl6-3cA/exec');

// Opsional: token sederhana untuk membatasi akses proxy dari domain kamu sendiri
define('ALLOWED_ORIGIN', 'https://sites.google.com');
define('PROXY_SHARED_TOKEN', getenv('PROXY_SHARED_TOKEN') ?: '');
