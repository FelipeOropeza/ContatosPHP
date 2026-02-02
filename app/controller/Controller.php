<?php

namespace App\Controller;

abstract class Controller
{
    protected static function render($view, $data = [])
    {
        extract($data);
        include __DIR__ . '/../view/' . $view . '.php';
    }
}