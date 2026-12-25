SHOW TABLES;
SELECT role_name FROM roles;
SELECT user_id,email,status FROM users;
SELECT showtime_id,seat_id,COUNT(*) FROM showtime_seats GROUP BY showtime_id,seat_id HAVING COUNT(*)>1;
SELECT ss.showtime_seat_id FROM showtime_seats ss JOIN seats s USING(seat_id) JOIN showtimes st USING(showtime_id) WHERE s.hall_id<>st.hall_id;
SELECT showtime_seat_id FROM showtime_seats WHERE status='held' AND hold_expires_at<UTC_TIMESTAMP();
