<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

final class GildedRoseTest extends TestCase
{
    public function test_item_rules(): void
    {
        $cases = [
            'ordinary item before sell date' => ['Elixir of the Mongoose', 5, 7, 4, 6],
            'ordinary item on sell date degrades twice' => ['Elixir of the Mongoose', 0, 7, -1, 5],
            'quality never falls below zero' => ['Elixir of the Mongoose', 0, 1, -1, 0],
            'aged brie improves' => ['Aged Brie', 5, 7, 4, 8],
            'aged brie improves twice after sell date' => ['Aged Brie', 0, 7, -1, 9],
            'quality never exceeds fifty' => ['Aged Brie', 5, 50, 4, 50],
            'backstage pass gains one when far from concert' => ['Backstage passes to a TAFKAL80ETC concert', 11, 20, 10, 21],
            'backstage pass gains two within ten days' => ['Backstage passes to a TAFKAL80ETC concert', 10, 20, 9, 22],
            'backstage pass gains three within five days' => ['Backstage passes to a TAFKAL80ETC concert', 5, 20, 4, 23],
            'backstage pass becomes worthless after concert' => ['Backstage passes to a TAFKAL80ETC concert', 0, 20, -1, 0],
            'sulfuras never changes' => ['Sulfuras, Hand of Ragnaros', 0, 80, 0, 80],
            'conjured item degrades twice as fast' => ['Conjured Mana Cake', 5, 7, 4, 5],
            'conjured item degrades four times after sell date' => ['Conjured Mana Cake', 0, 7, -1, 3],
            'conjured quality never becomes negative' => ['Conjured Mana Cake', 0, 2, -1, 0],
        ];

        foreach ($cases as $description => [$name, $sellIn, $quality, $expectedSellIn, $expectedQuality]) {
            $item = new Item($name, $sellIn, $quality);
            $gildedRose = new GildedRose([$item]);

            $gildedRose->updateQuality();

            self::assertSame($expectedSellIn, $item->sellIn, $description);
            self::assertSame($expectedQuality, $item->quality, $description);
        }
    }

    public function test_it_updates_every_item_in_the_inventory(): void
    {
        $items = [new Item('Elixir of the Mongoose', 5, 7), new Item('Aged Brie', 5, 7)];
        $gildedRose = new GildedRose($items);

        $gildedRose->updateQuality();

        self::assertSame(6, $items[0]->quality);
        self::assertSame(8, $items[1]->quality);
    }
}
