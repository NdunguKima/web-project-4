<?php

require_once "lib/auth.php";
require_once "lib/helpers.php";
require_once "models/User.php";

require_role(['Super_User']);
ensure_csrf();
$model = new UserModel();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $action = post('action');

    if ($action === 'create') {
        $ok = $model->create([
            'Full_Name' => post('Full_Name'),
            'email' => post('email'),
            'phone_Number' => post('phone_Number'),
            'User_Name' => post('User_Name'),
            'Password' => post('Password'),
            'UserType' => post('UserType'), // SuperUser is allowed
            'profile_Image' => post('profile_Image'),
            'Address' => post('Address')
        ]);
        $msg = $ok ? "User created." : "Create failed.";
    } elseif ($action === 'update') {
        $id = (int)post('userId');
        $ok = $model->update($id, [
            'Full_Name' => post('Full_Name'),
            'email' => post('email'),
            'phone_Number' => post('phone_Number'),
            'profile_Image' => post('profile_Image'),
            'Address' => post('Address'),
            'Password' => post('Password') 
        ]);
        $msg = $ok ? "User updated." : "Update failed.";
    } elseif ($action === 'delete') {
        $id = (int)post('userId');
        
        if ($id === (int)current_user()['userId']) { $msg = "Cannot delete yourself."; }
        else { $msg = $model->delete($id) ? "User deleted." : "Delete failed."; }
    }
}

$users = $model->all();
?>
<!doctype html><html><head><title>Manage Users (Super)</title></head><body>
<h2>Manage Users (Super_User)</h2>
<?php if ($msg) echo "<p style='color:green'>".e($msg)."</p>"; ?>

<h3>Add New User</h3>
<form method="post">
    <input type="hidden" name="csrf" value="<?php echo e($_SESSION['csrf']); ?>">
    <input type="hidden" name="action" value="create">
    <input name="Full_Name" placeholder="Full Name" required>
    <input name="email" type="email" placeholder="Email" required>
    <input name="phone_Number" placeholder="Phone">
    <input name="User_Name" placeholder="Username" required>
    <input name="Password" type="password" placeholder="Password" required>
    <select name="UserType">
        <option>Super_User</option><option>Administrator</option><option>Author</option>
    </select>
    <input name="profile_Image" placeholder="Profile Image URL">
    <input name="Address" placeholder="Address">
    <button>Create</button>
</form>

<h3>All Users</h3>
<table border="1" cellpadding="6" cellspacing="0">
<tr><th>ID</th><th>Name</th><th>Email</th><th>UserName</th><th>Type</th><th>Actions</th></tr>
<?php foreach ($users as $u): ?>
<tr>
  <td><?php echo e($u['userId']); ?></td>
  <td><?php echo e($u['Full_Name']); ?></td>
  <td><?php echo e($u['email']); ?></td>
  <td><?php echo e($u['User_Name']); ?></td>
  <td><?php echo e($u['UserType']); ?></td>
  <td>
    <form method="post" style="display:inline">
      <input type="hidden" name="csrf" value="<?php echo e($_SESSION['csrf']); ?>">
      <input type="hidden" name="action" value="delete">
      <input type="hidden" name="userId" value="<?php echo e($u['userId']); ?>">
      <button onclick="return confirm('Delete this user?')">Delete</button>
    </form>
    <details>
        <summary>Edit</summary>
        <form method="post">
          <input type="hidden" name="csrf" value="<?php echo e($_SESSION['csrf']); ?>">
          <input type="hidden" name="action" value="update">
          <input type="hidden" name="userId" value="<?php echo e($u['userId']); ?>">
          <div>Name <input name="Full_Name" value="<?php echo e($u['Full_Name']); ?>"></div>
          <div>Email <input name="email" value="<?php echo e($u['email']); ?>"></div>
          <div>Phone <input name="phone_Number" value="<?php echo e($u['phone_Number']); ?>"></div>
          <div>Profile <input name="profile_Image" value="<?php echo e($u['profile_Image']); ?>"></div>
          <div>Address <input name="Address" value="<?php echo e($u['Address']); ?>"></div>
          <div>New Password <input type="password" name="Password"></div>
          <button>Save</button>
        </form>
    </details>
  </td>
</tr>
<?php endforeach; ?>
</table>

<p><a href="super_dashboard.php">Back</a></p>
</body></html>
