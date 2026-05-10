<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

use function Laravel\Prompts\spin;
use function Laravel\Prompts\text;

class ChatCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'chat';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Receive an AI response.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $prompt = text('what is on your mind?', required: true);

        $response = spin(
            fn() => $this->runModel($prompt),
            'Hmm.... thinking about that.'
        );

        $this->info($response['output'][0]['content'][0]['text']);
    }

    public function runModel(string $prompt)
    {
        return Http::withToken(config('services.openai.key'))
            ->post('https://api.openai.com/v1/responses', [
                'model' => 'gpt-5.4-nano',
                'instructions' => 'You are a helpful assistant.',
                'input' => [
                    ['role' => 'user', 'content' => $prompt]
                ]
            ])
            ->throw()
            ->json();
    }
}
