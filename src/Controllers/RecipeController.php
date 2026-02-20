<?php
namespace App\Controllers;

use App\Models\IngredientManager;
use App\Models\RecipeManager;

class RecipeController
{
    public function index(){
        $manager = new RecipeManager();
        $recipes = $manager->fetchAll();
        require __DIR__ . "/../views/recipes/list_recipes.php";

    }
    public function create(){
        require __DIR__ . "/../views/recipes/create_recipe.php";
    }
    public function store(){
        $name = $_POST['name'];
        $manager = new RecipeManager();
        $manager->store($name);
        header('Location: /recipes');
        exit;
    }
    public function show(){
        $id= $_GET['id'];

        $recipeManager = new RecipeManager();
        $recipe = $recipeManager->getById($id);

        $recipeIngredients = $recipeManager->listIngredientOfRecipe($id);

        $ingredientManager = new IngredientManager();
        $ingredients = $ingredientManager->getAvailableForRecipe($id);

        require __DIR__ . "/../views/recipes/show_recipe.php";
    }
    public function update(){
        $id = $_POST['id'];
        $name = $_POST['name'];

        $manager = new RecipeManager();
        $manager->update($id, $name);
        header('Location: /recipes');
        exit;
    }
    public function destroy(){
        $id = $_POST['id'];

        $manager = new RecipeManager();
        $manager->destroy($id);
        header('Location: /recipes');
        exit;
    }

    public function addIngredientToRecipe(){
        $ingredientId = $_POST['ingredient_id'];
        $recipeId     = $_POST['recipe_id'];
        $quantity     = $_POST['quantity'];
        $unit         = $_POST['unit'];

        $manager = new RecipeManager();
        $manager->addIngredientToRecipe($ingredientId, $recipeId, $quantity, $unit);

        header('Location: /recipe/show?id=' . $recipeId);
        exit;
    }

    public function removeIngredientFromRecipe() {
        $recipeId = $_POST['recipe_id'];
        $ingredientId = $_POST['ingredient_id'];

        $manager = new RecipeManager();
        $manager->removeIngredientFromRecipe($recipeId, $ingredientId);

        header('Location: /recipe/show?id=' . $recipeId);
        exit;
    }
}