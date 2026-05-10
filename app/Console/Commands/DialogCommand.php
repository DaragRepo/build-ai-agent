<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

use function Laravel\Prompts\spin;
use function Laravel\Prompts\text;

class DialogCommand extends Command
{

    protected array $history = [];

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'dialog';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Converse with openai.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        while (true) {
            $prompt = text('what is on your mind?', required: true);

            $this->history[] = [
                'role' => 'user',
                'content' => $prompt
            ];

            $response = spin(
                fn() => $this->runModel(),
                'Hmm.... thinking about that.'
            );

            $this->history = [...$this->history, ...$response['output']];

            $this->info($response['output'][0]['content'][0]['text']);
        }
    }

    public function runModel()
    {
        return Http::withToken(config('services.openai.key'))
            ->post('https://api.openai.com/v1/responses', [
                'model' => 'gpt-5.4-nano',
                'instructions' => 'You are a helpful assistant.',
                'input' => $this->history
            ])
            ->throw()
            ->json();
    }
}
