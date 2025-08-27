<?php
 
require '../conn.php';

include '../headeradmin_nav.php';
// Define variables for pagination
$limit = 20; // Records per page
$page = isset($_GET['page']) ? $_GET['page'] : 1;

// Calculate record offset based on page number
$offset = ($page - 1) * $limit;

$query = "SELECT * FROM hoods LIMIT $limit OFFSET $offset";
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
                        <h4>Details
                            <a href="#" class="btn btn-primary float-end" data-bs-toggle="modal" data-bs-target="#addRecordModal">Add</a>
                        </h4>
                    </div>
                    <div class="card-body">

                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th width="10%">ID</th>
                                    <th width="60%">Name</th>
                                    <th width="15%">City</th>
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
                                            <td><?= $record['name']; ?></td>
                                            <td>
                                                <?php
                                                $sql = "SELECT * FROM city WHERE id = " . $record['cityid'];
                                                $result = mysqli_query($con, $sql); 
                                                $row = mysqli_fetch_assoc($result);
                                                echo $row["name"];
                                                ?>
                                            </td>
                                            <td>
                                                <a href="view.php?id=<?= $record['id']; ?>" class="btn btn-info btn-sm">View</a>
                                                <a href="edit.php?id=<?= $record['id']; ?>" class="btn btn-success btn-sm">Edit</a>
                                                <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal" data-id="<?= $record['id']; ?>">Delete</button>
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
                        $total_records_query = "SELECT COUNT(*) FROM hoods";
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

    <!-- Confirmation Modal -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmDeleteModalLabel">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this record?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteForm" action="code.php" method="POST">
                        <input type="hidden" name="delete" id="deleteId" value="">
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Record Modal -->
    <div class="modal fade" id="addRecordModal" tabindex="-1" aria-labelledby="addRecordModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addRecordModalLabel">Add New Record</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="code.php" method="POST">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="cityid" class="form-label">City ID</label>
                            <input type="number" name="cityid" class="form-control" required>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" name="add" class="btn btn-primary">Add Record</button>
                        </div>
                    </form>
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
<?php

include '../footeradmin.php';
?>