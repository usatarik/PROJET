<?php $pageActive = $pageActive ?? ''; ?>
<aside class="sidebar" aria-label="Navigation principale">
    <p class="sidebar-label">MENU PRINCIPAL</p>
    <nav class="side-nav">
        <a class="nav-link<?= $pageActive === 'dashboard' ? ' is-active' : '' ?>" href="index.php">
            <span class="nav-symbol" aria-hidden="true">01</span>
            Tableau de bord
        </a>
        <a class="nav-link<?= $pageActive === 'membres' ? ' is-active' : '' ?>" href="membres.php">
            <span class="nav-symbol" aria-hidden="true">02</span>
            Membres
        </a>
        <a class="nav-link<?= $pageActive === 'activites' ? ' is-active' : '' ?>" href="activites.php">
            <span class="nav-symbol" aria-hidden="true">03</span>
            Activités
        </a>
        <a class="nav-link<?= $pageActive === 'inscriptions' ? ' is-active' : '' ?>" href="inscriptions.php">
            <span class="nav-symbol" aria-hidden="true">04</span>
            Inscriptions
        </a>
    </nav>
    <div class="sidebar-note">
        <span class="sidebar-note-mark" aria-hidden="true">+</span>
        <p><strong>Club en mouvement</strong><br>Une gestion claire, une équipe soudée.</p>
    </div>
</aside>
