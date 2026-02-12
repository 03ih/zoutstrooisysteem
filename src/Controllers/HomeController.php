<?php

declare(strict_types=1);

namespace App\Controllers;

use Psr\Http\Message\ResponseInterface;
use Framework\Controller\AbstractController;

class HomeController extends AbstractController
{
    public function index(): ResponseInterface
    {
        return $this->redirect("/products");
    }
}
