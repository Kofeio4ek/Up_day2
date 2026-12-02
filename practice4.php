<meta charset="UTF-8">
<?php
// Практическая работа №4
// Основы ООП в PHP: классы, объекты, свойства, методы, конструктор

// =====================================================
// Задание 1: «Класс Книга»
// =====================================================

class Book
{
    public $title;
    public $author;
    private $year;
    private $pages;

    public function __construct($title, $author, $year, $pages)
    {
        $this->title  = $title;
        $this->author = $author;
        $this->year   = $this->checkYear($year);
        $this->pages  = $pages;
    }

    // Проверка года: не раньше 1450 и не позже текущего, иначе 0 («год неизвестен»)
    private function checkYear($year)
    {
        $current = (int)date("Y");
        if ($year < 1450 || $year > $current) {
            return 0;
        }
        return $year;
    }

    public function getInfo()
    {
        $year = $this->year === 0 ? "год неизвестен" : "{$this->year} г.";
        return "\"{$this->title}\", {$this->author}, {$year}, {$this->pages} стр.";
    }

    public function isThick()
    {
        return $this->pages > 500;
    }

    public function getYear()
    {
        return $this->year;
    }

    public function setYear($y)
    {
        $this->year = $this->checkYear($y);
    }
}

echo "<h2>Задание 1. Класс Книга</h2>";

$books = [
    new Book("Война и мир", "Л. Н. Толстой", 1869, 1225),
    new Book("Мастер и Маргарита", "М. А. Булгаков", 1967, 480),
    new Book("Старинная рукопись", "Неизвестный автор", 1200, 310),
];

foreach ($books as $book) {
    echo $book->getInfo();
    if ($book->isThick()) {
        echo " — объёмное издание";
    }
    echo "<br>";
}

// Проверка сеттера
$books[1]->setYear(3000);
echo "После setYear(3000): " . $books[1]->getInfo() . "<br>";
$books[1]->setYear(1966);
echo "После setYear(1966): " . $books[1]->getInfo() . "<br>";


// =====================================================
// Задание 2: «Корзина интернет-магазина»
// =====================================================

class Product
{
    public $title;
    public $price;

    public function __construct($title, $price)
    {
        $this->title = $title;
        $this->price = $price;
    }

    public function printInfo()
    {
        echo "{$this->title} — {$this->price} руб.<br>";
    }

    public function priceWithDiscount($percent)
    {
        return $this->price - $this->price * $percent / 100;
    }
}

class Cart
{
    private $items = [];
    public static $totalCarts = 0;

    public function __construct()
    {
        self::$totalCarts++;
    }

    // Тип Product в параметре: передать можно только объект этого класса
    public function addProduct(Product $p)
    {
        $this->items[] = $p;
    }

    public function getTotal()
    {
        $sum = 0;
        foreach ($this->items as $item) {
            $sum += $item->price;
        }
        return $sum;
    }

    public function getCount()
    {
        return count($this->items);
    }

    public function printReceipt()
    {
        echo "<h3>Чек</h3>";
        $i = 1;
        foreach ($this->items as $item) {
            echo "{$i}. {$item->title} — {$item->price} руб.<br>";
            $i++;
        }
        echo "<hr>";
        echo "Количество товаров: " . $this->getCount() . "<br>";

        $total = $this->getTotal();
        echo "Сумма: {$total} руб.<br>";

        if ($total > 10000) {
            $discount = $total * 5 / 100;
            $final = $total - $discount;
            echo "Скидка 5%: -{$discount} руб.<br>";
            echo "<b>Итого к оплате: {$final} руб.</b><br>";
        } else {
            echo "<b>Итого к оплате: {$total} руб.</b><br>";
        }
    }
}

echo "<h2>Задание 2. Корзина интернет-магазина</h2>";

// Корзина со скидкой
$cart = new Cart();
$cart->addProduct(new Product("Смартфон", 25000));
$cart->addProduct(new Product("Учебник по PHP", 900));
$cart->addProduct(new Product("Наушники", 3500));
$cart->addProduct(new Product("Чехол", 600));
$cart->printReceipt();

// Небольшая корзина без скидки
$cart2 = new Cart();
$cart2->addProduct(new Product("Тетрадь", 80));
$cart2->printReceipt();

echo "<br>Создано корзин: " . Cart::$totalCarts;
