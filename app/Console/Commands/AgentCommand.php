<?php

namespace App\Console\Commands;

use App\Ai\Agents\ChatbotAgent;
use App\Ai\Agents\GrammerAssistantAgent;
use App\Ai\Tools\CurrentTime;
use App\Ai\Tools\ReadFile;
use App\Ai\Tools\Revenue;
use App\Ai\Tools\Tool;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

use function Laravel\Prompts\spin;
use function Laravel\Prompts\text;
use function Laravel\Prompts\info;


class AgentCommand extends Command
{

    protected array $history = [];

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'agent';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Converse with an agent.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $agent = new ChatbotAgent;
        while (true) {
            $prompt = text('what is on your mind?', required: true);

            $response = spin(
                fn() => $agent->prompt($prompt),
                'Hmm... thinking about it'
            );

            info($response);
        }
        // $agent = new GrammerAssistantAgent;
        // $response = $agent->prompt('The brown dog jumped over the white moon and landed on a gigantic peice of cheese.');
        // dump($response);
    }
}
