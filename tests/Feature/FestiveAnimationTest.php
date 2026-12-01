<?php

namespace Tests\Feature;

use App\Livewire\Admin\Festive\Index as FestiveIndex;
use App\Models\Setting;
use App\Models\User;
use App\Services\FestiveService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FestiveAnimationTest extends TestCase
{
    use RefreshDatabase;

    public function test_no_animation_by_default(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('data-festive=', false);
    }

    public function test_the_chosen_animation_and_message_are_rendered(): void
    {
        Setting::set('festive_theme', 'snow');
        Setting::set('festive_message', 'Joyeuses fêtes à tous');

        $this->get('/')
            ->assertOk()
            ->assertSee('data-festive="snow"', false)
            ->assertSee('data-festive-toggle', false)
            ->assertSee('Joyeuses fêtes à tous');
    }

    public function test_the_animation_only_shows_inside_its_period(): void
    {
        Setting::set('festive_theme', 'confetti');
        Setting::set('festive_message', 'Bonne année');
        Setting::set('festive_start', now()->addDays(2)->toDateString());
        Setting::set('festive_end', now()->addDays(10)->toDateString());

        // Pas encore commencée
        $this->get('/')
            ->assertOk()
            ->assertDontSee('data-festive=', false)
            ->assertDontSee('Bonne année');

        // En cours (bornes incluses)
        $this->travelTo(now()->addDays(10));
        app(FestiveService::class)->forget(); // le résultat est mémorisé par requête
        $this->get('/')->assertSee('data-festive="confetti"', false);

        // Terminée
        $this->travelTo(now()->addDay());
        app(FestiveService::class)->forget();
        $this->get('/')->assertDontSee('data-festive=', false);
    }

    public function test_an_unknown_theme_is_ignored(): void
    {
        Setting::set('festive_theme', 'fireworks-not-supported');

        $this->get('/')
            ->assertOk()
            ->assertDontSee('data-festive=', false);
    }

    public function test_an_admin_can_configure_the_animation(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        Livewire::test(FestiveIndex::class)
            ->set('festive_theme', 'hearts')
            ->set('festive_message', 'Bonne Saint-Valentin')
            ->set('festive_start', '2027-02-10')
            ->set('festive_end', '2027-02-14')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('hearts', Setting::get('festive_theme'));
        $this->assertSame('2027-02-14', Setting::get('festive_end'));

        // Thème inconnu ou période inversée : refusé
        Livewire::test(FestiveIndex::class)
            ->set('festive_theme', 'explosion')
            ->call('save')
            ->assertHasErrors('festive_theme');

        Livewire::test(FestiveIndex::class)
            ->set('festive_start', '2027-02-14')
            ->set('festive_end', '2027-02-10')
            ->call('save')
            ->assertHasErrors('festive_end');
    }
    public function test_the_admin_page_is_reserved_to_admins_and_can_switch_the_animation_off(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => false]));
        $this->get('/admin/animations')->assertForbidden();

        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $this->get('/admin/animations')
            ->assertOk()
            ->assertSee('Animations festives')
            ->assertSee('Désactivée');

        Setting::set('festive_theme', 'snow');
        Setting::set('festive_message', 'Joyeuses fêtes');

        $this->get('/admin/animations')
            ->assertSee('Active en ce moment')
            ->assertSee('Désactiver maintenant');

        Livewire::test(FestiveIndex::class)->call('disable');

        $this->assertSame('none', Setting::get('festive_theme'));
        // Le message est conservé pour la prochaine fois
        $this->assertSame('Joyeuses fêtes', Setting::get('festive_message'));
    }
}
