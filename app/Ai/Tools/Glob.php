<?php

namespace App\Ai\Tools;

use Override;

class Glob implements Tool
{

    #[Override]
    public function definition(): array
    {
        return [
            'type' => 'function',
            'name' => 'glob',
            'description' => 'Find files matching a glob pattern, relative to the project root. Supports wildcards (*, ?, [abc]) and recursive matching with **.',
            'parameters' => [
                'type' => 'object',
                'properties' => [
                    'pattern' => [
                        'type' => 'string',
                        'description' => 'The glob pattern to match files against, e.g. "app/**/*.php" or "*.json".'
                    ]
                ],
                'required' => ['pattern'],
                'additionalProperties' => false
            ],
            'strict' => true
        ];
    }

    #[Override]
    public function use(array $arguments = []): string
    {
        $pattern = $arguments['pattern'];
        $base = base_path();
        $fullPattern = $base . DIRECTORY_SEPARATOR . $pattern;

        $matches = $this->expandGlob($fullPattern);

        if (empty($matches)) {
            return "No files matched the pattern '{$pattern}'.";
        }

        $relative = array_map(
            fn($file) => ltrim(str_replace($base, '', $file), DIRECTORY_SEPARATOR . '/'),
            $matches
        );

        sort($relative);

        return implode("\n", $relative);
    }

    private function expandGlob(string $pattern): array
    {
        if (!str_contains($pattern, '**')) {
            return array_filter(glob($pattern, GLOB_BRACE) ?: [], 'is_file');
        }

        [$prefix, $suffix] = explode('**', $pattern, 2);
        $prefix = rtrim($prefix, '/\\');
        $suffix = ltrim($suffix, '/\\');

        $results = [];
        $directories = $this->collectDirectories($prefix);

        foreach ($directories as $directory) {
            $sub = $directory . DIRECTORY_SEPARATOR . $suffix;
            $results = array_merge($results, $this->expandGlob($sub));
        }

        return array_values(array_unique($results));
    }

    private function collectDirectories(string $root): array
    {
        if (!is_dir($root)) {
            return [];
        }

        $directories = [$root];
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $item) {
            if ($item->isDir()) {
                $directories[] = $item->getPathname();
            }
        }

        return $directories;
    }
}
