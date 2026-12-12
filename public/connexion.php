<?php
session_start();

require __DIR__ . '/../config/connexion_bdd.php';

$erreur = "";
if (isset($_POST["identifiant"]) 
    && isset($_POST["mdp"]) 
    && $_POST['identifiant'] !== '' 
    && $_POST['mdp'] !== ''){

        $requete = $pdo->prepare("SELECT * FROM clients WHERE identifiant = :identifiant");
        $requete->execute(['identifiant' => $_POST['identifiant']]); 
        $client = $requete->fetch();

        if ($client && password_verify($_POST['mdp'], $client['motdepasse'])){
            $_SESSION["identifiant"] = $_POST["identifiant"];
            $_SESSION['id'] = $client['id'];
            $_SESSION['role'] = $client['role'];
        } elseif (!$client) {
            $erreur = "L'identifiant est incorrect.";
        } else {
            $erreur = "Le mot de passe est incorrect.";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,400;6..72,500&family=Nunito+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/style_gestion.css">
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
        <section class="hero_header">
            <hr>
            <h1>Connexion</h1>
            <p>Accéder à votre espace personnel</p>
        </section>
        <section>
        <?php
        if (isset($_SESSION["identifiant"])){ 
            echo "Bonjour ". htmlspecialchars($_SESSION["identifiant"]);
        } else { 
            // Affiche un texte qui indique l'erreur
            if ($erreur != "") {
               echo $erreur;
            }
            ?>
            <form method="POST">
                <div>
                    <label for="identifiant">Identifiant</label>
                    <input type="text" id="identifiant" name="identifiant" required>
                </div>
                <div>
                    <label for="mdp">Mot de passe</label>
                    <input type="password" id="mdp" name="mdp" required>
                </div>
                <div>
                    <button type="submit">Se Connecter</button>
                </div>
            </form>
        <?php } ?>
        <br>
        <?php
        if (!isset($_SESSION['identifiant'])) {
        echo '<a href="inscription.php">Pas de compte ? Créez-en un</a>';
        } ?>
        </section>
        
    </main>
    <br>
    <footer>
        <p>Agence Immobilière</p>
        <p>© 2025 Agence Immobilière – Tous droits réservés.</p>
    </footer>
</body>
</html>

