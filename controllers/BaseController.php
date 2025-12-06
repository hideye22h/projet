<?php

abstract class BaseController
{
    protected function render(string $view, array $params = []): void
    {
        $user = current_user();
        extract($params);

        ob_start();
        require __DIR__ . '/../views/' . $view . '.php';
        $content = ob_get_clean();

        require __DIR__ . '/../templates/layout.php';
    }
}


