<?php
include "CRUD/admin.php";
include "CRUD/version.php";  
include "CRUD/genres.php";
include "CRUD/realisateurs.php";
include "CRUD/support.php";
include "CRUD/films.php";
include "CRUD/acteur.php";
include "CRUD/film_acteurs.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Gestion admin</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<body>    
<div class="container">
<?php
    $acteurs = getActeurs();
    $realisateurs = getRealisateurs();
    $genres = getGenres();
    $versions = getVersions();
    $films = getFilms();
    $filmActeurs = getFilmActeurs();
    $admin = getAdmins();
    $supports = getSupports();
?>

<h3>Admin</h3>
<table class="table table-bordered">
    <thead>
    <tr>
        <th>Email</th>
        <th>Pwd</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($admin as $adm): ?>
        <tr>
            <form action="CRUD/admin.php" method="post">
                <td><input type="text" name="email" value="<?= htmlspecialchars($adm['email']) ?>"></td>
                <td><input type="text" name="pwd" value="<?= htmlspecialchars($adm['pwd']) ?>"></td>
                <td>
                    <input type="hidden" name="id" value="<?= $adm['id'] ?>">
                    <button name="action" value="update" class="btn btn-primary btn-sm">Update</button>
                    <button name="action" value="delete" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">Delete</button>
                </td>
            </form>
        </tr>
        
    <?php endforeach; ?>
        <tr>
            <form action="CRUD/admin.php" method="post">
                <td><input type="text" name="email"></td>
                <td><input type="text" name="pwd"></td>
                <td>
                    <button name="action" value="insert" class="btn btn-primary btn-sm">Ajouter</button>
                </td>
            </form>
        </tr>
    </tbody>
</table>

<h3>Acteurs</h3>
<table class="table table-bordered">
    <thead>
    <tr>
        <th>Nom</th>
        <th>Date Naissance</th>
        <th>Date Décès</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($acteurs as $acteur): ?>
        <tr>
            <form action="CRUD/acteur.php" method="post">
                <td><input type="text" name="nom" value="<?= htmlspecialchars($acteur['nom']) ?>"></td>
                <td><input type="date" name="date_naissance" value="<?= htmlspecialchars($acteur['date_naissance']) ?>"></td>
                <td><input type="date" name="date_deces" value="<?= htmlspecialchars($acteur['date_deces'] ?? '') ?>"></td>
                <td>
                    <input type="hidden" name="id" value="<?= $acteur['id'] ?>">
                    <button name="action" value="update" class="btn btn-primary btn-sm">Update</button>
                    <button name="action" value="delete" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">Delete</button>
                </td>
            </form>
        </tr>
    <?php endforeach; ?>
        <tr>
            <form action="CRUD/acteur.php" method="post">
                <td><input type="text" name="nom"></td>
                <td><input type="date" name="date_naissance"></td>
                <td><input type="date" name="date_deces"></td>
                <td>
                    <input type="hidden" name="id" value="<?= $acteur['id'] ?>">
                    <button name="action" value="insert" class="btn btn-primary btn-sm">Ajouter</button>
                </td>
            </form>
        </tr>
    </tbody>
</table>

<h3>Films</h3>
<table class="table table-bordered">
    <thead>
    <tr>
        <th>Titre</th>
        <th>Synopsis</th>
        <th>Année</th>
        <th>Durée</th>
        <th>Genre</th>
        <th>Réalisateur</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($films as $film): 
        $genre = getGenreById($film['genre_id'])[0]['nom'];
        $realisateur = getRealisateursById($film['realisateur_id'])[0]['nom'];
    ?>
        <tr>
            <form action="CRUD/films.php" method="post">
                <td><input type="text" name="titre" value="<?= htmlspecialchars($film['titre']) ?>"></td>
                <td><input type="text" name="synopsis" value="<?= htmlspecialchars($film['synopsis'] ?? '') ?>"></td>
                <td><input type="number" name="annee" value="<?= htmlspecialchars($film['annee'] ?? '') ?>"></td>
                <td><input type="number" name="duree" value="<?= htmlspecialchars($film['duree'] ?? '') ?>"></td>
                <td>
                    <input type="text" value="<?= htmlspecialchars($genre) ?>" readonly>
                    <input type="hidden" name="genre_id" value="<?= $film['genre_id'] ?>">
                </td>
                <td>
                    <input type="text" value="<?= htmlspecialchars($realisateur) ?>" readonly>
                    <input type="hidden" name="realisateur_id" value="<?= $film['realisateur_id'] ?>">
                </td>
                <td>
                    <input type="hidden" name="id" value="<?= $film['id'] ?>">
                    <button name="action" value="update" class="btn btn-primary btn-sm">Update</button>
                    <button name="action" value="delete" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">Delete</button>
                </td>
            </form>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<h3>Film Acteurs</h3>
