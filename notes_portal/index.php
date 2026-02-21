<?php
include "db.php";

$table_check = mysqli_query($conn, "SHOW TABLES LIKE 'notes'");
if (mysqli_num_rows($table_check) == 0) {
    die("<h2>Setup Required</h2><p>Notes table not found. Run this SQL in phpMyAdmin.</p>");
}

$subject_filter = isset($_GET['subject']) ? trim($_GET['subject']) : '';
$search         = isset($_GET['search']) ? trim($_GET['search']) : '';
$sort           = isset($_GET['sort']) ? $_GET['sort'] : 'date';

$allowed_sort = ['date' => 'upload_date DESC', 'date_old' => 'upload_date ASC', 'subject' => 'subject ASC', 'title' => 'title ASC'];
$order_by = isset($allowed_sort[$sort]) ? $allowed_sort[$sort] : 'upload_date DESC';

$sql = "SELECT * FROM notes WHERE 1=1";
$params = [];
$types = "";

if (!empty($subject_filter)) {
    $sql .= " AND subject = ?";
    $params[] = $subject_filter;
    $types .= "s";
}

if (!empty($search)) {
    $sql .= " AND (subject LIKE ? OR title LIKE ?)";
    $search_term = "%{$search}%";
    $params[] = $search_term;
    $params[] = $search_term;
    $types .= "ss";
}

$sql .= " ORDER BY " . $order_by;

if (!empty($params)) {
    $stmt = mysqli_prepare($conn, $sql);
    $bind_params = array_merge([$types], $params);
    $refs = [];
    foreach ($bind_params as $k => $v) {
        $refs[$k] = &$bind_params[$k];
    }
    call_user_func_array([$stmt, 'bind_param'], $refs);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($conn, $sql);
}

if (!$result) {
    die("<h2>Database Error</h2><p>" . mysqli_error($conn) . "</p>");
}

