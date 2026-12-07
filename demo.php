<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use GildedRose\GildedRose;
use GildedRose\Item;

$items = [
    new Item('+5 Dexterity Vest', 10, 20),
    new Item('Aged Brie', 2, 0),
    new Item('Sulfuras, Hand of Ragnaros', 0, 80),
    new Item('Backstage passes to a TAFKAL80ETC concert', 15, 20),
    new Item('Conjured Mana Cake', 3, 6),
];

$shop = new GildedRose($items);

for ($day = 0; $day <= 5; $day++) {
    echo "-------- jour $day --------\n";
    foreach ($items as $item) {
        echo $item . "\n";
    }
    $shop->updateQuality();
}