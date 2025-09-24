<?php
// public/index.php
namespace Ludovic\Tp5\Controlers;
use Pecee\Http\Middleware\Exceptions\TokenMismatchException;
use Pecee\SimpleRouter\Exceptions\NotFoundHttpException;
use Pecee\SimpleRouter\SimpleRouter;

// load composer dependencies
require_once '../../vendor/autoload.php';

// Load our helpers
require_once '../../src/helpers.php';

/* Load external routes file */
require_once '../routes/web.php';


/**
 * The default namespace for route-callbacks, so we don't have to specify it each time.
 * Can be overwritten by using the namespace config option on your routes.
 */

SimpleRouter::setDefaultNamespace('Ludovic\Tp5\Controlers');

// Start the routing
try {
    SimpleRouter::start();
} catch (TokenMismatchException|NotFoundHttpException|\Pecee\SimpleRouter\Exceptions\HttpException $e) {
    throw new Exception($e->getMessage(), $e->getCode(), $e);
}
