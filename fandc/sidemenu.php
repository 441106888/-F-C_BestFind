 
     
        <div class="bg-success text-white sidebar" style="min-height: 100vh; width: 250px; padding: 20px;">
            <h2>Menu</h2>
            <a href="index.php" class="text-white text-decoration-none d-flex align-items-center p-2 rounded mb-2">
                <i class="fas fa-home me-2"></i> Home
            </a>

            <hr/>
            <?php
            
            if (!isset($_SESSION['resturantid'])) {
                $_SESSION['resturantid']=$_GET["id"];
                $id=$_GET["id"];
            } else {
                $id=$_SESSION['resturantid'];
            }
            
            $query = "SELECT * FROM items where restaurant_id=$id GROUP BY category";
            $query_run = mysqli_query($con, $query);
    
    
    
            while($row = mysqli_fetch_array(result: $query_run)){
                
            ?>

            <a href="#<?php 
            $string = $row['category'];
            $token = strtok($string, " ");
            
            echo $row['id'].$token; 
            
            
            ?>" class="text-white text-decoration-none d-flex align-items-center p-2 rounded mb-2" >
            <i class="fa fa-arrow-circle-right" aria-hidden="true"></i>
 &nbsp;
             <?php echo $row["category"];?>
             </a>
            <?php
            }
            ?>
             
        </div>
 