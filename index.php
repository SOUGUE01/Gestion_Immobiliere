<?php
// index.php — Page d'accueil ImmoFaso

// Simulation de données (à remplacer par requêtes DB réelles)
$dernieres_annonces = [
  [
    'id' => 1, 'titre' => 'Villa moderne à Ouaga 2000',
    'type' => 'Villa', 'option' => 'Vente', 'usage' => 'Résidence',
    'prix' => '85 000 000', 'superficie' => '300',
    'zone' => 'Ouaga 2000', 'photo' => 'assets/img/villa1.jpg',
    'badge' => 'Nouveau'
  ],
  [
    'id' => 2, 'titre' => 'Appartement F3 Pissy',
    'type' => 'Appartement', 'option' => 'Location', 'usage' => 'Résidence',
    'prix' => '120 000', 'superficie' => '85',
    'zone' => 'Pissy', 'photo' => 'assets/img/appart1.jpg',
    'badge' => ''
  ],
  [
    'id' => 3, 'titre' => 'Terrain viabilisé Tanghin',
    'type' => 'Terrain', 'option' => 'Vente', 'usage' => 'Résidence',
    'prix' => '12 000 000', 'superficie' => '500',
    'zone' => 'Tanghin', 'photo' => 'assets/img/terrain1.jpg',
    'badge' => 'Populaire'
  ],
  [
    'id' => 4, 'titre' => 'Local commercial Zogona',
    'type' => 'Commerce', 'option' => 'Location', 'usage' => 'Commerce',
    'prix' => '250 000', 'superficie' => '120',
    'zone' => 'Zogona', 'photo' => 'assets/img/local1.jpg',
    'badge' => ''
  ],
  [
    'id' => 5, 'titre' => 'Villa avec piscine Karpala',
    'type' => 'Villa', 'option' => 'Vente', 'usage' => 'Résidence',
    'prix' => '130 000 000', 'superficie' => '450',
    'zone' => 'Karpala', 'photo' => 'assets/img/villa2.jpg',
    'badge' => 'Premium'
  ],
  [
    'id' => 6, 'titre' => 'Appartement meublé Patte d\'Oie',
    'type' => 'Appartement', 'option' => 'Location', 'usage' => 'Résidence',
    'prix' => '180 000', 'superficie' => '70',
    'zone' => "Patte d'Oie", 'photo' => 'assets/img/appart2.jpg',
    'badge' => 'Meublé'
  ],
];

$stats = [
  ['valeur' => '850+',  'label' => 'Propriétés publiées'],
  ['valeur' => '1 200+','label' => 'Clients satisfaits'],
  ['valeur' => '12',    'label' => 'Agents actifs'],
  ['valeur' => '7',     'label' => 'Villes couvertes'],
];

$categories = [
  ['icon' => 'fa-mountain-sun', 'label' => 'Terrains',     'nb' => '124 annonces', 'href' => '?type=terrain'],
  ['icon' => 'fa-building',     'label' => 'Appartements', 'nb' => '238 annonces', 'href' => '?type=appartement'],
  ['icon' => 'fa-house',        'label' => 'Villas',       'nb' => '97 annonces',  'href' => '?type=villa'],
  ['icon' => 'fa-store',        'label' => 'Commerces',    'nb' => '63 annonces',  'href' => '?type=commerce'],
  ['icon' => 'fa-warehouse',    'label' => 'Bâtiments',    'nb' => '45 annonces',  'href' => '?type=batiment'],
];

include 'header.php';
?>

