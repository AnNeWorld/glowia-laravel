<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AddressApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_save_list_set_default_and_delete_addresses(): void
    {
        $create1 = $this->postJson('/api/addresses', [
            'email'      => 'riya@example.com',
            'label'      => 'Home',
            'full_name'  => 'Riya Kapoor',
            'phone'      => '9876543210',
            'address'    => '12 MG Road, Lucknow',
            'city'       => 'Lucknow',
            'state'      => 'Uttar Pradesh',
            'pincode'    => '226001',
            'is_default' => true,
        ]);

        $create1->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.full_name', 'Riya Kapoor')
            ->assertJsonPath('data.is_default', true);

        $id1 = $create1->json('data.id');

        $create2 = $this->postJson('/api/addresses', [
            'email'      => 'riya@example.com',
            'label'      => 'Work',
            'full_name'  => 'Riya Work',
            'phone'      => '9876543211',
            'address'    => '45 Cyber Hub',
            'city'       => 'Gurugram',
            'state'      => 'Haryana',
            'pincode'    => '122002',
            'is_default' => false,
        ]);

        $create2->assertOk()
            ->assertJsonPath('data.is_default', false);

        $id2 = $create2->json('data.id');

        $list = $this->getJson('/api/addresses?email=riya@example.com');
        $list->assertOk()
            ->assertJsonCount(2, 'data');

        $this->postJson("/api/addresses/{$id2}/default", ['email' => 'riya@example.com'])
            ->assertOk()
            ->assertJsonPath('data.is_default', true);

        $this->assertDatabaseHas('customer_addresses', [
            'id'         => (int) $id1,
            'is_default' => 0,
        ]);
        $this->assertDatabaseHas('customer_addresses', [
            'id'         => (int) $id2,
            'is_default' => 1,
        ]);

        $this->deleteJson("/api/addresses/{$id2}", ['email' => 'riya@example.com'])
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('customer_addresses', [
            'id'         => (int) $id1,
            'is_default' => 1,
        ]);
    }
}
