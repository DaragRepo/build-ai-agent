<?php

namespace App\Ai\Tools;

use Override;

class Revenue implements Tool
{

    #[Override]
    public function definition(): array
    {
        return [
            'type' => 'function',
            'name' => 'site_revenue',
            'description' => 'Get details about daily/monthly/quarterly/yearly revenue for the site.',
            'parameters' => [
                'type' => 'object',
                'properties' => [
                    'period' => [
                        'type' => 'string',
                        'enum' => ['daily', 'monthly', 'quarterly', 'yearly'],
                        'description' => 'The period of time to fetch revenue for.'
                    ]
                ],
                'required' => ['period'],
                'additionalProperties' => false
            ],
            'strict' => true
        ];
    }

    #[Override]
    public function use(array $arguments = []): string
    {
        $period = $arguments['period'];
        return [
            'daily' => 900,
            'monthly' => 3000,
            'quarterly' => 12000,
            'yearly' => 12000 * 4
        ][$period] ?? 'Unknown period';
    }
}
