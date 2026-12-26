<?php
require __DIR__.'/bootstrap.php';
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_post();
    $first=trim(field('first_name')); $last=trim(field('last_name')); $email=strtolower(trim(field('email'))); $password=field('password');
    if (!$first || !$last || strlen($first)>100 || strlen($last)>100 || strlen($email)>255 || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<12 || strlen($password)>72) $error='Enter valid names, email and a password of 12-72 bytes.';
    else {
        try {
            $q=db()->prepare("INSERT INTO users(role_id,first_name,last_name,email,password_hash) SELECT role_id,?,?,?,? FROM roles WHERE role_name='customer'");
            $q->execute([$first,$last,$email,password_hash($password,PASSWORD_DEFAULT)]);
            if ($q->rowCount()!==1) throw new RuntimeException('Customer role missing');
            redirect('login.php');
        } catch(PDOException $ex) { if ($ex->getCode()!=='23000') throw $ex; $error='Unable to register with that email.'; }
    }
}
page('Register'); echo '<p>'.e($error).'</p>';
?>
<form method="post"><?php token(); ?><label>First name<input name="first_name" required maxlength="100"></label><label>Last name<input name="last_name" required maxlength="100"></label><label>Email<input name="email" type="email" required></label><label>Password<input name="password" type="password" minlength="12" required></label><button>Register</button></form><a href="login.php">Login</a></main></html>
