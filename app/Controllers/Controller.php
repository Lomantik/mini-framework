<?php

namespace App\Controllers;
use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;
use Twig\Loader\FilesystemLoader;

abstract class Controller
{
    protected Environment $twig;

    public function __construct() {
        $loader = new FilesystemLoader(__DIR__ . "/../../views");
        $this->twig = new Environment($loader, [
            'cache' => false,
            'auto_reload' => true,
        ]);
    }

    /**
     * @throws SyntaxError
     * @throws RuntimeError
     * @throws LoaderError
     */
    protected function render(string $template, array $data = []): string {
        return $this->twig->render($template, $data);
    }
}
