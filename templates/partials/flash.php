<?php if (!empty($flashes)): ?>
<div class="flash-messages">
    <?php foreach ($flashes as $flash): ?>
    <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>" role="alert">
        <div class="alert-content">
            <?php if ($flash['type'] === 'success'): ?>
                <i class="fas fa-check-circle"></i>
            <?php elseif ($flash['type'] === 'error'): ?>
                <i class="fas fa-exclamation-circle"></i>
            <?php elseif ($flash['type'] === 'warning'): ?>
                <i class="fas fa-exclamation-triangle"></i>
            <?php else: ?>
                <i class="fas fa-info-circle"></i>
            <?php endif; ?>
            <span><?= $flash['message'] ?></span>
        </div>
        <button class="alert-close" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
