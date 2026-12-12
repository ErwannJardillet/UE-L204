<?php
session_start();

require __DIR__ . '/../config/connexion_bdd.php';

if (!isset($_SESSION['identifiant'])) {
    header('Location: connexion.php');
    exit;
}

if (isset($_POST['confirmation']) && $_POST['confirmation'] === "oui") {
    $requete = $pdo->prepare("DELETE FROM favoris WHERE id_client = :id_client");
    $requete->execute(['id_client' => $_SESSION['id']]);

    $requete = $pdo->prepare("DELETE FROM question_formulaire WHERE id_client = :id_client");
    $requete->execute(['id_client' => $_SESSION['id']]);

    $requete = $pdo->prepare("DELETE FROM clients WHERE id = :id");
    $requete->execute(['id' => $_SESSION['id']]);

    session_destroy();
    header('Location: connexion.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/style_gestion.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,400;6..72,500&family=Nunito+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header class="entete">
        <div class="conteneur entete-contenu">
            <a href="index.php" class="logo">Agence Immobilière</a>
            <nav aria-label="Navigation principale">
                <a href="index.php">Accueil</a>
                <a href="biens.php">Biens</a>
                <?php
                    if (isset($_SESSION['identifiant']) && $_SESSION['identifiant'] != 'Administrateur') {
                        echo '<a href="favoris.php">Favoris</a>';
                    }
                    elseif (isset($_SESSION['identifiant']) && $_SESSION['identifiant'] == 'Administrateur') {
                        echo '<a href="gestion.php" class="actif" aria-current="page">Gestion</a>';
                    }
                ?>
                <a href="compte.php">Mon compte</a>
                <?php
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
        <section class="hero_header">
            <hr>
            <h1>Mon compte</h1>
            <p>Lorem ipsum</p>
        </section>
        <section class="container">
            <div class="menu_gauche">
                <div class="admin_gauche">
                    <div>
                        <i class="fa-solid fa-circle-user fa-4x"></i>
                    </div>
                    <div class="admingauche_p2">
                        <span></span>
                        <p>Espace de gestion</p>
                    </div>
                </div>
                <hr id="hr_menugauche">
                <ul>
                    <li><i class="fa-solid fa-house"></i></i>Tableau de bord</li>
                    <a href="compte.php"><li><i class="fa-solid fa-circle-plus"></i>Modifier mon profil</li></a>
                    <a href="suppression.php"><li class="menu_gauche_actuel"><i class="fa-solid fa-pen"></i>Supprimer mon compte</li></a>
                    <li><i class="fa-solid fa-users"></i>Gérer les utilisateurs</li>
                </ul>
            </div>
            <div class="formulaire_nv_bien">
                <form method="post" action="suppression.php">
                    <div class="intro_formulaire">
                        <h2>Supprimer mon profil</h2>
                        <p>Supprimer définitivement les informations lié à mon profil</p>
                    </div>

                    <?php
                    if ($_SESSION["role"] === "admin"){
                        echo "<p> vous ne pouvez pas supprimé le compte administrateur </p>";
                    } else { ?>
                    <div>
                        <input type="checkbox" id="confirmation" name="confirmation" value="oui" required></input>
                        <label for="confirmation">Je confirme vouloir supprimer mon compte</label>
                    </div>

                    <div>
                        <button type="submit">Supprimer</button>
                    </div>
                    <?php } ?>
                </form>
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