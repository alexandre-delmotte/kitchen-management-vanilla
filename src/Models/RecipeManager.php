<?php
namespace App\Models;
use PDO;
class RecipeManager
{
    private PDO $db;

    public function __construct() {
        // Dès qu'on crée le Manager, il récupère la connexion !
        $this->db = Database::getConnection();
    }
    public function fetchAll(){
        $stmt = $this->db->query('SELECT * FROM recipes');
        return $stmt->fetchAll();
    }
    public function getById($id){
        $stmt = $this->db->prepare('SELECT * FROM recipes WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    public function store($name){
        $stmt = $this->db->prepare('INSERT INTO recipes (`name`) Values ( :name)');
        $stmt->execute([
                ':name' => $name
            ]);
    }
    public function update($id, $name){
        $stmt = $this->db->prepare('UPDATE recipes SET `name` = :name WHERE `id` = :id');
        $stmt->execute([
            ':id'   => $id,
            ':name' => $name
        ]);
    }

    public function destroy($id){
        $stmt = $this->db->prepare('DELETE FROM recipes WHERE `id` = :id');
        $stmt->execute([
            ':id'   => $id
        ]);
    }

    public function addIngredientToRecipe($ingredientId, $recipeId, $quantity, $unit){
        $stmt = $this->db->prepare('INSERT INTO recipe_ingredient (`recipe_id`, `ingredient_id`, `quantity`,`unit`) Values ( :recipe_id, :ingredient_id, :quantity, :unit)');
        $stmt->execute([
            ':recipe_id'    => $recipeId,
            ':ingredient_id'=> $ingredientId,
            ':quantity'     => $quantity,
            ':unit'         =>$unit
        ]);
    }
    public function listIngredientOfRecipe($recipeId){
        $sql = 'SELECT ingredients.name, recipe_ingredient.quantity, recipe_ingredient.unit, recipe_ingredient.ingredient_id 
            FROM recipe_ingredient
            INNER JOIN ingredients ON recipe_ingredient.ingredient_id = ingredients.id
            WHERE recipe_ingredient.recipe_id = :recipe_id';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':recipe_id' => $recipeId]);
        return $stmt->fetchAll();
    }

    public function removeIngredientFromRecipe($recipeId, $ingredientId) {
        $stmt = $this->db->prepare("DELETE FROM recipe_ingredient WHERE recipe_id = :recipe_id AND ingredient_id = :ingredient_id");
        $stmt->execute([
            ':recipe_id' => $recipeId,
            ':ingredient_id' => $ingredientId
        ]);
    }
}