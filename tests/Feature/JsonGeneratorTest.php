<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class JsonGeneratorTest extends TestCase
{
    use RefreshDatabase;

    public function test_json_is_generated_on_model_event()
    {
        Storage::fake('public');

        Setting::create(['company_name' => 'Graftech']);

        Service::create([
            'name' => 'Test Service',
            'description' => 'Test Description'
        ]);

        Storage::disk('public')->assertExists('api/data.json');

        $json = Storage::disk('public')->get('api/data.json');
        $this->assertStringContainsString('Test Service', $json);
        $this->assertStringContainsString('Graftech', $json);
    }
}
