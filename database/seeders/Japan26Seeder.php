<?php

namespace Database\Seeders;

use App\Enums\DayActivities;
use App\Models\City;
use App\Models\Project;
use App\Models\ProjectVersion;
use App\Models\Venue;
use Illuminate\Database\Seeder;

class Japan26Seeder extends Seeder
{
    protected Project $project;

    protected ProjectVersion $version;

    public function run(): void
    {
        $this->createProject();
        $this->createVersion();
        $this->createDays();
        $this->createDayTravel();
        $this->createDayActivities();
        $this->createDayAccommodations();
    }

    protected function createProject()
    {
        $this->project = Project::updateOrCreate(
            [
                'name' => 'Japan 2026',
            ],
            [
                'start_date' => '2026-08-01', // Saturday - Departure from Adelaide
                'end_date' => '2026-08-22', // Saturday - Arrival back in Adelaide
            ]
        );
    }

    protected function createVersion()
    {
        $this->version = $this->project->version()->create();
    }

    protected function createDays()
    {
        for ($i = 0; $i <= $this->project->duration(); $i++) {
            $this->version->days()->updateOrCreate(
                [
                    'number' => $i + 1,
                ],
                [
                    'date' => $this->project->start_date->copy()->addDays($i),
                ]
            );
        }
    }

    protected function createDayTravel(): void
    {
        $travelDays = [
            1 => [
                'start_city' => 'Adelaide',
                'end_city' => 'Ota City',
                'overnight' => false,
            ],
            22 => [
                'start_city' => 'Ota City',
                'end_city' => 'Adelaide',
                'overnight' => false,
            ],
        ];

        foreach ($travelDays as $dayNumber => $travel) {
            $startCity = City::where('name', $travel['start_city'])->first();
            $endCity = City::where('name', $travel['end_city'])->first();

            $this->version->days()->where('number', $dayNumber)->first()->travel()->updateOrCreate(
                [],
                [
                    'start_city_id' => $startCity->id,
                    'end_city_id' => $endCity->id,
                    'overnight' => $travel['overnight'],
                ]
            );
        }
    }

    protected function createDayActivities(): void
    {
        $activities = [
            1 => [
                ['type' => DayActivities::EATING, 'venue' => 'Hotel JAL City Haneda Tokyo'],
            ],
            15 => [
                ['type' => DayActivities::SIGHTSEEING, 'city' => 'Sumida City'],
                ['type' => DayActivities::EATING, 'venue' => 'APA Hotel & Resort Ryogoku Ekiame Tower'],
                ['type' => DayActivities::WRESTLING, 'venue' => 'Ryogoku Kokugikan Sumo Arena'],
            ],
            16 => [
                ['type' => DayActivities::SIGHTSEEING, 'city' => 'Sumida City'],
                ['type' => DayActivities::EATING, 'venue' => 'APA Hotel & Resort Ryogoku Ekiame Tower', 'city' => 'Sumida City'],
                ['type' => DayActivities::WRESTLING, 'venue' => 'Ryogoku Kokugikan Sumo Arena'],
            ],
        ];

        foreach ($activities as $dayNumber => $dayActivities) {
            $day = $this->version->days()->where('number', $dayNumber)->first();

            foreach ($dayActivities as $activity) {
                $venueId = isset($activity['venue']) ? Venue::where('name', $activity['venue'])->first()->id : null;
                $cityId = isset($activity['city']) ? City::where('name', $activity['city'])->first()->id : null;

                $day->activities()->updateOrCreate([
                    'type' => $activity['type'],
                    'venue_id' => $venueId,
                    'city_id' => $cityId,
                ]);
            }
        }
    }

    protected function createDayAccommodations(): void
    {
        $accommodations = [
            1 => 'Hotel JAL City Haneda Tokyo',
            15 => 'APA Hotel & Resort Ryogoku Ekiame Tower',
            16 => 'APA Hotel & Resort Ryogoku Ekiame Tower',
            21 => 'Hotel JAL City Haneda Tokyo',
        ];

        foreach ($accommodations as $dayNumber => $venueName) {
            $venue = Venue::where('name', $venueName)->first();

            $this->version->days()->where('number', $dayNumber)->first()->accommodation()->updateOrCreate(
                [],
                ['venue_id' => $venue->id]
            );
        }
    }
}
