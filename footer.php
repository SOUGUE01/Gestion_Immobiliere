<?php
// footer.php — Pied de page commun à toutes les pages
?>

<!-- ===== FOOTER ===== -->
<footer class="footer">
    <div class="footer-top">

        <!-- Colonne Brand -->
        <div class="footer-brand">
            <div class="footer-logo-text">Immo-<span>Connect</span></div>
            <p class="footer-desc">
                Votre partenaire de confiance pour la vente et la location de biens immobiliers au Burkina Faso.
                Terrains, villas, appartements, commerces — trouvez votre bien idéal.
            </p>
        </div>

        <!-- Colonne Navigation -->
        <div class="footer-col">
            <h4>Navigation</h4>
            <ul>
                <li>Accueil</li>
                <li>Propriétés</li>
                <li>Service client</li>
            </ul>
        </div>

        <!-- Colonne Types de biens -->
        <div class="footer-col">
            <h4>Types de biens</h4>
            <ul>
                <li>Terrains</li>
                <li>Appartements</li>
                <li>Villas</li>
                <li>Bâtiments</li>
                <li>Locaux commerciaux</li>
            </ul>
        </div>

        <!-- Colonne Contact -->
        <div class="footer-col">
            <h4>Contact</h4>
            <ul>
                <li>Ouagadougou, Burkina Faso</li>
                <li>+226 75 90 97 11</li>
                <li>immoconnect@faso.bf</li>
                <li>Lun–Sam : 08h00 – 18h00</li>
            </ul>
        </div>

    </div>

    <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> Immo Connect— Tous droits réservés.</p>
        <p>Confidentialité &nbsp;|&nbsp; Conditions d'utilisation</p>
    </div>
</footer>

<style>
    /* ===== FOOTER STYLES ===== */
    .footer {
        background: #0E0E0E;
        color: #6B6B6B;
        font-family: 'DM Sans', sans-serif;
        margin-top: 80px;
    }

    .footer-top {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1.4fr;
        gap: 48px;
        padding: 64px 5% 48px;
        border-bottom: 1px solid #1e1e1e;
    }

    /* Brand */
    .footer-logo-text {
        font-family: 'Playfair Display', serif;
        font-size: 1.4rem;
        font-weight: 700;
        color: #FAFAF8;
        letter-spacing: 0.02em;
        margin-bottom: 16px;
    }

    .footer-logo-text span {
        color: #C9A84C;
    }

    .footer-desc {
        font-size: 0.875rem;
        line-height: 1.7;
        color: #6B6B6B;
        max-width: 280px;
        margin-bottom: 12px;
    }

    /* Colonnes */
    .footer-col h4 {
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        color: #FAFAF8;
        margin-bottom: 20px;
    }

    .footer-col ul {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .footer-col ul li {
        font-size: 0.875rem;
        color: #6B6B6B;
        line-height: 1.5;
    }

    /* Bottom bar */
    .footer-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 5%;
        font-size: 0.8rem;
        color: #3a3a3a;
        flex-wrap: wrap;
        gap: 12px;
    }

    /* ===== RESPONSIVE FOOTER ===== */
    @media (max-width: 1024px) {
        .footer-top {
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }

        .footer-brand {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 600px) {
        .footer-top {
            grid-template-columns: 1fr;
            gap: 32px;
            padding: 40px 5% 32px;
        }

        .footer-brand {
            grid-column: auto;
        }

        .footer-bottom {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }
    }
</style>

</body>

</html>