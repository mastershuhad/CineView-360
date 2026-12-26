<?php
require __DIR__.'/bootstrap.php'; $u=require_user(); $message='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_post(); $first=trim(field('first_name')); $last=trim(field('last_name')); $phone=trim(field('phone'));
    if (!$first || !$last || strlen($first)>100 || strlen($last)>100 || strlen($phone)>20) $message='Invalid profile details.';
    else { $q=db()->prepare('UPDATE users SET first_name=?,last_name=?,phone=? WHERE user_id=?'); $q->execute([$first,$last,$phone,$u['user_id']]); redirect('profile.php'); }
}
page('My account'); echo '<p>'.e($message).'</p><p>'.e($u['email']).'</p>';
?>
<form method="post"><?php token(); ?><label>First name<input name="first_name" value="<?=e($u['first_name'])?>" required></label><label>Last name<input name="last_name" value="<?=e($u['last_name'])?>" required></label><label>Phone<input name="phone" value="<?=e($u['phone']??'')?>"></label><button>Save profile</button></form><a href="password.php">Change password</a> | <a href="history.php">Booking history</a><form method="post" action="logout.php"><?php token(); ?><button>Logout</button></form></main></html>
