<?php $this->layout('base'); ?>
<div class="auth">
    <section class="auth-side">
        <div>
            <h2>Bibliothèque</h2>
            <p>Gérez les adhérents, le catalogue et les emprunts depuis un seul espace.</p>
        </div>
        <small>ITUniversity · Projet FlightPHP · 2026</small>
    </section>
    <section class="auth-main">
        <div class="auth-card"><?= $this->section('content') ?></div>
    </section>
</div>
