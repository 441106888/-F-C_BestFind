<?php
session_start();
require '../conn.php';

if (isset($_POST['delete'])) {
    $id = mysqli_real_escape_string($con, $_POST['delete']);

    $query = "DELETE FROM apps WHERE id='$id'";
    $query_run = mysqli_query($con, $query);

    if ($query_run) {
        $_SESSION['message'] = "Record Deleted Successfully";
        header("Location: index.php");
        exit(0);
    } else {
        $_SESSION['message'] = "Record Not Deleted";
        header("Location: index.php");
        exit(0);
    }
}

if (isset($_POST['update'])) {
    $id = mysqli_real_escape_string($con, $_POST['id']);
    $name = mysqli_real_escape_string($con, $_POST['name']);

    $query = "UPDATE apps SET name='$name' WHERE id='$id'";
    $query_run = mysqli_query($con, $query);

    if ($query_run) {
        $_SESSION['message'] = "Record Updated Successfully";
        header("Location: index.php");
        exit(0);
    } else {
        $_SESSION['message'] = "Record Not Updated";
        header("Location: index.php");
        exit(0);
    }
}

if (isset($_POST['save'])) {
    $name = mysqli_real_escape_string($con, $_POST['name']);

    $query = "INSERT INTO apps (name) VALUES ('$name')";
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