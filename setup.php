<?php
/**
 * Content Management System - Database Setup Page
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Contact: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India - 713147
 * Year: 2026
 * © 2026 RSK World. All rights reserved.
 *
 * Run this page once to create tables, then delete or restrict access for security.
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

$step = $_GET['step'] ?? 'check';
$action = $_POST['action'] ?? '';
$message = '';
$error = '';
$tablesStatus = [];
$connectionOk = false;
$pdo = null;

// Try connection (don't use getDbConnection yet - we need to catch failure)
try {
    $dsn = "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4";
    $pdo = new PDO($dsn, $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $connectionOk = true;
} catch (PDOException $e) {
    $error = 'Database connection failed: ' . htmlspecialchars($e->getMessage());
}

if ($connectionOk && $pdo) {
    $requiredTables = ['roles', 'users', 'content_types', 'media', 'content', 'workflow_log', 'activity_log', 'categories', 'content_categories'];
    foreach ($requiredTables as $table) {
        try {
            $stmt = $pdo->query("SELECT 1 FROM `{$table}` LIMIT 1");
            $tablesStatus[$table] = true;
        } catch (Exception $e) {
            $tablesStatus[$table] = false;
        }
    }
}

/** Parse SQL file: strip comments, split by ;, skip CREATE DATABASE and USE */
function parseSqlFile($path) {
    if (!is_readable($path)) return [];
    $sql = file_get_contents($path);
    $sql = preg_replace('/--[^\n]*/m', '', $sql);
    $sql = preg_replace('/\/\*.*?\*\//s', '', $sql);
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    $out = [];
    foreach ($statements as $s) {
        $s = trim($s);
        if ($s === '') continue;
        if (preg_match('/^\s*CREATE\s+DATABASE\s+/i', $s)) continue;
        if (preg_match('/^\s*USE\s+/i', $s)) continue;
        $out[] = $s . ';';
    }
    return $out;
}

/** Run SQL statements from a file; returns [executed, failed_messages] */
function runSqlFile($pdo, $path) {
    $statements = parseSqlFile($path);
    $executed = 0;
    $failed = [];
    foreach ($statements as $stmt) {
        try {
            $pdo->exec($stmt);
            $executed++;
        } catch (PDOException $e) {
            $msg = $e->getMessage();
            if (strpos($msg, 'Duplicate') !== false || strpos($msg, 'already exists') !== false || strpos($msg, 'Duplicate column') !== false) {
                $executed++;
            } else {
                $failed[] = $msg;
            }
        }
    }
    return [$executed, $failed];
}

if ($connectionOk && $action !== '' && $pdo && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $totalExecuted = 0;
    $allFailed = [];

    if ($action === 'all' || $action === 'schema') {
        $schemaPath = __DIR__ . '/database/schema.sql';
        if (!is_readable($schemaPath)) {
            $allFailed[] = 'schema.sql not found or not readable.';
        } else {
            list($n, $f) = runSqlFile($pdo, $schemaPath);
            $totalExecuted += $n;
            $allFailed = array_merge($allFailed, $f);
        }
    }

    if ($action === 'all' || $action === 'migration') {
        $migrationPath = __DIR__ . '/database/migration_advanced.sql';
        if (!is_readable($migrationPath)) {
            $allFailed[] = 'migration_advanced.sql not found or not readable.';
        } else {
            list($n, $f) = runSqlFile($pdo, $migrationPath);
            $totalExecuted += $n;
            $allFailed = array_merge($allFailed, $f);
        }
    }

    if ($action === 'all' || $action === 'v2') {
        $v2Path = __DIR__ . '/database/migration_v2.sql';
        if (is_readable($v2Path)) {
            list($n, $f) = runSqlFile($pdo, $v2Path);
            $totalExecuted += $n;
            $allFailed = array_merge($allFailed, $f);
        }
    }

    if ($action === 'all' || $action === 'wp') {
        $wpPath = __DIR__ . '/database/migration_wp.sql';
        if (is_readable($wpPath)) {
            list($n, $f) = runSqlFile($pdo, $wpPath);
            $totalExecuted += $n;
            $allFailed = array_merge($allFailed, $f);
        }
    }

    if (count($allFailed) === 0) {
        $message = 'Success. Executed ' . $totalExecuted . ' statement(s) in database <strong>' . htmlspecialchars($db_name) . '</strong>.';
        if ($action === 'all') {
            $message = 'Full setup complete. ' . $message;
        }
        $tablesStatus = [];
        foreach (['roles', 'users', 'content_types', 'media', 'content', 'workflow_log', 'activity_log', 'categories', 'content_categories', 'tags', 'content_tags', 'comments', 'content_revisions', 'options', 'menus'] as $t) {
            try {
                $pdo->query("SELECT 1 FROM `{$t}` LIMIT 1");
                $tablesStatus[$t] = true;
            } catch (Exception $e) {
                $tablesStatus[$t] = false;
            }
        }
    } else {
        $error = 'Some statements failed: ' . implode('; ', array_slice($allFailed, 0, 3)) . (count($allFailed) > 3 ? ' ...' : '');
        $message = 'Executed ' . $totalExecuted . ' statement(s). ' . count($allFailed) . ' failed.';
    }
}

