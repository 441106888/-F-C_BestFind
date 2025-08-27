<?php
session_start();
require '../conn.php';

// Define variables for pagination
$limit = 20; // Records per page
$page = isset($_GET['page']) ? $_GET['page'] : 1;

// Calculate record offset based on page number
$offset = ($page - 1) * $limit;

// Query to select notifications
$query = "SELECT * FROM notification LIMIT $limit OFFSET $offset";
$query_run = mysqli_query($con, $query);

// Check for query execution error
if (!$query_run) {
    die("Error executing query: " . mysqli_error($con));
}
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
                        <h4>Notifications
                            <a href="create.php" class="btn btn-primary float-end">Add</a>
                        </h4>
                    </div>
                    <div class="card-body">

                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th width="10%">ID</th>
                                    <th width="45%">Message</th>
                                    <th width="10%">Date</th>
                                    <th width="10%">Time</th>
                                    <th width="10%">Seen</th>
                                    <th width="15%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (mysqli_num_rows($query_run) > 0) {
                                    foreach ($query_run as $record) {
                                        ?>
                                        <tr>
                                            <td><?= $record['id']; ?></td>
                                            <td><?= $record['message']; ?></td>
                                            <td><?= $record['date']; ?></td>
                                            <td><?= $record['time']; ?></td>
                                            <td><?= $record['seen'] ? 'Yes' : 'No'; ?></td>
                                            <td>
                                                <a href="view.php?id=<?= $record['id']; ?>" class="btn btn-info btn-sm">View</a>
                                                  </td>
                                        </tr>
                                        <?php
                                    }
                                } else {
                                    echo "<h5>No Record Found</h5>";
                                }
                                ?>
                            </tbody>
                        </table>

                        <?php
                        // Get total number of records
                        $total_records_query = "SELECT COUNT(*) FROM notification";
                        $total_records_result = mysqli_query($con, $total_records_query);

                        // Check for query execution error
                        if (!$total_records_result) {
                            die("Error executing query: " . mysqli_error($con));
                        }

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
    <script>
        // Set the ID of the record to be deleted
        const confirmDeleteModal = document.getElementById('confirmDeleteModal');
        confirmDeleteModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget; // Button that triggered the modal
            const id = button.getAttribute('data-id'); // Extract info from data-* attributes
            const deleteIdInput = document.getElementById('deleteId');
            deleteIdInput.value = id; // Update the hidden input field with the ID
        });
    </script>

</body>
</html>