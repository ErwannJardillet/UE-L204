<?php
session_start();
require __DIR__ . '/../config/connexion_bdd.php';


// test 
// Types présents en base, pour remplir le menu déroulant (requête préparée)
$requeteTypes = $pdo->prepare('SELECT DISTINCT type FROM logements ORDER BY type');
$requeteTypes->execute();
$types = $requeteTypes->fetchAll(PDO::FETCH_COLUMN);

// Surfaces proposées dans le filtre "Surface minimale"
$surfaces = [0, 20, 50, 80, 100, 150];

// Vérification des données envoyées par le formulaire, AVANT de les utiliser dans une requête
$typeChoisi = $_GET['type'] ?? '';
$surfaceMin = $_GET['surface'] ?? '0';
$erreurs    = [];

// Le type doit être vide ("Tous les types") ou faire partie des types existants
if (!is_string($typeChoisi) || ($typeChoisi !== '' && !in_array($typeChoisi, $types, true))) {
    $erreurs[]  = 'Le type choisi n\'est pas valide.';
    $typeChoisi = '';
}

// La surface doit être un entier faisant partie des valeurs proposées
$surfaceMin = is_string($surfaceMin) ? filter_var($surfaceMin, FILTER_VALIDATE_INT) : false;
if ($surfaceMin === false || !in_array($surfaceMin, $surfaces, true)) {
    $erreurs[]  = 'La surface minimale choisie n\'est pas valide.';
    $surfaceMin = 0;
}

// Recherche en base uniquement si les données sont valides (requête préparée)
$biens = [];
if (empty($erreurs)) {
    $sql    = 'SELECT id, adresse, type, surface, prix FROM logements WHERE surface >= :surface';
    $params = ['surface' => $surfaceMin];

    if ($typeChoisi !== '') {
        $sql .= ' AND type = :type';
        $params['type'] = $typeChoisi;
    }
    $sql .= ' ORDER BY id';

    $requete = $pdo->prepare($sql);
    $requete->execute($params);
    $biens = $requete->fetchAll();
}
$nb = count($biens);
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Nos biens disponibles - Agence Immobilière</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,400;6..72,500&family=Nunito+Sans:wght@400;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/biens.css">
    </head>
    <body>
        <header class="entete">
            <div class="conteneur entete-contenu">
                <a href="index.php" class="logo">Agence Immobilière</a>
                <nav aria-label="Navigation principale">
                    <a href="index.php">Accueil</a>
                    <a href="biens.php" class="actif" aria-current="page">Biens</a>
                    <?php
                        if (isset($_SESSION['identifiant']) && $_SESSION['role'] != 'admin') {
                            echo '<a href="favoris.php">Favoris</a>';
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
            <section class="intro">
                <p>AGENCE IMMOBILIÈRE</p>
                <h1>Nos biens disponibles</h1>
                <p>Découvrez notre sélection de biens à la vente et à la location à Limoges et ses environs.</p>
            </section>

            <form method="get" action="biens.php" class="filtres">
                <label>
                    Type
                    <select name="type">
                        <option value="">Tous les types</option>
                        <?php foreach ($types as $type): ?>
                            <option value="<?= htmlspecialchars($type) ?>" <?= $type === $typeChoisi ? 'selected' : '' ?>>
                                <?= htmlspecialchars(ucfirst($type)) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label>
                    Surface minimale
                    <select name="surface">
                        <?php foreach ($surfaces as $surface): ?>
                            <option value="<?= $surface ?>" <?= $surface === $surfaceMin ? 'selected' : '' ?>>
                                <?= $surface ?> m²
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <button type="submit">Rechercher</button>
            </form>

            <?php foreach ($erreurs as $erreur): ?>
                <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
            <?php endforeach; ?>

            <?php if (empty($erreurs)): ?>
                <h2><?= $nb ?> bien<?= $nb > 1 ? 's' : '' ?> disponible<?= $nb > 1 ? 's' : '' ?></h2>
            <?php endif; ?>

            <?php if (empty($erreurs) && $nb === 0): ?>
                <p>Aucun bien ne correspond à votre recherche.</p>
            <?php endif; ?>

            <?php foreach ($biens as $bien): ?>
                <article class="bien">
                    <p class="type"><?= htmlspecialchars($bien['type']) ?></p>
                    <p>Adresse : <?= htmlspecialchars($bien['adresse']) ?></p>
                    <p>Surface : <?= (int) $bien['surface'] ?> m²</p>
                    <p>Prix : <?= (int) $bien['prix'] ?> €</p>
                    <?php if (!isset($_SESSION['identifiant'])){
                        echo '<a href="connexion.php">Se connecter pour voir le détail</a>';
                    } else {
                        echo '<a href="detail.php?id=' . (int) $bien['id'] .'">Voir le détail →</a>';
                    } ?>
                </article>
            <?php endforeach; ?>
        </main>

        <footer>
            <p>Agence Immobilière</p>
            <p>© 2025 Agence Immobilière – Tous droits réservés.</p>
        </footer>

    </body>
</html>
