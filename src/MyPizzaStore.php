<?php

namespace PizzaApp;

use PizzaLibrary\PizzaStore;
use PizzaLibrary\Pizza;
use PizzaLibrary\CheesePizza;
use PizzaLibrary\PepperoniPizza;
use PizzaLibrary\VeggiePizza;

class MyPizzaStore extends PizzaStore
{
    protected function createPizza(string $type): Pizza
    {
        return match ($type) {
            'cheese' => new CheesePizza(),
            'pepperoni' => new PepperoniPizza(),
            'veggie' => new VeggiePizza(),
            default => throw new \InvalidArgumentException("Неизвестный тип пиццы: $type"),
        };
    }
}