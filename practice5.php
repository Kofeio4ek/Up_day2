<meta charset="UTF-8">
<?php
// Практическая работа №5
// Константы классов и магические методы

// =====================================================
// Задание 1: Класс Дробь
// =====================================================

echo "<h2>Задание 1. Класс Дробь</h2>";

// Практическая работа №5, Задание 1: «Класс Дробь»

class Fraction
{
    const DEFAULT_DENOMINATOR = 1;

    private $numerator;
    private $denominator;

    public function __construct($numerator, $denominator)
    {
        if ($denominator == 0) {
            echo "Предупреждение: знаменатель не может быть равен 0, "
               . "заменён на " . self::DEFAULT_DENOMINATOR . "<br>";
            $denominator = self::DEFAULT_DENOMINATOR;
        }
        $this->numerator   = $numerator;
        $this->denominator = $denominator;
    }

    public function __toString()
    {
        return "{$this->numerator}/{$this->denominator}";
    }

    public function toDecimal()
    {
        return round($this->numerator / $this->denominator, 2);
    }

    // Срабатывает при обращении к недоступным (private) или несуществующим свойствам
    public function __get($name)
    {
        switch ($name) {
            case "decimal":
                return $this->toDecimal();
            case "numerator":
                return $this->numerator;
            case "denominator":
                return $this->denominator;
            default:
                return "нет такого свойства";
        }
    }
}

$a = new Fraction(3, 4);
echo "Дробь: " . $a . ", десятичная: " . $a->decimal . "<br>";

$b = new Fraction(10, 0);
echo "Дробь: " . $b . ", десятичная: " . $b->decimal . "<br>";

echo "Числитель a: " . $a->numerator . "<br>";
echo "Знаменатель a: " . $a->denominator . "<br>";
echo "Свойство color: " . $a->color . "<br>";

// =====================================================
// Задание 2: Игровой персонаж с журналом событий
// =====================================================

echo "<h2>Задание 2. Игровой персонаж с журналом событий</h2>";

// Практическая работа №5, Задание 2: «Игровой персонаж с журналом событий»

class GameCharacter
{
    const MAX_HP     = 100;
    const MIN_DAMAGE = 5;
    const MAX_DAMAGE = 25;

    private $name;
    private $hp;
    private $level;
    private $log = [];

    public function __construct($name)
    {
        $this->name  = $name;
        $this->hp    = self::MAX_HP;
        $this->level = 1;
        $this->log[] = "Создан персонаж {$name} (HP " . self::MAX_HP . ", уровень 1)";
    }

    public function takeDamage($dmg)
    {
        $this->hp = max(0, $this->hp - $dmg);
        $this->log[] = "Получен урон: {$dmg}. Осталось HP: {$this->hp}";
    }

    public function heal($amount)
    {
        $this->hp = min(self::MAX_HP, $this->hp + $amount);
        $this->log[] = "Лечение на {$amount}. Текущее HP: {$this->hp}";
    }

    public function levelUp()
    {
        $this->level++;
        $this->log[] = "Уровень повышен до {$this->level}";
    }

    public function __toString()
    {
        return "Герой {$this->name}: HP {$this->hp}/" . self::MAX_HP . ", уровень {$this->level}";
    }

    // Перехват вызовов несуществующих методов, например attackWithSword("Гоблин")
    public function __call($method, $args)
    {
        $prefix = "attackWith";
        if (str_starts_with($method, $prefix) && strlen($method) > strlen($prefix)) {
            $weapon = substr($method, strlen($prefix));
            $enemy  = $args[0] ?? "неизвестный противник";
            $damage = random_int(self::MIN_DAMAGE, self::MAX_DAMAGE);
            $this->log[] = "Атака оружием {$weapon}: урон {$damage} (противник: {$enemy})";
            return $damage;
        }
        echo "Такой способности нет<br>";
        return null;
    }

    public function printLog()
    {
        echo "<ol>";
        foreach ($this->log as $entry) {
            echo "<li>{$entry}</li>";
        }
        echo "</ol>";
    }
}

// Демонстрация
$hero = new GameCharacter("Артур");

$hero->attackWithSword("Гоблин");
$hero->attackWithBow("Орк");
$hero->attackWithAxe("Тролль");

$hero->takeDamage(35);
$hero->heal(20);
$hero->levelUp();

$hero->castFireball();   // несуществующая способность

echo $hero . "<br>";
echo "<h3>Журнал событий</h3>";
$hero->printLog();
