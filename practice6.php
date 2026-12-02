<meta charset="UTF-8">
<?php
// Практическая работа №6
// Наследование, абстрактные классы, интерфейсы и трейты

// =====================================================
// Задание 1: Зоопарк: наследование и абстракция
// =====================================================

echo "<h2>Задание 1. Зоопарк: наследование и абстракция</h2>";

// Практическая работа №6, Задание 1: «Зоопарк: наследование и абстракция»

interface Pet
{
    public function play();
}

abstract class Animal
{
    public $name;

    public function __construct($name)
    {
        $this->name = $name;
    }

    abstract public function makeSound();

    public function introduce()
    {
        echo "Меня зовут {$this->name}, и я говорю: {$this->makeSound()}<br>";
    }
}

class Dog extends Animal implements Pet
{
    public function makeSound()
    {
        return "Гав!";
    }

    public function play()
    {
        echo "{$this->name} приносит мячик и виляет хвостом<br>";
    }
}

class Cat extends Animal implements Pet
{
    public function makeSound()
    {
        return "Мяу!";
    }

    public function play()
    {
        echo "{$this->name} гоняется за клубком ниток<br>";
    }
}

class Cow extends Animal
{
    public function makeSound()
    {
        return "Му-у!";
    }
}

$animals = [
    new Dog("Шарик"),
    new Cat("Мурка"),
    new Cow("Бурёнка"),
];

echo "<h3>Знакомство</h3>";
foreach ($animals as $animal) {
    $animal->introduce();
}

echo "<h3>Игры с домашними животными</h3>";
foreach ($animals as $animal) {
    if ($animal instanceof Pet) {
        $animal->play();
    } else {
        echo "{$animal->name} — не домашнее животное, играть не будет<br>";
    }
}

// =====================================================
// Задание 2: Система уведомлений
// =====================================================

echo "<h2>Задание 2. Система уведомлений</h2>";

// Практическая работа №6, Задание 2: «Система уведомлений»

trait Formatter
{
    // Флаг: если true, текст выводится заглавными буквами
    public static $uppercase = false;

    public function format($text)
    {
        if (self::$uppercase) {
            $text = mb_strtoupper($text);
        }
        return "[" . date("d.m.Y H:i:s") . "] " . $text;
    }
}

interface Notifiable
{
    public function send($message);
    public function getChannel();
}

abstract class Notification implements Notifiable
{
    use Formatter;

    protected $recipient;

    public function __construct($recipient)
    {
        $this->recipient = $recipient;
    }

    public function log($message)
    {
        echo $this->format("Канал: {$this->getChannel()}; получатель: {$this->recipient}; сообщение: {$message}") . "<br>";
    }

    abstract public function send($message);
}

class EmailNotification extends Notification
{
    public function send($message)
    {
        echo "Письмо отправлено на {$this->recipient}<br>";
    }

    public function getChannel()
    {
        return "Email";
    }
}

class SmsNotification extends Notification
{
    public function send($message)
    {
        echo "SMS отправлено на номер {$this->recipient}<br>";
    }

    public function getChannel()
    {
        return "SMS";
    }
}

class PushNotification extends Notification
{
    public function send($message)
    {
        echo "Push-уведомление отправлено на устройство {$this->recipient}<br>";
    }

    public function getChannel()
    {
        return "Push";
    }
}

function notifyAll(array $channels, $message)
{
    foreach ($channels as $channel) {
        $channel->send($message);
        $channel->log($message);
    }
}

$channels = [
    new EmailNotification("student@example.com"),
    new SmsNotification("+7 900 123-45-67"),
    new PushNotification("device-42"),
];

echo "<h3>Обычный режим</h3>";
notifyAll($channels, "Завтра переносится пара по информатике");

echo "<h3>Режим заглавных букв</h3>";
Notification::$uppercase = true;
notifyAll($channels, "Завтра переносится пара по информатике");
