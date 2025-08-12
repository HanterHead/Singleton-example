<?php
final class Singleton
{
    /**
     * self - ссылается сам на себя, какой-то тип данных по умолчанию, а вопрос перед ним "?" это "или"
     * т.е., либо это self, либо это null
     */
    private static ?self $instance = null;

    private static string $name;


    /**
     * Записывает в переменную
     */
    public static function setName(string $name): void
    {
        self::$name = $name;
    }

    /**
     * Получает из переменной
     */
    public static function getName(): string
    {
        return self::$name;
    }

    /**
     * На выходе возвращаем :self.
     * Это единственный в своём роде объект и другого быть не может.
     * Проверяем наличие объекта, если его нет создаем, если создан, мы должны его вернуть
     * и запретить создание 2,3,4 экземпляра класса.
    **/
    public static function getInstance(): self
    {
        if (self::$instance == null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Запрет на клонирование
     */
    public function __clone(): void
    {
        // TODO: Implement __clone() method.
    }

    /**
     * ХЗ зачем надо. Автор не объяснил.
     */
    public function __wakeup(): void
    {
        // TODO: Implement __wakeup() method.
    }
}

/**
 * Пример работы
 */
$connection = Singleton::getInstance();
$connection::setName('laravel');

var_dump($connection::getName());