<table class="table table-bordered">
    <thead>
    <tr>
        <th>Film</th>
        <th>Acteurs</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($filmActeurs as $fa): 
        $filmTitle = getFilmById($fa['film_id'])[0]['titre'];
        $acteursList = array_map(function ($a) {
            return htmlspecialchars($a['nom']);
        }, getActeursById($fa['film_id']));
    ?>
        <tr>
            <form action="CRUD/film_acteurs.php" method="post">
            <td><?= htmlspecialchars($filmTitle) ?></td>
            <td><?= implode(", ", $acteursList) ?></td>
            <td>
                <input type="hidden" name="film_id" value="<?= $fa['film_id'] ?>">
                <input type="hidden" name="acteur_id" value="<?= $fa['acteur_id'] ?>">
                <button name="action" value="delete" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">Delete</button>
            </td>
            </form>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<h3>Genres</h3>
<table class="table table-bordered">
    <thead>
    <tr>
        <th>Nom</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($genres as $genre): ?>
        <tr>
            <form action="CRUD/genres.php" method="post">
                <td><input type="text" name="nom" value="<?= htmlspecialchars($genre['nom']) ?>"></td>
                <td>
                    <input type="hidden" name="id" value="<?= $genre['id'] ?>">
                    <button name="action" value="update" class="btn btn-primary btn-sm">Update</button>
                    <button name="action" value="delete" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">Delete</button>
                </td>
            </form>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<h3>Réalisateurs</h3>
<table class="table table-bordered">
    <thead>
    <tr>
        <th>Nom</th>
        <th>Date de Naissance</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($realisateurs as $r): ?>
        <tr>
            <form action="CRUD/realisateurs.php" method="post">
                <td><input type="text" name="nom" value="<?= htmlspecialchars($r['nom']) ?>"></td>
                <td><input type="date" name="date_naissance" value="<?= htmlspecialchars($r['date_naissance']) ?>"></td>
                <td>
                    <input type="hidden" name="id" value="<?= $r['id'] ?>">
                    <button name="action" value="update" class="btn btn-primary btn-sm">Update</button>
                    <button name="action" value="delete" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">Delete</button>
                </td>
            </form>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<h3>Support</h3>
<table class="table table-bordered">
    <thead>
    <tr>
        <th>Type</th>
        <th>Numéro de Série</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($supports as $s): ?>
        <tr>
            <form action="CRUD/support.php" method="post">
                <td><input type="text" name="type" value="<?= htmlspecialchars($s['type']) ?>"></td>
                <td><input type="text" name="numero_serie" value="<?= htmlspecialchars($s['numero_serie']) ?>"></td>
                <td>
                    <input type="hidden" name="id" value="<?= $s['id'] ?>">
                    <button name="action" value="update" class="btn btn-primary btn-sm">Update</button>
                    <button name="action" value="delete" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">Delete</button>
                </td>
            </form>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<h3>Version</h3>
<table class="table table-bordered">
    <thead>
    <tr>
        <th>Table</th>
        <th>Version</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($versions as $v): ?>
        <tr>
            <form action="CRUD/version.php" method="post">
                <td><?= htmlspecialchars($v['table_name']) ?></td>
                <td><input type="number" name="version_number" value="<?= htmlspecialchars($v['version_number']) ?>"></td>
                <td>
                    <input type="hidden" name="id" value="<?= $v['table_name'] ?>">
                    <button name="action" value="update" class="btn btn-primary btn-sm">Update</button>
                    <button name="action" value="delete" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">Delete</button>
                </td>
            </form>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

</div>
</body>
</html>
