<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->updateActivityPrompts();
        $this->updateTravelPrompts();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->revertActivityPrompts();
        $this->revertTravelPrompts();
    }

    protected function updateActivityPrompts(): void
    {
        $slugs = ['sightseeing', 'eating', 'wrestling'];

        $promptIds = DB::table('prompts')
            ->whereIn('slug', $slugs)
            ->pluck('id');

        if ($promptIds->isEmpty()) {
            return;
        }

        // Order: most specific first to avoid partial replacements
        DB::table('prompt_versions')
            ->whereIn('prompt_id', $promptIds)
            ->update([
                'content' => DB::raw("REPLACE(REPLACE(REPLACE(REPLACE(content,
                    '{{ \$city->state->country->name }}', '{{ \$countryName }}'),
                    '{{ \$city->state->name }}', '{{ \$stateName }}'),
                    '{{ \$city->name }}', '{{ \$cityName }}'),
                    '@if(\$date)', '@if(isset(\$date) && \$date)')"),
            ]);
    }

    protected function updateTravelPrompts(): void
    {
        $slugs = ['travel-domestic-japan', 'travel-international'];

        $promptIds = DB::table('prompts')
            ->whereIn('slug', $slugs)
            ->pluck('id');

        if ($promptIds->isEmpty()) {
            return;
        }

        // Order: most specific first
        DB::table('prompt_versions')
            ->whereIn('prompt_id', $promptIds)
            ->update([
                'content' => DB::raw("REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(content,
                    '{{ \$startCity->state->country->name }}', '{{ \$startCountryName }}'),
                    '{{ \$startCity->state->name }}', '{{ \$startStateName }}'),
                    '{{ \$startCity->name }}', '{{ \$startCityName }}'),
                    '{{ \$endCity->state->country->name }}', '{{ \$endCountryName }}'),
                    '{{ \$endCity->state->name }}', '{{ \$endStateName }}'),
                    '{{ \$endCity->name }}', '{{ \$endCityName }}')"),
            ]);
    }

    protected function revertActivityPrompts(): void
    {
        $slugs = ['sightseeing', 'eating', 'wrestling'];

        $promptIds = DB::table('prompts')
            ->whereIn('slug', $slugs)
            ->pluck('id');

        if ($promptIds->isEmpty()) {
            return;
        }

        DB::table('prompt_versions')
            ->whereIn('prompt_id', $promptIds)
            ->update([
                'content' => DB::raw("REPLACE(REPLACE(REPLACE(REPLACE(content,
                    '{{ \$countryName }}', '{{ \$city->state->country->name }}'),
                    '{{ \$stateName }}', '{{ \$city->state->name }}'),
                    '{{ \$cityName }}', '{{ \$city->name }}'),
                    '@if(isset(\$date) && \$date)', '@if(\$date)')"),
            ]);
    }

    protected function revertTravelPrompts(): void
    {
        $slugs = ['travel-domestic-japan', 'travel-international'];

        $promptIds = DB::table('prompts')
            ->whereIn('slug', $slugs)
            ->pluck('id');

        if ($promptIds->isEmpty()) {
            return;
        }

        DB::table('prompt_versions')
            ->whereIn('prompt_id', $promptIds)
            ->update([
                'content' => DB::raw("REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(content,
                    '{{ \$startCountryName }}', '{{ \$startCity->state->country->name }}'),
                    '{{ \$startStateName }}', '{{ \$startCity->state->name }}'),
                    '{{ \$startCityName }}', '{{ \$startCity->name }}'),
                    '{{ \$endCountryName }}', '{{ \$endCity->state->country->name }}'),
                    '{{ \$endStateName }}', '{{ \$endCity->state->name }}'),
                    '{{ \$endCityName }}', '{{ \$endCity->name }}')"),
            ]);
    }
};
