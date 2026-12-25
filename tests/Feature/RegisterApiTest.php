<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegisterApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_stores_normalized_contact_details_and_a_password_hash(): void
    {
        $data = $this->registrationData([
            'name' => '  Nguyễn Minh Anh  ',
            'email' => '  MINH.ANH@Example.com  ',
            'phone' => '+84 (90) 123-4567',
            'email_verified_at' => '2026-12-25 00:00:00',
        ]);

        $response = $this->postJson('/api/auth/register', $data)->assertCreated();

        $user = User::query()->sole();
        $response->assertExactJson([
            'user' => [
                'id' => $user->id,
                'name' => 'Nguyễn Minh Anh',
                'email' => 'minh.anh@example.com',
                'phone' => '+84901234567',
            ],
        ]);
        $this->assertSame('Nguyễn Minh Anh', $user->name);
        $this->assertSame('minh.anh@example.com', $user->email);
        $this->assertSame('+84901234567', $user->phone);
        $this->assertTrue(Hash::check($data['password'], $user->password));
        $this->assertNull($user->email_verified_at);
        $this->assertGuest();
    }

    public function test_an_existing_email_is_rejected_regardless_of_case(): void
    {
        $existingUser = User::factory()->create(['email' => 'Minh.Anh@Example.com']);

        $this->postJson('/api/auth/register', $this->registrationData())
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');

        $this->assertDatabaseCount('users', 1);
        $this->assertSame('Minh.Anh@Example.com', $existingUser->refresh()->email);
    }

    public function test_invalid_registration_fields_return_validation_errors(): void
    {
        $this->postJson('/api/auth/register', [
            'name' => 'A',
            'email' => 'invalid-email',
            'phone' => 901234567,
            'password' => 'short',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'phone', 'password']);

        $this->assertDatabaseEmpty('users');
    }

    public function test_a_password_over_bcrypts_byte_limit_or_containing_a_null_byte_is_rejected(): void
    {
        foreach ([str_repeat('é', 37), "valid123\0more"] as $password) {
            $this->postJson('/api/auth/register', $this->registrationData(['password' => $password]))
                ->assertUnprocessable()
                ->assertJsonValidationErrors('password');
        }

        $this->assertDatabaseEmpty('users');
    }

    public function test_passwords_that_look_like_hashes_are_hashed_as_passwords(): void
    {
        $password = Hash::make('password before hashing');
        $data = $this->registrationData(['password' => $password]);

        $this->postJson('/api/auth/register', $data)->assertCreated();

        $this->assertTrue(Hash::check($password, User::query()->sole()->password));
    }

    public function test_query_parameters_cannot_supply_the_registration_password(): void
    {
        $data = $this->registrationData();
        unset($data['password']);

        $this->postJson('/api/auth/register?password=ExamplePass123', $data)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('password');

        $this->assertDatabaseEmpty('users');
    }

    public function test_registration_is_rate_limited_per_ip(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson('/api/auth/register')->assertUnprocessable();
        }

        $this->postJson('/api/auth/register')
            ->assertTooManyRequests()
            ->assertHeader('Retry-After');

        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.20'])
            ->postJson('/api/auth/register', $this->registrationData())
            ->assertCreated();
    }

    private function registrationData(array $overrides = []): array
    {
        return array_replace([
            'name' => 'Nguyễn Minh Anh',
            'email' => 'minh.anh@example.com',
            'phone' => '0901234567',
            'password' => 'VeNhanh2026!',
        ], $overrides);
    }
}
