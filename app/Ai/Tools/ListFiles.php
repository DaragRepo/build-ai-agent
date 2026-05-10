<?php

namespace App\Ai\Tools;

use Override;

class ListFiles implements Tool
{

    #[Override]
    public function definition(): array
    {
        return [
            'type' => 'function',
            'name' => 'list_files',
            'description' => 'List the files and directories within a given directory, relative to the project root.',
            'parameters' => [
                'type' => 'object',
                'properties' => [
                    'path' => [
                        'type' => 'string',
                        'description' => 'The relative path to the directory from the project root. Use "." for the project root.'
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

        if (!is_dir($path)) {
            return "Error: Directory does not exist at path '{$arguments['path']}'.";
        }

        $entries = scandir($path);

        if ($entries === false) {
            return "Error: Failed to list directory '{$arguments['path']}'.";
        }

        $results = [];
        foreach ($entries as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }
            $full = $path . DIRECTORY_SEPARATOR . $entry;
            $results[] = is_dir($full) ? $entry . '/' : $entry;
        }

        if (empty($results)) {
            return "Directory '{$arguments['path']}' is empty.";
        }

        return implode("\n", $results);
    }
}
