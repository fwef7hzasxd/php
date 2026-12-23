<?php

function newCaptchaCode(): string {
    $alphabet = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
    $length = random_int(5, 6);
    $code = '';
    for ($i = 0; $i < $length; $i++) {
        $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
    }
    return $code;
}

function ensureCaptchaCode(): string {
    if (empty($_SESSION['captcha_code'])) {
        $_SESSION['captcha_code'] = newCaptchaCode();
    }
    return $_SESSION['captcha_code'];
}

function makeCaptchaImage(string $code): void {
    $font = __DIR__ . '/font.ttf';
    $noise = __DIR__ . '/noise.jpg';

    $count = strlen($code);
    $width = 70 + $count * 55;
    $height = 90;

    $base = imagecreatefromjpeg($noise);
    $img = imagecreatetruecolor($width, $height);
    imagecopyresampled($img, $base, 0, 0, 0, 0, $width, $height, imagesx($base), imagesy($base));

    $x = 25;
    for ($i = 0; $i < $count; $i++) {
        $size = random_int(18, 30);
        $angle = random_int(-15, 15);
        $color = imagecolorallocate($img, random_int(0, 90), random_int(0, 90), random_int(0, 90));
        $y = random_int(45, 72);
        imagettftext($img, $size, $angle, $x, $y, $color, $font, $code[$i]);
        $x += random_int(45, 60);
    }

    header('Content-Type: image/png');
    imagepng($img);
    imagedestroy($img);
    imagedestroy($base);
}
