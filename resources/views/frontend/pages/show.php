<?php
/**
 * @var array<string, mixed> $page
 *
 * Not: $page['content'] yalnizca panel girisi yapmis yoneticiler tarafindan
 * yazilabildigi icin (guvenilir kaynak) burada escape edilmeden basilir.
 * Halka acik formlardan gelen hicbir veri bu sekilde islenmez.
 */
?>
<div class="container">
    <div class="page-content">
        <h1><?= e($page['title']) ?></h1>
        <?= $page['content'] ?>
    </div>
</div>
