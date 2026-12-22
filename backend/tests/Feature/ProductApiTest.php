<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_l_elenco_contiene_solo_i_prodotti_pubblicati_in_ordine_di_nome(): void
    {
        Product::factory()->create(['name' => 'Stelle']);
        Product::factory()->create(['name' => 'Omino']);
        Product::factory()->unpublished()->create(['name' => 'Bozza']);

        $this->getJson('/api/products')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.name', 'Omino')
            ->assertJsonPath('data.1.name', 'Stelle');
    }

    public function test_la_scheda_restituisce_i_dati_pubblici_del_prodotto(): void
    {
        $product = Product::factory()->create([
            'slug' => 'omino',
            'price_cents' => 890,
            'allergens' => ['glutine', 'uova'],
            'image_path' => 'products/omino.jpg',
        ]);

        $this->getJson('/api/products/omino')
            ->assertOk()
            ->assertExactJson(['data' => [
                'id' => $product->id,
                'slug' => 'omino',
                'name' => $product->name,
                'summary' => $product->summary,
                'description' => $product->description,
                'price_cents' => 890,
                'currency' => 'EUR',
                'weight_grams' => $product->weight_grams,
                'ingredients' => $product->ingredients,
                'allergens' => ['glutine', 'uova'],
                'in_stock' => true,
                'image_url' => config('app.url').'/storage/products/omino.jpg',
                'updated_at' => $product->updated_at->toIso8601String(),
            ]]);
    }

    public function test_un_prodotto_esaurito_resta_visibile_ma_non_disponibile(): void
    {
        Product::factory()->outOfStock()->create(['slug' => 'renne']);

        $this->getJson('/api/products/renne')
            ->assertOk()
            ->assertJsonPath('data.in_stock', false);
    }

    public function test_una_bozza_risponde_come_un_prodotto_inesistente(): void
    {
        Product::factory()->unpublished()->create(['slug' => 'bozza']);

        foreach (['bozza', 'inesistente'] as $slug) {
            $this->getJson("/api/products/{$slug}")
                ->assertNotFound()
                ->assertExactJson(['message' => 'Risorsa non trovata.']);
        }
    }

    public function test_gli_errori_sono_in_json_anche_senza_header_accept(): void
    {
        $this->get('/pagina-inesistente')
            ->assertNotFound()
            ->assertExactJson(['message' => 'Risorsa non trovata.']);
    }
}
