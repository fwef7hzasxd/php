<?php

class Book
{
    public int $id = 0;

    public function __construct(
        public string $title = '',
        public string $author = '',
        public float $price = 0.0,
        public int $pubyear = 0,
    ) {
    }
}