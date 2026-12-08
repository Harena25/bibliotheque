<?php
/** Variables : accounts [{id,name,email,role,status,status_label,last_login}], filters */
$current_user = $current_user ?? ['name' => 'Tendry R.', 'initials' => 'TR', 'role' => 'administrateur'];
$accounts = $accounts ?? [
    ['id' => 1, 'name' => 'Tendry R.', 'email' => 'tendry@biblio.mg', 'role' => 'Administrateur', 'status' => '', 'status_label' => 'Actif', 'last_login' => '07/12/2026 08:02'],
    ['id' => 2, 'name' => 'Harena R.', 'email' => 'harena@biblio.mg', 'role' => 'Gestionnaire', 'status' => '', 'status_label' => 'Actif', 'last_login' => '07/12/2026 07:55'],
    ['id' => 3, 'name' => 'Giovanni R.', 'email' => 'giovanni@biblio.mg', 'role' => 'Gestionnaire', 'status' => '', 'status_label' => 'Actif', 'last_login' => '06/12/2026 17:40'],
    ['id' => 4, 'name' => 'Mialy A.', 'email' => 'mialy@biblio.mg', 'role' => 'Utilisateur', 'status' => 'warn', 'status_label' => 'E-mail non vérifié', 'last_login' => '—'],
    ['id' => 5, 'name' => 'Faly N.', 'email' => 'faly@biblio.mg', 'role' => 'Utilisateur', 'status' => 'danger', 'status_label' => 'Bloqué (5 échecs)', 'last_login' => '05/12/2026 10:12'],
];
$filters = $filters ?? [];
$this->layout('layouts/app', ['active' => 'comptes', 'current_user' => $current_user]);
$this->start('title'); ?>Comptes et rôles<?php $this->stop();
$this->start('crumbs'); ?>Accueil / Administration / Comptes<?php $this->stop();
?>
    <div class="page-head"><div><h1>Comptes et rôles</h1><p><?= count($accounts) ?> comptes · seul l'administrateur peut changer un rôle</p></div></div>
    <form class="filters" method="get" action="<?= $e($base_url) ?>admin/comptes">
        <div class="field grow"><label for="q">Rechercher</label><input class="input" id="q" name="q" value="<?= $e($filters['q'] ?? '') ?>" placeholder="Nom ou e-mail"></div>
        <?= $this->ui('field', ['name' => 'role', 'label' => 'Rôle', 'opts' => ['options' => ['' => 'Tous', 'administrateur' => 'Administrateur', 'gestionnaire' => 'Gestionnaire', 'utilisateur' => 'Utilisateur'], 'value' => $filters['role'] ?? '']]) ?>
        <?= $this->ui('field', ['name' => 'status', 'label' => 'Statut', 'opts' => ['options' => ['' => 'Tous', 'active' => 'Actif', 'unverified' => 'E-mail non vérifié', 'blocked' => 'Bloqué'], 'value' => $filters['status'] ?? '']]) ?>
        <?= $this->ui('filters_actions', ['reset_url' => $base_url . 'admin/comptes']) ?>
    </form>
    <div class="table-wrap"><table>
        <thead><tr><th>Nom ↑</th><th>E-mail</th><th>Rôle</th><th>Statut</th><th>Dernière connexion</th><th class="actions">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($accounts as $a): ?>
            <tr>
                <td><strong><?= $e($a['name']) ?></strong></td><td><?= $e($a['email']) ?></td><td><?= $this->ui('badge', ['text' => $a['role']]) ?></td>
                <td><?= $this->ui('badge', ['text' => $a['status_label'], 'kind' => $a['status'] === '' ? 'success' : $a['status']]) ?></td><td><?= $e($a['last_login']) ?></td>
                <td class="actions">
                    <a class="btn" href="<?= $e($base_url) ?>admin/comptes/<?= $e($a['id']) ?>/role">Changer le rôle</a>
                    <form class="inline-form" method="post" action="<?= $e($base_url) ?>admin/comptes/<?= $e($a['id']) ?>/desactiver"><button class="btn btn-link" type="submit">Désactiver</button></form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