<style>
  /* ===== UTILITAIRES ===== */
  .container { max-width: 1200px; margin: 0 auto; padding: 0 5%; }
  .or { color: #C9A84C; }

  .btn-or {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 13px 28px;
    background: #C9A84C;
    color: #0E0E0E;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.875rem;
    font-weight: 600;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    text-decoration: none;
    transition: background 0.25s;
    letter-spacing: 0.02em;
  }

  .btn-or:hover { background: #E8C96A; }

  .btn-outline {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 28px;
    background: transparent;
    color: #FAFAF8;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.875rem;
    font-weight: 500;
    border: 1px solid #444;
    border-radius: 4px;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.25s;
  }

  .btn-outline:hover { border-color: #C9A84C; color: #C9A84C; }

  .section-label {
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.14em;
    color: #C9A84C;
    display: block;
    margin-bottom: 10px;
  }

  .section-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.6rem, 3vw, 2.4rem);
    font-weight: 700;
    color: #0E0E0E;
    line-height: 1.25;
    margin-bottom: 12px;
  }

  .section-title.light { color: #FAFAF8; }

  .section-sub {
    color: #6B6B6B;
    font-size: 0.95rem;
    max-width: 520px;
    margin-bottom: 40px;
  }

  /* ===== HERO ===== */
  .hero {
    background: #0E0E0E;
    min-height: 88vh;
    display: flex;
    align-items: center;
    position: relative;
    overflow: hidden;
  }

  .hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
      radial-gradient(ellipse 60% 60% at 70% 40%, rgba(201,168,76,0.08) 0%, transparent 70%),
      linear-gradient(135deg, #0E0E0E 55%, #1A1A1A 100%);
  }

  .hero-grid {
    position: relative;
    z-index: 1;
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: 64px;
    padding: 80px 5%;
    max-width: 1200px;
    margin: 0 auto;
    width: 100%;
  }

  .hero-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 0.75rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.12em;
    color: #C9A84C;
    border: 1px solid rgba(201,168,76,0.3);
    padding: 6px 14px;
    border-radius: 2px;
    margin-bottom: 24px;
  }

  .hero-eyebrow i { font-size: 0.65rem; }

  .hero-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2.2rem, 4.5vw, 3.8rem);
    font-weight: 900;
    color: #FAFAF8;
    line-height: 1.12;
    margin-bottom: 20px;
  }

  .hero-title em {
    font-style: normal;
    color: #C9A84C;
  }

  .hero-desc {
    color: #888;
    font-size: 1rem;
    line-height: 1.7;
    margin-bottom: 36px;
    max-width: 420px;
  }

  .hero-cta { display: flex; gap: 14px; flex-wrap: wrap; }

  /* Hero visual */
  .hero-visual {
    display: grid;
    grid-template-columns: 1fr 1fr;
    grid-template-rows: auto auto;
    gap: 12px;
  }

  .hero-card {
    background: #1A1A1A;
    border: 1px solid #252525;
    border-radius: 6px;
    padding: 20px;
    transition: border-color 0.25s;
  }

  .hero-card:hover { border-color: #C9A84C; }

  .hero-card.featured {
    grid-column: 1 / -1;
    display: flex;
    align-items: center;
    gap: 16px;
    background: linear-gradient(135deg, #1a1a1a, #212121);
  }

  .hero-card .card-icon {
    width: 44px;
    height: 44px;
    background: rgba(201,168,76,0.12);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #C9A84C;
    font-size: 1.1rem;
    flex-shrink: 0;
  }

  .hero-card .card-num {
    font-family: 'Playfair Display', serif;
    font-size: 1.6rem;
    font-weight: 700;
    color: #FAFAF8;
    line-height: 1;
  }

  .hero-card .card-label {
    font-size: 0.78rem;
    color: #555;
    margin-top: 3px;
  }

  /* ===== SEARCH BAR ===== */
  .search-bar-wrap {
    background: #F2EFE9;
    padding: 32px 5%;
  }

  .search-bar {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr 1fr 1fr 1fr auto;
    gap: 12px;
    align-items: end;
  }

  .search-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
  }

  .search-field label {
    font-size: 0.72rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: #6B6B6B;
  }

  .search-field select,
  .search-field input {
    padding: 11px 14px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.875rem;
    color: #0E0E0E;
    background: white;
    outline: none;
    transition: border-color 0.2s;
    appearance: none;
    -webkit-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath d='M0 0l5 6 5-6z' fill='%236B6B6B'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
  }

  .search-field input { background-image: none; }

  .search-field select:focus,
  .search-field input:focus {
    border-color: #C9A84C;
    box-shadow: 0 0 0 3px rgba(201,168,76,0.1);
  }

  .btn-search {
    padding: 11px 28px;
    background: #0E0E0E;
    color: white;
    border: none;
    border-radius: 4px;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.875rem;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: background 0.25s;
    white-space: nowrap;
  }

  .btn-search:hover { background: #C9A84C; }

  
  /* ===== ANNONCES ===== */
  .section-annonces {
    padding: 80px 0;
    background: #F7F5F0;
  }

  .annonces-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 40px;
    flex-wrap: wrap;
    gap: 16px;
  }

  .voir-tout {
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 500;
    color: #C9A84C;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: gap 0.2s;
  }

  .voir-tout:hover { gap: 10px; }

  .annonces-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
  }

  /* Carte propriété */
  .prop-card {
    background: white;
    border-radius: 6px;
    overflow: hidden;
    border: 1px solid #eee;
    transition: all 0.25s;
    text-decoration: none;
    color: inherit;
    display: block;
  }

  .prop-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 40px rgba(0,0,0,0.1);
    border-color: transparent;
  }

  .prop-img {
    position: relative;
    height: 200px;
    background: #ddd;
    overflow: hidden;
  }

  /* Fallback image avec gradient */
  .prop-img-bg {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #1a1a1a 0%, #2e2e2e 50%, #1a1a1a 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    color: #C9A84C;
    opacity: 0.6;
  }

  .prop-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }

  .prop-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    background: #C9A84C;
    color: #0E0E0E;
    font-size: 0.68rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    padding: 4px 10px;
    border-radius: 2px;
  }

  .prop-option {
    position: absolute;
    top: 12px;
    right: 12px;
    background: rgba(14,14,14,0.85);
    color: white;
    font-size: 0.7rem;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 2px;
    letter-spacing: 0.06em;
  }

  .prop-option.location { background: rgba(192,57,43,0.9); }

  .prop-body { padding: 18px; }

  .prop-type {
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: #C9A84C;
    font-weight: 600;
    margin-bottom: 6px;
  }

  .prop-titre {
    font-family: 'Playfair Display', serif;
    font-size: 1rem;
    font-weight: 600;
    color: #0E0E0E;
    line-height: 1.3;
    margin-bottom: 8px;
  }

  .prop-zone {
    font-size: 0.8rem;
    color: #6B6B6B;
    display: flex;
    align-items: center;
    gap: 5px;
    margin-bottom: 14px;
  }

  .prop-zone i { font-size: 0.75rem; color: #C9A84C; }

  .prop-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 14px;
    border-top: 1px solid #f0f0f0;
  }

  .prop-prix {
    font-family: 'Playfair Display', serif;
    font-size: 1.05rem;
    font-weight: 700;
    color: #0E0E0E;
  }

  .prop-prix span {
    font-family: 'DM Sans', sans-serif;
    font-size: 0.72rem;
    color: #6B6B6B;
    font-weight: 400;
    margin-left: 3px;
  }

  .prop-superficie {
    font-size: 0.78rem;
    color: #6B6B6B;
    display: flex;
    align-items: center;
    gap: 4px;
  }

  /* ===== CTA BAILLEUR ===== */
  .section-cta {
    background: #0E0E0E;
    padding: 80px 5%;
    text-align: center;
    position: relative;
    overflow: hidden;
  }

  .section-cta::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse 50% 80% at 50% 100%, rgba(201,168,76,0.07) 0%, transparent 70%);
  }

  .section-cta > * { position: relative; z-index: 1; }

  .section-cta .section-sub {
    color: #555;
    margin: 0 auto 36px;
    max-width: 480px;
  }

  .cta-btns { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }

  /* ===== RESPONSIVE INDEX ===== */
  @media (max-width: 1100px) {
    .cats-grid { grid-template-columns: repeat(3, 1fr); }
    .annonces-grid { grid-template-columns: repeat(2, 1fr); }
    .search-bar { grid-template-columns: 1fr 1fr; }
    .search-bar .btn-search { grid-column: 1 / -1; justify-content: center; }
  }

  @media (max-width: 900px) {
    .hero-grid { grid-template-columns: 1fr; gap: 40px; padding: 60px 5%; }
    .hero-visual { display: none; }
    .stats-grid { grid-template-columns: repeat(2, 1fr); }
    .stat-item:nth-child(2) { border-right: none; }
  }

  @media (max-width: 640px) {
    .cats-grid { grid-template-columns: repeat(2, 1fr); }
    .annonces-grid { grid-template-columns: 1fr; }
    .search-bar { grid-template-columns: 1fr; }
    .stats-grid { grid-template-columns: repeat(2, 1fr); }
    .hero-title { font-size: 2rem; }
  }
  
