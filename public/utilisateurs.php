<?php
session_start();
require __DIR__ . '/../config/connexion_bdd.php'; /*connexion bdd*/
// verif administrateur
if (!isset($_SESSION['identifiant']) || $_SESSION['role'] != "admin") {
    header('Location: index.php'); /*uniquement admin*/
    exit;
}

$erreurs = [];
$message = "";

// Traitement de la réponse
if (isset($_POST['envoyer_reponse'])) {

    $id_question = $_POST['id_question']; /*recupere l'id de la question*/
    $messageReponse = trim($_POST['message_reponse']);/*recupere le message dans le champ reponse*/

    if (!empty($messageReponse)) { /*si le message n'est ps vide, on insere dans la table reponse_formulaire l'id de la question, et le message*/
        try {
        $requete_mess = $pdo->prepare('
            INSERT INTO reponse_formulaire (id_question, message_reponse)
            VALUES (:id_question, :message_reponse)
        ');

        $requete_mess->execute([
            'id_question' => $id_question,
            'message_reponse' => $messageReponse
        ]);

        $message = "Votre réponse a bien été envoyée.";

}
catch (PDOException $e) {
    $erreurs[] = "Une erreur est survenue lors de l'envoi de la réponse."; /*si problème avec la requete*/
}
    }
    else {
        $erreurs[] = "La réponse ne peut pas être vide."; /*message d'erreur si le message reponsé est vide*/
    }
}
try { /*permet de récuperer les messages des clients avec les infos necessaire et leur identifiant*/
    $requete = $pdo->prepare('SELECT question_formulaire.*, clients.identifiant FROM question_formulaire
    INNER JOIN clients ON question_formulaire.id_client = clients.id');
    $requete->execute();
    $questions = $requete->fetchAll(PDO::FETCH_ASSOC);
}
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
        <section class="hero">
            <div class="conteneur">
                <div class="hero-texte">
                    <p class="surtitre">Agence immobilière</p>
                    <h1>Gestion</h1>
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
                        <span>Administrateur</span>
                        <p>Espace de gestion</p>
                    </div>
                </div>
                <hr id="hr_menugauche">
                <ul>
                    <a href="gestion.php"><li><i class="fa-solid fa-circle-plus"></i>Ajouter un bien</li></a>
                    <a href="modification_bien.php"><li><i class="fa-solid fa-pen"></i>Gérer les biens</li></a>
                    <a href="utilisateurs.php"><li class="menu_gauche_actuel"><i class="fa-solid fa-users"></i>Gérer les utilisateurs</li></a>
                </ul>
            </div>
            <div class="messagerie">

                <div class="intro_messagerie">
                    <h2>Messagerie</h2>
                </div>
                <div class="liste_messages">
                    <?php if (empty($questions)) { ?>
                        <p class="aucun_message">Aucun message pour le moment.</p>
                    <?php } else { ?>
                        <?php foreach ($questions as $question) { ?>
                            <div class="message">
                                <div class="message_entete">
                                    <div>
                                        <h3>
                                            <?= htmlspecialchars($question['identifiant']) ?>
                                        </h3>

                                        <span>
                                            Logement n°<?= (int)$question['id_logement'] ?>
                                        </span>
                                    </div>

                                    <span class="date_message">
                                        <?= htmlspecialchars($question['date_question'] ?? '') ?>
                                    </span>
                                </div>
                                <h4>
                                    <?= htmlspecialchars($question['sujet_questionnaire']) ?>
                                </h4>

                                <p class="message_apercu">
                                    <?= htmlspecialchars($question['message_questionnaire']) ?>
                                </p>

                                <button type="button"
                                    class="bouton_repondre"
                                    onclick="afficherReponse(<?= (int)$question['id'] ?>)">
                                    Répondre
                                </button>

                                <form method="POST"
                                    class="form_reponse"
                                    id="reponse_<?= (int)$question['id'] ?>"
                                    hidden>

                                    <input type="hidden" name="id_question"
                                        value="<?= (int)$question['id'] ?>">

                                    <label for="message_reponse_<?= (int)$question['id'] ?>">
                                        Votre réponse
                                    </label>

                                    <textarea
                                        name="message_reponse"
                                        id="message_reponse_<?= (int)$question['id'] ?>"
                                        placeholder="Écrivez votre réponse..."
                                        required></textarea>

                                    <button class="bouton_repondre" type="submit" name="envoyer_reponse">
                                        Envoyer la réponse
                                    </button>
                                </form>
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
