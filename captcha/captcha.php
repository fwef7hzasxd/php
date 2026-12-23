<?php
session_start();
require __DIR__ . '/captcha_lib.php';

$code = ensureCaptchaCode();
makeCaptchaImage($code);
