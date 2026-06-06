<?php

namespace App\Controllers;
use App\Http\Request;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;

class HomeController extends Controller
{
    /**
     * @throws SyntaxError
     * @throws RuntimeError
     * @throws LoaderError
     */
    public function index(Request $request): string {
        $userAgent = $request->header('User-Agent');
        $token = $request->header('Authorization', "Token is missing");
        return $this->render('home.twig', [
            'userAgent' => $userAgent,
            'token' => $token,
            'posts' => [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12]
        ]);
    }

    /**
     * @throws SyntaxError
     * @throws RuntimeError
     * @throws LoaderError
     */
    public function about(Request $request): string {
        return $this->render('about.twig');
    }

    /**
     * @throws SyntaxError
     * @throws RuntimeError
     * @throws LoaderError
     */
    public function post(Request $request, $id): string {
        return $this->render('post.twig', [
            'id' => $id,
        ]);
    }
}
