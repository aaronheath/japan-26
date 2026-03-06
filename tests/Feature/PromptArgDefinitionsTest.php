<?php

use App\Models\Prompt;
use App\Models\PromptVersion;
use App\Models\User;
use App\Services\LLM\Generators\BaseLlmGenerator;
use App\Services\LLM\Generators\Eating;
use App\Services\LLM\Generators\Sightseeing;
use App\Services\LLM\Generators\TravelDomestic;
use App\Services\LLM\Generators\TravelInternational;
use App\Services\LLM\Generators\Wrestling;

test('each generator returns valid promptArgDefinitions structure', function (string $generatorClass) {
    $definitions = $generatorClass::promptArgDefinitions();

    expect($definitions)->toBeArray()->not->toBeEmpty();

    foreach ($definitions as $definition) {
        expect($definition)->toHaveKeys(['variable', 'description', 'example'])
            ->and($definition['variable'])->toBeString()->not->toBeEmpty()
            ->and($definition['description'])->toBeString()->not->toBeEmpty()
            ->and($definition['example'])->toBeString()->not->toBeEmpty();
    }
})->with([
    'Sightseeing' => Sightseeing::class,
    'Eating' => Eating::class,
    'Wrestling' => Wrestling::class,
    'TravelDomestic' => TravelDomestic::class,
    'TravelInternational' => TravelInternational::class,
]);

test('activity generators define cityName, stateName, countryName, and date variables', function (string $generatorClass) {
    $definitions = $generatorClass::promptArgDefinitions();
    $variables = array_column($definitions, 'variable');

    expect($variables)->toContain('cityName', 'stateName', 'countryName', 'date');
})->with([
    'Sightseeing' => Sightseeing::class,
    'Eating' => Eating::class,
    'Wrestling' => Wrestling::class,
]);

test('travel generators define start/end city, state, country, overnight, and date variables', function (string $generatorClass) {
    $definitions = $generatorClass::promptArgDefinitions();
    $variables = array_column($definitions, 'variable');

    expect($variables)->toContain(
        'startCityName',
        'startStateName',
        'startCountryName',
        'endCityName',
        'endStateName',
        'endCountryName',
        'overnight',
        'date',
    );
})->with([
    'TravelDomestic' => TravelDomestic::class,
    'TravelInternational' => TravelInternational::class,
]);

test('argDefinitionsForSlug returns definitions for known slugs', function (string $slug) {
    $definitions = BaseLlmGenerator::argDefinitionsForSlug($slug);

    expect($definitions)->toBeArray()->not->toBeEmpty();
})->with([
    'sightseeing',
    'eating',
    'wrestling',
    'travel-domestic-japan',
    'travel-international',
]);

test('argDefinitionsForSlug returns empty array for unknown slugs', function (string $slug) {
    $definitions = BaseLlmGenerator::argDefinitionsForSlug($slug);

    expect($definitions)->toBeArray()->toBeEmpty();
})->with([
    'travel-agent-system',
    'nonexistent-slug',
]);

test('prompts index includes arg_definitions for each prompt', function () {
    $user = User::factory()->create();

    $prompt = Prompt::factory()->system()->create(['slug' => 'sightseeing']);

    $version = PromptVersion::factory()->create([
        'prompt_id' => $prompt->id,
        'version' => 1,
    ]);

    $prompt->update(['active_version_id' => $version->id]);

    $response = $this->actingAs($user)->get('/manage/prompts');

    $response->assertOk();
    $response->assertInertia(
        fn ($page) => $page
            ->component('manage/prompts')
            ->has('prompts.0.arg_definitions')
    );
});
