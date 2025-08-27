<!----------------------------------------------- Start Footer ----------------------------------------------->
	<!-- Remove the container if you want to extend the Footer to full width. -->
  <!-- Footer -->
  <footer
          class="text-center text-lg-start text-dark"
          style="background-color: #ECEFF1"
          >
    <!-- Section: Social media -->
    <section
             class="d-flex justify-content-between p-4 text-white bg-success"
             style="background-color: #21D192"
             >
      <!-- Left -->
      <div class="me-5">
        <span>Get connected with us on social networks:</span>
      </div>
      <!-- Left -->

      <!-- Right -->
      <div>
        <a href="" class="text-white me-4"><i class="fab fa-facebook-f"></i></a>
        <a href="" class="text-white me-4">
          <i class="fab fa-twitter"></i></a>
        <a href="" class="text-white me-4">
          <i class="fab fa-google"></i></a>
        <a href="" class="text-white me-4"><i class="fab fa-instagram"></i></a>
        <a href="" class="text-white me-4">
          <i class="fab fa-linkedin"></i></a>
        <a href="" class="text-white me-4">
          <i class="fab fa-github"></i>
        </a>
      </div>
      <!-- Right -->
    </section>
    <!-- Section: Social media -->

    <!-- Section: Links  -->
    <section class="">
      <div class="container text-center text-md-start mt-5">
        <!-- Grid row -->
        <div class="row mt-3">
          <!-- Grid column -->
          <div class="col-md-3 col-lg-4 col-xl-3 mx-auto mb-4">
            <!-- Content -->
            <h6 class="text-uppercase fw-bold">Food & Coffey Delivery</h6>
            <hr
                class="mb-4 mt-0 d-inline-block mx-auto"
                style="width: 60px; background-color: #7c4dff; height: 2px"
                />
            <p class="text-justify">
               
              Food & Coffe Delivery Apllication is a project that Intended to surve Kingdom of saud arabia people who use mobile applications to deliver food and coffe to thier locations around the kingdom.
            </p>
          </div>
          <!-- Grid column -->

          <!-- Grid column -->
          <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mb-4">
            <!-- Links -->
            <h6 class="text-uppercase fw-bold">Resturants</h6>
            <hr
                class="mb-4 mt-0 d-inline-block mx-auto"
                style="width: 60px; background-color: #7c4dff; height: 2px"
                />
                <?php
                
        $query = "SELECT * FROM restaurant where type='Fast Food'";
        $query_run = mysqli_query($con, $query);

        $counter=0;

        while( $row = mysqli_fetch_array(result: $query_run) ){
                if ($counter == 4){
                  break;
                }
                ?>
            
            <p>
              <a href="#!" class="text-dark"><?php echo $row["name"]?></a>
            </p>
            <?php
            $counter++;
        }
            ?>
          </div>
          <!-- Grid column -->

          <!-- Grid column -->
          <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mb-4">
            <!-- Links -->
            <h6 class="text-uppercase fw-bold">Coffeshops</h6>
            <hr
                class="mb-4 mt-0 d-inline-block mx-auto"
                style="width: 60px; background-color: #7c4dff; height: 2px"
                />
                <?php
                
                $query = "SELECT * FROM restaurant where type='Coffee & Desserts'";
                $query_run = mysqli_query($con, $query);
        
                $counter=0;
        
                while( $row = mysqli_fetch_array(result: $query_run) ){
                        if ($counter == 4){
                          break;
                        }
                        ?>
                    
                    <p>
                      <a href="#!" class="text-dark"><?php echo $row["name"]?></a>
                    </p>
                    <?php
                    $counter++;
                }
                    ?>
          </div>
          <!-- Grid column -->

          <!-- Grid column -->
          <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mb-md-0 mb-4">
            <!-- Links -->
            <h6 class="text-uppercase fw-bold">Contact</h6>
            <hr
                class="mb-4 mt-0 d-inline-block mx-auto"
                style="width: 60px; background-color: #7c4dff; height: 2px"
                />
            <p><i class="fas fa-home mr-3"></i> Riyadh , R 10012, KSA</p>
            <p><i class="fas fa-envelope mr-3"></i>  info@fandc.com</p>
            <p><i class="fas fa-phone mr-3"></i> + 966 1 234 567 88</p>
            <p><i class="fas fa-print mr-3"></i> + 966 1 234 567 89</p>
          </div>
          <!-- Grid column -->
        </div>
        <!-- Grid row -->
      </div>
    </section>
    <!-- Section: Links  -->

    <!-- Copyright -->
    <div
         class="text-center p-3"
         style="background-color: rgba(0, 0, 0, 0.2)"
         >
      © 2024 Copyright:
      <a class="text-dark" href="https://fandc.com/"
         >F&C Delivery</a
        >
    </div>
    <!-- Copyright -->
  </footer>
  <!-- Footer -->
 
<!-- End of .container -->
<!----------------------------------------------- End Footer ----------------------------------------------->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>