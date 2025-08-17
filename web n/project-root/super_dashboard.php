<?php
// super_dashboard.php
session_start();
if ($_SESSION['user']['UserType'] != 'Super_User') {
    header("Location: index.php");
    exit();
}
?>



<html>
    <h2>Welcome Super User</h2>
    <a href="update_profile.php">Update My Profile</a><br>
    <a href="manage_users.php">Manage Other Users</a><br>
    <a href="view_articles.php">View Articles</a><br>


<a href="logout.php">Logout</a>

</html>
<?php