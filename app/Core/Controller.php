<?php
declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected function view(string $template, array $data = []): void
    {
        render($template, $data);
    }

    protected function redirect(string $path): never
    {
        redirect_to($path);
    }
}
