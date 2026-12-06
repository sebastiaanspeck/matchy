<?php

namespace Tests\Feature;

use App\Http\Controllers\SoccerAPI\SoccerAPIController;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use ReflectionMethod;
use Tests\TestCase;

class HardeningTest extends TestCase
{
    public function test_non_numeric_ids_are_rejected_before_reaching_controllers(): void
    {
        foreach (['/update_favorite_teams/1,2', '/update_favorite_leagues/abc', '/teams/abc', '/leagues/x', '/fixtures/y'] as $url) {
            $this->get($url)->assertNotFound();
        }
    }

    public function test_number_of_matches_is_clamped(): void
    {
        $method = new ReflectionMethod(SoccerAPIController::class, 'getNumberOfMatches');

        $cases = ['0' => 1, '-5' => 1, '7' => 7, '100000' => 100, 'abc' => 10, '' => 10];
        foreach ($cases as $input => $expected) {
            $request = Request::create('/x', 'GET', ['matches' => (string) $input]);
            $this->assertSame($expected, $method->invoke(null, $request), "matches={$input}");
        }

        $this->assertSame(10, $method->invoke(null, Request::create('/x')));
        $this->assertSame(10, $method->invoke(null, Request::create('/x', 'GET', ['matches' => ['1']])));
    }

    public function test_date_parameter_is_validated(): void
    {
        $controller = app(SoccerAPIController::class);
        $today = Carbon::now()->toDateString();

        $this->assertSame('2026-03-01', $controller->getDateFromRequest(Request::create('/x', 'GET', ['date' => '2026-03-01'])));

        foreach (['../..', 'x?include=1', '2026-13-45', '2026-3-1', '2026-03-01 10:00'] as $bad) {
            $this->assertSame($today, $controller->getDateFromRequest(Request::create('/x', 'GET', ['date' => $bad])), $bad);
        }

        $this->assertSame($today, $controller->getDateFromRequest(Request::create('/x', 'GET', ['date' => ['2026-03-01']])));
    }

    public function test_api_token_is_redacted_from_log_text(): void
    {
        $method = new ReflectionMethod(SoccerAPIController::class, 'redactSecrets');
        $text = 'Client error: `GET https://api.sportmonks.com/v3/football/leagues?api_token=SECRET123&include=x` resulted in 403';

        $redacted = $method->invoke(null, $text);

        $this->assertStringNotContainsString('SECRET123', $redacted);
        $this->assertStringContainsString('api_token=[redacted]&include=x', $redacted);
    }

    public function test_team_logo_only_probes_known_https_hosts(): void
    {
        $unknown = '/images/team_logos/16/Unknown.png';

        $this->assertSame($unknown, SoccerAPIController::getTeamLogo('http://127.0.0.1/logo.png', 16, 16));
        $this->assertSame($unknown, SoccerAPIController::getTeamLogo('https://evil.example/cdn.sportmonks.com/a.png', 16, 16));
        $this->assertSame($unknown, SoccerAPIController::getTeamLogo('file:///etc/passwd', 16, 16));
        $this->assertSame($unknown, SoccerAPIController::getTeamLogo(null, 16, 16));
    }

    public function test_team_logo_probe_result_is_cached(): void
    {
        $url = 'https://sportmonks.gumlet.io/images/team.png?height=16&width=16';
        $unknown = '/images/team_logos/16/Unknown.png';

        // A cached outcome is used without touching the network.
        Cache::put('team-logo:'.sha1($url), true, 60);
        $this->assertSame($url, SoccerAPIController::getTeamLogo('https://cdn.sportmonks.io/images/team.png', 16, 16));

        Cache::put('team-logo:'.sha1($url), false, 60);
        $this->assertSame($unknown, SoccerAPIController::getTeamLogo('https://cdn.sportmonks.io/images/team.png', 16, 16));
    }
}
