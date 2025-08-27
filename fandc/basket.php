<?php
require 'header_nav.php';
// Function to update item quantities in the basket
function updateBasket($itemName, $action) {
    if ($action === 'increase') {
        $_SESSION['basket'][$itemName]['quantity']++;
    } elseif ($action === 'decrease' && $_SESSION['basket'][$itemName]['quantity'] > 1) {
        $_SESSION['basket'][$itemName]['quantity']--;
    } elseif ($action === 'remove') {
        unset($_SESSION['basket'][$itemName]);
    }
}

// Check if an item quantity is being updated
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_basket'])) {
    updateBasket($_POST['item_name'], $_POST['action']);
}

// Calculate total items in the basket and the total price
$totalItems = 0;
$totalPrice = 0;
foreach ($_SESSION['basket'] as $item) {
    $totalItems += $item['quantity'];
    $totalPrice += $item['price'] * $item['quantity'];
}
?>


<div class="container ">
      
  <table class="table table-bordered ">

      <tr>
        <td></td>
        <td></td>
        <td></td>
      </tr>
      <tr>
        <td></td>
        <td>
       <!--  //-------------------------------------------------------------------------------------->  


       <div class="col-md-10    ">
       <div class="container mt-3">
        <h1>Basket Contents</h1>
         

        <a href="resturantmenu.php?id=<?php echo $_GET['id']?>" class="btn btn-outline-secondary mb-3">Back to Items</a>

        <?php if (empty($_SESSION['basket'])): ?>
            <p>Your basket is empty.</p>
        <?php else: ?>
            <ul class="list-group">
                <?php foreach ($_SESSION['basket'] as $itemName => $item): ?>
                    <?php //if ($item['quantity'] > 0 && $itemName!=""): ?>
                    <?php if ($item['quantity'] > 0 ): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?php echo htmlspecialchars($itemName); ?>  <?php //echo "- SR";//echo htmlspecialchars($item['price']); ?>
                            <div>
                                <form method="post" style="display: inline;">
                                    <input type="hidden" name="item_name" value="<?php echo htmlspecialchars($itemName); ?>">
                                    <input type="hidden" name="update_basket" value="1">
                                    <button class="btn btn-sm btn-outline-secondary" name="action" value="decrease">-</button>
                                    <span><?php echo $item['quantity']; ?></span>
                                    <button class="btn btn-sm btn-outline-secondary" name="action" value="increase">+</button>
                                    <button type="submit" class="btn btn-sm btn-danger" name="action" value="remove">Remove</button>
                                </form>
                            </div>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
            <h3 class="mt-3"> <form method="POST" action="search.php"><input type="submit" value="Search and Compare Now" class="btn btn-success add-to-basket"> </form><?php //echo " SR"; echo number_format($totalPrice, 2); ?></h3>
        <?php endif; ?>
    </div>
    </div>






       <!-- //------------------------------------------------------------>
        </td>
        <td></td>
      </tr>
      <tr>
        <td></td>
        <td></td>
        <td></td>
      </tr>

  </table>
</div>

<?php
include "footer_nav.php";
?>
