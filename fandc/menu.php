         
        <div class="bg-success text-white sidebar" style="min-height: 100vh; width: 15%; padding: 20px;">
            <h2>Menu</h2>
            <a href="index.php" class="text-white text-decoration-none d-flex align-items-center p-2 rounded mb-2">
                <i class="fas fa-home me-2"></i> Home
            </a>
            <a href="about.php" class="text-white text-decoration-none d-flex align-items-center p-2 rounded mb-2">
                <i class="fas fa-info-circle me-2"></i> About Us
            </a>
            <a href="resturants.php" class="text-white text-decoration-none d-flex align-items-center p-2 rounded mb-2">
                <i class="fas fa-utensils me-2"></i> Restaurants
            </a>
            <a href="coffeshops.php" class="text-white text-decoration-none d-flex align-items-center p-2 rounded mb-2">
                <i class="fas fa-coffee me-2"></i> Coffeehouse
            </a>
            
            <a href="deliveryapps.php" class="text-white text-decoration-none d-flex align-items-center p-2 rounded mb-2">
                <i class="fas fa-bicycle me-2"></i> Delivery Apps
            </a>
            <a href="contact.php" class="text-white text-decoration-none d-flex align-items-center p-2 rounded mb-2">
                <i class="fas fa-envelope me-2"></i> Contact Us
            </a>
            <?php
                if (isset($_SESSION['role']) && $_SESSION['role']==2) {
                    
                
                ?>

            
            
            <a href="login.php" class="btn btn-success">
             <i class="fas fa-user-shield"></i> Dashboard
            </a>
               <?php
                }
               ?>     
        </div>
       