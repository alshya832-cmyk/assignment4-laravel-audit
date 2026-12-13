<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UsersCrudAndAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_users_index()
    {
        $response = $this->get('/users');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_users_index_and_search()
    {
        $user = User::factory()->create([
            'name' => 'Target Member',
            'username' => 'target_member',
        ]);

        $response = $this->actingAs($user)->get('/users?q=Target');
        $response->assertStatus(200);
        $response->assertSee('Target Member');
    }

    public function test_user_cannot_delete_own_account()
    {
        $user = User::factory()->create([
            'username' => 'admin_user',
            'is_admin' => true,
        ]);

        $response = $this->actingAs($user)->delete("/users/{$user->id}/delete");
        $response->assertRedirect(route('users.index'));
        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }
}