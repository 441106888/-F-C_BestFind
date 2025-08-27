<?php
session_start();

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
    <title>Items Page</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center">
            <h1>Items Page</h1>
            <a href="basket.php" class="btn btn-outline-primary">
                🛒 
                <span id="basket-count" class="badge badge-light"><?php echo $totalItems; ?></span>
            </a>
        </div>
        <div class="row">
            <?php
            $items = [
                ["name" => "Item 1", "price" => 10],
                ["name" => "Item 2", "price" => 20],
                ["name" => "Item 3", "price" => 30],
                ["name" => "Item 4", "price" => 40],
            ];

            foreach ($items as $item) {
                echo '
                <div class="col-md-3">
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title">' . htmlspecialchars($item['name']) . '</h5>
                            <p class="card-text">$' . htmlspecialchars($item['price']) . '</p>
                            <button class="btn btn-primary add-to-basket" 
                                    data-name="' . htmlspecialchars($item['name']) . '" 
                                    data-price="' . htmlspecialchars($item['price']) . '">Add to Basket</button>
                        </div>
                    </div>
                </div>
                ';
            }
            ?>
        </div>
        <div class="row">
            <?php
            $items = [
                ["name" => "Item 1", "price" => 10],
                ["name" => "Item 2", "price" => 20],
                ["name" => "Item 3", "price" => 30],
                ["name" => "Item 4", "price" => 40],
            ];

            foreach ($items as $item) {
                echo '
                <div class="col-md-3">
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title">' . htmlspecialchars($item['name']) . '</h5>
                            <p class="card-text">$' . htmlspecialchars($item['price']) . '</p>
                            <button class="btn btn-primary add-to-basket" 
                                    data-name="' . htmlspecialchars($item['name']) . '" 
                                    data-price="' . htmlspecialchars($item['price']) . '">Add to Basket</button>
                        </div>
                    </div>
                </div>
                ';
            }
            ?>
        </div>
        <div class="row">
            <?php
            $items = [
                ["name" => "Item 1", "price" => 10],
                ["name" => "Item 2", "price" => 20],
                ["name" => "Item 3", "price" => 30],
                ["name" => "Item 4", "price" => 40],
            ];

            foreach ($items as $item) {
                echo '
                <div class="col-md-3">
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title">' . htmlspecialchars($item['name']) . '</h5>
                            <p class="card-text">$' . htmlspecialchars($item['price']) . '</p>
                            <button class="btn btn-primary add-to-basket" 
                                    data-name="' . htmlspecialchars($item['name']) . '" 
                                    data-price="' . htmlspecialchars($item['price']) . '">Add to Basket</button>
                        </div>
                    </div>
                </div>
                ';
            }
            ?>
        </div>
        <div class="row">
            <?php
            $items = [
                ["name" => "Item 1", "price" => 10],
                ["name" => "Item 2", "price" => 20],
                ["name" => "Item 3", "price" => 30],
                ["name" => "Item 4", "price" => 40],
            ];

            foreach ($items as $item) {
                echo '
                <div class="col-md-3">
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title">' . htmlspecialchars($item['name']) . '</h5>
                            <p class="card-text">$' . htmlspecialchars($item['price']) . '</p>
                            <button class="btn btn-primary add-to-basket" 
                                    data-name="' . htmlspecialchars($item['name']) . '" 
                                    data-price="' . htmlspecialchars($item['price']) . '">Add to Basket</button>
                        </div>
                    </div>
                </div>
                ';
            }
            ?>
        </div>
        <div class="row">
            <?php
            $items = [
                ["name" => "Item 1", "price" => 10],
                ["name" => "Item 2", "price" => 20],
                ["name" => "Item 3", "price" => 30],
                ["name" => "Item 4", "price" => 40],
            ];

            foreach ($items as $item) {
                echo '
                <div class="col-md-3">
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title">' . htmlspecialchars($item['name']) . '</h5>
                            <p class="card-text">$' . htmlspecialchars($item['price']) . '</p>
                            <button class="btn btn-primary add-to-basket" 
                                    data-name="' . htmlspecialchars($item['name']) . '" 
                                    data-price="' . htmlspecialchars($item['price']) . '">Add to Basket</button>
                        </div>
                    </div>
                </div>
                ';
            }
            ?>
        </div>
        <div class="row">
            <?php
            $items = [
                ["name" => "Item 1", "price" => 10],
                ["name" => "Item 2", "price" => 20],
                ["name" => "Item 3", "price" => 30],
                ["name" => "Item 4", "price" => 40],
            ];

            foreach ($items as $item) {
                echo '
                <div class="col-md-3">
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title">' . htmlspecialchars($item['name']) . '</h5>
                            <p class="card-text">$' . htmlspecialchars($item['price']) . '</p>
                            <button class="btn btn-primary add-to-basket" 
                                    data-name="' . htmlspecialchars($item['name']) . '" 
                                    data-price="' . htmlspecialchars($item['price']) . '">Add to Basket</button>
                        </div>
                    </div>
                </div>
                ';
            }
            ?>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script>
        $(document).on('click', '.add-to-basket', function() {
            const itemName = $(this).data('name');
            const itemPrice = $(this).data('price');
            const itemQuantity = 1; // You can modify this to take user input if needed
            
            $.ajax({
                type: "POST",
                url: "", // Current page
                data: {
                    ajax_add_to_basket: true,
                    item_name: itemName,
                    item_price: itemPrice,
                    item_quantity: itemQuantity
                },
                success: function(response) {
                    const data = JSON.parse(response);
                    $('#basket-count').text(data.totalItems);
                }
            });
        });
    </script>
</body>
</html>