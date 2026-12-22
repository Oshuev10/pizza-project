<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use App\Stores\MainPizzaStore;

$store = new MainPizzaStore();

echo '=== Заказ 1 ===' . PHP_EOL;
$store->orderPizza('cheese');
echo PHP_EOL;

echo '=== Заказ 2 ===' . PHP_EOL;
$store->orderPizza('pepperoni');
echo PHP_EOL;

echo '=== Заказ 3 ===' . PHP_EOL;
$store->orderPizza('veggie');
echo PHP_EOL;

echo '=== Ошибка: неизвестный тип ===' . PHP_EOL;
try {
    $store->orderPizza('hawaii');
} catch (InvalidArgumentException $e) {
    echo 'Ошибка: ' . $e->getMessage() . PHP_EOL;
}
