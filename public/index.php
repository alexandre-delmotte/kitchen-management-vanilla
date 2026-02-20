<?php
require_once __DIR__ . '/../vendor/autoload.php';
use App\Controllers\IngredientController;
use App\Controllers\RecipeController;

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$action = match ($uri) {
    '/'                      => require __DIR__ . '/../src/views/home.php',

    '/ingredients'           => (new IngredientController())->index(),
    '/ingredient/create'     => (new IngredientController())->create(),
    '/ingredient/store'      => (new IngredientController())->store(),
    '/ingredient/show'       => (new IngredientController())->show(),
    '/ingredient/update'     => (new IngredientController())->update(),
    '/ingredient/destroy'    => (new IngredientController())->destroy(),

    '/recipes'               => (new RecipeController())->index(),
    '/recipe/create'         => (new RecipeController())->create(),
    '/recipe/store'          => (new RecipeController())->store(),
    '/recipe/show'           => (new RecipeController())->show(),
    '/recipe/update'         => (new RecipeController())->update(),
    '/recipe/destroy'        => (new RecipeController())->destroy(),

    '/add/ingredient'        => (new RecipeController())->addIngredientToRecipe(),
    '/remove/ingredient'     => (new RecipeController())->removeIngredientFromRecipe(),

    default                  => http_response_code(404)
};