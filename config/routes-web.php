<?php
use Raphaelahmn\GestionTempsToilettes;
use Raphaelahmn\GestionTempsToilettes\Controller\IndexController;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
$app->get('/', [IndexController::class, 'welcome']);