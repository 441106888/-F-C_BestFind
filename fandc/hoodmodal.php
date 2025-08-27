<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Neighborhood Selector</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .selected {
            background-color: #007bff; /* Bootstrap primary color */
            color: white;
        }
    </style>
</head>
<body>
    <!-- Modal -->
    <div class="modal fade" id="neighborhoodModal" tabindex="-1" role="dialog" aria-labelledby="neighborhoodModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="neighborhoodModalLabel">Select a Neighborhood</h5>
                </div>
                <div class="modal-body">
                    <ul class="list-group" id="neighborhoodList">
                        <?php
                        // Check if the session variable exists
                        if (isset($_SESSION['hood_name'])) {
                            // Session exists, do not show modal
                            echo '<script>window.onload = function() { $("#neighborhoodModal").modal("hide"); }</script>';
                        } else {
                            // Fetch neighborhoods
                            $sql = "SELECT id, name FROM hoods";
                            $result = $con->query($sql);

                            if ($result && $result->num_rows > 0) {
                                // Output data of each row
                                while ($row = $result->fetch_assoc()) {
                                    echo '<li class="list-group-item" data-id="' . $row['id'] . '">' . htmlspecialchars($row['name']) . '</li>';
                                }
                            } else {
                                echo '<li class="list-group-item">No neighborhoods found.</li>';
                            }
                        }
                        ?>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="modalCloseButton" style="display: none;">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function() {
            // Show modal on page load only if session doesn't exist
            <?php if (!isset($_SESSION['hood_name'])): ?>
                $('#neighborhoodModal').modal('show');
            <?php endif; ?>

            let isSelected = false; // Track if a neighborhood is selected

            // Handle neighborhood selection
            $('#neighborhoodList').on('click', '.list-group-item', function() {
                // Remove 'selected' class from all items
                $('.list-group-item').removeClass('selected');
                
                // Add 'selected' class to the clicked item
                $(this).addClass('selected');

                var hoodId = $(this).data('id');
                var hoodName = $(this).text();
                
                isSelected = true; // Mark as selected

                // AJAX request to save the hood in session variable
                $.post('save_hood.php', { id: hoodId, name: hoodName }, function(response) {
                    // Close the modal
                    $('#neighborhoodModal').modal('hide');
                });
            });

            // Prevent closing the modal unless a hood is selected
            $('#neighborhoodModal').modal({
                backdrop: 'static',
                keyboard: false
            });

            // Intercept the modal close event
            $('#neighborhoodModal').on('hide.bs.modal', function (e) {
                if (!isSelected) {
                    e.preventDefault(); // Prevent closing the modal
                }
            });

            // Allow modal to be closed by double-clicking anywhere in the modal
            $('#neighborhoodModal').on('dblclick', function () {
                if (isSelected) {
                    $('#neighborhoodModal').modal('hide'); // Close the modal if a hood is selected
                }
            });
        });
    </script>
</body>
</html>