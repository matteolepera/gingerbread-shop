<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Crea solo i prodotti mancanti: rilanciarlo non sovrascrive
     * le modifiche fatte dall'area admin.
     */
    public function run(): void
    {
        foreach ($this->products() as $product) {
            Product::firstOrCreate(
                ['slug' => $product['slug']],
                [...$product, 'is_published' => true],
            );
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function products(): array
    {
        return [
            [
                'slug' => 'omino-classico',
                'name' => 'Omino classico',
                'summary' => 'Il gingerbread della tradizione, con zenzero, cannella e miele. Croccante fuori e morbido al centro.',
                'description' => 'È il biscotto da cui è partito tutto: un omino di pan di zenzero alto 12 centimetri, cotto finché i bordi diventano croccanti e il centro resta morbido. Lo zenzero si sente subito, la cannella arriva dopo. Ottimo con il tè o appeso all\'albero.',
                'price_cents' => 690,
                'weight_grams' => 180,
                'ingredients' => 'Farina di frumento, miele, burro, zucchero di canna, uova, zenzero, cannella, chiodi di garofano, bicarbonato, sale',
                'allergens' => ['glutine', 'latte', 'uova'],
                'stock' => 60,
            ],
            [
                'slug' => 'omino-glassato',
                'name' => 'Omino glassato',
                'summary' => 'L\'omino di pan di zenzero decorato a mano con glassa reale: sorriso, bottoni e sciarpa rossa.',
                'description' => 'Lo stesso impasto dell\'omino classico, decorato a mano con glassa reale bianca e rossa. Ogni biscotto ha un\'espressione un po\' diversa. La glassa si asciuga per una notte intera, così resta lucida e non si rovina nella confezione.',
                'price_cents' => 890,
                'weight_grams' => 200,
                'ingredients' => 'Farina di frumento, zucchero a velo, miele, burro, zucchero di canna, uova, zenzero, cannella, chiodi di garofano, succo di limone, colorante: rosso di barbabietola, bicarbonato, sale',
                'allergens' => ['glutine', 'latte', 'uova'],
                'stock' => 45,
            ],
            [
                'slug' => 'stelle-all-arancia',
                'name' => 'Stelle all\'arancia',
                'summary' => 'Stelline sottili di pan di zenzero con scorza d\'arancia candita. Fresche, speziate e molto croccanti.',
                'description' => 'Stelline sottili e croccanti, con pezzetti di scorza d\'arancia candita nell\'impasto. L\'agrume alleggerisce le spezie e le rende perfette dopo cena, con il caffè o con un bicchiere di vino dolce.',
                'price_cents' => 750,
                'weight_grams' => 160,
                'ingredients' => 'Farina di frumento, miele, burro, zucchero di canna, scorza d\'arancia candita, uova, zenzero, cardamomo, bicarbonato, sale',
                'allergens' => ['glutine', 'latte', 'uova'],
                'stock' => 50,
            ],
            [
                'slug' => 'renne-alle-nocciole',
                'name' => 'Renne alle nocciole',
                'summary' => 'Renne di pan di zenzero con granella di nocciole tostate e corna al cioccolato fondente.',
                'description' => 'Nocciole tostate nell\'impasto e corna immerse nel cioccolato fondente. È il biscotto più ricco della scatola e anche quello che finisce per primo.',
                'price_cents' => 950,
                'weight_grams' => 190,
                'ingredients' => 'Farina di frumento, nocciole, miele, burro, cioccolato fondente (pasta di cacao, zucchero, burro di cacao, lecitina di soia), zucchero di canna, uova, zenzero, cannella, bicarbonato, sale',
                'allergens' => ['glutine', 'latte', 'uova', 'frutta a guscio', 'soia'],
                'stock' => 0,
            ],
            [
                'slug' => 'fiocchi-di-neve-vegani',
                'name' => 'Fiocchi di neve vegani',
                'summary' => 'Fiocchi di neve al pan di zenzero senza uova né latte, con sciroppo d\'acero e olio di girasole.',
                'description' => 'Al posto del burro usiamo olio di girasole, al posto del miele sciroppo d\'acero. Il risultato è un biscotto più friabile, con le spezie in primo piano e una spolverata leggera di zucchero a velo.',
                'price_cents' => 790,
                'weight_grams' => 170,
                'ingredients' => 'Farina di frumento, sciroppo d\'acero, zucchero di canna, olio di girasole, zucchero a velo, zenzero, cannella, noce moscata, bicarbonato, sale',
                'allergens' => ['glutine'],
                'stock' => 35,
            ],
            [
                'slug' => 'casetta-da-montare',
                'name' => 'Casetta da montare',
                'summary' => 'Kit per costruire la casetta di pan di zenzero: pareti già cotte, glassa e zuccherini per decorarla.',
                'description' => 'Sei pannelli di pan di zenzero già cotti, una sacca di glassa reale che fa da colla e tre bustine di zuccherini colorati. Si monta in un pomeriggio, meglio se in compagnia. Nella scatola trovi le istruzioni passo per passo.',
                'price_cents' => 2490,
                'weight_grams' => 850,
                'ingredients' => 'Farina di frumento, zucchero a velo, miele, burro, zucchero di canna, uova, zuccherini colorati (zucchero, amido di mais, coloranti: curcumina, rosso di barbabietola), zenzero, cannella, bicarbonato, sale',
                'allergens' => ['glutine', 'latte', 'uova'],
                'stock' => 15,
            ],
        ];
    }
}
