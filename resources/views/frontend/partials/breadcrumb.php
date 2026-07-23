<?php
/** @var array<int, array{label:string, url:?string}> $breadcrumbs */
?>
<nav class="breadcrumb" aria-label="breadcrumb">
    <ol>
        <li><a href="<?= e(base_url('/')) ?>">Ana Sayfa</a></li>
        <?php foreach ($breadcrumbs as $crumb): ?>
            <li>
                <?php if (!empty($crumb['url'])): ?>
                    <a href="<?= e(base_url($crumb['url'])) ?>"><?= e($crumb['label']) ?></a>
                <?php else: ?>
                    <span aria-current="page"><?= e($crumb['label']) ?></span>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ol>
</nav>
