<?php

if (! function_exists('angka')) {
    /** Format angka gaya Indonesia: 1.250 */
    function angka(int|float|null $value): string
    {
        return number_format((float) $value, 0, ',', '.');
    }
}
