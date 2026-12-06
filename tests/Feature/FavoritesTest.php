<?php

namespace Tests\Feature;

use App\Http\Controllers\Filebase\FilebaseController;
use Tests\TestCase;

class FavoritesTest extends TestCase
{
    private string $path;

    private ?string $backup = null;

    protected function setUp(): void
    {
        parent::setUp();

        // The favorites live in a real file; keep the developer's data intact.
        $this->path = base_path('database/filebase/preferences.json');
        $this->backup = is_file($this->path) ? file_get_contents($this->path) : null;
        @unlink($this->path);
    }

    protected function tearDown(): void
    {
        if ($this->backup === null) {
            @unlink($this->path);
        } else {
            file_put_contents($this->path, $this->backup);
        }

        parent::tearDown();
    }

    public function test_favorites_cannot_be_changed_with_get(): void
    {
        $this->get('/update_favorite_teams/42')->assertStatus(405);
        $this->get('/update_favorite_leagues/42')->assertStatus(405);

        $this->assertSame([], FilebaseController::getField('favorite_teams'));
    }

    public function test_post_toggles_a_team_and_a_league(): void
    {
        $this->post('/update_favorite_teams/42')->assertRedirect();
        $this->post('/update_favorite_teams/7')->assertRedirect();
        $this->assertSame(['42', '7'], FilebaseController::getField('favorite_teams'));

        $this->post('/update_favorite_teams/42')->assertRedirect();
        $this->assertSame(['7'], FilebaseController::getField('favorite_teams'));

        $this->post('/update_favorite_leagues/501')->assertRedirect();
        $this->assertSame(['501'], FilebaseController::getField('favorite_leagues'));
    }

    public function test_post_with_a_non_numeric_id_is_rejected(): void
    {
        $this->post('/update_favorite_teams/1,2')->assertNotFound();
        $this->post('/update_favorite_leagues/abc')->assertNotFound();

        $this->assertSame([], FilebaseController::getField('favorite_teams'));
        $this->assertSame([], FilebaseController::getField('favorite_leagues'));
    }

    public function test_cookie_mode_keeps_favorites_per_visitor_and_leaves_the_shared_file_alone(): void
    {
        config(['favorites.storage' => 'cookie']);

        $this->post('/update_favorite_teams/42')
            ->assertRedirect()
            ->assertCookie('favorite_teams', '42');

        $this->assertFileDoesNotExist($this->path);
        $this->assertSame([], FilebaseController::getField('favorite_teams'));
    }

    public function test_the_number_of_favorites_is_capped(): void
    {
        config(['favorites.max_items' => 2]);

        foreach ([1, 2, 3] as $id) {
            $this->post("/update_favorite_teams/{$id}")->assertRedirect();
        }

        $this->assertSame(['1', '2'], FilebaseController::getField('favorite_teams'));
    }
}
