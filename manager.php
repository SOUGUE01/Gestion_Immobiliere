<?php
// 1. Initialisation unique (session + connexion BDD)

require_once 'init.php';



// =============================================

// TRAITEMENT DES ACTIONS POST

// =============================================

$message = "";



if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {



    // --- Ajouter un utilisateur ---

    if ($_POST['action'] === 'ajouter_utilisateur') {

        $nom      = htmlspecialchars(trim($_POST['nom']));

        $prenom   = htmlspecialchars(trim($_POST['prenom']));

        $email    = htmlspecialchars(trim($_POST['email']));

        $role     = htmlspecialchars(trim($_POST['role']));

        $tel      = htmlspecialchars(trim($_POST['telephone'] ?? ''));

        $mdp      = password_hash(trim($_POST['mot_de_passe']), PASSWORD_DEFAULT);



        if ($nom && $prenom && $email && $role) {

            $stmt = $db->prepare("INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role, telephone) VALUES (?, ?, ?, ?, ?, ?)");

            $stmt->execute([$nom, $prenom, $email, $mdp, $role, $tel]);

            $message = "✅ Utilisateur ajouté avec succès.";

        } else {

            $message = "❌ Veuillez remplir tous les champs obligatoires.";

        }

    }



    // --- Supprimer un utilisateur ---

    if ($_POST['action'] === 'supprimer_utilisateur') {

        $id = (int) $_POST['id'];

        $stmt = $db->prepare("DELETE FROM utilisateurs WHERE id_utilisateur = ?");

        $stmt->execute([$id]);

        $message = "🗑️ Utilisateur supprimé.";

    }



    // --- Modifier un utilisateur ---

    if ($_POST['action'] === 'modifier_utilisateur') {

        $id     = (int) $_POST['id'];

        $nom    = htmlspecialchars(trim($_POST['nom']));

        $prenom = htmlspecialchars(trim($_POST['prenom']));

        $email  = htmlspecialchars(trim($_POST['email']));

        $role   = htmlspecialchars(trim($_POST['role']));

        $tel    = htmlspecialchars(trim($_POST['telephone'] ?? ''));

        $stmt = $db->prepare("UPDATE utilisateurs SET nom=?, prenom=?, email=?, role=?, telephone=? WHERE id_utilisateur=?");

        $stmt->execute([$nom, $prenom, $email, $role, $tel, $id]);

        $message = "✏️ Utilisateur modifié.";

    }



    // --- Valider une propriété (attente → publiee) ---

    if ($_POST['action'] === 'valider_propriete') {

        $id = (int) $_POST['id'];

        $stmt = $db->prepare("UPDATE proprietes SET statut = 'publiee' WHERE id_propriete = ?");

        $stmt->execute([$id]);

        $message = "✅ Propriété publiée.";

    }



    // --- Retirer une propriété ---

    if ($_POST['action'] === 'retirer_propriete') {

        $id = (int) $_POST['id'];

        $stmt = $db->prepare("UPDATE proprietes SET statut = 'retiree' WHERE id_propriete = ?");

        $stmt->execute([$id]);

        $message = "🚫 Propriété retirée.";

    }



    // --- Refuser une propriété ---

    if ($_POST['action'] === 'refuser_propriete') {

        $id          = (int) $_POST['id'];

        $commentaire = htmlspecialchars(trim($_POST['commentaire'] ?? ''));

        $stmt = $db->prepare("UPDATE proprietes SET statut = 'refusee', commentaire = ? WHERE id_propriete = ?");

        $stmt->execute([$commentaire, $id]);

        $message = "❌ Propriété refusée.";

    }



    // --- Affecter un client à un agent ---

    if ($_POST['action'] === 'affecter') {

        $client_id = (int) $_POST['client_id'];

        $agent_id  = (int) $_POST['agent_id'];



        $stmt = $db->prepare("

            UPDATE utilisateurs 

            SET id_agent = ?

            WHERE id_utilisateur = ? AND role = 'client'

        ");



        $stmt->execute([$agent_id, $client_id]);



        $message = "🔗 Client affecté à l'agent avec succès.";

    }
    // --- Affecter une propriété à un agent ---
    if ($_POST['action'] === 'affecter_propriete') {
        $id_prop  = (int) $_POST['id'];
        $agent_id = (int) $_POST['agent_id'];
        $stmt = $db->prepare("UPDATE proprietes SET id_agent = ?, statut = 'affectee' WHERE id_propriete = ?");
        $stmt->execute([$agent_id, $id_prop]);
        $message = "✅ Propriété affectée à l'agent.";
    }
// --- Affecter une propriété à un agent ---
if ($_POST['action'] === 'affecter_propriete') {
    $id_prop = (int) $_POST['id'];
    $agent_id = (int) $_POST['agent_id'];
    
    $stmt = $db->prepare("UPDATE proprietes SET id_agent = ?, statut = 'affectee' WHERE id_propriete = ?");
    $stmt->execute([$agent_id, $id_prop]);
    
    $message = "✅ Propriété affectée à l'agent.";
}

}



// =============================================

// LECTURE DES DONNÉES

// =============================================



// Statistiques tableau de bord

$nb_proprietes   = $db->query("SELECT COUNT(*) FROM proprietes")->fetchColumn();

$nb_visites      = $db->query("SELECT COUNT(*) FROM demandes_visite")->fetchColumn();

$nb_en_attente   = $db->query("SELECT COUNT(*) FROM proprietes WHERE statut = 'attente'")->fetchColumn();

$nb_users_actifs = $db->query("SELECT COUNT(*) FROM utilisateurs WHERE role IN ('client','bailleur','agent')")->fetchColumn();



// Propriétés en attente pour le tableau de bord

$proprietes_attente = $db->query("

    SELECT p.id_propriete, p.titre, CONCAT(u.prenom,' ',u.nom) AS proprietaire

    FROM proprietes p

    LEFT JOIN utilisateurs u ON p.id_bailleur = u.id_utilisateur

    WHERE p.statut = 'attente'

    LIMIT 10

")->fetchAll(PDO::FETCH_ASSOC);



// Filtre et recherche utilisateurs

$filtre_role = isset($_GET['role']) ? $_GET['role'] : 'Tous';

$recherche   = isset($_GET['recherche']) ? htmlspecialchars($_GET['recherche']) : '';



$sql_users    = "SELECT * FROM utilisateurs WHERE 1=1";

$params_users = [];

if ($filtre_role !== 'Tous') {

    $sql_users .= " AND role = ?";

    $params_users[] = strtolower($filtre_role);

}

if ($recherche) {

    $sql_users .= " AND (nom LIKE ? OR prenom LIKE ? OR email LIKE ?)";

    $params_users[] = "%$recherche%";

    $params_users[] = "%$recherche%";

    $params_users[] = "%$recherche%";

}

$stmt_users   = $db->prepare($sql_users);

$stmt_users->execute($params_users);

$utilisateurs = $stmt_users->fetchAll(PDO::FETCH_ASSOC);



// Clients et Agents pour affectation

$clients = $db->query("SELECT id_utilisateur, nom, prenom FROM utilisateurs WHERE role = 'client'")->fetchAll(PDO::FETCH_ASSOC);

$agents  = $db->query("SELECT id_utilisateur, nom, prenom FROM utilisateurs WHERE role = 'agent'")->fetchAll(PDO::FETCH_ASSOC);

// Clients et Agents pour affectation
$clients = $db->query("SELECT id_utilisateur, nom, prenom FROM utilisateurs WHERE role = 'client'")->fetchAll(PDO::FETCH_ASSOC);
$agents  = $db->query("SELECT id_utilisateur, nom, prenom FROM utilisateurs WHERE role = 'agent'")->fetchAll(PDO::FETCH_ASSOC);

// --- ICI : AJOUTE CE BLOC ---
$toutes_proprietes = $db->query("SELECT id_propriete, titre FROM proprietes WHERE statut IN ('attente', 'publiee')")->fetchAll(PDO::FETCH_ASSOC);
// ----------------------------

// Filtre propriétés
$filtre_statut    = isset($_GET['statut']) ? $_GET['statut'] : 'Toutes';


// Filtre propriétés

$filtre_statut    = isset($_GET['statut']) ? $_GET['statut'] : 'Toutes';

// Modifie cette ligne pour inclure la table documents
// Remplace ton bloc $sql_proprietes actuel par celui-ci :
$sql_proprietes = "
    SELECT p.*, 
           CONCAT(u.prenom,' ',u.nom) AS nom_bailleur,
           d.chemin_doc AS chemin_document,
           d.nom_original 
    FROM proprietes p 
    LEFT JOIN utilisateurs u ON p.id_bailleur = u.id_utilisateur
    LEFT JOIN documents d ON d.id_propriete = p.id_propriete
    WHERE 1=1
";
$params_proprietes = [];

if ($filtre_statut !== 'Toutes') {

    $sql_proprietes .= " AND p.statut = ?";

    $params_proprietes[] = strtolower($filtre_statut);

}

$stmt_proprietes = $db->prepare($sql_proprietes);

$stmt_proprietes->execute($params_proprietes);

$proprietes = $stmt_proprietes->fetchAll(PDO::FETCH_ASSOC);



// Données graphique barres — demandes de visite par mois

$visites_mois = $db->query("

    SELECT DATE_FORMAT(date_demande, '%b') AS mois, COUNT(*) AS total

    FROM demandes_visite

    WHERE date_demande >= DATE_SUB(NOW(), INTERVAL 6 MONTH)

    GROUP BY MONTH(date_demande)

    ORDER BY MONTH(date_demande)

")->fetchAll(PDO::FETCH_ASSOC);



$labels_bar = json_encode(count($visites_mois) ? array_column($visites_mois, 'mois')  : ['Jan','Fév','Mar','Avr','Mai','Juin']);

$data_bar   = json_encode(count($visites_mois) ? array_column($visites_mois, 'total') : [0,0,0,0,0,0]);



// Données graphique donut — types de biens

$types_biens  = $db->query("SELECT type_bien, COUNT(*) AS total FROM proprietes GROUP BY type_bien")->fetchAll(PDO::FETCH_ASSOC);

$labels_donut = json_encode(count($types_biens) ? array_column($types_biens, 'type_bien') : ['villa','appartement','terrain','commerce']);

$data_donut   = json_encode(count($types_biens) ? array_column($types_biens, 'total')     : [0,0,0,0]);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Immobilier</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        *{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
background:#f4f6f9;
}

.container{
display:flex;
}

.sidebar{
width:250px;
height:100vh;
background:#1e293b;
color:white;
padding:20px;
position:fixed;
}

.sidebar h2{
margin-bottom:30px;
}

.sidebar ul{
list-style:none;
}

.sidebar li{
margin:15px 0;
}

.sidebar a{
text-decoration:none;
color:white;
}

.sidebar a:hover{
color:#60a5fa;
}

.main{
margin-left:250px;
padding:20px;
width:100%;
}

.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:20px;
margin-bottom:30px;
}

.card{
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 2px 8px rgba(0,0,0,.1);
text-align:center;
}

.card h2{
color:#205eda;
margin-bottom:10px;
}

.chart-container{
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
margin-bottom:30px;
}

.chart-box{
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 2px 8px rgba(0,0,0,.1);
}

table{
width:100%;
border-collapse:collapse;
margin-top:15px;
background:white;
}

table th,
table td{
padding:12px;
border:1px solid #ddd;
text-align:center;
}

table th{
background:#2563eb;
color:white;
}

.btn{
padding:8px 12px;
border:none;
border-radius:5px;
cursor:pointer;
transition:0.3s;
}

.btn:hover{
opacity:0.8;
}

.btn-success{
background:green;
color:white;
}

.btn-danger{
background:red;
color:white;
}

.btn-primary{
background:#2563eb;
color:white;
}

.section{
background:white;
padding:20px;
margin-top:30px;
border-radius:10px;
box-shadow:0 2px 8px rgba(0,0,0,.1);
}

.search-box{
display:flex;
gap:10px;
margin-bottom:15px;
flex-wrap:wrap;
}

input,
select{
padding:10px;
border:1px solid #ccc;
border-radius:5px;
}

.assign{
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
margin-top:20px;
}

.list-box{
border:1px solid #ddd;
padding:15px;
border-radius:10px;
}

.list-box ul{
list-style:none;
}

.list-box li{
padding:10px;
margin:5px 0;
background:#f1f5f9;
cursor:pointer;
}

.list-box li:hover{
background:#dbeafe;
}

.modal{
display:none;
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.6);
}

.modal-content{
background:white;
width:400px;
padding:20px;
margin:100px auto;
border-radius:10px;
}

.modal-content h2{
margin-bottom:15px;
}

.modal-content input,
.modal-content select{
width:100%;
margin-bottom:10px;
}

@media(max-width:768px){

.sidebar{
display:none;
}

.main{
margin-left:0;
}

.chart-container{
grid-template-columns:1fr;
}

.assign{
grid-template-columns:1fr;
}

.modal-content{
width:90%;
}

}
```

    </style>
</head>
<body>

<div class="container">

    <!-- ========== SIDEBAR ========== -->
    <div class="sidebar">
        <h2>Manager</h2>
        <ul>
            <li><a href="#dashboard">📊 Tableau de bord</a></li>
            <li><a href="#users">👥 Utilisateurs</a></li>
            <li><a href="#assign">🔗 Affectation</a></li>
            <li><a href="#ads">🏠 Propriétés</a></li>
        </ul>
    </div>

    <!-- ========== CONTENU PRINCIPAL ========== -->
    <div class="main">

        <?php if ($message): ?>
            <div class="alert"><?= $message ?></div>
        <?php endif; ?>

        <!-- ===== TABLEAU DE BORD ===== -->
        <section id="dashboard">
            <h1>📊 Tableau de bord</h1>
            <div class="cards">
                <div class="card">
                    <h2><?= (int)$nb_proprietes ?></h2>
                    <p>Propriétés</p>
                </div>
                <div class="card">
                    <h2><?= (int)$nb_visites ?></h2>
                    <p>Demandes de visite</p>
                </div>
                <div class="card">
                    <h2><?= (int)$nb_en_attente ?></h2>
                    <p>En attente</p>
                </div>
                <div class="card">
                    <h2><?= (int)$nb_users_actifs ?></h2>
                    <p>Utilisateurs actifs</p>
                </div>
            </div>

            <div class="chart-container">
                <div class="chart-box">
                    <canvas id="barChart"></canvas>
                </div>
                <div class="chart-box">
                    <canvas id="donutChart"></canvas>
                </div>
            </div>

            <div class="section">
                <h2>Propriétés en attente</h2>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Titre</th>
                        <th>Bailleur</th>
                    </tr>
                    <?php if ($proprietes_attente): ?>
                        <?php foreach ($proprietes_attente as $p): ?>
                        <tr>
                            <td><?= (int)$p['id_propriete'] ?></td>
                            <td><?= htmlspecialchars($p['titre']) ?></td>
                            <td><?= htmlspecialchars($p['proprietaire']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="3">Aucune propriété en attente.</td></tr>
                    <?php endif; ?>
                </table>
            </div>
        </section>

        <!-- ===== GESTION UTILISATEURS ===== -->
        <section id="users" class="section">
            <h2>👥 Gestion des utilisateurs</h2>
            <form method="GET" action="#users" class="search-box">
                <input type="text" name="recherche" placeholder="Recherche nom / email"
                       value="<?= htmlspecialchars($recherche) ?>">
                <select name="role">
                    <?php foreach (['Tous','client','bailleur','agent','manager'] as $r): ?>
                        <option value="<?= $r ?>" <?= $filtre_role === $r ? 'selected' : '' ?>>
                            <?= ucfirst($r) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-primary">Filtrer</button>
                <button type="button" class="btn btn-primary" onclick="openModal()">+ Ajouter</button>
            </form>

            <table>
                <tr>
                    <th>Nom & Prénom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Rôle</th>
                    <th>Actions</th>
                </tr>
                <?php if ($utilisateurs): ?>
                    <?php foreach ($utilisateurs as $u): ?>
                    <tr>
                        <td><?= htmlspecialchars($u['prenom'].' '.$u['nom']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><?= htmlspecialchars($u['telephone'] ?? '-') ?></td>
                        <td><?= ucfirst(htmlspecialchars($u['role'])) ?></td>
                        <td>
                            <button class="btn btn-primary"
                                onclick="ouvrirModifierUser(
                                    <?= $u['id_utilisateur'] ?>,
                                    '<?= htmlspecialchars($u['nom'],      ENT_QUOTES) ?>',
                                    '<?= htmlspecialchars($u['prenom'],   ENT_QUOTES) ?>',
                                    '<?= htmlspecialchars($u['email'],    ENT_QUOTES) ?>',
                                    '<?= htmlspecialchars($u['role'],     ENT_QUOTES) ?>',
                                    '<?= htmlspecialchars($u['telephone'] ?? '', ENT_QUOTES) ?>'
                                )">Modifier</button>
                            <form method="POST" style="display:inline"
                                  onsubmit="return confirm('Supprimer cet utilisateur ?')">
                                <input type="hidden" name="action" value="supprimer_utilisateur">
                                <input type="hidden" name="id" value="<?= $u['id_utilisateur'] ?>">
                                <button type="submit" class="btn btn-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5">Aucun utilisateur trouvé.</td></tr>
                <?php endif; ?>
            </table>
        </section>

        <section id="assign" class="section">
    <h2>🔗 Affectation Clients - Agents</h2>
    <form method="POST" action="#assign">
        <input type="hidden" name="action" value="affecter">
        <div class="assign">
            <div class="list-box">
                <h3>Clients</h3>
                <select name="client_id" size="6" required>
                    <?php foreach ($clients as $c): ?>
                        <option value="<?= $c['id_utilisateur'] ?>"><?= htmlspecialchars($c['prenom'].' '.$c['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="list-box">
                <h3>Agents</h3>
                <select name="agent_id" size="6" required>
                    <?php foreach ($agents as $a): ?>
                        <option value="<?= $a['id_utilisateur'] ?>"><?= htmlspecialchars($a['prenom'].' '.$a['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="margin-top:30px; border-top:1px solid #eee; padding-top:20px;">
    <h3>Clients affectés</h3>
    <div style="display:flex; flex-wrap:wrap; gap:15px; margin-top:15px;">
        <?php 
        $affs = $db->query("SELECT c.prenom as cp, c.nom as cn, a.prenom as ap, a.nom as an FROM utilisateurs c JOIN utilisateurs a ON c.id_agent = a.id_utilisateur WHERE c.role = 'client' AND c.id_agent IS NOT NULL")->fetchAll();
        foreach ($affs as $aff): ?>
            <div style="text-align:center; padding:10px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px;">
                <div style="font-size:0.9rem; font-weight:bold;"><?= htmlspecialchars($aff['cp'].' '.$aff['cn']) ?></div>
                <div style="height:25px; width:2px; background:#2563eb; margin:5px auto;"></div>
                <div style="font-size:0.9rem;"><?= htmlspecialchars($aff['ap'].' '.$aff['an']) ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
        </div>
        <button type="submit" class="btn btn-success">Affecter Client</button>
    </form>
</section>

<section id="assign-props" class="section">
    <h2>🏠 Affectation Propriétés - Agents</h2>
    <form method="POST" action="#assign-props">
        <input type="hidden" name="action" value="affecter_propriete">
        <div class="assign">
            <div class="list-box">
                <h3>Propriétés</h3>
                <select name="id_propriete" size="6" required>
                    <?php foreach ($toutes_proprietes as $p): ?>
                        <option value="<?= $p['id_propriete'] ?>"><?= htmlspecialchars($p['titre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="list-box">
                <h3>Agents</h3>
                <select name="agent_id" size="6" required>
                    <?php foreach ($agents as $a): ?>
                        <option value="<?= $a['id_utilisateur'] ?>"><?= htmlspecialchars($a['prenom'].' '.$a['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="margin-top:30px; border-top:1px solid #eee; padding-top:20px;">
    <h3>Propriétés affectées</h3>
    <div style="display:flex; flex-wrap:wrap; gap:15px; margin-top:15px;">
        <?php 
        $aff_props = $db->query("SELECT p.titre, a.prenom as ap, a.nom as an FROM proprietes p JOIN utilisateurs a ON p.id_agent = a.id_utilisateur WHERE p.id_agent IS NOT NULL AND p.statut = 'affectee'")->fetchAll();
        foreach ($aff_props as $ap): ?>
            <div style="text-align:center; padding:10px; background:#f0f9ff; border:1px solid #bae6fd; border-radius:8px;">
                <div style="font-size:0.9rem; font-weight:bold;"><?= htmlspecialchars($ap['titre']) ?></div>
                <div style="height:25px; width:2px; background:#0284c7; margin:5px auto;"></div>
                <div style="font-size:0.9rem; color:#0369a1;"><?= htmlspecialchars($ap['ap'].' '.$ap['an']) ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
        </div>
        <button type="submit" class="btn btn-primary">Affecter Propriété</button>
    </form>
</section>

        <!-- ===== GESTION PROPRIÉTÉS ===== -->
        <section id="ads" class="section">
            <h2>🏠 Gestion des propriétés</h2>
            <form method="GET" action="#ads" style="margin-bottom:10px">
                <select name="statut" onchange="this.form.submit()">
                    <?php foreach (['Toutes','attente','affectee','publiee','refusee','retiree'] as $s): ?>
                        <option value="<?= $s ?>" <?= $filtre_statut === $s ? 'selected' : '' ?>>
                            <?= ucfirst($s) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>

            <table>
    <tr>
        <th>Titre</th>
        <th>Type</th>
        <th>Modèle</th>
        <th>Zone</th>
        <th>Prix</th>
        <th>Bailleur</th>
        <th>Document</th> <th>Statut</th>
        <th>Actions</th>
    </tr>
    <?php if ($proprietes): ?>
        <?php foreach ($proprietes as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p['titre']) ?></td>
            <td><?= htmlspecialchars($p['type_bien']) ?></td>
            <td><?= htmlspecialchars($p['modele']) ?></td>
            <td><?= htmlspecialchars($p['zone']) ?></td>
            <td><?= number_format($p['prix'], 0, ',', ' ') ?></td>
            <td><?= htmlspecialchars($p['nom_bailleur']) ?></td>
            
<td>
    <?php if (!empty($p['chemin_document'])): ?>
        <a href="<?= htmlspecialchars($p['chemin_document']) ?>" 
           target="_blank" 
           class="btn btn-primary" 
           style="font-size:10px; display:inline-block; margin-bottom:5px;">
           👁️ <?= htmlspecialchars($p['nom_original'] ?? 'Ouvrir') ?>
        </a>
    <?php else: ?>
        <span style="color:gray; font-size:12px;">Aucun</span>
    <?php endif; ?>
</td>

            <td><?= ucfirst(htmlspecialchars($p['statut'])) ?></td>
            
            <td>
                <?php if ($p['statut'] === 'attente'): ?>
                    <form method="POST" style="display:inline">
                        <input type="hidden" name="action" value="affecter_propriete">
                        <input type="hidden" name="id" value="<?= $p['id_propriete'] ?>">
                        <select name="agent_id" required style="padding:5px;">
                            <?php foreach ($agents as $a): ?>
                                <option value="<?= $a['id_utilisateur'] ?>"><?= $a['prenom'] ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-success" style="padding:5px;">Affecter</button>
                    </form>

                    <form method="POST" style="display:inline">
                        <input type="hidden" name="action" value="valider_propriete">
                        <input type="hidden" name="id" value="<?= $p['id_propriete'] ?>">
                        <button type="submit" class="btn btn-primary" style="padding:5px;">Publier</button>
                    </form>
                <?php endif; ?>

                <?php if ($p['statut'] === 'publiee'): ?>
                    <form method="POST" style="display:inline" onsubmit="return confirm('Retirer cette propriété ?')">
                        <input type="hidden" name="action" value="retirer_propriete">
                        <input type="hidden" name="id" value="<?= $p['id_propriete'] ?>">
                        <button type="submit" class="btn btn-danger" style="padding:5px;">Retirer</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="9">Aucune propriété trouvée.</td></tr>
    <?php endif; ?>
</table>
        </section>

    </div><!-- /main -->
</div><!-- /container -->

<!-- ========== MODAL AJOUTER UTILISATEUR ========== -->
<div class="modal" id="modal">
    <div class="modal-content">
        <h2>Nouveau compte</h2>
        <form method="POST" action="#users">
            <input type="hidden" name="action" value="ajouter_utilisateur">
            <input type="text"     name="nom"          placeholder="Nom *"          required>
            <input type="text"     name="prenom"        placeholder="Prénom *"       required>
            <input type="email"    name="email"         placeholder="Email *"        required>
            <input type="password" name="mot_de_passe"  placeholder="Mot de passe *" required>
            <input type="text"     name="telephone"     placeholder="Téléphone">
            <select name="role">
                <option value="client">Client</option>
                <option value="bailleur">Bailleur</option>
                <option value="agent">Agent</option>
                <option value="manager">Manager</option>
            </select>
            <button type="submit" class="btn btn-success">Créer</button>
            <button type="button" class="btn btn-danger" onclick="closeModal()">Fermer</button>
        </form>
    </div>
</div>

<!-- ========== MODAL MODIFIER UTILISATEUR ========== -->
<div class="modal" id="modalModifier">
    <div class="modal-content">
        <h2>Modifier l'utilisateur</h2>
        <form method="POST" action="#users">
            <input type="hidden" name="action" value="modifier_utilisateur">
            <input type="hidden" name="id"          id="modifier_id">
            <input type="text"   name="nom"          id="modifier_nom"    placeholder="Nom *"    required>
            <input type="text"   name="prenom"       id="modifier_prenom" placeholder="Prénom *" required>
            <input type="email"  name="email"        id="modifier_email"  placeholder="Email *"  required>
            <input type="text"   name="telephone"    id="modifier_tel"    placeholder="Téléphone">
            <select name="role"  id="modifier_role">
                <option value="client">Client</option>
                <option value="bailleur">Bailleur</option>
                <option value="agent">Agent</option>
                <option value="manager">Manager</option>
            </select>
            <button type="submit" class="btn btn-success">Enregistrer</button>
            <button type="button" class="btn btn-danger" onclick="fermerModifier()">Fermer</button>
        </form>
    </div>
</div>

<!-- ========== SCRIPTS ========== -->
<script>
function openModal()  { document.getElementById("modal").style.display = "block"; }
function closeModal() { document.getElementById("modal").style.display = "none";  }

function ouvrirModifierUser(id, nom, prenom, email, role, tel) {
    document.getElementById("modifier_id").value     = id;
    document.getElementById("modifier_nom").value    = nom;
    document.getElementById("modifier_prenom").value = prenom;
    document.getElementById("modifier_email").value  = email;
    document.getElementById("modifier_role").value   = role;
    document.getElementById("modifier_tel").value    = tel;
    document.getElementById("modalModifier").style.display = "block";
}
function fermerModifier() {
    document.getElementById("modalModifier").style.display = "none";
}

// Graphique barres — demandes de visite par mois
new Chart(document.getElementById("barChart"), {
    type: 'bar',
    data: {
        labels: <?= $labels_bar ?>,
        datasets: [{
            label: 'Demandes de visite',
            data: <?= $data_bar ?>,
            backgroundColor: '#2563eb'
        }]
    }
});

// Graphique donut — types de biens
new Chart(document.getElementById("donutChart"), {
    type: 'doughnut',
    data: {
        labels: <?= $labels_donut ?>,
        datasets: [{
            data: <?= $data_donut ?>,
            backgroundColor: ['#2563eb','#16a34a','#f59e0b','#dc2626','#7c3aed','#0891b2','#be123c','#15803d']
        }]
    }
});
</script>

</body>
</html>