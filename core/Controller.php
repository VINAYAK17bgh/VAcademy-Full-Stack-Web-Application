<?php

declare(strict_types=1);

class Controller
{
    protected function render(string $view, array $data = []): void
    {
        if (!empty($data)) {
            extract($data, EXTR_SKIP);
        }

        require __DIR__ . '/../views/' . $view . '.php';
    }
}
