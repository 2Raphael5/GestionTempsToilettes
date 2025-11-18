<?php
namespace Raphaelahmn\GestionTempsToilettes\Controller;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Views\PhpRenderer;
class IndexController
{
   public static function test()
   {
      echo "work";
   }
   /**
    * Affiche la liste de tous les livres
    */
   public function welcome(Request $request, Response $response, array $args): Response
   {
      $renderer = new PhpRenderer("../view");
      $renderer->setLayout("layout.php");
      $data = [
         'classes' => avoirTouteLesClasses()
      ];
      return $renderer->render($response, 'index.php', $data);
   }
}