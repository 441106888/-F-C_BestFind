<?php
require 'header_nav.php';

// Calculate total items in the basket and the total price
echo $_SESSION["user_id"];
if (!isset($_SESSION['basket'])) {
echo "Basket is Empty, pleas add items to basket";
}
else {



$queryapp = "SELECT * FROM apps";
$query_runapp = mysqli_query($con, $queryapp);
?>
<div class="container">
<h2 class="text-center text-primary mt-4">Delivery App Price Comparison</h2>

<?php

while($rowapp= mysqli_fetch_array(result: $query_runapp)){
    $totalItems = 0;
    $totalPrice = 0;
 

?>



    <h3 class="mt-4 text-primary">App:<?php echo $rowapp['name']; ?></h3>
    <table class="table table-bordered " >
        
        <tbody>
        <thead class="thead-light">
            <tr class="bg-success">
            <th class="bg-success text-white">Item Name</th>
                <th class="bg-success text-white">Item Price</th>
                <th class="bg-success text-white">Quantity</th>
                <th class="bg-success text-white">Delivery Price</th>
            </tr>
        </thead>
<?php
foreach ($_SESSION['basket'] as $key=>$item) {
    $totalItems += $item['quantity'];
    //echo "<p>". $key."</p>";
  
   
    ?>
    

    
    
    <?php

    $query = "SELECT * FROM items where name='$key' AND appid=".$rowapp['id']." GROUP BY appid";
    
    $query_run = mysqli_query($con, $query);


    while ($itemDatabase = mysqli_fetch_array(result: $query_run)) {
        $item_name = $itemDatabase['name'];
        $item_price = $itemDatabase['price'];
        $quantity= $item['quantity'];
        $appid= $itemDatabase['appid'];
        $deliverytime=$itemDatabase['est_del_time'];
        $deliveryprice=$itemDatabase['delivery_price'];
        
        ?>
        
        <tr>
                <td><?php echo $item_name ?></td>
                <td><?php echo $item_price ?></td>
                <td><?php echo $quantity ?></td>
                <td rowspan="1"></td>
            </tr>
             
        
        
        <?php
        $totalPrice += $item_price * $item['quantity'];
        ?>
        
        
        <?php

}

}
 
?>
<form method="POST" action="app.php" name="form<?php echo $rowapp['id']?>">
</tbody>
        <tfoot class="table-light">
            <tr>
                <td colspan="1" class="text-left"><strong>Total:</strong></td>
                <td><strong><?php echo $totalPrice;?></strong></td>

                <input type="text" value="<?php echo ($totalPrice+$deliveryprice)*1.15;?>" name="totalprice">
                <input type="text" value="<?php echo $deliverytime;?>" name="deliverytime">
                <input type="text" value="<?php echo $rowapp['name']; ?>" name="appsid">

                <td colspan="1" class="text-left"><strong>Delivery Price:</strong></td>
                <td><strong><?php echo $deliveryprice;?></strong></td>
            </tr>
            <tr>
                <td colspan="1" class="text-left"><strong>Delivery Time:</strong></td>
                <td colspan="3"><strong><?php echo $deliverytime;?></strong></td>
            </tr>
            <tr>
                <td colspan="1" class="text-left"><strong>VAT (15%):</strong></td>
                <td><strong><?php echo ($totalPrice+$deliveryprice)*0.15;?></strong></td>
                <td colspan="1" class="text-left"><strong>Grand Total:</strong></td>
                <td><strong><?php echo ($totalPrice+$deliveryprice)*1.15;?></strong></td>
            </tr>
            <tr>
            <td colspan="1" class="text-left"> 
            
            </td>
                <td colspan="3" class="text-left">  
            <input  type="submit" value="Take Me To: <?php echo $rowapp['name']; ?>" class="btn btn-danger"> 
          </td>
              
            </tr>
        </tfoot>
</form>
    </table>

<?php
}

}
?>     
        

     
</div>    
        
        
         
       

