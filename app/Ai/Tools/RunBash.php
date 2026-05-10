<?php

namespace App\Ai\Tools;

use Override;
use Symfony\Component\Process\Process;

class RunBash implements Tool
{

    #[Override]
    public function definition(): array
    {
        return [
            'type' => 'function',
            'name' => 'run_bash',
            'description' => 'Run a shell command from the project root and return its combined stdout/stderr output along with the exit code.',
            'parameters' => [
                'type' => 'object',
                'properties' => [
                    'command' => [
                        'type' => 'string',
                        'description' => 'The shell command to execute.'
                    ]
                ],
                'required' => ['command'],
                'additionalProperties' => false
            ],
            'strict' => true
        ];
    }

    #[Override]
    public function use(array $arguments = []): string
    {
        $process = Process::fromShellCommandline(
            $arguments['command'],
            base_path()
        );

        $process->setTimeout(60);
        $process->run();

        $output = $process->getOutput() . $process->getErrorOutput();
        $exitCode = $process->getExitCode();

        if (trim($output) === '') {
            return "Exit code: {$exitCode}\n(no output)";
        }

        return "Exit code: {$exitCode}\n" . $output;
    }
}
