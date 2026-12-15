<?php

function get_logged_in_student($mysqli)
{
    $statement = $mysqli->prepare(
        'SELECT s.*, u.email, p.programme_name, p.programme_code, p.description, p.duration
         FROM students s
         INNER JOIN users u ON u.user_id = s.user_id
         LEFT JOIN programmes p ON p.programme_id = s.programme_id
         WHERE s.user_id = ?'
    );
    $statement->bind_param('i', $_SESSION['user_id']);
    $statement->execute();

    return $statement->get_result()->fetch_assoc();
}
