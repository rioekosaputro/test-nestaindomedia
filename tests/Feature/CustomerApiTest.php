<?php

namespace Tests\Feature;

use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_customers_with_pagination(): void
    {
        Customer::factory(15)->create();

        $this->getJson('/api/customers')
            ->assertOk()
            ->assertJsonCount(10, 'data')
            ->assertJsonPath('meta.total', 15)
            ->assertJsonPath('meta.current_page', 1)
            ->assertJsonPath('meta.last_page', 2)
            ->assertJsonStructure([
                'data' => [['id', 'name', 'email', 'phone_number', 'address', 'created_at', 'updated_at']],
                'links',
                'meta',
            ]);

        $this->getJson('/api/customers?page=2')
            ->assertOk()
            ->assertJsonCount(5, 'data');
    }

    public function test_can_create_customer_without_address(): void
    {
        $this->postJson('/api/customers', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone_number' => '081234567890',
            'address' => null,
        ])
            ->assertCreated()
            ->assertJsonPath('data.email', 'budi@example.com')
            ->assertJsonPath('message', 'Customer berhasil ditambahkan');

        $this->assertDatabaseHas('customers', [
            'email' => 'budi@example.com',
            'address' => null,
        ]);
    }

    public function test_validation_fails_when_required_fields_missing(): void
    {
        $this->postJson('/api/customers', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'phone_number'])
            ->assertJsonValidationErrors(['name' => 'Nama wajib diisi.'])
            ->assertJsonMissingValidationErrors(['address']);
    }

    public function test_email_must_be_unique(): void
    {
        Customer::factory()->create(['email' => 'duplikat@example.com']);

        $this->postJson('/api/customers', [
            'name' => 'Siti',
            'email' => 'duplikat@example.com',
            'phone_number' => '081200000000',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');
    }

    public function test_phone_number_must_be_numeric(): void
    {
        foreach (['sdsfsf', '0812abc5678', '0812'] as $phone) {
            $this->postJson('/api/customers', [
                'name' => 'Andi',
                'email' => 'andi@example.com',
                'phone_number' => $phone,
            ])
                ->assertUnprocessable()
                ->assertJsonValidationErrors('phone_number');
        }

        $this->postJson('/api/customers', [
            'name' => 'Andi',
            'email' => 'andi@example.com',
            'phone_number' => '+6281234567890',
        ])->assertCreated();
    }

    public function test_can_update_customer_keeping_own_email(): void
    {
        $customer = Customer::factory()->create();

        $this->putJson("/api/customers/{$customer->id}", [
            'name' => 'Nama Baru',
            'email' => $customer->email,
            'phone_number' => $customer->phone_number,
        ])
            ->assertOk()
            ->assertJsonPath('data.name', 'Nama Baru')
            ->assertJsonPath('message', 'Customer berhasil diperbarui');

        $this->assertDatabaseHas('customers', ['id' => $customer->id, 'name' => 'Nama Baru']);
    }

    public function test_cannot_update_with_email_of_another_customer(): void
    {
        $other = Customer::factory()->create();
        $customer = Customer::factory()->create();

        $this->putJson("/api/customers/{$customer->id}", [
            'name' => $customer->name,
            'email' => $other->email,
            'phone_number' => $customer->phone_number,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');
    }

    public function test_can_show_and_delete_customer(): void
    {
        $customer = Customer::factory()->create();

        $this->getJson("/api/customers/{$customer->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $customer->id);

        $this->deleteJson("/api/customers/{$customer->id}")
            ->assertOk()
            ->assertJsonPath('message', 'Customer berhasil dihapus');

        $this->assertDatabaseMissing('customers', ['id' => $customer->id]);

        $this->getJson("/api/customers/{$customer->id}")
            ->assertNotFound()
            ->assertJsonPath('message', 'Customer tidak ditemukan');
    }
}
