<?php
session_start();
require '../conn.php';

// Define variables for pagination
$limit = 20; // Records per page
$page = isset($_GET['page']) ? $_GET['page'] : 1;

// Calculate record offset based on page number
$offset = ($page - 1) * $limit;

$query = "SELECT * FROM user LIMIT $limit OFFSET $offset";
$query_run = mysqli_query($con, $query);

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">   

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>CRUD</title>
</head>
<body>

    <div class="container mt-4">

        <?php include('message.php'); ?>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">   
                        <h4>User Details
                            <a href="create.php" class="btn btn-primary float-end">Add</a>
                        </h4>
                    </div>
                    <div class="card-body">

                        <table class="table table-bordered table-striped">   
                            <thead>
                                <tr>
                                    <th width="10%">User ID</th>
                                    <th width="25%">First Name</th>
                                    <th width="25%">Last Name</th>   
                                    <th width="20%">Email</th>   
                                    <th width="20%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (mysqli_num_rows($query_run) > 0) {
                                    foreach ($query_run as $record) {
                                        ?>
                                        <tr>
                                            <td><?= $record['id']; ?></td>
                                            <td><?= $record['Firstname']; ?></td>
                                            <td><?= $record['lastname']; ?></td>
                                            <td><?= $record['email']; ?></td>
                                            <td>
                                                <a href="view.php?id=<?= $record['id']; ?>" class="btn btn-info btn-sm">View</a>
                                                <a href="edit.php?id=<?= $record['id']; ?>" class="btn btn-success btn-sm">Edit</a>
                                                <form action="code.php" method="POST" class="d-inline">
                                                    <button type="submit" name="delete" value="<?= $record['id']; ?>" class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                } else {
                                    echo "<h5> No Record Found </h5>";
                                }
                                ?>
                            </tbody>
                        </table>

                        <?php
                        // Get total number of records
                        $total_records_query = "SELECT COUNT(*) FROM user";
                        $total_records_result = mysqli_query($con, $total_records_query);
                        $total_records = mysqli_fetch_array($total_records_result)[0];

                        // Calculate total number of pages
                        $total_pages = ceil($total_records / $limit);

                        // Generate pagination links
                        if ($total_pages > 1) {
                            echo '<nav aria-label="Page navigation example">';
                            echo '<ul class="pagination justify-content-center">';

                            // Previous page link
                            if ($page > 1) {
                                echo '<li class="page-item"><a class="page-link" href="?page=' . ($page - 1) . '">Previous</a></li>';
                            }

                            // Loop through page numbers
                            for ($i = 1; $i <= $total_pages; $i++) {
                                $active_class = ($i == $page) ? 'active' : '';
                                echo '<li class="page-item ' . $active_class . '"><a class="page-link" href="?page=' . $i . '">' . $i . '</a></li>';
                            }

                            // Next page link
                            if ($page < $total_pages) {
                                echo '<li class="page-item"><a class="page-link" href="?page=' . ($page + 1) . '">Next</a></li>'; 
                            }

                            echo '</ul>';
                            echo '</nav>';
                        }
                        ?>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

</body>   

</html>