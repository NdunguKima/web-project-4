<?php
require_once "lib/auth.php";
require_once "models/Article.php";
require_once "lib/helpers.php";

require_login(); 
$articles = (new ArticleModel())->latest(6);
$u = current_user();
?>
<!doctype html><html><head><title>Latest Articles</title></head><body>
<h2>Latest 6 Articles</h2>
<?php if (empty($articles)): ?>
  <p>No articles yet.</p>
<?php else: ?>
  <?php foreach ($articles as $a): ?>
    <article style="border:1px solid #ccc;padding:10px;margin-bottom:10px;">
      <h3><?php echo e($a['article_title']); ?></h3>
      <small>By <?php echo e($a['Full_Name']); ?> — <?php echo e($a['article_created_date']); ?></small>
      <p><?php echo nl2br(e(mb_strimwidth($a['article_full_text'], 0, 500, '...'))); ?></p>
    </article>
  <?php endforeach; ?>
<?php endif; ?>

<p><a href="<?php
    echo $u['UserType']=='Super_User' ? 'super_dashboard.php' :
         ($u['UserType']=='Administrator' ? 'admin_dashboard.php' : 'author_dashboard.php'); ?>">Back</a></p>
</body></html>
