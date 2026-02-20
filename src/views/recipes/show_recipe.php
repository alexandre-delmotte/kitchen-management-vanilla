<h4> <?= $recipe['name'] ?> </h4>
<a href="/recipes">page précédente </a>

<form action="/recipe/update" method="post">
    <input type="hidden" name="id" value="<?= $recipe['id'] ?>">
    <label> name:
        <input type="text" name="name" value="<?= $recipe['name'] ?>">
    </label>
    <button type="submit">Modifier</button>
</form>

<ul>
    <?php foreach ($recipeIngredients as $recipeIngredient): ?>
        <li>
            <?= $recipeIngredient['quantity'] ?> <?= $recipeIngredient['unit'] ?> de <?= $recipeIngredient['name'] ?>
            <form action="/remove/ingredient" method="post" style="display:inline;">
                <input type="hidden" name="recipe_id" value="<?= $recipe['id'] ?>">
                <input type="hidden" name="ingredient_id" value="<?= $recipeIngredient['ingredient_id'] ?>">
                <button type="submit" style="color:red; border:none; background:none; cursor:pointer;">✖</button>
            </form>
        </li>
    <?php endforeach; ?>
</ul>
<h4>Ajouter un ingrédient à la recette</h4>

<form action="/add/ingredient" method="post">
    <input type="hidden" name="recipe_id" value="<?= $recipe['id'] ?>">

    <label>Ingrédient :
        <select name="ingredient_id">
            <?php foreach ($ingredients as $ingredient): ?>
                <option value="<?= $ingredient['id'] ?>"><?= $ingredient['name'] ?></option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>Quantité :
        <input type="number" step="0.1" name="quantity" required>
    </label>

    <label>Unité :
        <select name="unit">
            <option value="kg">kg</option>
            <option value="g">g</option>
            <option value="ml">ml</option>
            <option value="cl">cl</option>
            <option value="unités">unités</option>
        </select>
    </label>

    <button type="submit">Ajouter à la recette</button>
</form>

<form action="/recipe/destroy" method="post">
    <input type="hidden" name="id" value="<?= $recipe['id'] ?>">
    <button type="submit">Supprimer la recette</button>
</form>