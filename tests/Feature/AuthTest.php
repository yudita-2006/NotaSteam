<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_can_be_rendered()
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Silakan masuk');
    }

    public function test_guest_is_redirected_to_login()
    {
        $this->get('/')->assertRedirect(route('login'));
    }

    public function test_owner_can_login()
    {
        $owner = User::factory()->owner()->create([
            'username' => 'owner-test',
            'password' => bcrypt('rahasia'),
        ]);

        $response = $this->post('/login', [
            'username' => 'owner-test',
            'password' => 'rahasia',
        ]);

        $response->assertRedirect(route('owner.dashboard'));
        $this->assertAuthenticatedAs($owner);
    }

    public function test_kasir_can_login()
    {
        $kasir = User::factory()->kasir()->create([
            'username' => 'kasir-test',
            'password' => bcrypt('rahasia'),
        ]);

        $response = $this->post('/login', [
            'username' => 'kasir-test',
            'password' => 'rahasia',
        ]);

        $response->assertRedirect(route('kasir.dashboard'));
        $this->assertAuthenticatedAs($kasir);
    }

    public function test_invalid_credentials_are_rejected()
    {
        $this->from('/login')
            ->post('/login', [
                'username' => 'tidak-ada',
                'password' => 'salah',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_kasir_cannot_access_owner_pages()
    {
        $kasir = User::factory()->kasir()->create();

        $this->actingAs($kasir)
            ->get(route('owner.dashboard'))
            ->assertForbidden();
    }

    public function test_owner_cannot_access_kasir_pages()
    {
        $owner = User::factory()->owner()->create();

        $this->actingAs($owner)
            ->get(route('kasir.dashboard'))
            ->assertForbidden();
    }

    public function test_authenticated_user_is_redirected_from_login_page()
    {
        $owner = User::factory()->owner()->create();

        $this->actingAs($owner)
            ->get('/login')
            ->assertRedirect(route('owner.dashboard'));
    }

    public function test_user_can_logout()
    {
        $kasir = User::factory()->kasir()->create();

        $this->actingAs($kasir)
            ->post('/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_login_dibatasi_setelah_lima_percobaan_gagal()
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->from('/login')->post('/login', [
                'username' => 'tidak-ada',
                'password' => 'salah',
            ]);
        }

        $response = $this->from('/login')
            ->post('/login', [
                'username' => 'tidak-ada',
                'password' => 'salah',
            ]);

        $response->assertSessionHasErrors('username');
        $this->assertStringContainsString(
            'Terlalu banyak percobaan masuk',
            session('errors')->first('username')
        );

        $this->assertGuest();
    }
}
