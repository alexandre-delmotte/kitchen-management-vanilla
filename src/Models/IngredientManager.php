<?php
namespace App\Models;

use PDO;

class IngredientManager {
    private PDO $db;

    public function __construct() {
    // Dès qu'on crée le Manager, il récupère la connexion !
    $this->db = Database::getConnection();
    }

    public function getAll(): array {
        $stmt = $this->db->query("SELECT * FROM ingredients");
        return $stmt->fetchAll();
    }
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM ingredients WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    public function store($name){
        $stmt = $this->db->prepare("INSERT INTO ingredients (name) VALUES (:name)");
        $stmt->execute([
            ':name'     => $name,

        ]);
    }
    public function update($id, $name){
        $stmt = $this->db->prepare("UPDATE ingredients SET name = :name WHERE id = :id");
        $stmt->execute([
            ':id'       => $id,
            ':name'     => $name,
        ]);
    }
    public function destroy($id){
        $stmt= $this->db->prepare("DELETE FROM ingredients WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }

    public function getAvailableForRecipe($recipeId) {
        $sql = "SELECT * FROM ingredients 
            WHERE id NOT IN (
                SELECT ingredient_id FROM recipe_ingredient WHERE recipe_id = :recipe_id
            )";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':recipe_id' => $recipeId]);
        return $stmt->fetchAll();
    }

}