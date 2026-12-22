<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_rilanciarlo_non_crea_doppioni_e_non_sovrascrive_le_modifiche(): void
    {
        $this->seed(ProductSeeder::class);
        $this->assertSame(6, Product::query()->published()->count());

        Product::query()->where('slug', 'omino-classico')->update(['price_cents' => 500]);
        $this->seed(ProductSeeder::class);

        $this->assertDatabaseCount('products', 6);
        $this->assertDatabaseHas('products', ['slug' => 'omino-classico', 'price_cents' => 500]);
    }
}
