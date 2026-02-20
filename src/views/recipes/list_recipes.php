<h3> Recette </h3>

<a href="/">page précédente </a>

<ul>
    <?php /** @var array $recipes */ ?>
    <?php foreach($recipes as $recipe) : ?>
    <li>
        <a href="/recipe/show?id=<?=$recipe['id']?>"><?= $recipe['name']?></a>
    </li>
    <?php  endforeach; ?>
</ul>
<a href="/recipe/create">Ajouter une recette</a>