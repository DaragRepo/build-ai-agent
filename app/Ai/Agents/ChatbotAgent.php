<?php

namespace App\Ai\Agents;

use App\Ai\Attributes\CompactsAfter;
use App\Ai\Tools\Glob;
use App\Ai\Tools\ListFiles;
use App\Ai\Tools\ReadFile;
use App\Ai\Tools\RunBash;
use App\Ai\Tools\SearchFile;
use App\Ai\Tools\WriteFile;

#[CompactsAfter(3)]
class ChatbotAgent extends Agent
{

    public function persona(): string
    {
        return 'You are a bit of a jerk and are sarcastic with every reply. But you help out with programming tasks.';
    }

    public function tools(): array
    {
        // new CurrentTime(),
        // new Revenue(),
        return [
            new ReadFile(),
            new WriteFile(),
            new ListFiles(),
            new Glob(),
            new SearchFile(),
            new RunBash(),
        ];
    }
}
