<?php

if (! function_exists('mask_phone')) {
    function mask_phone(?string $phone, $visible = 2)
    {
        if (!$phone) return '';
        $len = mb_strlen($phone);
        if ($len <= $visible + 3) {
            return str_repeat('*', max(0, $len - $visible)) . mb_substr($phone, -$visible);
        }
        $start = mb_substr($phone, 0, 3);
        $end = mb_substr($phone, -$visible);
        $hiddenLen = $len - 3 - $visible;
        return $start . str_repeat('*', $hiddenLen) . $end;
    }
}
