<?php
class HomeController
{
    public function index(): void
    {
        header('Location: /scooters/list');
        exit;
    }

    // Намеренная ошибка для демонстрации логов (задание 6.4)
    public function boom(): void
    {
        $data = ['a' => 1];
        echo $data['b']; // Warning: Undefined array key "b" -> пишем в logs/error.log
        echo 10 / 0;     // Warning: Division by zero -> пишем в logs/error.log
    }
}