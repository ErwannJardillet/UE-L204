<?php
session_start();
require __DIR__ . '/../config/connexion_bdd.php';

if (!isset($_SESSION['identifiant'])) {
    header('Location: connexion.php');
    exit;
}

$erreurs = [];
$bien = null;
$id = $_GET['id'] ?? $_POST['id'] ?? 0;
if (!is_numeric($id))
{
    $erreurs[] = "Erreur, id invalide";
    $id = "";
} /*Si aucune erreur, on recupère toutes les infos du logement en fonction de son id, et on récupère ensuite les images dans l'ordre*/
if (empty($erreurs)) {
    try {
        $requete = $pdo->prepare('SELECT * FROM logements WHERE id = :id');
        $requete->execute(['id' => $id]);
        $bien = $requete->fetch();
        $req_images = $pdo->prepare('SELECT nom_fichier FROM images WHERE logement_id = :id ORDER BY position');
        $req_images->execute(['id' => $id]);
        $images = $req_images->fetchAll(PDO::FETCH_COLUMN);
        $message = "Le logement a bien été ajouté !";
    }
    catch (PDOException $e) {
         $erreurs[] = "Une erreur est survenue lors de l'ajout du logement.";
    }
}
if (isset($_POST['favoris']) && $bien && isset($_SESSION['identifiant'])) {
    try {
        $requete_client = $pdo->prepare('SELECT id FROM clients WHERE identifiant = :identifiant'); /*on récupère l'id du client*/
        $requete_client->execute(['identifiant' => $_SESSION['identifiant']]);
        $client = $requete_client->fetch();

        if ($client) { 
            $requete_favoris = $pdo->prepare('INSERT INTO favoris (id_client,id_logement) VALUES (:id_client, :id_logement)'); /*insere dans la table favoris l'id du client et celui du logement*/
            $requete_favoris->execute([
                ':id_client'=> $client['id'],
                ':id_logement' => $bien['id']
            ]);
        }  
    }
    catch (PDOException $e) {
        $erreurs[] = "Une erreur est survenue lors de l'ajout du logement.";
    }
    
}
/*Formulaire de contact*/
if (isset($_POST['formulaire_question']) && $bien && isset($_SESSION['identifiant'])){
    try{
        $requete_client = $pdo->prepare('SELECT id FROM clients WHERE identifiant = :identifiant');/*on récupère l'id*/
        $requete_client->execute(['identifiant' => $_SESSION['identifiant']]);
        $client = $requete_client->fetch();

        if($client){ /*on insère dans la table question_formulaire l'id du client, celui du logement, le sujet et le message*/
            $requete_questionnaire = $pdo->prepare('INSERT INTO question_formulaire (id_client,id_logement,sujet_questionnaire,message_questionnaire) VALUES (:id_client, :id_logement, :sujet_questionnaire, :message_questionnaire)');
            $requete_questionnaire->execute([
                ':id_client'=> $client['id'],
                ':id_logement' => $bien['id'],
                ':sujet_questionnaire' => $_POST['sujet_questionnaire'],
                ':message_questionnaire' => $_POST['message_questionnaire']

            ]);
        }
    }
    catch (PDOException $e) {
        $erreurs[] = "Une erreur est survenue lors de l'envoie du questionnaire.";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails biens</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,400;6..72,500&family=Nunito+Sans:wght@400;600;700&display=swap" rel="stylesheet">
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
        <section>
            <h1><?= htmlspecialchars($bien['adresse']) ?></h1>
            <p>Type : <?= htmlspecialchars($bien['type']) ?></p>
            <p>Surface : <?= (int) $bien['surface'] ?> m²</p>
            <p>Prix : <?= (int) $bien['prix'] ?> €</p>

            <div id="carouselBien" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <?php foreach ($images as $i => $img) : ?>
                    <div class="carousel-item <?php echo $i === 0 ? 'active' : ''; ?>">
                        <img src="img/biens/<?= (int) $bien['id'] ?>/<?= htmlspecialchars($img) ?>" class="d-block w-100" alt="<?= htmlspecialchars($bien['adresse']) ?>">
                    </div>
                    <?php endforeach; ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselBien" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselBien" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
            <?php 
            if (!empty($bien['description'])) {
                echo '<p>Description : ' . htmlspecialchars($bien['description']) . '</p>';
            }
            ?>
            <?php if ($_SESSION['identifiant'] != "Administrateur") { ?>
			<form method="POST">
                <input type="hidden" name="id" value="<?= (int) $bien['id'] ?>">
                <button type="submit" name="favoris">Ajouter aux favoris</button>
            </form>
            <br>
            <form method="POST"> <!-- Formulaire question -->
                <h2>Une question ?</h2>
                <div>
                    <input type="hidden" name="id" value="<?= (int) $bien['id'] ?>">
                    <label for="sujet_questionnaire">Le sujet *</label>
                    <input type="text" id="sujet_questionnaire" name="sujet_questionnaire" required>
                </div>
                <div>
                    <label for="message_questionnaire">Votre message *</label>
                    <textarea id="message_questionnaire" name="message_questionnaire" required></textarea>
                </div>
                <div>
                    <button type="submit" name="formulaire_question">Envoyez</button>
                </div>
            </form>
            <?php } ?>
            <div>
                <?php foreach ($erreurs as $erreur): ?>
                    <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
    <footer class="pied">
        <div class="conteneur pied-contenu">
            <p class="logo">Agence Immobilière</p>
            <p>© 2025 Agence Immobilière – Tous droits réservés.</p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
