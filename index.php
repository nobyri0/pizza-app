<?php

require_once __DIR__ . '/vendor/autoload.php';

use PizzaApp\MyPizzaStore;

$store = new MyPizzaStore();

echo "Добро пожаловать в пиццерию!\n\n";

$store->orderPizza('cheese');
$store->orderPizza('pepperoni');
$store->orderPizza('veggie');