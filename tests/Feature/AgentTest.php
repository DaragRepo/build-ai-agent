<?php

use App\Ai\Agents\Agent;

test('it prepares the agent instructions', function () {
    $agent  = new Agent();

    expect($agent->instructions())
        ->toBe('You are a helpful AI assistant.');
});


test('it optionally loads LARY.md guidelines', function () {
    $agent  = new Agent();

    $guidelines = base_path('LARY.md');

    file_put_contents($guidelines, ' - Use Pest instead dof PHPUnit.');

    expect($agent->instructions())
        ->toContain('You are a helpful AI assistant.');

    @unlink($guidelines);
});
