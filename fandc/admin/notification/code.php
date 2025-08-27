<?php
session_start();
require '../conn.php';



// Create Notification
if (isset($_POST['save'])) {
    $userid = mysqli_real_escape_string($con, $_POST['userid']);
    $date = mysqli_real_escape_string($con, $_POST['date']);
    $time = mysqli_real_escape_string($con, $_POST['time']);
    $message = mysqli_real_escape_string($con, $_POST['message']);
    $seen = 0; // Default value for 'seen'

    $query = "INSERT INTO notification (userid, date, time, message, seen) VALUES ('$userid', '$date', '$time', '$message', '$seen')";
    $query_run = mysqli_query($con, $query);

    if ($query_run) {
        $_SESSION['message'] = "Record Created Successfully";
        header("Location: create.php");
        exit(0);
    } else {
        $_SESSION['message'] = "Record Not Created";
        header("Location: create.php");
        exit(0);
    }
}
?>