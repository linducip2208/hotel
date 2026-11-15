<?php

use App\Models\MenuPerformance;
use App\Models\MenuRecipe;
use App\Models\Property;
use App\Models\RecipeIngredient;
use App\Services\Pos\MenuEngineeringService;
use Carbon\Carbon;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Menu Hotel', 'slug' => 'menu-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->svc = app(MenuEngineeringService::class);
    $this->start = Carbon::now()->subDays(30)->startOfDay();
    $this->end = Carbon::now()->endOfDay();
});

function menuEngRecipe(Property $p, string $name, float $price, float $foodCost, string $category = 'Makanan'): MenuRecipe
{
    $recipe = MenuRecipe::create([
        'property_id' => $p->id, 'name' => $name,
        'selling_price' => $price, 'category' => $category,
    ]);
    RecipeIngredient::create([
        'property_id' => $p->id, 'menu_recipe_id' => $recipe->id,
        'ingredient_name' => 'Bahan ' . $name, 'quantity' => 1, 'unit' => 'porsi',
        'cost_per_unit' => $foodCost, 'total_cost' => $foodCost,
    ]);

    return $recipe->fresh();
}

function menuEngPerformance(Property $p, MenuRecipe $r, int $units, Carbon $start, Carbon $end): MenuPerformance
{
    return MenuPerformance::create([
        'property_id' => $p->id, 'menu_recipe_id' => $r->id,
        'period_start' => $start->toDateString(), 'period_end' => $end->toDateString(),
        'units_sold' => $units, 'total_revenue' => $units * (float) $r->selling_price,
        'total_cost' => $units * $r->food_cost,
        'gross_profit' => $units * ((float) $r->selling_price - $r->food_cost),
        'profit_margin_pct' => 0, 'popularity_pct' => 0, 'category' => $r->category,
    ]);
}

it('menghitung total biaya bahan resep dari ingredients', function () {
    $recipe = MenuRecipe::create([
        'property_id' => $this->property->id, 'name' => 'Nasi Goreng', 'selling_price' => 100000,
    ]);
    RecipeIngredient::create([
        'property_id' => $this->property->id, 'menu_recipe_id' => $recipe->id,
        'ingredient_name' => 'Beras', 'quantity' => 1, 'unit' => 'porsi',
        'cost_per_unit' => 15000, 'total_cost' => 15000,
    ]);
    RecipeIngredient::create([
        'property_id' => $this->property->id, 'menu_recipe_id' => $recipe->id,
        'ingredient_name' => 'Ayam', 'quantity' => 1, 'unit' => 'porsi',
        'cost_per_unit' => 25000, 'total_cost' => 25000,
    ]);

    $recipe = $recipe->fresh();

    expect($recipe->food_cost)->toBe(40000.0)
        ->and($recipe->food_cost_pct)->toBe(40.0)
        ->and($recipe->gross_profit)->toBe(60000.0);
});

it('mengklasifikasikan menu ke 4 kuadran star/plowhorse/puzzle/dog', function () {
    // margin: star & puzzle 80% (food 20rb), plowhorse & dog 40% (food 60rb) => avg 60%
    // popularitas: total 100 unit => avg 25%; star & plowhorse 40 unit, puzzle & dog 10 unit
    $star = menuEngRecipe($this->property, 'Star Dish', 100000, 20000);
    $plow = menuEngRecipe($this->property, 'Plow Dish', 100000, 60000);
    $puzzle = menuEngRecipe($this->property, 'Puzzle Dish', 100000, 20000);
    $dog = menuEngRecipe($this->property, 'Dog Dish', 100000, 60000);

    menuEngPerformance($this->property, $star, 40, $this->start, $this->end);
    menuEngPerformance($this->property, $plow, 40, $this->start, $this->end);
    menuEngPerformance($this->property, $puzzle, 10, $this->start, $this->end);
    menuEngPerformance($this->property, $dog, 10, $this->start, $this->end);

    $result = $this->svc->classifyMenuItems($this->property, $this->start, $this->end);
    $byName = collect($result['items'])->keyBy(fn ($r) => $r['recipe']->name);

    expect($result['avg_margin'])->toBe(60.0)
        ->and($result['avg_popularity'])->toBe(25.0)
        ->and($byName['Star Dish']['quadrant'])->toBe('star')
        ->and($byName['Plow Dish']['quadrant'])->toBe('plowhorse')
        ->and($byName['Puzzle Dish']['quadrant'])->toBe('puzzle')
        ->and($byName['Dog Dish']['quadrant'])->toBe('dog')
        ->and($result['stars'])->toHaveCount(1)->and($result['plowhorses'])->toHaveCount(1)
        ->and($result['puzzles'])->toHaveCount(1)->and($result['dogs'])->toHaveCount(1);
});

it('mengembalikan hasil kosong saat belum ada resep', function () {
    $result = $this->svc->classifyMenuItems($this->property, $this->start, $this->end);

    expect($result['items'])->toBe([])->and($result['avg_margin'])->toBe(0)
        ->and($result['avg_popularity'])->toBe(0);
});
