<h3> Ingrédient</h3>

<a href="/">page précédente </a>

<ul>
    <?php /** @var array $ingredients */ ?>
    <?php foreach ($ingredients as $ingredient) : ?>
        <li>
            <a href="/ingredient/show?id=<?= $ingredient['id'] ?>"><?= $ingredient['name'] ?></a>
        </li>
    <?php endforeach; ?>
</ul>

<a href="/ingredient/create">Ajouter un ingrédient</a>


