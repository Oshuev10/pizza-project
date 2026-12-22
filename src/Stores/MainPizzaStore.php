<?php
declare(strict_types=1);

namespace App\Stores;

use InvalidArgumentException;
use Pizzeria\Pizza;
use Pizzeria\PizzaStore;
use App\Pizzas\CheesePizza;
use App\Pizzas\PepperoniPizza;
use App\Pizzas\VeggiePizza;

class MainPizzaStore extends PizzaStore
{
    public function createPizza(string $type): Pizza
    {
        return match ($type) {
            'cheese' => new CheesePizza(),
            'pepperoni' => new PepperoniPizza(),
            'veggie' => new VeggiePizza(),
            default => throw new InvalidArgumentException('Неизвестный тип пиццы: ' . $type),
        };
    }
}
