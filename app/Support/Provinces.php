<?php

namespace App\Support;

class Provinces
{
    /**
     * @return list<string>
     */
    public static function all(): array
    {
        return [
            'Punjab',
            'Sindh',
            'Khyber Pakhtunkhwa',
            'Balochistan',
            'Gilgit-Baltistan',
            'Azad Jammu & Kashmir',
            'Islamabad Capital Territory',
        ];
    }
}
