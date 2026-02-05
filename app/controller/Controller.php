<?php

declare(strict_types=1);

namespace App\Controller;

/**
 * Class Controller
 * An abstract base controller with rendering capabilities.
 */
abstract class Controller
{
    /**
     * Renders a view file with the given data.
     *
     * @param string $view The name of the view file (without extension).
     * @param array $data The data to extract into the view's scope.
     * @return string The rendered HTML.
     */
    protected static function render(string $view, array $data = []): string
    {
        extract($data);

        ob_start();
        include __DIR__ . '/../view/' . $view . '.php';
        return ob_get_clean();
    }
}
