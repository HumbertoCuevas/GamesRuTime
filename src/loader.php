<?php
require_once __DIR__ . '/FrontController.php';
require_once __DIR__ . '/utils/SimpleLogger.php';
require_once __DIR__ . '/persistence/MyConnection.php';
require_once __DIR__ . '/persistence/entity/Game.php';
require_once __DIR__ . '/persistence/entity/User.php';
require_once __DIR__ . '/persistence/entity/Console.php';
require_once __DIR__ . '/persistence/entity/Studio.php';
require_once __DIR__ . '/persistence/entity/OrderItem.php';
require_once __DIR__ . '/persistence/entity/Offer.php';
require_once __DIR__ . '/persistence/repository/Repository.php';
require_once __DIR__ . '/persistence/repository/RepositoryGame.php';
require_once __DIR__ . '/persistence/repository/RepositoryUser.php';
require_once __DIR__ . '/persistence/repository/RepositoryConsole.php';
require_once __DIR__ . '/persistence/repository/RepositoryStudio.php';
require_once __DIR__ . '/persistence/repository/RepositoryOrderItem.php';
require_once __DIR__ . '/persistence/repository/RepositoryOffer.php';
require_once __DIR__ . '/controller/Controller.php';
require_once __DIR__ . '/controller/ControllerGame.php';
require_once __DIR__ . '/controller/ControllerUser.php';
require_once __DIR__ . '/controller/ControllerConsole.php';
require_once __DIR__ . '/controller/ControllerStudio.php';
require_once __DIR__ . '/controller/ControllerOrderItem.php';
require_once __DIR__ . '/controller/ControllerOffer.php';
$frontController = new FrontController();
// Conexion PDO diferida: las paginas informativas abren aun sin importar SQL.
