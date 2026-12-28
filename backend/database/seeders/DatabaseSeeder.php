<?php

namespace Database\Seeders;

use App\Models\Expense;
use App\Models\Movement;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Shop;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seed_data.json');

        if (! file_exists($path)) {
            $this->command?->info('No demo seed_data.json — skipping demo seed. Create clients via the Owner admin screen.');

            return;
        }

        $shop = Shop::create([
            'name' => 'Kariakoo Demo Shop',
            'api_token' => 'kariakoo-demo-token-0001',
        ]);

        $seed = json_decode(file_get_contents($path), true);

        $this->seedRows(Purchase::class, $seed['purchases'] ?? [], $shop->id);
        $this->seedRows(Sale::class, $seed['sales'] ?? [], $shop->id);
        $this->seedRows(SaleDetail::class, $seed['sale_details'] ?? [], $shop->id);
        $this->seedRows(Movement::class, $seed['movements'] ?? [], $shop->id);
        $this->seedRows(Expense::class, $seed['expenses'] ?? [], $shop->id);
    }

    private function seedRows(string $model, array $rows, int $shopId): void
    {
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }
            unset($row['id']);
            $row['shop_id'] = $shopId;
            $model::create($row);
        }
    }
}
