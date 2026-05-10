<?php

namespace App\Ai\Tools;

use Override;

class CurrentTime implements Tool
{
    #[Override]
    public function definition(): array
    {
        return  [
            'type' => 'function',
            'name' => 'get_current_time',
            'description' => 'Get the current server time as an ISO 8601 string.'
        ];
    }

    #[Override]
    public function use(array $arguments = [])
    {
        return now()->toIso8601String();
    }
}
