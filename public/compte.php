<?php
session_start();

require __DIR__ . '/../config/connexion_bdd.php';

$message_id="";
$message_mdp="";

if (!isset($_SESSION['identifiant'])) {
    header('Location: connexion.php');
    exit;
}

$requete = $pdo->prepare("SELECT * FROM clients WHERE identifiant = :identifiant");
$requete->execute(['identifiant' => $_SESSION['identifiant']]);
$client = $requete->fetch();

if (isset($_POST['new_identifiant'])) {
    $new_identifiant = $_POST['new_identifiant'];
    $new_mdp = $_POST['new_mdp'];
    $confirmation_new_mdp = $_POST['confirmation_new_mdp'];

    $requete = $pdo->prepare("SELECT id FROM clients WHERE identifiant = :identifiant AND id != :id");  
    $requete->execute(['identifiant' => $new_identifiant, 'id' => $client['id']]);
    $identifiant_existant = $requete->fetch();
    
    if ($new_identifiant === $client['identifiant']) {
        $message_id = "Vous avez conservé votre identifiant actuel.";
    } elseif ($identifiant_existant) {
        $message_id = "Cet identifiant est déjà utilisé.";
    } else {
        $requete = $pdo->prepare("UPDATE clients SET identifiant =:identifiant WHERE id =:id");
        $requete->execute(['identifiant' => $new_identifiant, 'id' => $client['id']]);
        $_SESSION['identifiant'] = $new_identifiant;
    }

    if (!empty($new_mdp)){
        if ($new_mdp === $confirmation_new_mdp){
            if (password_verify($new_mdp, $client['motdepasse'])) {
                $message_mdp = "Vous avez conservé votre mot de passe actuel.";
            } else {
                $hash = password_hash($new_mdp,PASSWORD_DEFAULT);
                $requete = $pdo->prepare("UPDATE clients SET motdepasse =:motdepasse WHERE id =:id");
                $requete->execute(['motdepasse' => $hash, 'id' => $client['id']]);
                $message_mdp = "Votre mot de passe à été modifié";
            }
        } else {
            $message_mdp = "Les mots de passe ne correspondent pas";
        }
    }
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
                    if (isset($_SESSION['identifiant']) && $_SESSION['role'] != 'admin') {
                        echo '<a href="favoris.php">Favoris</a>';
                    }
                    elseif (isset($_SESSION['identifiant']) && $_SESSION['role'] == 'admin') {
                        echo '<a href="gestion.php">Gestion</a>';
                    }
                ?>
                <a href="compte.php" class="actif" aria-current="page">Mon compte</a>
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
        </section>
        <section class="container">
            <div class="menu_gauche">
                <div class="admin_gauche">
                    <div>
                        <i class="fa-solid fa-circle-user fa-4x"></i>
                    </div>
                    <div class="admingauche_p2">
                        <span></span>
                        <?php echo "<p>" . $_SESSION['identifiant'] . "</p>"; ?>
                    </div>
                </div>
                <hr id="hr_menugauche">
                <ul>
                    <a href="compte.php"><li class="menu_gauche_actuel"><i class="fa-solid fa-circle-plus"></i>Modifier mon compte</li></a>
                    <a href="suppression.php"><li><i class="fa-solid fa-pen"></i>Supprimer mon compte</li></a>
                    <?php if ($_SESSION['role'] == "user") {
                        echo '<a href="messagerie.php"><li class="menu_gauche_actuel"><i class="fa-solid fa-users"></i>Messagerie</li></a>';
                    }
                    ?>
                </ul>
            </div>
            <div class="formulaire_nv_bien">
                <form method="post" action="compte.php">
                    <div class="intro_formulaire">
                        <h2>Modifier mon compte</h2>
                        <p>Changer les informations lié à mon compte</p>
                    </div>
                        <div>
                            <label for="new_identifiant">Identifiant *</label>
                            <input type="text" value="<?= htmlspecialchars($_SESSION['identifiant']) ?>" id="new_identifiant" name="new_identifiant" required>
                        </div>

                        <div>
                            <label for="new_mdp">Nouveau mot de passe *</label>
                            <input type="password" id="new_mdp" name="new_mdp">
                        </div>

                        <div>
                            <label for="confirmation_new_mdp">Confirmer nouveau mot de passe *</label>
                            <input type="password" id="confirmation_new_mdp" name="confirmation_new_mdp"></input>
                        </div>

                        <div>
                            <button type="submit">Enregistrer les modifications</button>
                        </div>
                </form>
                <?php 
                echo $message_id; 
                echo "<br>";
                echo $message_mdp;
                ?>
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
