<?php

namespace Tests\Feature;

use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PhoneAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_simulation_is_active_outside_the_native_shell(): void
    {
        Livewire::test(Register::class)->assertSet('simulate', true);
    }

    public function test_user_can_register_with_simulated_phone_verification(): void
    {
        Livewire::test(Register::class)
            ->set('name', 'Ada Lovelace')
            ->set('phone', '+15555550100')
            ->call('register')
            ->assertHasNoErrors()
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', [
            'name' => 'Ada Lovelace',
            'phone_number' => '+15555550100',
        ]);

        $user = User::firstWhere('phone_number', '+15555550100');
        $this->assertNotNull($user->phone_verified_at);
        $this->assertNotEmpty($user->pnv_token);
        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_phone_is_rejected_in_simulation(): void
    {
        Livewire::test(Register::class)
            ->set('name', 'Bad Number')
            ->set('phone', '5555550100') // missing +country code
            ->call('register')
            ->assertHasErrors('phone');

        $this->assertGuest();
    }

    public function test_duplicate_registration_is_blocked(): void
    {
        User::create([
            'name' => 'Existing User',
            'phone_number' => '+15555550100',
            'phone_verified_at' => now(),
        ]);

        $component = Livewire::test(Register::class)
            ->set('name', 'Someone Else')
            ->set('phone', '+15555550100')
            ->call('register');

        $this->assertStringContainsString('already exists', (string) $component->get('error'));
        $this->assertGuest();
        $this->assertSame(1, User::count());
    }

    public function test_existing_user_can_login_with_phone(): void
    {
        $user = User::create([
            'name' => 'Grace Hopper',
            'phone_number' => '+15555550111',
            'phone_verified_at' => now(),
        ]);

        Livewire::test(Login::class)
            ->set('phone', '+15555550111')
            ->call('login')
            ->assertHasNoErrors()
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_with_unknown_number_shows_error(): void
    {
        $component = Livewire::test(Login::class)
            ->set('phone', '+15555559999')
            ->call('login');

        $this->assertStringContainsString('No account found', (string) $component->get('error'));
        $this->assertGuest();
    }
}
