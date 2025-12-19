<?php

require_once __DIR__ . '/vendor/autoload.php';

use PizzaApp\MyPizzaStore;

$store = new MyPizzaStore();

$store->orderPizza('cheese');
echo "\n";
$store->orderPizza('pepperoni');
echo "\n";
$store->orderPizza('veggie');