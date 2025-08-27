<?php
// Database connection parameters

 require 'header.php';

// Query to find item names that appear less than twice
$query = "WITH DuplicateItems AS (
    SELECT 
        name, 
        appid,
        COUNT(*) AS item_count
    FROM 
        items
    GROUP BY 
        name, appid
    HAVING 
        COUNT(*) = 2
)
SELECT 
    i.*
FROM 
    items i
JOIN 
    DuplicateItems d ON i.name = d.name AND i.appid = d.appid";
$result = mysqli_query($con, $query);

// Check if there are names to delete
if (mysqli_num_rows($result) > 0) {
    $namesToDelete = [];

    // Fetch names to delete
    while ($row = mysqli_fetch_assoc($result)) {
        $namesToDelete[] = $row['name'];
    }

    // Prepare the delete statement
    $placeholders = implode(',', array_fill(0, count($namesToDelete), '?'));
    $deleteQuery = "DELETE FROM items WHERE name IN ($placeholders)";
    
    // Prepare the statement
    $stmt = mysqli_prepare($con, $deleteQuery);
    
    // Bind parameters dynamically
    mysqli_stmt_bind_param($stmt, str_repeat('s', count($namesToDelete)), ...$namesToDelete);
    
    // Execute the delete statement
    mysqli_stmt_execute($stmt);
    
    echo "Deleted items with names: " . implode(', ', $namesToDelete);
    
    // Close the statement
    mysqli_stmt_close($stmt);
} else {
    echo "No items to delete.";
}

// Close the connection
mysqli_close($con);
?>