</style>

<section class="hero">
  <div class="hero-grid">
    <div class="hero-content">
      
      <h1 class="hero-title">
        Trouvez le bien<br>
        qu'il vous <em>faut</em>,<br>
        où vous voulez.
      </h1>
      <p class="hero-desc">
        Terrains, villas, appartements, locaux commerciaux — toutes les annonces vérifiées de nos agents en un seul endroit.
      </p>
      <div class="hero-cta">
        <a href="proprietes.php" class="btn-or">
         Voir les propriétés
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ===== BARRE DE RECHERCHE ===== -->
<div class="search-bar-wrap">
  <form class="search-bar" method="GET" action="proprietes.php">
    <div class="search-field">
      <label for="type">Type de bien</label>
      <select name="type" id="type">
        <option value="">Tous les types</option>
        <option value="terrain">Terrain</option>
        <option value="appartement">Appartement</option>
        <option value="villa">Villa</option>
        <option value="batiment">Bâtiment</option>
        <option value="commerce">Commerce</option>
      </select>
    </div>
    <div class="search-field">
      <label for="option">Option</label>
      <select name="option" id="option">
        <option value="">Vente &amp; Location</option>
        <option value="vente">Vente</option>
        <option value="location">Location</option>
      </select>
    </div>
    <div class="search-field">
      <label for="usage">Usage</label>
      <select name="usage" id="usage">
        <option value="">Tous les usages</option>
        <option value="residence">Résidence</option>
        <option value="bureau">Bureau</option>
        <option value="commerce">Commerce</option>
        <option value="agriculture">Agriculture</option>
      </select>
    </div>
    <div class="search-field">
      <label for="zone">Zone / Quartier</label>
      <input type="text" name="zone" id="zone" placeholder="Ex : Ouaga 2000, Pissy…">
    </div>
    <button type="submit" class="btn-search">
      <i class="fas fa-search"></i> Rechercher
    </button>
  </form>
