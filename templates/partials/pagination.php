<?php if (isset($pagination) && $pagination['total_pages'] > 1): ?>
<nav class="pagination-nav" aria-label="Pagination">
    <div class="pagination-info">
        Affichage de <?= ($pagination['offset'] + 1) ?> à <?= min($pagination['offset'] + $pagination['per_page'], $pagination['total']) ?> sur <?= $pagination['total'] ?> résultats
    </div>
    <div class="pagination-links">
        <?php if ($pagination['has_prev']): ?>
        <a href="?page=<?= $pagination['current_page'] - 1 ?><?= isset($queryString) ? '&' . $queryString : '' ?>" class="pagination-btn">
            <i class="fas fa-chevron-left"></i> Précédent
        </a>
        <?php endif; ?>

        <?php
        $start = max(1, $pagination['current_page'] - 2);
        $end = min($pagination['total_pages'], $pagination['current_page'] + 2);
        for ($i = $start; $i <= $end; $i++):
        ?>
        <a href="?page=<?= $i ?><?= isset($queryString) ? '&' . $queryString : '' ?>"
           class="pagination-btn <?= $i === $pagination['current_page'] ? 'active' : '' ?>">
            <?= $i ?>
        </a>
        <?php endfor; ?>

        <?php if ($pagination['has_next']): ?>
        <a href="?page=<?= $pagination['current_page'] + 1 ?><?= isset($queryString) ? '&' . $queryString : '' ?>" class="pagination-btn">
            Suivant <i class="fas fa-chevron-right"></i>
        </a>
        <?php endif; ?>
    </div>
</nav>
<?php endif; ?>
