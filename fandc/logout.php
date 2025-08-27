<?php
require 'admin/conn.php';
 
 
require 'header_nav.php';
  

        // Use normal string comparison (not recommended)
        if (isset($_SESSION['user_id'])) {
            unset($_SESSION['user_id']) ;
            unset($_SESSION['firstname']);
            unset($_SESSION['lastname']);
            unset($_SESSION['role']) ;
            unset($_SESSION['locations']) ;
            header("Location: index.php"); // Redirect to a protected page
            exit();
        }
?>
