 <?php
$servername = "sql203.infinityfree.com";   // Database host
$username   = "if0_39961805";        // Default username in XAMPP/WAMP
$password   = "sujeet10102005";            // Default password is empty in XAMPP/WAMP
$database   = "if0_39961805_wm";          // Database name from your SQL file

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 
// echo "Connected successfully"; // Uncomment to check connection
?>
