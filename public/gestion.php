<?php
session_start();
require __DIR__ . '/../config/connexion_bdd.php'; /*connexion à la bdd*/

if (!isset($_SESSION['identifiant'])) { 
    header('Location: connexion.php');
    exit;
}

if ($_SESSION['role'] != "admin") { /* uniquement pour les admins*/
    header('Location: index.php');
    exit;
}

$types_biens = ["maison", "appartement", "duplex", "loft", "studio"]; /* pour vérifier le type sélectionné*/
$erreurs = [];
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
    $typeChoisi = $_POST['type_biens'] ?? '';
    $surface = $_POST['surface'] ?? '0';
    $adresse = $_POST['adresse'] ?? '' ;
    $prix = $_POST['prix'] ?? '0';
    $description = $_POST['description'] ?? '' ;

    if (!is_numeric($surface) || $surface<9) /*Vérifications*/
        {
            $erreurs[] = "La surface est trop faible";
            $surface = "";
        }
    if (!in_array($typeChoisi, $types_biens)) { 
            $erreurs[] = "Le type choisi n'existe pas";
            $typeChoisi = "";
        } 
    if (!is_string($adresse) || mb_strlen($adresse)<12) {
            $erreurs[] = "L'adresse ne convient pas";
            $adresse = "";
    }
    if (!is_numeric($prix) || $prix < 10000) {
            $erreurs[] = "Le prix est trop bas";
            $prix = "";
    }
 
    if (empty($erreurs)) { /* si aucune erreur, on prépare la requête pour ajouter dans la table logements des infos insérées dans le formulaire*/
        try {
            $requete = $pdo->prepare("INSERT INTO logements (adresse,type,surface,prix,description) VALUES (:adresse, :type, :surface, :prix, :description)");
            $requete->execute([
                ':adresse'=> $adresse,
                ':type' => $typeChoisi,
                ':surface' => $surface,
                ':prix' => $prix,
                ':description' => $description,
            ]);
            $message = "Le logement a bien été ajouté !";
            }
        catch (PDOException $e) {
            $erreurs[] = "Une erreur est survenue lors de l'ajout du logement.";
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
                    <a href="gestion.php"><li class="menu_gauche_actuel"><i class="fa-solid fa-circle-plus"></i>Ajouter un bien</li></a>
                    <a href="modification_bien.php"><li><i class="fa-solid fa-pen"></i>Gérer les biens</li></a>
                    <a href="utilisateurs.php"><li><i class="fa-solid fa-users"></i>Gérer les utilisateurs</li></a>
                </ul>
            </div>
            <div class="formulaire_nv_bien">
                <form method="post" action="gestion.php">
                    <div class="intro_formulaire">
                        <h2> Ajoutez un nouveau bien</h2>
                        <p>Renseignez les informations du logement à ajouter à la base de données.</p>
                    </div>
                    <fieldset class="encadrement_UE">
                        <div class="champ large">
                            <label for="Adresse">Adresse *</label>
                            <input type="text" placeholder="Exemple : 12 Avenue Albert Thomas, 87000 Limoges" id="adresse" name="adresse" required>
                        </div>

                        <div class="champ">
                            <label for="type_biens">Type de biens *</label>
                            <select id="type_biens" name="type_biens">
                                <option value="maison">Maison</option>
                                <option value="appartement">Appartement</option>
                                <option value="duplex">Duplex</option>
                                <option value="loft">Loft</option>
                                <option value="studio">Studio</option>
                            </select>
                        </div>

                        <div class="champ">
                            <label for="surface">Surface (m2) *</label>
                            <input type="surface" placeholder="Exemple : 67" id="surface" name="surface">
                        </div>

                        <div class="champ">
                            <label for="prix">Prix (€) *</label>
                            <input type="number" id="prix" name="prix" value="<?php echo htmlspecialchars($bien['prix'] ?? '')?>" required>
                        </div>

                        <div class="champ large">
                            <label for="description">Description</label>
                            <textarea id="description" name="description"></textarea>
                        </div>

                        <div class="champ image">
                            <label for="images_envoyées">Photos du bien</label>
                            <input type="file" id="photos" name="photos" accept="image/*" multiple>   
                        </div>

                        <div class="champ large">
                            <button type="submit">Ajouter</button>
                        </div>
                    </fieldset>
                </form>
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
