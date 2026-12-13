<?php
session_start();
require __DIR__ . '/../config/connexion_bdd.php'; /*connexion bdd*/
// verif administrateur
if (!isset($_SESSION['identifiant']) || $_SESSION['role'] == "admin") { /*uniquement clients*/
    header('Location: index.php');
    exit;
}

$erreurs = [];
$message = "";


try {
    $requete = $pdo->prepare('SELECT reponse_formulaire.* FROM reponse_formulaire INNER JOIN question_formulaire 
    ON reponse_formulaire.id_question = question_formulaire.id INNER JOIN clients
    ON question_formulaire.id_client = clients.id WHERE clients.identifiant = :identifiant');
    $requete->execute([
        'identifiant' => $_SESSION['identifiant']
    ]);
    $reponses = $requete->fetchAll(PDO::FETCH_ASSOC);
} /*on recupere les réponses destinées au client en fonction de son identifiant*/
catch (PDOException $e) {
    $erreurs[] = "Une erreur est survenue.";
}
    

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/utilisateurs.css">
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
        <section class="hero">
            <div class="conteneur">
                <div class="hero-texte">
                    <p class="surtitre">Agence immobilière</p>
                    <h1>Mon compte</h1>
                </div>
            </div>
        </section>
        <section class="container">
            <div class="menu_gauche">
                <div class="admin_gauche">
                    <div>
                        <i class="fa-solid fa-circle-user fa-4x"></i>
                    </div>
                    <div class="admingauche_p2">
                        <span></span>
                        <p><?php echo "<p>" . $_SESSION['identifiant'] . "</p>"; ?></p>
                    </div>
                </div>
                <hr id="hr_menugauche">
                <ul>
                    <a href="compte.php"><li><i class="fa-solid fa-circle-plus"></i>Modifier mon profil</li></a>
                    <a href="suppression.php"><li><i class="fa-solid fa-pen"></i>Supprimer mon profil</li></a>
                    <a href="messagerie.php"><li class="menu_gauche_actuel"><i class="fa-solid fa-users"></i>Messagerie</li></a>
                </ul>
            </div>
            <div class="messagerie">
                <div class="intro_messagerie">
                    <h2>Mes réponses</h2>
                </div>

                <div class="liste_messages">
                    <?php if (empty($reponses)) { ?>
                        <p class="aucun_message">Aucune réponse pour le moment.</p>
                    <?php } else { ?>
                        <?php foreach ($reponses as $reponse) { /*affiche les messages réponses*/?>
                            <div class="message">
                                <div class="message_entete">
                                    <h3>Réponse de l'administrateur</h3>
                                </div>

                                <div class="message_apercu">
                                    <strong>Réponse :</strong>
                                    <p><?= htmlspecialchars($reponse['message_reponse']) ?></p>
                                </div>
                            </div>
                        <?php } ?>
                    <?php } ?>
                </div>
            </div>
        </section>
    </main>
    <footer class="pied">
        <div class="conteneur pied-contenu">
            <p class="logo">Agence Immobilière</p>
            <p>© 2025 Agence Immobilière – Tous droits réservés.</p>
        </div>
    </footer>
    <script src="asset/message.js"></script>
    
</body>
</html>
