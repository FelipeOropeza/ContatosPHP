<?php

namespace App\Controller;

abstract class Controller
{
    protected static function render($view, $data = [])
    {
        extract($data);

        ob_start();
        include __DIR__ . '/../view/' . $view . '.php';
        return ob_get_clean();
    }
}
