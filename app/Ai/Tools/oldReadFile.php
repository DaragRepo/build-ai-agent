<?php

namespace App\Ai\Tools;

use Override;

class ReadFile implements Tool
{

    #[Override]
    public function definition(): array
    {
        return [
            'type' => 'function',
            'name' => 'read_file',
            'description' => 'Read the content of a file, relative to the project root.',
            'parameters' => [
                'type' => 'object',
                'properties' => [
                    'path' => [
                        'type' => 'string',
                        'description' => 'The relative path to the file.'
                    ]
                ],
                'required' => ['path'],
                'additionalProperties' => false
            ],
            'strict' => true
        ];
    }

    #[Override]
    public function use(array $arguments = [])
    {
        return file_get_contents(
            base_path($arguments['path'])
        );
    }
}
