<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PurchaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_buy_game(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'balance' => 1000.00,
        ]);

        $category = Category::create([
            'name' => 'Test Category',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'title' => 'Test Game',
            'short_description' => 'Краткое описание тестовой игры',
            'full_description' => 'Полное описание тестовой игры',
            'price' => 200.00,
            'age_limit' => 12,
            'is_active' => true,
        ]);

        $response = $this
            ->actingAs($user)
            ->post(route('games.buy', $product));

        $response->assertSessionHas(
            'success',
            'Игра успешно куплена!'
        );

        $user->refresh();

        $this->assertEquals(800.00, $user->balance);

        $this->assertDatabaseHas('purchases', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'price' => 200.00,
        ]);
    }

    public function test_user_cannot_buy_same_game_twice(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
         'balance' => 1000.00,
        ]);

         $category = Category::create([
            'name' => 'Test Category',
        ]);

         $product = Product::create([
             'category_id' => $category->id,
             'title' => 'Test Game',
             'short_description' => 'Краткое описание тестовой игры',
             'full_description' => 'Полное описание тестовой игры',
             'price' => 200.00,
             'age_limit' => 12,
             'is_active' => true,
        ]);

         $this
            ->actingAs($user)
            ->post(route('games.buy', $product));
         $response = $this
           ->actingAs($user)
            ->post(route('games.buy', $product));

        $response->assertSessionHas(
             'error',
            'Вы уже купили эту игру!'
        );

        $user->refresh();

         $this->assertEquals(800.00, $user->balance);

         $this->assertDatabaseCount('purchases', 1);
    }

    public function test_user_cannot_buy_game_if_balance_is_too_low(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'balance' => 800.00,
        ]);

         $category = Category::create([
            'name' => 'Expensive Games',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'title' => 'Expensive Test Game',
            'short_description' => 'Краткое описание дорогой тестовой игры',
            'full_description' => 'Полное описание дорогой тестовой игры',
            'price' => 1200.00,
            'age_limit' => 12,
            'is_active' => true,
        ]);

        $response = $this
            ->actingAs($user)
            ->post(route('games.buy', $product));

         $response->assertSessionHas(
             'error',
             'Недостаточно средств!'
        );

         $user->refresh();

        $this->assertEquals(800.00, $user->balance);

        $this->assertDatabaseMissing('purchases', [
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
    }
}