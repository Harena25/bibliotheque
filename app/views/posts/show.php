<?php
$this->layout('layout');
$this->start('title'); ?><?= $e($post->title) ?> — FlightPHP Skeleton<?php $this->stop();
?>
<div class="card">
    <p class="muted"><a href="<?= $e($base_url) ?>posts">← All posts</a></p>
    <h1><?= $e($post->title) ?></h1>
    <p><?= $e($post->content) ?></p>
    <?php if ($post->created_at): ?>
        <p class="muted">Created <?= $e($post->created_at) ?></p>
    <?php endif; ?>
</div>
