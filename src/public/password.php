<?php
require __DIR__.'/bootstrap.php'; $u=require_user(); $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_post(); $new=field('new_password');
    if (!password_verify(field('old_password'),$u['password_hash']) || strlen($new)<12 || strlen($new)>72 || $new!==field('confirm_password')) $error='Check current password and new password confirmation (12-72 bytes).';
    else { $q=db()->prepare('UPDATE users SET password_hash=? WHERE user_id=?'); $q->execute([password_hash($new,PASSWORD_DEFAULT),$u['user_id']]); session_regenerate_id(true); unset($_SESSION['csrf']); redirect('profile.php'); }
}
page('Change password'); echo '<p>'.e($error).'</p>';
?>
<form method="post"><?php token(); ?><label>Current password<input type="password" name="old_password" required></label><label>New password<input type="password" name="new_password" required></label><label>Confirm<input type="password" name="confirm_password" required></label><button>Save password</button></form><a href="profile.php">Back</a></main></html>