$total_count = mysqli_num_rows($result);
$subjects_result = mysqli_query($conn, "SELECT DISTINCT subject FROM notes ORDER BY subject");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Notes Sharing Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0f766e;
            --primary-dark: #0d9488;
            --accent: #14b8a6;
            --bg: #f0fdfa;
            --card: #ffffff;
            --text: #134e4a;
            --border: #99f6e4;
            --danger: #dc2626;
            --shadow: 0 4px 6px -1px rgba(15, 118, 110, 0.08), 0 2px 4px -2px rgba(15, 118, 110, 0.06);
            --shadow-lg: 0 10px 25px -5px rgba(15, 118, 110, 0.1), 0 4px 10px -5px rgba(15, 118, 110, 0.04);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); min-height: 100vh; color: var(--text); display: flex; flex-direction: column; }
        .navbar {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 0.9rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.75rem;
            box-shadow: var(--shadow-lg);
        }
        .navbar-brand { font-size: 1.25rem; font-weight: 700; display: flex; align-items: center; gap: 0.5rem; }
        .nav-links { display: flex; gap: 0.5rem; flex-wrap: wrap; }
        .nav-links a {
            color: white; text-decoration: none; padding: 0.5rem 0.9rem; border-radius: 8px; font-weight: 500; font-size: 0.95rem;
            transition: background 0.2s;
        }
        .nav-links a:hover { background: rgba(255,255,255,0.2); }
        .nav-links a.upload-btn { background: white; color: var(--primary); }
        .nav-links a.upload-btn:hover { background: var(--bg); }
        .container { max-width: 920px; margin: 0 auto; padding: 1.5rem 1rem; width: 100%; flex: 1; }
        .page-header { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1.25rem; }
        .page-title { font-size: 1.4rem; font-weight: 700; color: var(--text); }
        .stats-badge {
            background: var(--card);
            padding: 0.5rem 1rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--primary);
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
        }
        .toast {
            position: fixed; top: 1rem; right: 1rem; z-index: 1000;
            padding: 1rem 1.25rem; border-radius: 10px; font-weight: 500;
            display: flex; align-items: center; gap: 0.6rem;
            box-shadow: var(--shadow-lg);
            animation: slideIn 0.3s ease;
        }
        .toast.success { background: #d1fae5; color: #065f46; }
        .toast.error { background: #fee2e2; color: #991b1b; }
        .toast .close { margin-left: 0.5rem; cursor: pointer; opacity: 0.7; }
        .toast .close:hover { opacity: 1; }
        @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        .filter-card {
            background: var(--card);
            padding: 1.25rem;
            border-radius: 12px;
            box-shadow: var(--shadow);
            margin-bottom: 1.25rem;
            border: 1px solid var(--border);
        }
        .filter-form { display: flex; gap: 0.6rem; flex-wrap: wrap; align-items: center; }
        .filter-form input[type="text"] {
            flex: 1; min-width: 160px;
            padding: 0.6rem 1rem; border: 1px solid var(--border); border-radius: 8px;
            font-family: inherit; font-size: 0.95rem;
        }
        .filter-form input:focus, .filter-form select:focus {
            outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.12);
        }
        .filter-form select {
            padding: 0.6rem 1rem; border: 1px solid var(--border); border-radius: 8px;
            font-family: inherit; font-size: 0.95rem; min-width: 140px;
        }
        .filter-form button {
            padding: 0.6rem 1.1rem; background: var(--primary); color: white; border: none;
            border-radius: 8px; font-family: inherit; font-weight: 600; cursor: pointer;
            transition: background 0.2s;
        }
        .filter-form button:hover { background: var(--primary-dark); }
        .notes-grid { display: flex; flex-direction: column; gap: 0.7rem; }
        .note-card {
            background: var(--card);
            border-radius: 12px;
            padding: 1.1rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
            transition: box-shadow 0.2s, transform 0.2s;
        }
        .note-card:hover { box-shadow: var(--shadow-lg); transform: translateY(-1px); }
        .note-info { display: flex; align-items: center; gap: 1rem; flex: 1; min-width: 0; }
        .note-icon {
            width: 44px; height: 44px; min-width: 44px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 1.1rem;
        }
        .note-meta { min-width: 0; }
        .note-meta h3 { font-size: 0.98rem; font-weight: 600; color: var(--text); margin-bottom: 0.3rem; }
        .note-tags { display: flex; flex-wrap: wrap; gap: 0.4rem; align-items: center; margin-bottom: 0.2rem; }
        .subject-tag {
            display: inline-block; background: var(--bg); color: var(--primary);
            padding: 0.2rem 0.5rem; border-radius: 6px; font-size: 0.75rem; font-weight: 600;
        }
        .file-type-badge {
            display: inline-block; padding: 0.2rem 0.5rem; border-radius: 6px;
            font-size: 0.7rem; font-weight: 700; text-transform: uppercase;
        }
        .file-type-badge.pdf { background: #fee2e2; color: #b91c1c; }
        .file-type-badge.doc { background: #dbeafe; color: #1d4ed8; }
        .note-date { font-size: 0.8rem; color: #64748b; }
        .note-actions { display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap; }
        .download-btn {
            display: inline-flex; align-items: center; gap: 0.35rem;
            background: var(--primary); color: white; padding: 0.45rem 0.9rem;
            border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.85rem;
            transition: background 0.2s;
        }
        .download-btn:hover { background: var(--primary-dark); }
        .delete-btn {
            display: inline-flex; align-items: center; gap: 0.35rem;
            background: #fef2f2; color: var(--danger); padding: 0.45rem 0.9rem;
            border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.85rem;
            border: 1px solid #fecaca; transition: background 0.2s;
        }
        .delete-btn:hover { background: #fee2e2; }
        .empty-state {
            text-align: center; padding: 2.5rem 1.5rem;
            background: var(--card); border-radius: 12px; border: 2px dashed var(--border);
        }
        .empty-state .icon { font-size: 2.5rem; margin-bottom: 0.75rem; opacity: 0.6; }
        .empty-state p { color: #64748b; margin-bottom: 0.75rem; }
        .empty-state a { color: var(--primary); font-weight: 600; text-decoration: none; }
        .empty-state a:hover { text-decoration: underline; }
        .sort-row { margin-bottom: 1rem; display: flex; flex-wrap: wrap; align-items: center; gap: 0.5rem; }
        .sort-row label { font-size: 0.9rem; font-weight: 500; color: #64748b; }
        .sort-row select {
            padding: 0.4rem 0.75rem; border: 1px solid var(--border); border-radius: 6px;
            font-family: inherit; font-size: 0.9rem;
        }
        .footer {
            text-align: center; padding: 1rem; margin-top: 2rem;
            font-size: 0.85rem; color: #64748b; border-top: 1px solid var(--border);
        }
        .footer a { color: var(--primary); text-decoration: none; }
        .footer a:hover { text-decoration: underline; }
        @media (max-width: 600px) {
            .note-card { flex-direction: column; align-items: stretch; }
            .note-actions { justify-content: flex-start; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">📚 Class Notes Portal</div>
        <div class="nav-links">
            <a href="index.php">View Notes</a>
            <a href="upload.php" class="upload-btn">📤 Upload Notes</a>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Available Notes</h1>
            <?php if ($total_count > 0): ?>
            <span class="stats-badge"><?= $total_count ?> note<?= $total_count != 1 ? 's' : '' ?></span>
            <?php endif; ?>
        </div>

        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
        <div class="toast success" id="toast">
            ✓ Notes uploaded successfully!
            <span class="close" onclick="this.parentElement.remove()">✕</span>
        </div>
        <?php endif; ?>
        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
        <div class="toast success" id="toast">
            ✓ Note deleted successfully.
            <span class="close" onclick="this.parentElement.remove()">✕</span>
        </div>
        <?php endif; ?>

        <div class="filter-card">
            <form method="get" class="filter-form">
                <input type="text" name="search" placeholder="Search subject or title..." value="<?= htmlspecialchars($search) ?>">
                <select name="subject">
                    <option value="">All Subjects</option>
                    <?php while ($row = mysqli_fetch_assoc($subjects_result)): ?>
                    <option value="<?= htmlspecialchars($row['subject']) ?>" <?= $subject_filter == $row['subject'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($row['subject']) ?>
                    </option>
                    <?php endwhile; ?>
                </select>
                <input type="hidden" name="sort" value="<?= htmlspecialchars($sort) ?>">
                <button type="submit">Apply</button>
            </form>
            <div class="sort-row" style="margin-top: 0.75rem;">
                <label>Sort by:</label>
                <form method="get" style="display:inline;">
                    <?php if ($search): ?><input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>"><?php endif; ?>
                    <?php if ($subject_filter): ?><input type="hidden" name="subject" value="<?= htmlspecialchars($subject_filter) ?>"><?php endif; ?>
                    <select name="sort" onchange="this.form.submit()">
                        <option value="date" <?= $sort == 'date' ? 'selected' : '' ?>>Newest first</option>
                        <option value="date_old" <?= $sort == 'date_old' ? 'selected' : '' ?>>Oldest first</option>
                        <option value="subject" <?= $sort == 'subject' ? 'selected' : '' ?>>Subject A–Z</option>
                        <option value="title" <?= $sort == 'title' ? 'selected' : '' ?>>Title A–Z</option>
                    </select>
                </form>
            </div>
        </div>

        <?php if ($total_count > 0): ?>
        <div class="notes-grid">
            <?php while ($row = mysqli_fetch_assoc($result)): 
                $ext = strtolower(pathinfo($row['file_name'], PATHINFO_EXTENSION));
                $is_pdf = ($ext === 'pdf');
            ?>
            <div class="note-card">
                <div class="note-info">
                    <div class="note-icon"><?= $is_pdf ? '📕' : '📘' ?></div>
                    <div class="note-meta">
                        <h3><?= htmlspecialchars($row['title']) ?></h3>
                        <div class="note-tags">
                            <span class="subject-tag"><?= htmlspecialchars($row['subject']) ?></span>
                            <span class="file-type-badge <?= $is_pdf ? 'pdf' : 'doc' ?>"><?= $ext ?></span>
                        </div>
                        <div class="note-date"><?= htmlspecialchars($row['upload_date']) ?></div>
                    </div>
                </div>
                <div class="note-actions">
                    <a href="downloads.php?id=<?= $row['id'] ?>" class="download-btn">⬇ Download</a>
                    <a href="delete.php?id=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('Delete this note? This cannot be undone.');">🗑 Delete</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <div class="icon">📭</div>
            <p>No notes found.</p>
            <a href="upload.php">Upload your first note →</a>
        </div>
        <?php endif; ?>

        <footer class="footer">
            Class Notes Portal • Teachers upload, students download • <a href="upload.php">Upload Notes</a>
        </footer>
    </div>
</body>
</html>
