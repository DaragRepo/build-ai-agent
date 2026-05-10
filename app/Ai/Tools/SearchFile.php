<?php

namespace App\Ai\Tools;

use Override;

class SearchFile implements Tool
{

    #[Override]
    public function definition(): array
    {
        return [
            'type' => 'function',
            'name' => 'search_file',
            'description' => 'Search for a regular expression pattern within a file, relative to the project root. Returns matching lines prefixed with their line numbers.',
            'parameters' => [
                'type' => 'object',
                'properties' => [
                    'path' => [
                        'type' => 'string',
                        'description' => 'The relative path to the file from the project root.'
                    ],
                    'pattern' => [
                        'type' => 'string',
                        'description' => 'The regular expression pattern to search for (without delimiters).'
                    ]
                ],
                'required' => ['path', 'pattern'],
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

        $regex = '/' . str_replace('/', '\/', $arguments['pattern']) . '/';

        $lines = preg_split('/\r\n|\r|\n/', $contents);
        $matches = [];

        foreach ($lines as $index => $line) {
            $result = @preg_match($regex, $line);
            if ($result === false) {
                return "Error: Invalid regular expression '{$arguments['pattern']}'.";
            }
            if ($result === 1) {
                $matches[] = ($index + 1) . ': ' . $line;
            }
        }

        if (empty($matches)) {
            return "No matches found for pattern '{$arguments['pattern']}' in '{$arguments['path']}'.";
        }

        return implode("\n", $matches);
    }
}
