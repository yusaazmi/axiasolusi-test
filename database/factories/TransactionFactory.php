<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Product;

class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $product = Product::inRandomOrder()->first() ?? Product::factory()->create();

        $maxQty = max(1, $product->stock);
        $qty = $this->faker->numberBetween(1, $maxQty);

        return [
            'product_id' => $product->id,
            'quantity' => $qty,
            'total_price' => $qty * $product->price,
            'transaction_date' => $this->faker->dateTimeThisYear(),
            'created_by' => 1,
        ];
    }
}
