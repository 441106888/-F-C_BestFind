
<?php
require 'header_nav.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
if (!isset($_SESSION['locations'])) {
    header("Location: locations.php");
}
?>

<div class="container-fluid">
    <div class="row">
          <!------------------------------------------------- Menu Start -->
         <?php
 
 require 'sidemenu.php';
 ?>
         
          <!------------------------------------------------ Menu End -->    
         
        <div class="col-md-10 border-green p-3">
        <?php
 
 require 'items.php';
 ?> 
        </div>
    </div>
</div>
 
	
	<!----------------------------------------------- End Contens ----------------------------------------------->
    <?php
 
require 'footer_nav.php';
?>