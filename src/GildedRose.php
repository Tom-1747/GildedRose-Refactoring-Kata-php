<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    private const AGED_BRIE = 'Aged Brie';
    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';
    private const CONJURED_MANA_CAKE = 'Conjured Mana Cake';

    public function __construct(private array $items)
    {
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $this->updateItem($item);
        }
    }

    private function updateItem(Item $item): void
    {
        if ($item->name === self::SULFURAS) {
            return;
        }

        if ($item->name === self::AGED_BRIE) {
            $this->updateAgedBrie($item);
            return;
        }

        if ($item->name === self::BACKSTAGE_PASSES) {
            $this->updateBackstagePass($item);
            return;
        }

        $degradation = $item->name === self::CONJURED_MANA_CAKE ? 2 : 1;
        $this->updateDegradingItem($item, $degradation);
    }

    private function updateAgedBrie(Item $item): void
    {
        $this->increaseQuality($item);
        --$item->sellIn;

        if ($item->sellIn < 0) {
            $this->increaseQuality($item);
        }
    }

    private function updateBackstagePass(Item $item): void
    {
        $this->increaseQuality($item);

        if ($item->sellIn <= 10) {
            $this->increaseQuality($item);
        }

        if ($item->sellIn <= 5) {
            $this->increaseQuality($item);
        }

        --$item->sellIn;

        if ($item->sellIn < 0) {
            $item->quality = 0;
        }
    }

    private function updateDegradingItem(Item $item, int $degradation): void
    {
        $this->decreaseQuality($item, $degradation);
        --$item->sellIn;

        if ($item->sellIn < 0) {
            $this->decreaseQuality($item, $degradation);
        }
    }

    private function increaseQuality(Item $item): void
    {
        if ($item->quality < 50) {
            ++$item->quality;
        }
    }

    private function decreaseQuality(Item $item, int $amount): void
    {
        $item->quality = max(0, $item->quality - $amount);
    }
}
