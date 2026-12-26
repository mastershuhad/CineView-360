<?php
require __DIR__.'/bootstrap.php'; $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_post();
    $q=db()->prepare("SELECT user_id,password_hash FROM users WHERE email=? AND status='active'"); $q->execute([strtolower(trim(field('email')))]); $u=$q->fetch();
    if ($u && password_verify(field('password'),$u['password_hash'])) { session_regenerate_id(true); $_SESSION=['user_id'=>$u['user_id']]; redirect('profile.php'); }
    $error='Invalid email or password.';
}
page('Login'); echo '<p>'.e($error).'</p>';
?>
<form method="post"><?php token(); ?><label>Email<input type="email" name="email" required></label><label>Password<input type="password" name="password" required></label><button>Login</button></form><a href="register.php">Register</a></main></html>
