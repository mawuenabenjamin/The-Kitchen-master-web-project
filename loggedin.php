<?php
session_start();
include("connect.php");

if (!isset($_SESSION['cemail'])) {
    header('Location: registerandlogin.html'); // Redirect if not logged in
    exit;
}

$cemail = $_SESSION['cemail'];
$query = mysqli_query($conn, "SELECT * FROM users WHERE cemail='$cemail'");

if ($row = mysqli_fetch_assoc($query)) {
    $cname = $row['cname'];
    $cphoneNumber = $row['cphoneNumber'];
    $cemail = $row['cemail'];
    $cphoto = $row['cphoto']; // Assume you have a column for storing the photo path
} else {
    echo "User not found!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Page</title>
    <link rel="stylesheet" href="styles2.css">
</head>
<body>
    <header class="header">
        <img src="kitchenmasterlogo.png" class="logo" width="150px" alt="Kitchen Master Logo">
        <h1>KITCHEN MASTER CHOPS</h1>
        <div class="menu-icon" onclick="toggleNav()">
            <i class="fa-solid fa-bars"></i>
        </div>
    </header> 

    <div id="mySidebar" class="sidebar">
        <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
        <a href="#">Profile</a>
        <a href="#">Order History</a>
        <a href="#">Favorites</a>
        <a href="#">Contact</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="profile-container">
        <h2>My Profile</h2>
        <form method="post" action="update_profile.php" enctype="multipart/form-data">
            <div class="input">
                <label for="name">Full Name:</label>
                <input type="text" id="name" name="cname" value="<?php echo $cname; ?>" required>
            </div>
            <div class="input">
                <label for="phoneNumber">Phone Number:</label>
                <input type="tel" id="phoneNumber" name="cphoneNumber" value="<?php echo $cphoneNumber; ?>" required>
            </div>
            <div class="input">
                <label for="email">Email:</label>
                <input type="email" id="email" name="cemail" value="<?php echo $cemail; ?>" required>
            </div>
            <div class="input">
                <label for="profilePhoto">Profile Photo:</label>
                <input type="file" id="profilePhoto" name="cphoto">
                <?php if ($cphoto): ?>
                    <img src="<?php echo $cphoto; ?>" alt="Profile Photo" width="100">
                <?php endif; ?>
            </div>
            <input type="submit" value="Update Profile">
        </form>
    </div>

    <script>
        function toggleNav() {
            const sidebar = document.getElementById("mySidebar");
            if (sidebar.style.width === "250px") {
                sidebar.style.width = "0";
            } else {
                sidebar.style.width = "250px";
            }
        }
        function closeNav() {
            document.getElementById("mySidebar").style.width = "0";
        }
    </script>
</body>
</html>
