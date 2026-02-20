<?php
namespace App\Controllers;

use App\Models\IngredientManager;


class IngredientController
{
    public function index()
    {
        $manager = new IngredientManager();
        $ingredients = $manager ->getAll();
        require __DIR__ . '/../views/ingredients/list_ingredients.php';
    }

    public function create(){
        require __DIR__ . '/../views/ingredients/create_ingredient.php';
    }

    public function store(){
        $name = $_POST['name'];

        $manager = new IngredientManager();
        $manager->store($name);
        header('Location: /ingredients');
        exit;
    }

    public function show(){
        $id = $_GET['id'];
        $manager = new IngredientManager();
        $ingredient = $manager->getById($id);
        require __DIR__ . '/../views/ingredients/show_ingredient.php';

    }

    public function update(){
        $id = $_POST['id'];
        $name = $_POST['name'];

        $manager = new IngredientManager();
        $manager->update($id, $name);
        header('Location: /ingredients');
        exit;
    }

    public function destroy(){
        $id = $_POST['id'];
        $manager = new IngredientManager();
        $manager->destroy($id);
        header('Location: /ingredients');
        exit;
    }
}