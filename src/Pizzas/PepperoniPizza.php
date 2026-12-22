<?php
declare(strict_types=1);

namespace App\Pizzas;

use Pizzeria\Pizza;

class PepperoniPizza extends Pizza
{
    public function __construct()
    {
        parent::__construct('Пепперони', 'томатный', ['моцарелла', 'пепперони']);
    }
}
