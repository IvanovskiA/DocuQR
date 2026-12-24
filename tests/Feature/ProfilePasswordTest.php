<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfilePasswordTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $database = (string) DB::connection()->getDatabaseName();

        if ($database !== 'docuqr_testing') {
            $this->markTestSkipped('Profile password tests must use the docuqr_testing database.');
        }
    }

    public function test_empty_password_fields_do_not_change_the_password(): void
    {
        $user = User::factory()->create([
            'name' => 'Ана',
            'email' => 'ana@example.com',
        ]);

        $response = $this->actingAs($user)->post('/profile', [
            'name' => 'Ана Петрова',
            'email' => 'ana@example.com',
            'password' => '',
            'password_confirmation' => '',
        ]);

        $response->assertRedirect(route('gentelella.profile'));

        $user->refresh();

        $this->assertSame('Ана Петрова', $user->name);
        $this->assertTrue(Hash::check('password', $user->password));
    }

    public function test_matching_valid_passwords_change_the_password(): void
    {
        $user = User::factory()->create([
            'email' => 'ana@example.com',
        ]);

        $response = $this->actingAs($user)->post('/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'password' => 'novaLozinka1',
            'password_confirmation' => 'novaLozinka1',
        ]);

        $response->assertRedirect(route('gentelella.profile'));

        $user->refresh();

        $this->assertTrue(Hash::check('novaLozinka1', $user->password));
        $this->assertFalse(Hash::check('password', $user->password));
    }

    public function test_old_password_stops_working_and_new_password_works_after_change(): void
    {
        $user = User::factory()->create([
            'email' => 'ana@example.com',
        ]);

        $this->actingAs($user)->post('/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'password' => 'novaLozinka1',
            'password_confirmation' => 'novaLozinka1',
        ]);

        $this->post('/logout');

        $this->post('/login', [
            'email' => 'ana@example.com',
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post('/login', [
            'email' => 'ana@example.com',
            'password' => 'novaLozinka1',
        ])->assertRedirect(route('gentelella.index'));

        $this->assertAuthenticatedAs($user->fresh());
    }

    public function test_mismatched_passwords_are_not_saved(): void
    {
        $user = User::factory()->create([
            'email' => 'ana@example.com',
        ]);

        $response = $this->actingAs($user)->from('/profile')->post('/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'password' => 'novaLozinka1',
            'password_confirmation' => 'novaLozinka2',
        ]);

        $response->assertRedirect('/profile');
        $response->assertSessionHasErrors('password');

        $user->refresh();

        $this->assertTrue(Hash::check('password', $user->password));
    }

    public function test_password_shorter_than_eight_characters_is_not_saved(): void
    {
        $user = User::factory()->create([
            'email' => 'ana@example.com',
        ]);

        $response = $this->actingAs($user)->from('/profile')->post('/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'password' => 'kratka',
            'password_confirmation' => 'kratka',
        ]);

        $response->assertRedirect('/profile');
        $response->assertSessionHasErrors('password');

        $user->refresh();

        $this->assertTrue(Hash::check('password', $user->password));
    }

    public function test_password_without_confirmation_is_rejected(): void
    {
        $user = User::factory()->create([
            'email' => 'ana@example.com',
        ]);

        $response = $this->actingAs($user)->from('/profile')->post('/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'password' => 'novaLozinka1',
            'password_confirmation' => '',
        ]);

        $response->assertRedirect('/profile');
        $response->assertSessionHasErrors('password');

        $user->refresh();

        $this->assertTrue(Hash::check('password', $user->password));
    }

    public function test_confirmation_without_password_is_rejected(): void
    {
        $user = User::factory()->create([
            'email' => 'ana@example.com',
        ]);

        $response = $this->actingAs($user)->from('/profile')->post('/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'password' => '',
            'password_confirmation' => 'novaLozinka1',
        ]);

        $response->assertRedirect('/profile');
        $response->assertSessionHasErrors('password');

        $user->refresh();

        $this->assertTrue(Hash::check('password', $user->password));
    }
}
