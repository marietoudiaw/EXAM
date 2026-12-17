<?php

namespace App\Services;

class ReferenceService
{
    public function generate(int $index, string $prefix = 'SB'): string
    {
        return sprintf('%s-%03d', strtoupper($prefix), $index);
    }
}
