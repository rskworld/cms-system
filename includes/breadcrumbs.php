<?php
/**
 * Breadcrumbs (WordPress-like)
 * Usage: $breadcrumbs = [['label' => 'Posts', 'url' => 'posts.php'], ['label' => 'Current', 'url' => '']];
 */
if (empty($breadcrumbs) || !is_array($breadcrumbs)) return;
?>
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <?php foreach ($breadcrumbs as $i => $b): ?>
        <li class="breadcrumb-item <?php echo empty($b['url']) ? 'active' : ''; ?>">
            <?php if (!empty($b['url'])): ?><a href="<?php echo escape($b['url']); ?>"><?php echo escape($b['label']); ?></a><?php else: ?><?php echo escape($b['label']); ?><?php endif; ?>
        </li>
        <?php endforeach; ?>
    </ol>
</nav>
