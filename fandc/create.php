 
    <div class="container">
    <div class="mt-4 p-5 bg-light  text-dark rounded border border-success">
      <h1>Why Regiseration with F&C ?</h1> 
      <p>Registeration allows customers to choose their
items from restaurants or cafes, and makes a comparison of their order among food and coffee delivery applications such as Jahez, HungerStation, etc. The application compares them based on
several factors, such as the expected delivery time and total amount of the order.</p> 
    <p>Lastly, the
application provides the search results and the best decision for the customer. Our application
project idea helps customers saves time, money, effort.</p>
    </div>
    <hr/>
        <?php include('admin/user/message.php'); ?>

        <div class="row">
        <div class="col-md-3">
        </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Welcome to F&C Regiseration 
                             
                        </h4>
                    </div>
                    <div class="card-body" id="passwordForm">
                        <form action="code.php" method="POST">

                            <div class="mb-3">
                                <label>First Name</label>
                                <input type="text" name="Firstname" class="form-control" minlength="4" required>
                            </div>
                            <div class="mb-3">
                                <label>Last Name</label>
                                <input type="text" name="lastname" class="form-control" minlength="4"  required>
                            </div>
                            <div class="mb-3">
                                <label>Phone Number</label>
                                <input type="number" name="phonenumber" class="form-control" minlength="10"  placeholder="Optional">
                            </div>
                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email"  name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Password
                                <span class="question-mark" data-toggle="tooltip" data-placement="right" 
                      title="Password must be at least 8 characters long, include at least one uppercase letter, one lowercase letter, one digit, and one special character.">
                    ?
                </span>
                                </label>
                                <input  type="password" name="password" id="password" class="form-control" pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$"
                                placeholder="" value="">
                            </div>
                            <div class="mb-3">
                                <label>confirm password:
                                </label>
                                <input  type="password" name="password" id="password" class="form-control" pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$"
                                placeholder="" value="">
                            </div>
                            <div class="mb-3">
                                 
                                <input type="hidden" name="role" value="user" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <button type="submit" name="save" class="btn btn-success">Resgier Now</button>
                                <button type="reset" name="reset" class="btn btn-success">Start Over</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(function () {
        $('[data-toggle="tooltip"]').tooltip(); // Initialize Bootstrap tooltips
    });
    document.getElementById('passwordForm').addEventListener('submit', function(event) {
        const passwordInput = document.getElementById('password');
        if (!passwordInput.checkValidity()) {
            event.preventDefault(); // Prevent form submission
            passwordInput.classList.add('is-invalid');
        } else {
            passwordInput.classList.remove('is-invalid');
            console.log('Form submitted successfully!'); // Log message instead of alert
        }
    });
</script>