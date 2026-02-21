<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Notes - Teacher</title>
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
            --shadow: 0 4px 6px -1px rgba(15, 118, 110, 0.1), 0 2px 4px -2px rgba(15, 118, 110, 0.1);
            --shadow-lg: 0 10px 15px -3px rgba(15, 118, 110, 0.1), 0 4px 6px -4px rgba(15, 118, 110, 0.1);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); min-height: 100vh; color: var(--text); }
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
        .navbar-brand { font-size: 1.25rem; font-weight: 700; }
        .nav-links a {
            color: white; text-decoration: none; padding: 0.5rem 0.9rem; border-radius: 8px;
            font-weight: 500; font-size: 0.95rem; transition: background 0.2s;
        }
        .nav-links a:hover { background: rgba(255,255,255,0.2); }
        .container { max-width: 520px; margin: 0 auto; padding: 1.5rem 1rem; }
        .page-title { font-size: 1.4rem; font-weight: 700; margin-bottom: 1rem; color: var(--text); }
        .alert-error {
            background: #fee2e2; color: #991b1b;
            padding: 1rem 1.25rem; border-radius: 10px; margin-bottom: 1rem;
            display: flex; align-items: center; gap: 0.5rem; font-weight: 500;
        }
        .alert-success {
            background: #d1fae5; color: #065f46;
            padding: 1rem 1.25rem; border-radius: 10px; margin-bottom: 1rem;
            font-weight: 500;
        }
        .form-card {
            background: var(--card);
            padding: 1.75rem;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border);
        }
        .form-group { margin-bottom: 1.25rem; }
        .form-group label {
            display: block; font-weight: 600; margin-bottom: 0.45rem; font-size: 0.95rem;
        }
        .form-group input[type="text"] {
            width: 100%; padding: 0.7rem 1rem;
            border: 1px solid var(--border); border-radius: 10px;
            font-family: inherit; font-size: 1rem;
        }
        .form-group input:focus {
            outline: none; border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.15);
        }
        .file-zone {
            border: 2px dashed var(--border);
            border-radius: 12px;
            padding: 1.25rem;
            text-align: center;
            background: var(--bg);
            transition: border-color 0.2s, background 0.2s;
        }
        .file-zone:hover { border-color: var(--accent); background: #ccfbf1; }
        .file-zone input[type="file"] { width: 100%; padding: 0.4rem 0; font-family: inherit; font-size: 0.9rem; }
        .file-hint { font-size: 0.85rem; color: #64748b; margin-top: 0.4rem; }
        .submit-btn {
            width: 100%; padding: 0.85rem 1.5rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white; border: none; border-radius: 10px;
            font-family: inherit; font-size: 1rem; font-weight: 600;
            cursor: pointer; transition: opacity 0.2s, transform 0.1s;
        }
        .submit-btn:hover { opacity: 0.95; transform: translateY(-1px); }
        .back-link {
            display: inline-flex; align-items: center; gap: 0.4rem; margin-top: 1.25rem;
            color: var(--primary); font-weight: 600; text-decoration: none;
        }
        .back-link:hover { text-decoration: underline; }
        .help-text { font-size: 0.8rem; color: #64748b; margin-top: 0.25rem; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">📚 Class Notes Portal</div>
        <div class="nav-links">
            <a href="index.php">← View All Notes</a>
        </div>
    </nav>

    <div class="container">
        <h1 class="page-title">📤 Upload Notes</h1>

        <?php
        $error = isset($_GET['error']) ? $_GET['error'] : '';
        $msg = isset($_GET['msg']) ? $_GET['msg'] : '';
        if ($error): ?>
            <div class="alert-error">⚠ <?= htmlspecialchars(urldecode($error)) ?></div>
        <?php endif; ?>
        <?php if ($msg === 'success'): ?>
            <div class="alert-success">✓ Notes uploaded successfully! <a href="index.php" style="color:inherit; font-weight:700;">View notes</a></div>
        <?php endif; ?>

        <div class="form-card">
            <form method="post" action="save_notes.php" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" name="subject" placeholder="e.g. Mathematics, Physics" required>
                    <p class="help-text">Subject or course name</p>
                </div>

                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" placeholder="e.g. Chapter 5 - Integration" required>
                    <p class="help-text">Short title for this note</p>
                </div>

                <div class="form-group">
                    <label>Select File</label>
                    <div class="file-zone">
                        <input type="file" name="notes" accept=".pdf,.doc,.docx" required>
                        <p class="file-hint">PDF or DOC/DOCX only • Max 5MB</p>
                    </div>
                </div>

                <button type="submit" name="upload" value="1" class="submit-btn">Upload Notes</button>
            </form>

            <a href="index.php" class="back-link">← Back to Notes</a>
        </div>
    </div>
</body>
</html>
