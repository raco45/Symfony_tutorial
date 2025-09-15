<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProductController extends AbstractController
{
    #[Route('/product', name: 'product_index')] // name: nos permite identificar la ruta, lo que es util para redireccionar, o llamar rutas. Debe ser unico
    public function index(): Response
    {
        return $this->render('product/index.html.twig', [
            'controller_name' => 'ProductController',          // array asociativo que pasamos a la vista, de esta forma se le pasan datos al template de la vista. 
        ]);                                                    //   controller_name es la clave y ProductController es el valor, este valor puede ser llamado desde el template de la vista                         
    }// render es un metodo heredado de AbstractController 
}
