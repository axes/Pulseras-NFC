<?php
namespace App\Core;

class Helpers
{
    public static function qrUrl(string $url, int $size = 200): string
    {
        return 'https://api.qrserver.com/v1/create-qr-code/?size='
             . $size . 'x' . $size
             . '&data=' . urlencode($url);
    }
}
