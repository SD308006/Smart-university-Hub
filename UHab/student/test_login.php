<?php
// Only start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

echo "<h2>Session Debug Information:</h2>";
echo "<pre>";
echo "Session ID: " . session_id() . "\n";
echo "Session Status: " . session_status() . "\n";
echo "Login Status: " . (isset($_SESSION['login']) ? 'true' : 'false') . "\n";
if(isset($_SESSION['login'])) {
    echo "Login Value: " . ($_SESSION['login'] ? 'true' : 'false') . "\n";
}
echo "User Name: " . (isset($_SESSION['uName']) ? $_SESSION['uName'] : 'Not set') . "\n";
echo "User ID: " . (isset($_SESSION['uId']) ? $_SESSION['uId'] : 'Not set') . "\n";
echo "</pre>";

echo "<h2>All Session Variables:</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<h2>Test Links:</h2>";
echo "<a href='base.php'>Go to Base Page</a><br>";
echo "<a href='dashboard.php'>Go to Dashboard</a><br>";
echo "<a href='../logout.php'>Logout</a><br>";
?> 