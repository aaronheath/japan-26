<?php

namespace App\Http\Controllers\Manage;

use App\Enums\DayActivities;
use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\StoreDayActivityRequest;
use App\Http\Requests\Manage\UpdateDayActivityRequest;
use App\Models\City;
use App\Models\Day;
use App\Models\DayActivity;
use App\Models\Project;
use App\Models\Venue;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class DayActivityManagementController extends Controller
{
    public function index(Project $project): Response
    {
        $latestVersion = $project->latestVersion();

        $days = $latestVersion
            ? $latestVersion->days()
                ->with(['activities.venue.city.state', 'activities.city.state'])
                ->orderBy('number')
                ->get()
                ->map(fn (Day $day) => [
                    'id' => $day->id,
                    'number' => $day->number,
                    'date' => $day->date->format('Y-m-d'),
                    'activities' => $day->activities->map(fn (DayActivity $activity) => [
                        'id' => $activity->id,
                        'type' => $activity->type->value,
                        'venue_id' => $activity->venue_id,
                        'city_id' => $activity->city_id,
                        'venue_name' => $activity->venue?->name,
                        'city_name' => $activity->city->name ?? $activity->venue?->city->name,
                        'state_name' => $activity->city->state->name ?? $activity->venue?->city->state?->name,
                    ])->all(),
                ])
            : collect();

        return Inertia::render('manage/project/activities', [
            'project' => ['id' => $project->id, 'name' => $project->name],
            'days' => $days,
            'cities' => City::query()->with('state')->orderBy('name')->get()->map(fn (City $city) => [
                'id' => $city->id,
                'name' => $city->name,
                'state_name' => $city->state?->name,
            ]),
            'venues' => Venue::query()->with('city.state')->orderBy('name')->get()->map(fn (Venue $venue) => [
                'id' => $venue->id,
                'name' => $venue->name,
                'city_name' => $venue->city->name,
                'state_name' => $venue->city->state?->name,
            ]),
            'activityTypes' => collect(DayActivities::cases())->map(fn (DayActivities $type) => [
                'value' => $type->value,
                'label' => ucfirst($type->value),
            ]),
        ]);
    }

    public function store(StoreDayActivityRequest $request, Project $project): RedirectResponse
    {
        DayActivity::create($request->validated());

        return back();
    }

    public function update(UpdateDayActivityRequest $request, Project $project, DayActivity $activity): RedirectResponse
    {
        $activity->update($request->validated());

        return back();
    }

    public function destroy(Project $project, DayActivity $activity): RedirectResponse
    {
        $activity->delete();

        return back();
    }
}
