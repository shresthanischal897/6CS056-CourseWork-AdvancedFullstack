<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $this->get('/admin/dashboard')
            ->assertForbidden();
    }

    public function test_reader_cannot_access_admin_dashboard(): void
    {
        $user = new User();
        $user->role = 'reader';

        $this->actingAs($user)
            ->get('/admin/dashboard')
            ->assertForbidden();
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $user = new User();
        $user->role = 'admin';

        $this->actingAs($user)
            ->get('/admin/dashboard')
            ->assertOk();
    }
}