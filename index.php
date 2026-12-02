<?php
declare(strict_types=1);

$dataFile = __DIR__ . '/notes.json';

function loadNotes(string $file): array
{
    if (!file_exists($file)) {
        return [];
    }
    $raw = file_get_contents($file);
    $decoded = json_decode($raw ?: '[]', true);
    return is_array($decoded) ? $decoded : [];
}

function saveNotes(string $file, array $notes): void
{
    file_put_contents($file, json_encode(array_values($notes), JSON_PRETTY_PRINT), LOCK_EX);
}

$notes = loadNotes($dataFile);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $text = trim((string)($_POST['text'] ?? ''));
        $tag = trim((string)($_POST['tag'] ?? 'General'));

        if ($text === '') {
            $error = 'Please enter a task or note before adding.';
        } else {
            $notes[] = [
                'id' => bin2hex(random_bytes(4)),
                'text' => $text,
                'tag' => $tag !== '' ? $tag : 'General',
                'done' => false,
                'created_at' => date('Y-m-d H:i'),
            ];
            saveNotes($dataFile, $notes);
            header('Location: index.php');
            exit;
        }
    } elseif ($action === 'toggle') {
        $id = (string)($_POST['id'] ?? '');
        foreach ($notes as &$note) {
            if (($note['id'] ?? '') === $id) {
                $note['done'] = !($note['done'] ?? false);
                break;
            }
        }
        unset($note);
        saveNotes($dataFile, $notes);
        header('Location: index.php');
        exit;
    } elseif ($action === 'delete') {
        $id = (string)($_POST['id'] ?? '');
        $notes = array_filter($notes, fn(array $n): bool => ($n['id'] ?? '') !== $id);
        saveNotes($dataFile, $notes);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quick Notes & Tasks</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="container">
    <header>
      <h1>Quick Notes & Tasks</h1>
      <p class="subtitle">Lightweight PHP + JSON task tracker</p>
    </header>

    <?php if ($error !== ''): ?>
      <div class="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="POST" class="add-form">
      <input type="hidden" name="action" value="add">
      <input type="text" name="text" placeholder="Write a task or quick note..." maxlength="160" required>
      <select name="tag" aria-label="Category">
        <option value="General">General</option>
        <option value="Study">Study</option>
        <option value="Code">Code</option>
        <option value="Personal">Personal</option>
      </select>
      <button type="submit">Add</button>
    </form>

    <section class="list">
      <?php if (empty($notes)): ?>
        <p class="empty">No notes yet. Add your first task above.</p>
      <?php else: ?>
        <?php foreach (array_reverse($notes) as $note): ?>
          <article class="card <?= !empty($note['done']) ? 'done' : '' ?>">
            <div class="card-body">
              <span class="badge"><?= htmlspecialchars($note['tag'], ENT_QUOTES, 'UTF-8') ?></span>
              <p class="note-text"><?= htmlspecialchars($note['text'], ENT_QUOTES, 'UTF-8') ?></p>
              <small class="meta"><?= htmlspecialchars($note['created_at'], ENT_QUOTES, 'UTF-8') ?></small>
            </div>
            <div class="actions">
              <form method="POST">
                <input type="hidden" name="action" value="toggle">
                <input type="hidden" name="id" value="<?= htmlspecialchars($note['id'], ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit" class="btn-secondary">
                  <?= !empty($note['done']) ? 'Undo' : 'Done' ?>
                </button>
              </form>
              <form method="POST">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= htmlspecialchars($note['id'], ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit" class="btn-danger">Delete</button>
              </form>
            </div>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>
  </main>
</body>
</html>
