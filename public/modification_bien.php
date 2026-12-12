<?php
session_start();
require __DIR__ . '/../config/connexion_bdd.php';

if (!isset($_SESSION['identifiant'])) {
    header('Location: connexion.php');
    exit;
}

if ($_SESSION['role'] != "admin") {
    header('Location: index.php');
    exit;
}

$requete = $pdo->query("SELECT * FROM logements");
$biens = $requete->fetchAll();

$id_bien = $_GET['bien'] ?? null;

$bien = null;

if ($id_bien !== null) {
    $requete = $pdo->prepare("SELECT * FROM logements WHERE id = :id");
    $requete->execute(['id' => $id_bien]);
    $bien = $requete->fetch();
}

$types_biens = ["maison", "appartement", "duplex", "loft", "studio"];
$erreurs = [];
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $adresse = $_POST['adresse'];
    $type_choisi = $_POST['type_biens'];
    $surface = $_POST['surface'];
    $prix = $_POST['prix'];
    $description = $_POST['description'];
    

    if (!is_numeric($surface) || $surface < 9) {
        $erreurs[] = "La surface est trop faible";
        $surface = "";
    }

    if (!is_numeric($prix) || $prix < 10000) {
        $erreurs[] = "Le prix est trop faible";
        $prix = "";
    }

    // Vérification du type de bien
    if (!in_array($type_choisi, $types_biens)) {
        $erreurs[] = "Le type choisi n'existe pas";
        $typeChoisi = "";
    }

    // Vérification de l'adresse
    if (!is_string($adresse) || mb_strlen($adresse) < 12) {
        $erreurs[] = "L'adresse ne convient pas";
        $adresse = "";
    }

    // Si aucune erreur, on modifie le logement
    if (empty($erreurs)) {
        $requete = $pdo->prepare("UPDATE logements SET adresse =:adresse, type = :type_choisi, surface = :surface, prix = :prix, description = :description WHERE id =:id");
        $requete->execute(['adresse' => $adresse, 'type_choisi' => $type_choisi, 'surface' => $surface, 'prix' => $prix, 'description' => $description, 'id' => $id]);
        $message = "Le logement a bien été modifié !";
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
            <h1>Gestion</h1>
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
                    <a href="modification_bien.php"><li class="menu_gauche_actuel"><i class="fa-solid fa-pen"></i>Gérer les biens</li></a>
                    <a href="utilisateurs.php"><li><i class="fa-solid fa-users"></i>Gérer les utilisateurs</li></a>
                </ul>
            </div>

            <div class="formulaire_nv_bien">

                <div class="intro_formulaire">
                    <h2>Modifier un bien</h2>
                    <p>Renseignez les informations du logement à modifier à la base de données.</p>
                </div>

                <form method="get" action="modification_bien.php">
                    <div class="champ large">
                        <label for="bien">Choisir le bien à modifier *</label>
                        <select name="bien" id="bien" required>
                            <option value="">-- Sélectionner un bien --</option>
                            <?php foreach ($biens as $logement) { ?>
                                <option value="<?= htmlspecialchars($logement['id']) ?>"
                                    <?= ($id_bien == $logement['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($logement['adresse']) ?>
                                </option>
                            <?php } ?>
                        </select>
                        <button type="submit">Sélectionner</button>
                    </div>
                </form>

                <?php if ($bien){ ?>
                <form method="post" action="modification_bien.php">
                    <fieldset class="encadrement_UE">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($bien['id']); ?>">
                        <div class="champ large">
                            <label for="Adresse">Adresse *</label>
                            <input type="text" id="adresse" name="adresse" value="<?php echo htmlspecialchars($bien['adresse'] ?? '')?>" required>
                        </div>

                        <div class="champ">
                            <label for="type_biens">Type de biens *</label>
                            <select id="type_biens" name="type_biens">
                                <option value="maison" <?php echo ($bien['type']) == 'maison' ? 'selected' : ''; ?>>Maison</option>
                                <option value="appartement" <?php echo ($bien['type']) == 'appartement' ? 'selected' : ''; ?>>Appartement</option>
                                <option value="duplex" <?php echo ($bien['type']) == 'duplex' ? 'selected' : ''; ?>>Duplex</option>
                                <option value="loft" <?php echo ($bien['type']) == 'loft' ? 'selected' : ''; ?>>Loft</option>
                                <option value="studio" <?php echo ($bien['type']) == 'studio' ? 'selected' : ''; ?>>Studio</option>
                            </select>
                        </div>

                        <div class="champ">
                            <label for="surface">Surface (m2) *</label>
                            <input type="surface" id="surface" name="surface" value="<?php echo htmlspecialchars($bien['surface'] ?? '')?>">
                        </div>

                        <div class="champ">
                            <label for="prix">Prix (€) *</label>
                            <input type="number" id="prix" name="prix" value="<?php echo htmlspecialchars($bien['prix'] ?? '')?>" required>
                        </div>

                        <div class="champ large">
                            <label for="description">Description</label>
                            <textarea id="description" name="description"><?php echo htmlspecialchars($bien['description'] ?? ''); ?></textarea>
                        </div>

                        <div class="champ image">
                            <label for="images_envoyées">Photos du bien</label>
                            <input type="file" id="photos" name="photos" accept="image/*" multiple>   
                        </div>

                        <div class="champ large">
                            <button type="submit">Modifier</button>
                        </div>
                    </fieldset>
                </form>
                <?php } ?>
                <?php if (!empty($message)): ?>
                    <p class="confirmation"><?= htmlspecialchars($message) ?></p>
                <?php endif; ?>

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
    
</body>
</html>