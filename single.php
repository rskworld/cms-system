<?php
/**
 * Content Management System - Single Content (post/page) + comments, related, reading time
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Contact: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India - 713147
 * Year: 2026
 * © 2026 RSK World. All rights reserved.
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/functions.php';

$previewToken = trim($_GET['preview'] ?? '');
if ($previewToken !== '') {
    $content = getContentByPreviewToken($previewToken);
    if ($content) {
        $type = $content['type_slug'];
        $pageTitle = $content['title'] . ' (Preview) - ' . SITE_NAME;
        $featuredUrl = '';
        if (!empty($content['featured_image_id'])) {
            $med = getMediaById($content['featured_image_id']);
            if ($med) $featuredUrl = getMediaUrl($med);
        }
        $contentTags = getTagsForContent($content['id']);
        $readingMin = readingTimeMinutes($content['body'] ?? '');
        ?>
        <div class="alert alert-warning mb-3">Draft preview. Not visible to the public.</div>
        <article class="single-content">
            <h1><?php echo escape($content['title']); ?></h1>
            <p class="text-muted"><?php echo escape($content['author_name']); ?> — <?php echo $content['published_at'] ? date('F j, Y', strtotime($content['published_at'])) : 'Draft'; ?> · <?php echo $readingMin; ?> min read</p>
            <?php if (!empty($contentTags)): ?><p class="mb-2"><?php foreach ($contentTags as $t): ?><a href="posts.php?tag=<?php echo urlencode($t['slug']); ?>" class="badge bg-secondary text-decoration-none me-1"><?php echo escape($t['name']); ?></a><?php endforeach; ?></p><?php endif; ?>
            <?php if ($featuredUrl): ?><img src="<?php echo escape($featuredUrl); ?>" alt="" class="img-fluid rounded mb-3"><?php endif; ?>
            <div class="content-body"><?php echo $content['body']; ?></div>
        </article>
        <?php require_once __DIR__ . '/includes/footer.php'; ?>
        <?php
        exit;
    }
}

$type = $_GET['type'] ?? 'post';
$slug = $_GET['slug'] ?? '';
if ($slug === '') {
    header('Location: index.php');
    exit;
}
$content = getContentBySlug($slug, $type, true);
if (!$content) {
    header('HTTP/1.0 404 Not Found');
    $pageTitle = 'Not Found';
    echo '<p>Content not found.</p>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}
$pageTitle = ($content['meta_title'] ?: $content['title']) . ' - ' . SITE_NAME;
incrementViewCount($content['id']);
$featuredUrl = '';
if (!empty($content['featured_image_id'])) {
    $med = getMediaById($content['featured_image_id']);
    if ($med) $featuredUrl = getMediaUrl($med);
}
$contentTags = getTagsForContent($content['id']);
$readingMin = readingTimeMinutes($content['body'] ?? '');
$related = getRelatedContent($content['id'], $type, 4);
$comments = getCommentsForContent($content['id'], true);

$commentSaved = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty(trim($_POST['comment_body'] ?? ''))) {
    $authorName = trim($_POST['author_name'] ?? '');
    $authorEmail = trim($_POST['author_email'] ?? '');
    $body = trim($_POST['comment_body']);
    if ($authorName && $authorEmail && filter_var($authorEmail, FILTER_VALIDATE_EMAIL)) {
        addComment($content['id'], $authorName, $authorEmail, $body, null, $_SESSION['user_id'] ?? null);
        $commentSaved = true;
        $comments = getCommentsForContent($content['id'], true);
    }
}
$breadcrumbs = [['label' => $type === 'post' ? 'Posts' : 'Pages', 'url' => $type === 'post' ? 'posts.php' : 'pages.php'], ['label' => $content['title'], 'url' => '']];
?>
<?php require_once __DIR__ . '/includes/breadcrumbs.php'; ?>
<div class="row">
<div class="col-lg-8">
<article class="single-content">
    <h1><?php echo escape($content['title']); ?></h1>
    <p class="text-muted"><?php echo escape($content['author_name']); ?> — <?php echo date('F j, Y', strtotime($content['published_at'])); ?> · <?php echo $readingMin; ?> min read</p>
    <?php if (!empty($contentTags)): ?><p class="mb-2"><?php foreach ($contentTags as $t): ?><a href="posts.php?tag=<?php echo urlencode($t['slug']); ?>" class="badge bg-secondary text-decoration-none me-1"><?php echo escape($t['name']); ?></a><?php endforeach; ?></p><?php endif; ?>
    <?php if ($featuredUrl): ?><img src="<?php echo escape($featuredUrl); ?>" alt="" class="img-fluid rounded mb-3"><?php endif; ?>
    <div class="content-body"><?php echo $content['body']; ?></div>
</article>

<?php if ($type === 'post'): ?>
<div class="card mt-4 mb-4 border-light">
    <div class="card-body d-flex align-items-center">
        <div class="flex-shrink-0 bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width:56px;height:56px;"><i class="fas fa-user text-primary"></i></div>
        <div>
            <strong class="d-block"><?php echo escape($content['author_name']); ?></strong>
            <span class="text-muted small">Author</span>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if (!empty($related)): ?>
<section class="mt-5">
    <h2 class="h5 mb-3">Related</h2>
    <ul class="list-group">
        <?php foreach ($related as $r): ?><li class="list-group-item"><a href="single.php?type=<?php echo urlencode($type); ?>&slug=<?php echo urlencode($r['slug']); ?>"><?php echo escape($r['title']); ?></a></li><?php endforeach; ?>
    </ul>
</section>
<?php endif; ?>

<section class="mt-5">
    <h2 class="h5 mb-3">Comments (<?php echo count($comments); ?>)</h2>
    <?php if ($commentSaved): ?><div class="alert alert-success">Your comment has been submitted and is pending approval.</div><?php endif; ?>
    <?php foreach ($comments as $c): ?>
        <div class="card mb-2">
            <div class="card-body py-2">
                <strong><?php echo escape($c['author_name']); ?></strong> <span class="text-muted small"><?php echo escape($c['created_at']); ?></span>
                <p class="mb-0 mt-1"><?php echo nl2br(escape($c['body'])); ?></p>
            </div>
        </div>
    <?php endforeach; ?>
    <div class="card mt-3">
        <div class="card-header">Leave a comment</div>
        <div class="card-body">
            <form method="post">
                <div class="mb-2"><input type="text" name="author_name" class="form-control" placeholder="Your name" required value="<?php echo escape($_POST['author_name'] ?? ''); ?>"></div>
                <div class="mb-2"><input type="email" name="author_email" class="form-control" placeholder="Your email" required value="<?php echo escape($_POST['author_email'] ?? ''); ?>"></div>
                <div class="mb-2"><textarea name="comment_body" class="form-control" rows="3" placeholder="Your comment" required><?php echo escape($_POST['comment_body'] ?? ''); ?></textarea></div>
                <button type="submit" class="btn btn-primary">Post comment</button>
            </form>
    </div>
</div>
</section>
</div>
<?php $show_sidebar = true; require_once __DIR__ . '/includes/sidebar.php'; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