$pageTitle = 'Database Setup - ' . SITE_NAME;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Molla Samser - RSK World - https://rskworld.in">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light min-vh-100 py-5">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow">
                <div class="card-body p-4">
                    <h1 class="h4 mb-4"><i class="fas fa-database me-2"></i>Database Setup</h1>
                    <p class="text-muted small">RSK World CMS · Molla Samser · &copy; 2026</p>

                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <?php if ($message): ?>
                        <div class="alert alert-success"><?php echo strpos($message, '<') !== false ? $message : htmlspecialchars($message); ?></div>
                    <?php endif; ?>

                    <?php if (!$connectionOk): ?>
                        <div class="alert alert-warning">
                            <strong>Cannot connect to the database.</strong> Check <code>config/database.php</code> (host, database name, user, password).
                        </div>
                        <p class="mb-0"><a href="index.php" class="btn btn-outline-secondary">Back to site</a></p>
                    <?php else: ?>
                        <div class="mb-4">
                            <h2 class="h6 mb-2">Database (same for schema &amp; migration)</h2>
                            <p class="mb-0 text-success"><i class="fas fa-check-circle me-1"></i> Using database <strong><?php echo htmlspecialchars($db_name); ?></strong> on <strong><?php echo htmlspecialchars($db_host); ?></strong></p>
                            <p class="small text-muted mt-1 mb-0">Both <code>schema.sql</code> and <code>migration_advanced.sql</code> are run against this database.</p>
                        </div>

                        <div class="mb-4">
                            <h2 class="h6 mb-2">Tables</h2>
                            <ul class="list-group list-group-flush">
                                <?php
                                $allOk = true;
                                foreach ($tablesStatus as $table => $ok):
                                    $allOk = $allOk && $ok;
                                ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                        <code><?php echo htmlspecialchars($table); ?></code>
                                        <?php if ($ok): ?><span class="badge bg-success">OK</span><?php else: ?><span class="badge bg-secondary">Missing</span><?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <div class="mb-4">
                            <h2 class="h6 mb-2">Actions</h2>
                            <p class="small text-muted mb-3">All actions use the same database from <code>config/database.php</code>. <strong>Run full setup</strong> to run both <code>schema.sql</code> and <code>migration_advanced.sql</code> in order.</p>
                            <form method="post" class="mb-3" onsubmit="return confirm('Run full setup? This will run schema.sql then migration_advanced.sql on database <?php echo htmlspecialchars($db_name); ?>.');">
                                <input type="hidden" name="action" value="all">
                                <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-database me-1"></i> Run full setup (schema + migration)</button>
                            </form>
                            <p class="small text-muted mb-2">Or run individually:</p>
                            <form method="post" class="d-inline me-2" onsubmit="return confirm('Run schema.sql only?');">
                                <input type="hidden" name="action" value="schema">
                                <button type="submit" class="btn btn-outline-primary btn-sm"><i class="fas fa-file-code me-1"></i> schema.sql</button>
                            </form>
                            <form method="post" class="d-inline me-2" onsubmit="return confirm('Run migration_advanced.sql only?');">
                                <input type="hidden" name="action" value="migration">
                                <button type="submit" class="btn btn-outline-secondary btn-sm"><i class="fas fa-file-code me-1"></i> migration_advanced.sql</button>
                            </form>
                            <form method="post" class="d-inline me-2" onsubmit="return confirm('Run migration_v2 (tags, comments, revisions, preview)?');">
                                <input type="hidden" name="action" value="v2">
                                <button type="submit" class="btn btn-outline-info btn-sm"><i class="fas fa-file-code me-1"></i> migration_v2.sql</button>
                            </form>
                            <form method="post" class="d-inline" onsubmit="return confirm('Run migration_wp (options, sticky, trash, menus)?');">
                                <input type="hidden" name="action" value="wp">
                                <button type="submit" class="btn btn-outline-success btn-sm"><i class="fas fa-wordpress me-1"></i> migration_wp.sql</button>
                            </form>
                        </div>

                        <?php if (!empty($tablesStatus) && $tablesStatus['roles'] && $tablesStatus['users']): ?>
                            <div class="alert alert-info small mb-0">
                                <strong><i class="fas fa-key me-1"></i>Demo credentials</strong><br>
                                <strong>Admin:</strong> <code>help@rskworld.in</code> / <code>password</code><br>
                                <strong>Demo user:</strong> <code>demo@example.com</code> / <code>password</code><br>
                                <a href="admin/login.php"><i class="fas fa-sign-in-alt me-1"></i>Admin login</a> · <a href="index.php"><i class="fas fa-home me-1"></i>Home</a>
                            </div>
                        <?php endif; ?>

                        <hr class="my-4">
                        <p class="small text-muted mb-0">
                            For security, delete or protect <code>setup.php</code> after installation.
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
