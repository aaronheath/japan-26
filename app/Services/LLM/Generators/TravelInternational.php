<?php

namespace App\Services\LLM\Generators;

use App\Models\DayTravel;

class TravelInternational extends BaseLlmGenerator
{
    protected DayTravel $travel;

    public function travel(DayTravel $travel)
    {
        $this->travel = $travel;

        return $this;
    }

    protected function syncToModels(): array
    {
        return [$this->travel];
    }

    protected function promptSlug(): string
    {
        return 'travel-international';
    }

    public static function promptArgDefinitions(): array
    {
        return [
            ['variable' => 'startCityName', 'description' => 'Name of the departure city', 'example' => 'Melbourne'],
            ['variable' => 'startStateName', 'description' => 'State/prefecture of the departure city', 'example' => 'Victoria'],
            ['variable' => 'startCountryName', 'description' => 'Country of the departure city', 'example' => 'Australia'],
            ['variable' => 'endCityName', 'description' => 'Name of the destination city', 'example' => 'Tokyo'],
            ['variable' => 'endStateName', 'description' => 'State/prefecture of the destination city', 'example' => 'Tokyo'],
            ['variable' => 'endCountryName', 'description' => 'Country of the destination city', 'example' => 'Japan'],
            ['variable' => 'overnight', 'description' => 'Whether travel is overnight (boolean)', 'example' => 'true'],
            ['variable' => 'date', 'description' => 'Date of travel (YYYY-MM-DD format)', 'example' => '2026-04-15'],
        ];
    }

    protected function promptArgs(): array
    {
        return [
            'startCityName' => $this->travel->startCity->name,
            'startStateName' => $this->travel->startCity->state->name,
            'startCountryName' => $this->travel->startCity->state->country->name,
            'endCityName' => $this->travel->endCity->name,
            'endStateName' => $this->travel->endCity->state->name,
            'endCountryName' => $this->travel->endCity->state->country->name,
            'overnight' => $this->travel->overnight,
            'date' => $this->travel->day->date->toDateString(),
        ];
    }
}
