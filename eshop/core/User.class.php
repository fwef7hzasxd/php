<?php

class User
{
    public int $id = 0;

    public function __construct(
        public string $login = '',
        public string $password = '',
        public string $email = '',
    ) {
    }
}