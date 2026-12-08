<?php
/**
 * Layout back-office. Variables attendues (défauts pour la maquette) :
 * current_user {name, initials, role: administrateur|gestionnaire|utilisateur}, active (clé du menu), flash {kind, text}
 */
$this->layout('base');

$me = $current_user ?? ['name' => 'Harena R.', 'initials' => 'HR', 'role' => 'gestionnaire'];
$roleLabels = ['administrateur' => 'Administrateur', 'gestionnaire' => 'Gestionnaire', 'utilisateur' => 'Utilisateur'];
$isStaff = in_array($me['role'], ['administrateur', 'gestionnaire'], true);
$isAdmin = $me['role'] === 'administrateur';
$active = $active ?? '';
$cls = static function (string $key) use ($active): string {
    return $active === $key ? 'active' : '';
};
?>
<div class="shell">
    <aside class="sidebar">
        <a class="brand" href="<?= $e($base_url) ?>"><span class="brand-logo">B</span> Bibliothèque</a>
        <p class="menu-label">MENU</p>
        <ul class="menu">
            <?php if ($isStaff): ?><li><a href="<?= $e($base_url) ?>dashboard" class="<?= $cls('dashboard') ?>">Tableau de bord</a></li><?php endif; ?>
            <li><a href="<?= $e($base_url) ?>adherents" class="<?= $cls('adherents') ?>">Adhérents</a></li>
            <li><a href="<?= $e($base_url) ?>livres" class="<?= $cls('livres') ?>">Livres</a></li>
            <?php if ($isStaff): ?><li><a href="<?= $e($base_url) ?>categories" class="<?= $cls('categories') ?>">Catégories</a></li><?php endif; ?>
            <li><a href="<?= $e($base_url) ?>emprunts" class="<?= $cls('emprunts') ?>">Emprunts</a></li>
            <?php if ($isAdmin): ?>
                <li><a href="<?= $e($base_url) ?>admin/comptes" class="<?= $cls('comptes') ?>">Comptes</a></li>
                <li><a href="<?= $e($base_url) ?>admin/journal" class="<?= $cls('journal') ?>">Journal</a></li>
                <li><a href="<?= $e($base_url) ?>admin/corbeille" class="<?= $cls('corbeille') ?>">Corbeille</a></li>
            <?php endif; ?>
            <li><a href="<?= $e($base_url) ?>profil" class="<?= $cls('profil') ?>">Profil</a></li>
        </ul>
        <div class="menu-bottom"><a href="<?= $e($base_url) ?>logout">Déconnexion</a></div>
    </aside>
    <div class="main">
        <header class="topbar">
            <nav class="crumbs" aria-label="Fil d'Ariane"><?= $this->section('crumbs', 'Accueil') ?></nav>
            <div class="userbox">
                <div><div class="name"><?= $e($me['name']) ?></div><div class="role"><?= $e($roleLabels[$me['role']] ?? '') ?></div></div>
                <span class="avatar"><?= $e($me['initials']) ?></span>
            </div>
        </header>
        <main class="content">
            <?php if (!empty($flash)): ?><?= $this->ui('alert', ['kind' => $flash['kind'], 'text' => $flash['text']]) ?><?php endif; ?>
            <?= $this->section('content') ?>
        </main>
    </div>
</div>
<?= $this->section('modals') ?>
