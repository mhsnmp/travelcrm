<?php
use Morilog\Jalali\Jalalian;

require __DIR__ . '/vendor/autoload.php';

function convertToJalali($date)
{
    if (!$date) {
        return '';
    }

    $carbonDate = new DateTime($date);
    $jalaliDate = Jalalian::fromDateTime($carbonDate);
    return $jalaliDate->format('%Y/%m/%d');
}
