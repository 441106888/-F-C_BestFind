<?php
session_start();
?>

<?php if (isset($_SESSION['locations'])): ?>
    <div class="alert alert-info">
        <a href="index.php">Home</a> || Currently Selected Hood: <strong><?php echo htmlspecialchars($_SESSION['locations']); ?></strong>
    </div>
<?php endif; ?>
<?php
// Database connection
include("admin/conn.php");

// Fetch hoods where cityid = 1
$sql = "SELECT id, name FROM hoods WHERE cityid = 1";
$result = $con->query($sql);

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['hood'])) {
    // Store selected hood in session
    $_SESSION['locations'] = $_POST['hood'];
    // Redirect to avoid resubmission
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Close the database connection
$con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Select Hood</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .hood-card {
            border-radius: 15px;
            border: 2px solid #28a745; /* Bootstrap success color */
            background-color: #f8f9fa; /* Light background color */
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s, background-color 0.2s;
            padding: 20px; /* Add padding for better spacing */
            text-align: center; /* Center the text */
        }
        .hood-card:hover {
            background-color: #c3e6cb; /* Light green on hover */
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.5); /* Add a shadow on hover */
        }
        .hood-card.selected {
            background-color: #155724; /* Dark green for selected */
            color: white; /* Change text color for contrast */
            border-color: #1e7e34; /* Darker border for selected */
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2>Select a Hood</h2>
    <div class="row">
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="col-md-3 mb-4">
                    <div class="card hood-card <?php echo (isset($_SESSION['locations']) && $_SESSION['locations'] === $row['name']) ? 'selected' : ''; ?>" onclick="selectHood('<?php echo $row['name']; ?>', this)">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $row['name']; ?></h5>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-warning">No hoods found.</div>
            </div>
        <?php endif; ?>
    </div>

    <form id="hoodForm" method="post" class="mt-4" style="display: none;">
        <input type="hidden" id="hood" name="hood">
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
    function selectHood(hoodName, element) {
        // Set selected value
        document.getElementById('hood').value = hoodName;

        // Remove 'selected' class from all hoods
        const cards = document.querySelectorAll('.hood-card');
        cards.forEach(card => card.classList.remove('selected'));

        // Add 'selected' class to the clicked hood
        element.classList.add('selected');

        // Submit the form
        document.getElementById('hoodForm').submit();
    }
</script>
</body>
</html>