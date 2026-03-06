<?php

namespace App\Services\LLM\Generators;

use App\Models\City;
use App\Models\DayActivity;

class Sightseeing extends BaseLlmGenerator
{
    protected DayActivity $activity;

    protected City $city;

    public function activity(DayActivity $activity): static
    {
        $this->activity = $activity;

        return $this;
    }

    public function city(City $city): static
    {
        $this->city = $city;

        return $this;
    }

    protected function syncToModels(): array
    {
        if (isset($this->city)) {
            return [$this->city];
        }

        return [$this->activity, $this->activity->useCity()];
    }

    protected function promptSlug(): string
    {
        return 'sightseeing';
    }

    public static function promptArgDefinitions(): array
    {
        return [
            ['variable' => 'cityName', 'description' => 'Name of the city', 'example' => 'Tokyo'],
            ['variable' => 'stateName', 'description' => 'Name of the state or prefecture', 'example' => 'Tokyo'],
            ['variable' => 'countryName', 'description' => 'Name of the country', 'example' => 'Japan'],
            ['variable' => 'date', 'description' => 'Date of the activity (YYYY-MM-DD format, may not be set)', 'example' => '2026-04-15'],
        ];
    }

    protected function promptArgs(): array
    {
        $city = isset($this->city) ? $this->city : $this->activity->useCity();

        $args = [
            'cityName' => $city->name,
            'stateName' => $city->state->name,
            'countryName' => $city->state->country->name,
        ];

        if (! isset($this->city)) {
            $args['date'] = $this->activity->day->date->toDateString();
        }

        return $args;
    }
}
