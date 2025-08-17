<?php
require_once "lib/auth.php";
require_once "lib/helpers.php";
require_once "models/User.php";
require_once "Database.php";

require_login();
ensure_csrf();

$db = new Database();
$conn = $db->getConnection();
$user = current_user();
$model = new UserModel();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
   
    $data = [
        'Full_Name'    => trim(post('Full_Name')),
        'email'        => trim(post('email')),
        'phone_Number' => trim(post('phone_Number')),
        'profile_Image'=> trim(post('profile_Image')),
        'Address'      => trim(post('Address')),
        'Password'     => trim(post('Password')) // optional
    ];
    if ($model->update((int)$user['userId'], $data)) {
        refresh_session_user($conn, (int)$user['userId']);
        $msg = "Profile updated.";
        $user = current_user();
    } else {
        $msg = "Update failed.";
    }
}
?>
<!doctype html><html><head><title>Update Profile</title></head><body>
<h2>Update My Profile (<?php echo e($user['UserType']); ?>)</h2>
<?php if ($msg) echo "<p style='color:green'>".e($msg)."</p>"; ?>
<form method="post">
    <input type="hidden" name="csrf" value="<?php echo e($_SESSION['csrf']); ?>">
    <label>Username (read-only)</label><br>
    <input type="text" value="<?php echo e($user['User_Name']); ?>" readonly><br><br>

    <label>Full Name</label><br>
    <input name="Full_Name" value="<?php echo e($user['Full_Name']); ?>" required><br><br>

    <label>Email</label><br>
    <input name="email" type="email" value="<?php echo e($user['email']); ?>" required><br><br>

    <label>Phone</label><br>
    <input name="phone_Number" value="<?php echo e($user['phone_Number']); ?>"><br><br>

    <label>Profile Image URL</label><br>
    <input name="profile_Image" value="<?php echo e($user['profile_Image']); ?>"><br><br>

    <label>Address</label><br>
    <input name="Address" value="<?php echo e($user['Address']); ?>"><br><br>

    <label>New Password (leave blank to keep)</label><br>
    <input type="password" name="Password"><br><br>

    <button>Save</button>
</form>
<p><a href="<?php
    echo $user['UserType']=='Super_User' ? 'super_dashboard.php' :
         ($user['UserType']=='Administrator' ? 'admin_dashboard.php' : 'author_dashboard.php'); ?>">Back</a></p>
</body></html>
