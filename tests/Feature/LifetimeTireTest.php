<?php

namespace Tests\Feature;

use App\Models\LifetimeTire;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LifetimeTireTest extends TestCase
{
    use RefreshDatabase;

    public function test_lifetime_tire_page_loads_with_dashboard_content(): void
    {
        $user = User::factory()->create();
        LifetimeTire::factory()->create();

        $response = $this->actingAs($user)->get('/lifetime-tires');

        $response->assertStatus(200);
        $response->assertSee('Lifetime Tire');
        $response->assertSee('Total Tire');
        $response->assertSee('Actual Lifetime vs Plan Lifetime');
    }

    public function test_lifetime_tire_can_be_updated_and_deleted(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $tire = LifetimeTire::factory()->create([
            'Unit' => 'Unit-1',
            'Merk' => 'Bridgestone',
            'Actual Life Time' => 70,
        ]);

        $this->put(route('lifetime-tires.update', $tire), [
            'unit' => 'Unit-2',
            'merk' => 'Michelin',
            'pattern' => 'Dura',
            'size' => '12.00R20',
            'actual_lifetime' => 85,
            'plan_lifetime' => 90,
            'actual_cost_hours' => 25,
            'plan_cost_hours' => 20,
            'total_cost' => 5000,
            'original_tread' => 18,
            'original_tread_cost' => 4000,
            'remaining_tread' => 5,
            'tread_used' => 13,
            'remaining_value' => 1200,
            'tur_percent' => 95,
            'posisi' => 'Front',
            'serial_number' => 'SN-123',
            'km_install' => 15000,
        ])->assertRedirect(route('lifetime-tires.index'));

        $tire->refresh();
        $this->assertEquals('Unit-2', $tire->Unit);
        $this->assertEquals('Michelin', $tire->Merk);
        $this->assertEquals(85, $tire->{'Actual Life Time'});
        $this->assertEquals('SN-123', $tire->{'Serial Number'});

        $this->delete(route('lifetime-tires.destroy', $tire))->assertRedirect(route('lifetime-tires.index'));
        $this->assertDatabaseMissing('lifetime_tires', ['id' => $tire->id]);
    }
}
