<?php
session_start();

$host = "localhost";
$dbname = "gestion_immobiliere";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Erreur connexion DB");
}

$message = "";
$status = "";
$etape = 1; // Étape 1 : Vérification / Étape 2 : Nouveau mot de passe

// ÉTAPE 1 : Vérification de l'email et du téléphone
if (isset($_POST['verifier'])) {
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];

    $stmt = $pdo->prepare("SELECT id_utilisateur FROM utilisateurs WHERE email = ? AND telephone = ?");
    $stmt->execute([$email, $telephone]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['user_reset_id'] = $user['id_utilisateur'];
        $etape = 2; // On passe à la bulle du nouveau mot de passe
    } else {
        $message = "Email ou numéro de téléphone incorrect.";
        $status = "error";
    }
}

// ÉTAPE 2 : Modification du mot de passe dans la base de données
if (isset($_POST['modifier_mdp'])) {
    $password = $_POST['mot_de_passe'];

    // Vérification de la sécurité (Identique à l'inscription)
    if (strlen($password) < 6) {
        $message = "Le mot de passe doit contenir au moins 6 caractères.";
        $status = "error";
        $etape = 2; // On reste sur l'étape 2
    } elseif (!preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $message = "Le mot de passe doit inclure au moins une majuscule, une minuscule et un chiffre.";
        $status = "error";
        $etape = 2;
    } else {
        // Tout est bon, on met à jour la base de données
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $update = $pdo->prepare("UPDATE utilisateurs SET mot_de_passe = ? WHERE id_utilisateur = ?");
        
        if ($update->execute([$hashed_password, $_SESSION['user_reset_id']])) {
            $message = "Mot de passe modifié avec succès ! Vous pouvez vous connecter.";
            $status = "success";
            unset($_SESSION['user_reset_id']); // On nettoie la session
            $etape = 3; // Étape finale : succès complet
        } else {
            $message = "Une erreur est survenue lors de la modification.";
            $status = "error";
            $etape = 2;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Récupération de compte</title>
<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: radial-gradient(circle at center, #151515 0%, #000000 100%);
    padding: 20px;
    position: relative;
}

.global-logo {
    position: absolute;
    top: 30px;
    left: 30px;
    width: 85px;
    height: 85px;
    background: #b8860b;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    box-shadow: 0 8px 25px rgba(0,0,0,0.6);
    z-index: 1000;
    overflow: hidden;
    border: 2px solid #b8860b;
}

.global-logo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.container {
    width: 950px;
    max-width: 100%;
    height: 550px;
    display: flex;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 15px 40px rgba(0,0,0,0.8);
    border: 1px solid rgba(184, 134, 11, 0.2);
}

.left {
    width: 50%;
    position: relative;
    background: #000000;
    display: flex;
    overflow: hidden;
}

.left .prop-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.left::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(0, 0, 0, 0.5), rgba(184, 134, 11, 0.2));
    pointer-events: none;
}

.back {
    position: absolute;
    top: 20px;
    left: 20px;
    width: 45px;
    height: 45px;
    background: rgba(0, 0, 0, 0.6);
    border: 1px solid #b8860b;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #b8860b;
    text-decoration: none;
    font-size: 22px;
    transition: all 0.3s ease;
    z-index: 10;
}

.back:hover {
    background: #b8860b;
    color: black;
    transform: scale(1.05);
}

.right {
    width: 50%;
    background: #111111;
    padding: 60px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    border-left: 1px solid rgba(184, 134, 11, 0.1);
}

.right h2 {
    color: #b8860b;
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 10px;
}

.right .subtitle {
    color: #888;
    font-size: 14px;
    margin-bottom: 30px;
}

form {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.input-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.input-group label {
    color: #aaa;
    font-size: 14px;
    font-weight: 600;
}

input[type="email"], input[type="password"], input[type="text"] {
    width: 100%;
    padding: 14px 16px;
    border: 1px solid #222;
    border-radius: 8px;
    font-size: 15px;
    background: #1a1a1a;
    color: #fff;
    outline: none;
    transition: all 0.3s;
}

input[type="email"]:focus, input[type="password"]:focus, input[type="text"]:focus {
    border-color: #b8860b;
    background: #222;
    box-shadow: 0 0 8px rgba(184, 134, 11, 0.2);
}

.show-password-container {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 2px;
    color: #888;
    font-size: 12px;
    cursor: pointer;
    user-select: none;
}

.show-password-container input {
    accent-color: #b8860b;
    cursor: pointer;
}

button {
    width: 100%;
    padding: 15px;
    background: #b8860b;
    color: #000;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(184, 134, 11, 0.2);
}

button:hover {
    background: #d4af37;
    transform: translateY(-1px);
    box-shadow: 0 5px 20px rgba(184, 134, 11, 0.4);
}

.link {
    text-align: center;
    margin-top: 25px;
    font-size: 14px;
    color: #aaa;
}

.link a {
    color: #b8860b;
    text-decoration: none;
    font-weight: 600;
}

.link a:hover {
    color: #d4af37;
    text-decoration: underline;
}

.msg {
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 14px;
    text-align: center;
}

.msg.error {
    color: #ff4b4b;
    background: rgba(255, 75, 75, 0.1);
    border: 1px solid rgba(255, 75, 75, 0.3);
}

.msg.success {
    color: #2b8a3e;
    background: rgba(43, 138, 62, 0.1);
    border: 1px solid rgba(43, 138, 62, 0.3);
}

@media screen and (max-width: 850px) {
    body {
        padding-top: 130px;
        height: auto;
        flex-direction: column;
    }

    .global-logo {
        top: 20px;
        left: 50%;
        transform: translateX(-50%);
    }

    .container {
        flex-direction: column;
        height: auto;
        width: 100%;
    }

    .left {
        width: 100%;
        height: 200px;
    }

    .right {
        width: 100%;
        padding: 40px 20px;
    }
}
</style>
</head>
<body>

<div class="global-logo">
    <img src="logo.png" alt="Logo">
</div>

<div class="container">

    <div class="left">
        <a href="connexion.php" class="back">⬅</a>
        <img src="logo.png" alt="Propriété" class="prop-img">
    </div>

    <div class="right">

        <h2>Récupération</h2>
        <p class="subtitle">Sécurisez et réinitialisez les accès de votre compte.</p>

        <?php if($message): ?>
            <div class="msg <?php echo $status; ?>"><?php echo $message; ?></div>
        <?php endif; ?>

        <?php if ($etape == 1): ?>
            <form method="POST">
                <div class="input-group">
                    <label>Votre Identifiant (Email)</label>
                    <input type="email" name="email" placeholder="Ex: nom@exemple.com" required>
                </div>

                <div class="input-group">
                    <label>Numéro de Téléphone</label>
                    <input type="text" name="telephone" placeholder="Ex: +22600000000" required>
                </div>

                <button type="submit" name="verifier">Vérifier mon identité</button>
            </form>
        <?php endif; ?>

        <?php if ($etape == 2): ?>
            <form method="POST">
                <div class="input-group">
                    <label>Nouveau mot de passe</label>
                    <input type="password" name="mot_de_passe" id="mot_de_passe" 
                           pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{6,}$" 
                           title="Le mot de passe doit contenir au moins 6 caractères, dont une majuscule, une minuscule et un chiffre." 
                           placeholder="6 caractères min" required>
                    
                    <label class="show-password-container">
                        <input type="checkbox" id="togglePassword"> Afficher le mot de passe
                    </label>
                </div>

                <button type="submit" name="modifier_mdp">Mettre à jour le mot de passe</button>
            </form>
        <?php endif; ?>

        <?php if ($etape == 3): ?>
            <div class="link">
                <a href="connexion.php" style="display: block; background: #b8860b; color: #000; padding: 15px; border-radius: 8px; font-weight: 700; text-decoration: none;">Retourner à la page de connexion</a>
            </div>
        <?php else: ?>
            <div class="link">
                Vous vous en rappelez ? <a href="connexion.php">Se connecter</a>
            </div>
        <?php endif; ?>

    </div>

</div>

<script>
// Ce script s'exécute uniquement si la bulle de l'étape 2 est visible à l'écran
const checkbox = document.getElementById('togglePassword');
if (checkbox) {
    checkbox.addEventListener('change', function() {
        const passwordField = document.getElementById('mot_de_passe');
        if (this.checked) {
            passwordField.type = 'text';
        } else {
            passwordField.type = 'password';
        }
    });
}
</script>

</body>
</html>