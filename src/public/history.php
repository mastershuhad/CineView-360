<?php
require __DIR__.'/bootstrap.php'; $u=require_user();
$q=db()->prepare('SELECT b.booking_reference,b.status,b.total_amount,m.title,s.start_time FROM bookings b JOIN showtimes s USING(showtime_id) JOIN movies m USING(movie_id) WHERE b.user_id=? ORDER BY b.created_at DESC'); $q->execute([$u['user_id']]); page('Booking history');
foreach($q as $b) echo '<p>'.e($b['booking_reference']).' | '.e($b['title']).' | '.e($b['start_time']).' | '.e($b['status']).' | LKR '.e($b['total_amount']).'</p>';
?><a href="profile.php">Back</a></main></html>
