<?php
session_start();
require 'admin/conn.php';
// Initialize the basket if not set


if (!isset($_SESSION['basket'])) {
    $_SESSION['basket'] = [];
}

// Function to add items to the basket
function addToBasket($itemName, $itemPrice, $quantity) {
    if (isset($_SESSION['basket'][$itemName])) {
        $_SESSION['basket'][$itemName]['quantity'] += $quantity;
    } else {
        $_SESSION['basket'][$itemName] = [
            'price' => $itemPrice,
            'quantity' => $quantity
        ];
    }
}

// Check if an item was added to the basket via AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax_add_to_basket'])) {
    addToBasket($_POST['item_name'], (float)$_POST['item_price'], (int)$_POST['item_quantity']);
    
    // Calculate total items in the basket
    $totalItems = 0;
    foreach ($_SESSION['basket'] as $item) {
        $totalItems += $item['quantity'];
    }
    
    // Return total items as JSON
    echo json_encode(['totalItems' => $totalItems]);
    exit;
}

// Calculate total items in the basket for display
$totalItems = 0;
foreach ($_SESSION['basket'] as $item) {
    $totalItems += $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsive Navbar</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="css/style.css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="style.css" rel="stylesheet">
    <style>
        .question-mark {
            cursor: pointer;
            margin-left: 5px;
            background-color: yellow; /* Change to yellow if preferred */
            color: black;
            border-radius: 75%;
            padding: 3px 6px;
            font-weight: bold;
            font-size: 16px; /* Adjust size for better visibility */
        }
    </style> 
</head>

<body id="topPage">
<!-- Start NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success"> <!-- Set navbar background to success -->
    <div class="container-fluid">
          
           <img src="images/logoWhite01.png" alt="Logo"   style="width: 4%;"> <h1 class="text-white">Food & Coffe </h1><!-- Set logo width to 12% -->
         
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="about.php">About Us</a>
                </li>
                
                <?php
                if (!isset($_SESSION['user_id'])) {
                    
                
                ?>
                <li class="nav-item">
                    <a class="nav-link" href="register.php">Register</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="login.php">Login</a>
                </li>
                <?php
                }else{
                    ?>
                <li class="nav-item">
                <a class="nav-link" href="#">
                    <?php
                    echo "Welcome Back ". $_SESSION['firstname']." ".$_SESSION['lastname'];
                    ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Logout</a>
                </li>       
                    <?php
                }
                ?>
            </ul>
        </div>
    </div>
</nav>
<!-- END NAVBAR -->

<!------------------------------------------------------------------- Start jumbotron -->



	 <!-- ----------------------------------------------------END jumbotron -->
	<!----------------------------------------------- Start Contens ----------------------------------------------->
    