<?php

$id=$_GET["id"];
$_SESSION['resturantid']=$_GET["id"];



  /*
            if (!isset($_GET["id"])) {
                $_SESSION['resturantid']=$_GET["id"];
                $id=$_SESSION['resturantid'];
            } else {
                $id=$_SESSION['resturantid'];
            }
          
  */        
            
            $queryRest = "SELECT * FROM restaurant  where id=$id";
            $query_runRest = mysqli_query($con, query: $queryRest);
            $rest = mysqli_fetch_array(result: $query_runRest);

            $queryCat = "SELECT * FROM items  where restaurant_id=$id GROUP BY category ";
            $query_runCat = mysqli_query($con, query: $queryCat);

?>

<div class="container" >
    
    <div class="mt-4 p-1 bg-light  text-dark rounded border border-success">

    <table class="table">
    <tr>
       
      <td>
      
      <?php
$imagesFolder = 'images/resturant/';
$imageFileName = $id.'.png';

$imagePath = $imagesFolder . $imageFileName;

if (file_exists($imagePath)) {
    ?>
     <img src="images/resturant/<?php echo $id;?>.png"/>
    <?php
} 
?>

   
    </td>
      <td>
      <h1><?php echo $rest["name"];?></h1> 
      <p><?php echo $rest["description"];?></p> 
      </td>
       
    </tr>

    </table>

     
      
     
    </div>
  </div>
     <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center">
            
            <a href="basket.php?id=<?php echo $id?>" class="btn btn-outline-primary">
                🛒 
                <span id="basket-count" class="badge badge-light bg-danger"><?php echo $totalItems; ?></span>
            </a>
        </div>

        
        <div class="row">
          
            <?php
            while ($cat = mysqli_fetch_array(result: $query_runCat)) {
                
            ?>

            <h1 id='<?php
            $string = $cat["category"];
            $token = strtok($string, " ");
            
            echo $cat["id"].$token;?>'><?php echo $cat["category"];?>
            <a href="#topPage" >
            <img src="images/top.png" width="4%"/>
            </a>
            </h1>
            <hr/>

            <?php
            $query = "SELECT * FROM items where restaurant_id=$id and category='".$cat["category"]."'";
            $query_run = mysqli_query($con, $query);
                
                      
            while ($item = mysqli_fetch_array(result: $query_run)) {

                echo '

                <div class="col-md-3">
                    <div class="card mb-4">
                        <div class="card-body">
                             
                            <h5 class="card-title">' . $item['name'] . '</h5>
                            <!-- coomenting price
                            <p class="card-text">$' . $item['price'] . '</p>
                            -->
                            <button class="btn btn-success add-to-basket" 
                                    data-name="' .$item['name']. '" 
                                    data-price="' .$item['price']. '">Add to Basket</button>
                            
                        </div>
                    </div>
                </div>
                ';
            }
        }
        
            ?>
        </div>
        
    </div>

    <!-- Bootstrap Modal -->
    <div class="modal fade" id="itemAddedModal" tabindex="-1" role="dialog" aria-labelledby="itemAddedModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="itemAddedModalLabel">Item Added</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    The item has been added to your cart!
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    
 