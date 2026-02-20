<h4> <?= $ingredient['name'] ?> </h4>

<a href="/ingredients">page précédente </a>

<form action="/ingredient/update" method="post">
    <input type="hidden" name="id" value="<?= $_GET['id'] ?>">
    <label for="name">Nom: </label>
    <input type="text" name="name" value="<?= $ingredient['name'] ?>"><br>
    <button type="submit" >Modifier</button>
</form>

<form action="/ingredient/destroy" method="post">
    <input type="hidden" name="id" value="<?= $_GET['id'] ?>">
    <button type="submit">supprimer</button>
</form>

