<?php
session_start();
require 'admin/conn.php';

// Delete operation
if (isset($_POST['delete'])) {
    $id = mysqli_real_escape_string($con, $_POST['delete']);

    $query = "DELETE FROM user WHERE userid='$id'";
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

// Update operation
if (isset($_POST['update'])) {
    $id = mysqli_real_escape_string($con, $_POST['id']);
    $firstname = mysqli_real_escape_string($con, $_POST['Firstname']);
    $lastname = mysqli_real_escape_string($con, $_POST['lastname']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $phonenumber = mysqli_real_escape_string($con, $_POST['phonenumber']);
    $role = mysqli_real_escape_string($con, $_POST['role']);

    $query = "UPDATE user SET 
                Firstname='$firstname', 
                lastname='$lastname', 
                email='$email', 
                phonenumber='$phonenumber', 
                role='$role' 
              WHERE userid='$id'";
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

// Save operation
if (isset($_POST['save'])) {
    $firstname = mysqli_real_escape_string($con, $_POST['Firstname']);
    $lastname = mysqli_real_escape_string($con, $_POST['lastname']);
    $phonenumber = mysqli_real_escape_string($con, $_POST['phonenumber']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = md5(mysqli_real_escape_string($con, $_POST['password']));
    $role = mysqli_real_escape_string($con, $_POST['role']);

    $query = "INSERT INTO user (Firstname, lastname, phonenumber, email, password, role) 
              VALUES ('$firstname', '$lastname', '$phonenumber', '$email', '$password', '$role')";

    $query_run = mysqli_query($con, $query);
    if ($query_run) {
        $_SESSION['message'] = "Record Created Successfully";
        header("Location: register.php");
        exit(0);
    } else {
        $_SESSION['message'] = "Record Not Created";
        header("Location: register.php");
        exit(0);
    }
}
?>