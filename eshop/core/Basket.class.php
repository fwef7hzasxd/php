<?php

class Basket
{
    public const COOKIE_NAME = 'eshop';

    private static array $data = [];

    static function init(): void
    {
        self::read();
    }

    static function create(): void
    {
        self::$data = ['order-id' => self::generateOrderId()];
        self::save();
    }

    static function read(): void
    {
        $raw = $_COOKIE[self::COOKIE_NAME] ?? null;
        $data = $raw ? json_decode($raw, true) : null;
        if (is_array($data) && isset($data['order-id'])) {
            self::$data = $data;
        } else {
            self::create();
        }
    }

    static function add(int $itemId, int $quantity = 1): void
    {
        self::$data[$itemId] = (self::$data[$itemId] ?? 0) + $quantity;
        self::save();
    }

    static function remove(int $itemId): void
    {
        unset(self::$data[$itemId]);
        self::save();
    }

    static function save(): void
    {
        setcookie(self::COOKIE_NAME, json_encode(self::$data), [
            'expires' => time() + 30 * 24 * 3600,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    static function clear(): void
    {
        self::create();
    }

    static function orderId(): string
    {
        return self::$data['order-id'];
    }

    
    static function items(): array
    {
        return array_filter(
            self::$data,
            static fn($key) => $key !== 'order-id',
            ARRAY_FILTER_USE_KEY
        );
    }

    static function count(): int
    {
        return count(self::items());
    }

    private static function generateOrderId(): string
    {
        return bin2hex(random_bytes(6));
    }
}