<?php
session_start();

require __DIR__ . '/../config/connexion_bdd.php';

$erreur = "";
if (isset($_POST["identifiant"]) 
    && isset($_POST["mdp"]) 
    && isset($_POST["mdp_conf"])
    && $_POST['identifiant'] !== '' 
    && $_POST['mdp'] !== ''
    && $_POST["mdp_conf"]!==''
    && $_POST["mdp_conf"] === $_POST['mdp']){

        $requete = $pdo->prepare("SELECT * FROM clients WHERE identifiant = :identifiant");
        $requete->execute(['identifiant' => $_POST['identifiant']]); 
        $client = $requete->fetch();

        if(!$client){
            $_SESSION["identifiant"] = $_POST["identifiant"];
            $inscription = $pdo->prepare('INSERT INTO clients (identifiant,motdepasse,role) VALUES (:identifiant, :motdepasse, :role)');
            $inscription->execute([
                ':identifiant'=> $_POST["identifiant"],
                ':motdepasse' => password_hash($_POST["mdp_conf"],PASSWORD_DEFAULT),
                ':role' => 'user'
            ]);
        }
        elseif ($client) {
            $erreur = "L'identifiant est déjà utilisé.";
        }
        else {
            $erreur = "Le mot de passe ne correspond pas.";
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
                <a href="connexion.php" class="bouton-contour">
                    <svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/></svg>Connexion
                </a>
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
            header("Location: index.php");
            exit();
        } else { 
            // Affiche un texte qui indique l'erreur
            if ($erreur != "") {
               echo $erreur;
            }
            ?>
            <form method="POST">
                <div>
                    <label for="identifiant">L'identifiant de votre compte</label>
                    <input type="text" id="identifiant" name="identifiant" required>
                </div>
                <div>
                    <label for="mdp">Le mot de passe de votre compte</label>
                    <input type="password" id="mdp" name="mdp" required>
                </div>
                <div>
                    <label for="mdp_conf">Confirmer votre mot de passe</label>
                    <input type="password" id="mdp_conf" name="mdp_conf" required>
                </div>
                <div>
                    <button type="submit">Créer son compte</button>
                </div>
            </form>
        <?php } ?>
        </section>
        
    </main>
    <footer>
        <p>Agence Immobilière</p>
        <p>© 2025 Agence Immobilière – Tous droits réservés.</p>
    </footer>
</body>
</html>

