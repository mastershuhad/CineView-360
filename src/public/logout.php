<?php
require __DIR__.'/bootstrap.php'; verify_post(); $_SESSION=[]; $p=session_get_cookie_params(); setcookie(session_name(),'',time()-3600,$p['path'],$p['domain'],$p['secure'],$p['httponly']); session_destroy(); redirect('login.php');
