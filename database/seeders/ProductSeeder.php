<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rpg = Category::where('name', 'RPG')->firstOrFail();
        $action = Category::where('name', 'Action')->firstOrFail();
        $arcade = Category::where('name', 'Arcade')->firstOrFail();

        Product::firstOrCreate(
            ['title' => 'Ведьмак 3: Дикая охота'],
            [
                'category_id' => $rpg->id,
                'short_description' => 'Описание: The Witcher 3 Wild Hunt — Легендарная RPG, которую должен пройти каждый геймер!',
                'full_description' => 'Хотите купить The Witcher 3 Wild Hunt и погрузиться в один из величайших игровых миров? The Witcher 3: Wild Hunt Game of the Year Edition — это не просто игра, а эпическое приключение с глубоким сюжетом, открытым миром и потрясающей графикой. Полная версия включает все дополнения: «Каменные сердца» и «Кровь и вино», добавляющие 50+ часов контента.',
                'price' => 100.00,
                'age_limit' => 16,
                'image_url' => null,
                'screenshot1' => null,
                'screenshot2' => null,
                'screenshot3' => null,
                'is_on_sale' => false,
                'is_top_game' => false,
                'is_active' => true,
            ]
        );

        Product::firstOrCreate(
            ['title' => 'ColinMcrae Rally 4'],
            [
                'category_id' => $action->id,
                'short_description' => 'Реалистичный симулятор ралли отличается от своих предшественников улучшенной физикой, новыми автомобилями, чемпионатами и трассами, а также продвинутой системой повреждений.',
                'full_description' => 'Множество трасс и автомобилей ждут вас!',
                'price' => 200.00,
                'age_limit' => 18,
                'image_url' => 'images/games/ColinMcrae/image.webp',
                'screenshot1' => 'images/games/ColinMcrae/screenshot1.webp',
                'screenshot2' => 'images/games/ColinMcrae/screenshot2.webp',
                'screenshot3' => 'images/games/ColinMcrae/screenshot3.webp',
                'is_on_sale' => true,
                'is_top_game' => true,
                'is_active' => true,
            ]
        );

        Product::firstOrCreate(
            ['title' => 'Top Gun: Hard Lock'],
            [
                'category_id' => $action->id,
                'short_description' => 'Бои в воздухе!',
                'full_description' => 'Top Gun: Hard Lock - это воздушные бои на реактивных самолетах. В игре представлены 14 самолетов, включая легендарные F-14 Tomcat и F-22 Raptor. Выполняя маневры во время боя, поднимитесь выше, чем когда-либо. Одиночная кампания с 15 рискованными заданиями и сетевой режим с поддержкой 16 игроков.',
                'price' => 120.00,
                'age_limit' => 18,
                'image_url' => 'images/games/TopGun/image.webp',
                'screenshot1' => 'images/games/TopGun/screenshot1.webp',
                'screenshot2' => 'images/games/TopGun/screenshot2.webp',
                'screenshot3' => 'images/games/TopGun/screenshot3.webp',
                'is_on_sale' => true,
                'is_top_game' => false,
                'is_active' => true,
            ]
        );

        Product::firstOrCreate(
            ['title' => 'Очень дорогая игра'],
            [
                'category_id' => $action->id,
                'short_description' => 'Не купить',
                'full_description' => 'Эту игру купить не получится из-за цены!',
                'price' => 1200.00,
                'age_limit' => 12,
                'image_url' => null,
                'screenshot1' => null,
                'screenshot2' => null,
                'screenshot3' => null,
                'is_on_sale' => false,
                'is_top_game' => false,
                'is_active' => true,
            ]
        );

        Product::firstOrCreate(
            ['title' => 'Balls'],
            [
                'category_id' => $arcade->id,
                'short_description' => 'Увлекательная игра, которая проверит ваши возможности управления, координацию и точность.',
                'full_description' => "Особенности игры:\n- Красивая графика\n- Реалистичная физика\n- Интересный сюжет",
                'price' => 140.00,
                'age_limit' => 10,
                'image_url' => 'images/games/Balls/image.webp',
                'screenshot1' => 'images/games/Balls/screenshot1.webp',
                'screenshot2' => 'images/games/Balls/screenshot2.webp',
                'screenshot3' => 'images/games/Balls/screenshot3.webp',
                'is_on_sale' => true,
                'is_top_game' => true,
                'is_active' => true,
            ]
        );

        Product::firstOrCreate(
            ['title' => 'Dodge'],
            [
                'category_id' => $arcade->id,
                'short_description' => 'Падающие шары',
                'full_description' => 'Уклоняйтесь от падающих сверху сфер. Эти объекты еще не могут причинить вред и как-то на вас повлиять, но в будущем они станут очень опасны.',
                'price' => 155.00,
                'age_limit' => 12,
                'image_url' => 'images/games/Dodge/image.webp',
                'screenshot1' => 'images/games/Dodge/screenshot1.webp',
                'screenshot2' => 'images/games/Dodge/screenshot2.webp',
                'screenshot3' => 'images/games/Dodge/screenshot3.webp',
                'is_on_sale' => true,
                'is_top_game' => true,
                'is_active' => true,
            ]
        );
    }
}