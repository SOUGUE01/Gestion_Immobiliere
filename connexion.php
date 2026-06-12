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

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['mot_de_passe'];

    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['mot_de_passe'])) {

        $_SESSION['id'] = $user['id_utilisateur'];
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'client') {
            header("Location: client/dashboard.php");
        } elseif ($user['role'] == 'bailleur') {
            header("Location: bailleur/dashboard.php");
        } elseif ($user['role'] == 'agent') {
            header("Location: agent/dashboard.php");
        } elseif ($user['role'] == 'manager') {
            header("Location: manager/dashboard.php");
        }
        exit;

    } else {
        $message = "Email ou mot de passe incorrect";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion — ImmoGest</title>
<style>
/* ════════════ Thème couleur Noir / Or Professionnel ════════════ */
:root {
    --or-vif:     #C9A84C;   /* Or satiné professionnel */
    --or-clair:   #E8CC7A;   /* Or lumineux pour les hovers */
    --noir-pur:   #0A0A0A;   /* Fond de page sombre */
    --noir-card:  #111111;   /* Fond du conteneur de droite */
    --noir-input: #1A1A1A;   /* Fond des champs de saisie */
    --noir-bord:  #2A2A2A;   /* Bordures discrètes */
    --texte-gris: #8A8A8A;
    --texte-blanc:#F5F0E8;
}

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Évite le blanc lors du tirage/glissement (overscroll-bounce) */
html {
    background-color: var(--noir-pur);
    min-height: 100vh;
}

body {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    /* fixed empêche le fond de se couper ou de s'étirer anormalement */
    background: radial-gradient(circle at center, #151515 0%, var(--noir-pur) 100%) no-repeat fixed;
    padding: 40px 20px;
    position: relative;
    color: var(--texte-blanc);
}

.global-logo {
    position: absolute;
    top: 30px;
    left: 30px;
    width: 85px;
    height: 85px;
    background: var(--or-vif);
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    box-shadow: 0 8px 25px rgba(0,0,0,0.6);
    z-index: 1000;
    overflow: hidden;
    border: 2px solid var(--or-vif);
}

.global-logo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* La bulle / Le conteneur principal */
.container {
    width: 950px;
    max-width: 100%;
    height: 550px;
    display: flex;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 15px 40px rgba(0,0,0,0.8);
    border: 1px solid rgba(201, 168, 76, 0.15);
    background: var(--noir-card);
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
    background: linear-gradient(135deg, rgba(0, 0, 0, 0.5), rgba(201, 168, 76, 0.15));
    pointer-events: none;
}

.back {
    position: absolute;
    top: 20px;
    left: 20px;
    width: 45px;
    height: 45px;
    background: rgba(0, 0, 0, 0.6);
    border: 1px solid var(--or-vif);
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    color: var(--or-vif);
    text-decoration: none;
    font-size: 22px;
    transition: all 0.3s ease;
    z-index: 10;
}

.back:hover {
    background: var(--or-vif);
    color: #000000;
    transform: scale(1.05);
}

.right {
    width: 50%;
    background: var(--noir-card);
    padding: 60px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    border-left: 1px solid rgba(201, 168, 76, 0.1);
}

.right h2 {
    color: var(--or-vif);
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 10px;
}

.right .subtitle {
    color: var(--texte-gris);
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

.password-wrapper {
    position: relative;
    width: 100%;
}

input[type="email"], input[type="password"], input[type="text"] {
    width: 100%;
    padding: 14px 16px;
    border: 1px solid var(--noir-bord);
    border-radius: 8px;
    font-size: 15px;
    background: var(--noir-input);
    color: #fff;
    outline: none;
    transition: all 0.3s;
}

.password-wrapper input {
    padding-right: 46px;
}

input[type="email"]:focus, input[type="password"]:focus, input[type="text"]:focus {
    border-color: var(--or-vif);
    background: #222;
    box-shadow: 0 0 8px rgba(201, 168, 76, 0.2);
}

.btn-oeil {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: var(--texte-gris);
    cursor: pointer;
    padding: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: color 0.2s ease;
}

.btn-oeil:hover {
    color: var(--or-vif);
}

.options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 14px;
    margin-top: 2px;
}

.remember-me {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #aaa;
}

.remember-me input {
    cursor: pointer;
    accent-color: var(--or-vif);
}

.forgot {
    color: var(--texte-gris);
    text-decoration: none;
    transition: color 0.2s;
}

.forgot:hover {
    color: var(--or-vif);
    text-decoration: underline;
}

button[type="submit"] {
    width: 100%;
    padding: 15px;
    background: var(--or-vif);
    color: #000;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(201, 168, 76, 0.25);
}

button[type="submit"]:hover {
    background: var(--or-clair);
    transform: translateY(-1px);
    box-shadow: 0 5px 20px rgba(201, 168, 76, 0.4);
}

.link {
    text-align: center;
    margin-top: 25px;
    font-size: 14px;
    color: #aaa;
}

.link a {
    color: var(--or-vif);
    text-decoration: none;
    font-weight: 600;
}

.link a:hover {
    color: var(--or-clair);
    text-decoration: underline;
}

.msg {
    color: #ff4b4b;
    background: rgba(255, 75, 75, 0.1);
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 14px;
    text-align: center;
    border: 1px solid rgba(255, 75, 75, 0.3);
}

/* Responsive amélioré pour garder l'effet de "bulle isolée" */
@media screen and (max-width: 850px) {
    body {
        padding: 140px 20px 40px 20px; /* Conserve un espace en bas pour l'effet bulle */
        height: auto;
        flex-direction: column;
    }

    .global-logo {
        top: 25px;
        left: 50%;
        transform: translateX(-50%);
    }

    .container {
        flex-direction: column;
        height: auto;
        width: 100%;
        border-radius: 16px; /* Reste arrondi comme une bulle */
    }

    .left {
        width: 100%;
        height: 220px;
    }

    .right {
        width: 100%;
        padding: 40px 24px;
        border-left: none;
        border-top: 1px solid rgba(201, 168, 76, 0.1);
    }
}
</style>
</head>
<body>

<div class="global-logo">
    <img src="log.png" alt="Logo">
</div>

<div class="container">
    <div class="left">
        <a href="index.php" class="back">⬅</a>
        <img class="prop-img" src="image.png" alt="Immobilier">
    </div>

    <div class="right">
        <h2>Connexion</h2>
        <p class="subtitle">Entrez vos identifiants pour accéder à votre espace personnel.</p>

        <?php if (!empty($message)): ?>
            <div class="msg"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="input-group">
                <label for="email">Adresse e-mail</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    placeholder="exemple@domaine.com" 
                    value="<?= htmlspecialchars($email ?? '') ?>" 
                    required
                >
            </div>

            <div class="input-group">
                <label for="mot_de_passe">Mot de passe</label>
                <div class="password-wrapper">
                    <input 
                        type="password" 
                        id="mot_de_passe" 
                        name="mot_de_passe" 
                        placeholder="Votre mot de passe" 
                        required
                    >
                    <button type="button" class="btn-oeil" id="btnOeil" aria-label="Afficher le mot de passe">
                        <svg id="iconeOeil" width="18" height="18" viewBox="0 0 24 24" fill="none" 
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="options">
                <div class="remember-me">
                    <input type="checkbox" id="se_souvenir" name="se_souvenir">
                    <label for="se_souvenir">Se souvenir de moi</label>
                </div>
                <a href="mot_de_passe_oublie.php" class="forgot">Mot de passe oublié ?</a>
            </div>

            <button type="submit" name="login">Se connecter</button>

            <div class="link">
                Pas encore de compte ? <a href="inscription.php">S'inscrire</a>
            </div>
        </form>
    </div>
</div>

<script>
const champMdp = document.getElementById('mot_de_passe');
const btnOeil = document.getElementById('btnOeil');
const iconeOeil = document.getElementById('iconeOeil');

const OEIL_OUVERT = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
const OEIL_FERME = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8 a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4 c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19 m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>';

btnOeil.addEventListener('click', () => {
    const estMasque = champMdp.type === 'password';
    champMdp.type = estMasque ? 'text' : 'password';
    iconeOeil.innerHTML = estMasque ? OEIL_FERME : OEIL_OUVERT;
});
</script>

</body>
</html>