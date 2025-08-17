<?php

require_once "lib/auth.php";
require_once "lib/helpers.php";
require_once "models/Article.php";

require_role(['Author']);
ensure_csrf();

$me = current_user();
$articles = new ArticleModel();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $action = post('action');

    if ($action === 'create') {
        $ok = $articles->create([
            'authorId' => (int)$me['userId'],
            'article_title' => post('article_title'),
            'article_full_text' => post('article_full_text'),
            'article_display' => post('article_display') === 'yes' ? 'yes' : 'no',
            'article_order' => (int)post('article_order')
        ]);
        $msg = $ok ? "Article created." : "Create failed.";
    } elseif ($action === 'update') {
        $id = (int)post('articleId');
        $found = $articles->find($id);
        if (!$found || (int)$found['authorId'] !== (int)$me['userId']) { $msg = "Not allowed."; }
        else {
            $ok = $articles->update($id, [
                'article_title' => post('article_title'),
                'article_full_text' => post('article_full_text'),
                'article_display' => post('article_display') === 'yes' ? 'yes' : 'no',
                'article_order' => (int)post('article_order')
            ]);
            $msg = $ok ? "Article updated." : "Update failed.";
        }
    } elseif ($action === 'delete') {
        $id = (int)post('articleId');
        $found = $articles->find($id);
        if (!$found || (int)$found['authorId'] !== (int)$me['userId']) { $msg = "Not allowed."; }
        else { $msg = $articles->delete($id) ? "Article deleted." : "Delete failed."; }
    }
}

$mine = $articles->byAuthor((int)$me['userId']);
?>
<!doctype html><html><head><title>Manage My Articles</title></head><body>
<h2>Manage My Articles (Author)</h2>
<?php if ($msg) echo "<p style='color:green'>".e($msg)."</p>"; ?>

<h3>Add New Article</h3>
<form method="post">
  <input type="hidden" name="csrf" value="<?php echo e($_SESSION['csrf']); ?>">
  <input type="hidden" name="action" value="create">
  <div>Title <input name="article_title" required></div>
  <div>Text <br><textarea name="article_full_text" rows="6" cols="60" required></textarea></div>
  <div>Display
    <select name="article_display"><option value="yes">yes</option><option value="no">no</option></select>
  </div>
  <div>Order <input name="article_order" type="number" value="0"></div>
  <button>Create</button>
</form>

<h3>My Articles</h3>
<table border="1" cellpadding="6" cellspacing="0">
<tr><th>ID</th><th>Title</th><th>Display</th><th>Created</th><th>Actions</th></tr>
<?php foreach ($mine as $a): ?>
<tr>
  <td><?php echo e($a['articleId']); ?></td>
  <td><?php echo e($a['article_title']); ?></td>
  <td><?php echo e($a['article_display']); ?></td>
  <td><?php echo e($a['article_created_date']); ?></td>
  <td>
    <form method="post" style="display:inline">
      <input type="hidden" name="csrf" value="<?php echo e($_SESSION['csrf']); ?>">
      <input type="hidden" name="action" value="delete">
      <input type="hidden" name="articleId" value="<?php echo e($a['articleId']); ?>">
      <button onclick="return confirm('Delete this article?')">Delete</button>
    </form>
    <details>
      <summary>Edit</summary>
      <form method="post">
        <input type="hidden" name="csrf" value="<?php echo e($_SESSION['csrf']); ?>">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="articleId" value="<?php echo e($a['articleId']); ?>">
        <div>Title <input name="article_title" value="<?php echo e($a['article_title']); ?>"></div>
        <div>Text <br><textarea name="article_full_text" rows="6" cols="60"><?php echo e($a['article_full_text']); ?></textarea></div>
        <div>Display
          <select name="article_display">
            <option <?php if($a['article_display']==='yes') echo 'selected';?>>yes</option>
            <option <?php if($a['article_display']==='no') echo 'selected';?>>no</option>
          </select>
        </div>
        <div>Order <input name="article_order" type="number" value="<?php echo e($a['article_order']); ?>"></div>
        <button>Save</button>
      </form>
    </details>
  </td>
</tr>
<?php endforeach; ?>
</table>

<p><a href="author_dashboard.php">Back</a></p>
</body></html>