</div>

</section>

<!-- ===== DERNIERES ANNONCES ===== -->
<section class="section-annonces">
  <div class="container">
    <div class="annonces-header">
      <div>
        <span class="section-label">Nouvelles annonces</span>
        <h2 class="section-title">Propriétés récemment<br>publiées</h2>
      </div>
    </div>

    <div class="annonces-grid">
      <?php foreach($dernieres_annonces as $p): ?>
      <a href="propriete.php?id=<?= $p['id'] ?>" class="prop-card">
        <div class="prop-img">
          <div class="prop-img-bg">
            <?php
              $icons = ['Villa'=>'fa-house','Terrain'=>'fa-mountain-sun','Appartement'=>'fa-building','Commerce'=>'fa-store','Bâtiment'=>'fa-warehouse'];
              $icon = $icons[$p['type']] ?? 'fa-building';
            ?>
            <i class="fas <?= $icon ?>"></i>
          </div>
          <?php if($p['badge']): ?>
          <span class="prop-badge"><?= htmlspecialchars($p['badge']) ?></span>
          <?php endif; ?>
          <span class="prop-option <?= strtolower($p['option']) ?>">
            <?= htmlspecialchars($p['option']) ?>
          </span>
        </div>
        <div class="prop-body">
          <div class="prop-type"><?= htmlspecialchars($p['type']) ?></div>
          <div class="prop-titre"><?= htmlspecialchars($p['titre']) ?></div>
          <div class="prop-zone">
            <i class="fas fa-location-dot"></i>
            <?= htmlspecialchars($p['zone']) ?>
          </div>
          <div class="prop-footer">
            <div class="prop-prix">
              <?= htmlspecialchars($p['prix']) ?>
              <span>FCFA<?= $p['option'] === 'Location' ? '/mois' : '' ?></span>
            </div>
            <div class="prop-superficie">
              <i class="fas fa-ruler-combined"></i>
              <?= htmlspecialchars($p['superficie']) ?> m²
            </div>
          </div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== CTA BAILLEUR ===== -->
<section class="section-cta">
  <span class="section-label">Vous êtes propriétaire ?</span>
  <h2 class="section-title light" style="margin-bottom:12px">
    Publiez votre annonce<br>gratuitement
  </h2>
  <p class="section-sub">
    Rejoignez des centaines de bailleurs qui font confiance à ImmoFaso pour trouver rapidement acheteurs et locataires sérieux.
  </p>
  <div class="cta-btns">
    <a href="inscription.php?role=bailleur" class="btn-or">
      <i class="fas fa-plus"></i> Déposer une annonce
    </a>
    <a href="contact.php" class="btn-outline">
      <i class="fas fa-phone"></i> Nous contacter
    </a>
  </div>
</section>

<?php include 'footer.php'; ?>