 
    <div class="container-fluid">
         
         
        <div class="container">
        <h2 class="curved-title">Top Restaurants & Coffee Shops</h2>
    </div>
        <hr/> 
        <div class="row mb-4">

        <?php
        $total_records_query = "SELECT COUNT(*) FROM restaurant";
        $total_records_result = mysqli_query($con, $total_records_query);
        $total_records = mysqli_fetch_array($total_records_result)[0];


        $query = "SELECT * FROM restaurant";
        $query_run = mysqli_query($con, $query);



        for($i=1;$i<=$total_records;$i++){
            $row = mysqli_fetch_array(result: $query_run);
        ?>

            <div class="col-md-2">
                <div class="card">
                    <img src="images/logo<?php echo $row["id"] ?>.png" class="card-img-top" alt="Restaurant 1">
                    <div class="card-body">
                        <h5 class="card-title"><a href="resturantmenu.php?id=<?php echo $row['id'] ?>"> <?php echo $row["name"]; ?> </a></h5>
                        <p class="card-text"><?php echo $row["description"]; ?></p>
                    </div>
                </div>
            </div>
            <?php 
            if($i%6==0){
                ?>
                <p></p>

<?php   
            }
            
            
            ?>
            <?php 
            if($i==6){
                break;
            }
            }
            
            ?>
          
          
            
        </div>
         
        <div class="container">
        <h2 class="curved-title">Partners Restaurants</h2>
    </div>
        <hr/> 
        <div class="row mb-4">
        <?php
        $total_records_query = "SELECT COUNT(*) FROM restaurant where type='Fast Food'";
        $total_records_result = mysqli_query($con, $total_records_query);
        $total_records = mysqli_fetch_array($total_records_result)[0];


        $query = "SELECT * FROM restaurant where type='Fast Food'";
        $query_run = mysqli_query($con, $query);



        for($i=1;$i<=$total_records;$i++){
            $row = mysqli_fetch_array(result: $query_run);
        ?>

            <div class="col-md-3">
                <div class="card">
                    <img src="images/<?php echo $row["id"] ?>.png" class="card-img-top" alt="Restaurant 1">
                    <div class="card-body">
                        <h5 class="card-title"><a href="resturantmenu.php?id=<?php echo $row['id'] ?>"> <?php echo $row["name"]; ?> </a></h5>
                        <p class="card-text"><?php echo $row["description"]; ?></p>
                    </div>
                </div>
            </div>
            <?php 
            if($i%4==0){
                ?>
                <p></p>

<?php   
            }
            
            
            ?>
            <?php 
            if($i==8){
                break;
            }
            }
            
            ?>  
        </div>

        <h2 class="curved-title">Coffee Shops</h2>
         
        <hr/> 
        <div class="row mb-4">
        <?php
        $total_records_query = "SELECT COUNT(*) FROM restaurant where type='Coffee & Desserts'";
        $total_records_result = mysqli_query($con, $total_records_query);
        $total_records = mysqli_fetch_array($total_records_result)[0];


        $query = "SELECT * FROM restaurant where type='Coffee & Desserts'";
        $query_run = mysqli_query($con, $query);



        for($i=1;$i<=$total_records;$i++){
            $row = mysqli_fetch_array(result: $query_run);
        ?>

            <div class="col-md-3">
                <div class="card">
                    <img src="images/<?php echo $row["id"] ?>.png" class="card-img-top" alt="Restaurant 1">
                    <div class="card-body">
                        <h5 class="card-title"><a href="resturantmenu.php?id=<?php echo $row['id'] ?>"> <?php echo $row["name"]; ?> </a></h5>
                        <p class="card-text"><?php echo $row["description"]; ?></p>
                    </div>
                </div>
            </div>
            <?php 
            if($i%4==0){
                ?>
                <p></p>

<?php   
            }
            
            
            ?>
            <?php 
            if($i==8){
                break;
            }
            }
            
            ?>  
        </div>

    </div>
 