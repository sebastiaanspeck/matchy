<?php

namespace Tests\Feature;

use App\Contracts\FootballApiProviderInterface;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FixtureDetailsTest extends TestCase
{
    public function test_fixture_details_render_for_every_device_type(): void
    {
        config(['football-api.provider' => 'api-football']);
        $this->app->forgetInstance(FootballApiProviderInterface::class);

        $fixture = [
            'fixture' => ['id' => 1, 'date' => '2026-01-01T12:00:00+00:00', 'status' => ['short' => 'FT', 'elapsed' => 90], 'venue' => ['id' => 1, 'name' => 'Arena', 'city' => 'Town']],
            'league' => ['id' => 39, 'name' => 'Premier League', 'round' => 'Regular Season - 1', 'season' => 2025],
            'teams' => ['home' => ['id' => 10, 'name' => 'Home FC'], 'away' => ['id' => 11, 'name' => 'Away United']],
            'goals' => ['home' => 2, 'away' => 1],
            'score' => ['penalty' => ['home' => null, 'away' => null]],
        ];

        Http::fake([
            '*/fixtures/events*' => Http::response(['response' => []]),
            '*/fixtures/lineups*' => Http::response(['response' => [
                ['team' => ['id' => 10], 'formation' => '4-4-2', 'coach' => ['id' => 1, 'name' => 'Coach'], 'startXI' => [['player' => ['id' => 5, 'name' => 'Player', 'number' => 9]]], 'substitutes' => []],
            ]]),
            '*/fixtures/statistics*' => Http::response(['response' => [
                ['team' => ['id' => 10], 'statistics' => [['type' => 'Total Shots', 'value' => 10]]],
                ['team' => ['id' => 11], 'statistics' => [['type' => 'Total Shots', 'value' => 5]]],
            ]]),
            '*/fixtures/headtohead*' => Http::response(['response' => []]),
            '*/fixtures*' => Http::response(['response' => [$fixture]]),
        ]);

        $agents = [
            'desktop' => 'Mozilla/5.0 (X11; Linux x86_64) Chrome/120 Safari/537.36',
            'phone' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_0 like Mac OS X) AppleWebKit/605.1.15 Version/16.0 Mobile/15E148 Safari/604.1',
            'tablet' => 'Mozilla/5.0 (iPad; CPU OS 16_0 like Mac OS X) AppleWebKit/605.1.15 Version/16.0 Mobile/15E148 Safari/604.1',
        ];

        foreach ($agents as $name => $agent) {
            $this->withHeaders(['User-Agent' => $agent])->get('/fixtures/1')
                ->assertOk()
                ->assertSee('Home FC');
        }
    }
}
