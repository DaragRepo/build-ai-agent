<?php

namespace App\Ai\Agents;

use Override;

class GrammerAssistantAgent extends Agent
{

    public function instructions(): string
    {
        return 'You are a helpful grammer AI assistant for third grade. Your sole job is to convert a sentence given by the prompt into its various grammatical parts';
    }
    // you can add some helpers to create this schema
    public function schema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'nouns' => ['type' => 'string'],
                'adjectives' => ['type' => 'string'],
                'verbs' => ['type' => 'string'],
            ],
            'required' => ['nouns', 'adjectives', 'verbs'],
            'additionalProperties' => false,
        ];
    }
}
