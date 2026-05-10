<?php

namespace App\Ai\Tools;

use Override;

class WriteFile implements Tool
{

    #[Override]
    public function definition(): array
    {
        return [
            'type' => 'function',
            'name' => 'write_file',
            'description' => 'Write content to a file, relative to the project root. Creates the file (and any missing parent directories) if it does not exist, or overwrites it if it does.',
            'parameters' => [
                'type' => 'object',
                'properties' => [
                    'path' => [
                        'type' => 'string',
                        'description' => 'The relative path to the file from the project root.'
                    ],
                    'content' => [
                        'type' => 'string',
                        'description' => 'The full content to write to the file.'
                    ]
                ],
                'required' => ['path', 'content'],
                'additionalProperties' => false
            ],
            'strict' => true
        ];
    }

    #[Override]
    public function use(array $arguments = []): string
    {
        $path = base_path($arguments['path']);
        $directory = dirname($path);

        if (!is_dir($directory) && !mkdir($directory, 0777, true) && !is_dir($directory)) {
            return "Error: Failed to create directory '{$directory}'.";
        }

        $bytes = file_put_contents($path, $arguments['content']);

        if ($bytes === false) {
            return "Error: Failed to write to file at path '{$arguments['path']}'.";
        }

        return "Successfully wrote {$bytes} bytes to '{$arguments['path']}'.";
    }
}
