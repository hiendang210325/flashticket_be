<?php

namespace Tests\Feature;

use Database\Seeders\EventSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_empty_catalog_is_returned_as_a_json_array(): void
    {
        $this->getJson('/api/events')
            ->assertOk()
            ->assertContent('[]');
    }

    public function test_the_catalog_is_sorted_by_event_start_time(): void
    {
        $this->seed(EventSeeder::class);
        $this->seed(EventSeeder::class);

        $this->getJson('/api/events')
            ->assertOk()
            ->assertJsonCount(3)
            ->assertJsonPath('0.id', 'dem-nhac-ben-song')
            ->assertJsonPath('1.id', 'xuong-in-thu-cong')
            ->assertJsonPath('2.id', 'chay-cung-bien');
    }

    public function test_event_details_use_the_fields_expected_by_react(): void
    {
        $this->seed(EventSeeder::class);

        $this->getJson('/api/events/chay-cung-bien')
            ->assertOk()
            ->assertExactJson([
                'id' => 'chay-cung-bien',
                'name' => 'Chạy cùng biển',
                'category' => 'Thể thao',
                'startsAt' => '2027-02-06T23:00:00+00:00',
                'location' => 'Bãi biển Mỹ Khê, Đà Nẵng',
                'price' => 0,
                'description' => 'Buổi chạy cộng đồng cự ly 5 km dọc bờ biển, phù hợp với người mới bắt đầu.',
            ]);
    }

    public function test_an_unknown_event_returns_a_json_404(): void
    {
        $this->get('/api/events/khong-ton-tai')
            ->assertNotFound()
            ->assertHeader('Content-Type', 'application/json');
    }

    public function test_react_can_access_the_api_from_a_configured_origin(): void
    {
        config(['cors.allowed_origins' => ['http://localhost:5173']]);

        $this->options('/api/events', [], [
            'Origin' => 'http://localhost:5173',
            'Access-Control-Request-Method' => 'GET',
        ])->assertNoContent()
            ->assertHeader('Access-Control-Allow-Origin', 'http://localhost:5173');
    }
}
