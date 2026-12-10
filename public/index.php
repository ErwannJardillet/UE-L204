<?php
session_start();
require __DIR__ . '/../config/connexion_bdd.php';

// Deux biens pris au hasard en base pour la section "Biens à la une"
$requete = $pdo->prepare('SELECT id, adresse, type, surface FROM logements ORDER BY RAND() LIMIT 2');
$requete->execute();
$biensUne = $requete->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Agence Immobilière</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,400;6..72,500&family=Nunito+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/accueil.css">
</head>
<body>

<header class="entete">
    <div class="conteneur entete-contenu">
        <a href="index.php" class="logo">Agence Immobilière</a>
        <nav aria-label="Navigation principale">
            <a href="index.php" class="actif" aria-current="page">Accueil</a>
            <a href="biens.php">Biens</a>
            <?php
                if (isset($_SESSION['identifiant']) && $_SESSION['identifiant'] != 'Administrateur') {
                    echo '<a href="favoris.php">Favoris</a>';
                }
                elseif (isset($_SESSION['identifiant']) && $_SESSION['identifiant'] == 'Administrateur') {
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
                <h1>Trouvez le bien qui vous ressemble</h1>
                <p class="hero-description">Appartements, maisons et biens d'exception à Limoges et ses environs.</p>
                <a href="biens.php" class="bouton">
                    Voir les biens
                    <svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16M14 6l6 6-6 6"/></svg>
                </a>
            </div>
        </div>
    </section>

    <section class="conteneur section">
        <h2 class="titre-section">Biens à la une</h2>
        <div class="grille">
            <?php foreach ($biensUne as $bien): ?>
            <article class="carte">
                <p class="etiquette"><?= htmlspecialchars(ucfirst($bien['type'])) ?></p>
                <p class="ligne">
                    <svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
                    <span><?= htmlspecialchars($bien['adresse']) ?></span>
                </p>
                <p class="ligne">
                    <svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9V4h5M15 4h5v5M20 15v5h-5M9 20H4v-5"/></svg>
                    <span><?= (int) $bien['surface'] ?> m²</span>
                </p>
                <a class="lien" href="detail.php?id=<?= (int) $bien['id'] ?>">Voir le détail →</a>
            </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="conteneur section">
        <h2 class="titre-section">Pourquoi choisir notre agence ?</h2>
        <div class="atouts">
            <article class="atout">
                <svg class="icone icone-grand" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 11l9-8 9 8M5 9.5V21h14V9.5M10 21v-6h4v6"/></svg>
                <div>
                    <h3>Biens disponibles</h3>
                    <p>Consultez les biens à la vente ou à la location disponibles dans notre base de données.</p>
                </div>
            </article>
            <article class="atout">
                <svg class="icone icone-grand" viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5L21 21"/></svg>
                <div>
                    <h3>Recherche simple</h3>
                    <p>Trouvez rapidement un bien grâce à une recherche claire et efficace.</p>
                </div>
            </article>
            <article class="atout">
                <svg class="icone icone-grand" viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/><circle cx="12" cy="16" r="1"/></svg>
                <div>
                    <h3>Accès sécurisé</h3>
                    <p>Un espace de connexion pour gérer vos informations en toute sécurité.</p>
                </div>
            </article>
        </div>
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


</body>
</html>
