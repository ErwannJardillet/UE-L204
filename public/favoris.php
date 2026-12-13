<?php
session_start();
require __DIR__ . '/../config/connexion_bdd.php';

if (!isset($_SESSION['identifiant'])) { /* Vérifie si l'utilisateur est connecté sinon il est renvoyé vers la page de connexion */
    header('Location: connexion.php');
    exit;
}

if ($_SESSION['role'] == "admin"){ /* Si l'utilisateur est admin il est redirigé vers l'index */
    header('Location: index.php');
    exit;
}

    if (isset($_SESSION['identifiant'])) {
        try {
            $requete_client = $pdo->prepare('SELECT id FROM clients WHERE identifiant = :identifiant'); /* préparation de la requete pour recupérer l'id du client à partir de son identifiant*/
            $requete_client->execute(['identifiant' => $_SESSION['identifiant']]);
            $client = $requete_client->fetch();
            if ($client) { 
                $requete_fav = $pdo->prepare('SELECT logements.*, images.nom_fichier 
                FROM favoris
                INNER JOIN logements ON favoris.id_logement = logements.id
                LEFT JOIN images ON images.logement_id = logements.id AND images.position = 0
                WHERE favoris.id_client = :id_client'); /* on prépare la requête pour récuperer les informations du logemnts et la première image de son dossier en fonction de l'id du client*/
                $requete_fav->execute(['id_client' => $client['id']]);
                $favoris = $requete_fav->fetchAll();
            }
        }
        catch (PDOException $e) {
            $erreurs[] = "Une erreur est survenue lors de l'ajout du logement.";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Favoris</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,400;6..72,500&family=Nunito+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/favoris.css">
</head>
<body>
    <header class="entete">
        <div class="conteneur entete-contenu">
            <a href="index.php" class="logo">Agence Immobilière</a>
            <nav aria-label="Navigation principale">
                <a href="index.php">Accueil</a>
                <a href="biens.php">Biens</a>
                <?php /* Ces conditions permettent d'afficher les liens dans le menu que dans les cas nécessaires*/
                    if (isset($_SESSION['identifiant']) && $_SESSION['role'] != 'admin') {
                        echo '<a href="favoris.php" class="actif" aria-current="page">Favoris</a>';
                    }
                    elseif (isset($_SESSION['identifiant']) && $_SESSION['role'] == 'admin') {
                        echo '<a href="gestion.php">Gestion</a>';
                    }
                    if (isset($_SESSION['identifiant'])){
                        echo '<a href="compte.php">Mon compte</a>';
                    }
                    if (isset($_SESSION['identifiant'])) {
                        echo '<a href="deconnexion.php" class="bouton-contour">
                        <svg class="icone" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-power preview-icon"><path d="M12 2v10"/><path d="M18.4 6.6a9 9 0 1 1-12.77.04"/></svg>
                        Deconnexion
                        </a>';
                        }
                    else {
                        echo '<a href="connexion.php" class="bouton-contour">
                        <svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/></svg>Connexion
                        </a>';
                    }
                ?>
            </nav>
        </div>
    </header>
    <main>
        <section class="hero">
            <div class="conteneur">
                <div class="hero-texte">
                    <p class="surtitre">Agence immobilière</p>
                    <h1>Favoris</h1>
                </div>
            </div>
        </section>
        <section class="container_fav">
            <h2>Biens enregistrés</h2>
            <?php if (!empty($favoris)): ?>
                <?php foreach ($favoris as $bien): ?> 
                    <div class="card">
                        <div class="card-image">
                            <img src="img/biens/<?= (int) $bien['id'] ?>/<?= htmlspecialchars($bien['nom_fichier']) /*On affiche chaque bien des favoris avec son image et un bouton pour voir le détail*/?>"
                            alt="Photo du logement">
                        </div>
                        <div class="card-body">
                            <p id="type"><?= htmlspecialchars($bien['type']) ?></p>
                            <p id="adresse"><?= htmlspecialchars($bien['adresse']) ?></p>
                            <p id="surface"><?= (int) $bien['surface'] ?> m²</p>
                        </div>
                        <div class="card-body-bouton">
                            <a href="detail.php?id=<?= (int) $bien['id'] ?>">Voir le détail →</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert alert-info">
                    <p>Vous n'avez aucun favori pour le moment.</p>
                </div>
            <?php endif; ?>
        </section>
    </main>
        <footer class="pied">
            <div class="conteneur pied-contenu">
                <p class="logo">Agence Immobilière</p>
                <p>© 2025 Agence Immobilière – Tous droits réservés.</p>
            </div>
        </footer>
</body>
</html>
