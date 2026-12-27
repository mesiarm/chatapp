<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JoinTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitor_joins_with_a_nick(): void
    {
        $this->get(route('home'))->assertOk();

        $this->post(route('join'), ['name' => 'Masko', 'gender' => 'male', 'country' => 'CZ'])
            ->assertRedirect(route('chat'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['name' => 'Masko', 'gender' => 'male', 'country' => 'CZ', 'email' => null]);
    }

    public function test_nick_in_use_is_rejected_until_it_is_free_again(): void
    {
        $other = User::factory()->create(['name' => 'Masko']);
        $data = ['name' => 'masko', 'gender' => 'other', 'country' => 'SK'];

        $this->post(route('join'), $data)->assertSessionHasErrors('name');

        $other->update(['last_seen_at' => null]);

        $this->post(route('join'), $data)->assertRedirect(route('chat'));
    }

    public function test_invalid_profile_is_rejected(): void
    {
        $this->post(route('join'), ['name' => '<b>', 'gender' => 'x', 'country' => 'Slovakia'])
            ->assertSessionHasErrors(['name', 'gender', 'country']);

        $this->assertGuest();
    }

    public function test_leaving_frees_the_nick(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('leave'))->assertRedirect(route('home'));

        $this->assertGuest();
        $this->assertNull($user->refresh()->last_seen_at);
    }
}
