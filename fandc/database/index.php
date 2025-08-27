<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "delivery";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Open the CSV file
if (($handle = fopen('Main_DB_Copy.csv', 'r')) !== FALSE) {
    // Read the header row
    $header = fgetcsv($handle);

    // Trim whitespace from headers and find the required columns
    $header = array_map('trim', $header);
    $nameIndex = array_search('Restaurant Name', $header);
    $typeIndex = array_search('Restaurant Type', $header);

    // Check if the required columns exist
    if ($nameIndex === false || $typeIndex === false) {
        die("Required columns not found in the CSV file.");
    }

    // Prepare SQL statement
    $sql = "INSERT INTO restaurant (name, type) VALUES (?, ?)";
    $stmt = mysqli_prepare($conn, $sql);

    // Bind parameters
    mysqli_stmt_bind_param($stmt, "ss", $name, $type);

    // Array to keep track of unique restaurant names
    $uniqueRestaurants = [];

    // Read each row of the CSV file
    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
        // Ensure the row has enough columns
        if (count($data) > max($nameIndex, $typeIndex)) {
            $name = trim($data[$nameIndex]); // Restaurant Name
            $type = trim($data[$typeIndex]); // Restaurant Type

            // Check for uniqueness
            if (!in_array($name, $uniqueRestaurants)) {
                $uniqueRestaurants[] = $name; // Add to unique list
                
                // Execute the prepared statement
                mysqli_stmt_execute($stmt);
            }
        }
    }

    // Close the prepared statement and file
    mysqli_stmt_close($stmt);
    fclose($handle);

    echo "Data transferred successfully!";
} else {
    echo "Error opening the file.";
}

// Close connection
mysqli_close($conn);
?>