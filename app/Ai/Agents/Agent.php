<?php

namespace App\Ai\Agents;

use App\Ai\Attributes\CompactsAfter;
use App\Ai\Tools\Tool;
use Illuminate\Support\Facades\Http;
use ReflectionClass;

use function Laravel\Prompts\info;

class Agent
{
    protected array $history = [];

    /**
     * Prepare the default instructions for the agent.
     */
    public function instructions()
    {
        $instructions = $this->persona();

        if (file_exists($guidelines = base_path('LARY.md'))) {
            $instructions .=  "\n\n ## Project Guidelines \n\n" . file_get_contents($guidelines);
        }

        return $instructions;
    }

    public function persona(): string
    {
        return 'You are a helpful AI assistant.';
    }

    public function prompt(string $prompt)
    {
        $this->maybeCompact();

        $this->history[] = [
            'role' => 'user',
            'content' => $prompt
        ];

        while (true) {
            $response = $this->runModel();

            $this->history = [...$this->history, ...$response['output']];

            $tool_calls = collect($response['output'])
                ->filter(fn($item) => $item['type'] === 'function_call');

            if ($tool_calls->isEmpty()) {
                // dump(json_decode($response['output'][0]['content'][0]['text'], associative: true));
                return $response['output'][0]['content'][0]['text'];
            }

            $tool_calls->each(function (array $call) {
                info('Running tool: ' . $call['name']);
                $this->runTool($call);
            });
        }
    }

    private function runTool(array $call)
    {
        foreach ($this->tools() as $tool) {
            if ($tool->definition()['name'] === $call['name']) {
                $result = $tool->use(json_decode($call['arguments'], associative: true));
                $this->history[] = [
                    'type' => 'function_call_output',
                    'call_id' => $call['call_id'],
                    'output' => (string) $result
                ];
            }
        }
    }

    public function messages(): array
    {
        return $this->history;
    }

    protected function schema(): array
    {
        return [];
    }

    protected function tools(): array
    {
        return [];
    }

    public function runModel()
    {
        return Http::withToken(config('services.openai.key'))
            ->post('https://api.openai.com/v1/responses', [
                'model' => 'gpt-5.4-nano',
                'instructions' => $this->instructions(),
                'input' => $this->history,
                'tools' => array_map(fn(Tool $tool) => $tool->definition(), $this->tools()),
                'text' => $this->schema() ? [
                    'format' => [
                        'type' => 'json_schema',
                        'name' => 'assistant_response',
                        'strict' => true,
                        'schema' => $this->schema()
                    ],
                ] : null
            ])
            ->throw()
            ->json();
    }

    protected function maybeCompact()
    {
        if ($this->shouldCompact()) {
            $this->compact();
        }
    }

    private function shouldCompact(): bool
    {
        return $this->getThreshold() < count($this->history);
    }

    private function compact()
    {
        $response = Http::withToken(config('services.openai.key'))
            ->post('https://api.openai.com/v1/responses', [
                'model' => 'gpt-5.4-nano',
                'instructions' => 'Summarize the following conversation history concisely. Preserve key facts, decisions, tool results, and unresolved questions. Omit pleasantries and redundant exchanges.',
                'input' => $this->history
            ])
            ->throw()
            ->json();

        $summary = $response['output'][0]['content'][0]['text'];

        $this->history = [
            [
                'role' => 'user',
                'content' => '[Earlier Conversation Summary]\n\n ' . $summary
            ]
        ];

        dump('Compacted conversation to:');
        dump($this->history);
    }

    private function getThreshold()
    {
        $attributes = (new ReflectionClass($this))->getAttributes(CompactsAfter::class);

        $config = $attributes
            ? $attributes[0]->newInstance()
            : new CompactsAfter(30);

        return $config->threshold;
    }
}
