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
                        'description' => 'The relative path to the file from the project root.'
                    ]
                ],
                'required' => ['path'],
                'additionalProperties' => false
            ],
            'strict' => true
        ];
    }

    #[Override]
    public function use(array $arguments = []): string
    {
        $path = base_path($arguments['path']);

        if (!is_file($path)) {
            return "Error: File does not exist at path '{$arguments['path']}'.";
        }

        $contents = file_get_contents($path);

        if ($contents === false) {
            return "Error: Failed to read file at path '{$arguments['path']}'.";
        }

        return $contents;
    }
}
