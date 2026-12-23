<?php

class Eshop
{
    private static ?PDO $db = null;

    

    static function init(array $config): void
    {
        $dsn = "mysql:host={$config['HOST']};dbname={$config['NAME']};charset=utf8mb4";
        self::$db = new PDO($dsn, $config['USER'], $config['PASS'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    static function db(): PDO
    {
        return self::$db;
    }

    
    
    

    

    static function addItemToCatalog(Book $book): int
    {
        $statement = self::$db->prepare('CALL spAddItemToCatalog(?, ?, ?, ?)');
        $statement->execute([$book->title, $book->author, $book->price, $book->pubyear]);
        $row = $statement->fetch(PDO::FETCH_ASSOC);

        return $row ? (int)$row['id'] : 0;
    }

    

    static function getItemsFromCatalog(): Iterator
    {
        $statement = self::$db->query('CALL spGetCatalog()');

        return new IteratorIterator($statement);
    }

    
    
    

    static function addItemToBasket(int $itemId): void
    {
        Basket::add($itemId);
    }

    static function removeItemFromBasket(int $itemId): void
    {
        Basket::remove($itemId);
    }

    

    static function getItemsFromBasket(): Iterator
    {
        $items = Basket::items();
        if (!$items) {
            return new IteratorIterator(new ArrayIterator([]));
        }
        $statement = self::$db->prepare('CALL spGetItemsForBasket(?)');
        $statement->execute([self::basketToJson($items)]);

        return new IteratorIterator($statement);
    }

    
    
    

    

    static function saveOrder(Order $order): bool
    {
        $statement = self::$db->prepare('CALL spSaveOrder(?, ?, ?, ?, ?)');
        $statement->execute([
            $order->id,
            $order->customer,
            $order->email,
            $order->phone,
            $order->address,
        ]);

        $items = self::$db->prepare('CALL spSaveOrderedItems(?, ?)');
        $items->execute([$order->id, self::basketToJson($order->items)]);

        Basket::clear();

        return true;
    }

    

    static function getOrders(): Iterator
    {
        $statement = self::$db->query('CALL spGetOrders()');

        return new IteratorIterator($statement);
    }

    

    static function getOrderedItems(string $orderId): Iterator
    {
        $statement = self::$db->prepare('CALL spGetOrderedItems(?)');
        $statement->execute([$orderId]);

        return new IteratorIterator($statement);
    }

    
    
    

    static function userAdd(User $user): bool
    {
        $statement = self::$db->prepare('CALL spSaveAdmin(?, ?, ?)');
        $statement->execute([
            $user->login,
            self::createHash($user->password),
            $user->email,
        ]);

        return true;
    }

    static function userCheck(User $user): bool
    {
        return self::userGet($user) !== null;
    }

    

    static function userGet(User $user): ?User
    {
        $statement = self::$db->prepare('CALL spGetAdmin(?)');
        $statement->execute([$user->login]);
        $row = $statement->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }
        $found = new User($row['login'], $row['password'], $row['email']);
        $found->id = (int)$row['id'];

        return $found;
    }

    static function createHash(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    static function isAdmin(): bool
    {
        return !empty($_SESSION['admin']);
    }

    static function logIn(string $login): void
    {
        $_SESSION['admin'] = $login;
    }

    static function logOut(): void
    {
        unset($_SESSION['admin']);
    }

    

    private static function basketToJson(array $items): string
    {
        return json_encode(
            array_map(
                static fn(int $quantity, int $id) => ['id' => $id, 'quantity' => $quantity],
                $items,
                array_keys($items),
            ),
        );
    }
}