<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $_SESSION['side'] = $_POST['side'];
    header("Location: desserts.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=z, initial-scale=1.0">
     <title>Food Express</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <div class="header">
        <h1>Food Express</h1>
    </div>

    <div class="nav">
        <a href="burgers.php">Burgers  </a>
        <a href="drinks.php">Drinks  </a>
        <a href="sides.php">Sides  </a>
        <a href="desserts.php">Desserts  </a>
        <a href="confirmpage.php">Confirmation</a>
    </div> 
    
    
    <div class="content">
        Choose the side you like to make your meal even better!
    </div>


    <div class="burgers-">

    <form method="POST">
    <div>
        <img src="../images/side1.png" alt="fries" width="200">
        <label>
            <input type="radio" name="side" value="fries" required>
            <h2>Golden Fries</h2>
        </label>
        <p>Crispy and golden fries, lightly salted for the perfect crunch.</p>
    </div>

    <div>
        <img src="../images/side2.png" alt="bites" width="200">
        <label>
            <input type="radio" name="side" value="bites" required>
            <h2>Cheesy Bites</h2>
        </label>
        <p>Delicious bite-sized snacks filled with gooey melted cheese.</p>
    </div>

    <div>
        <img src="../images/side3.png" alt="salad" width="200">
        <label>
            <input type="radio" name="side" value="salad" required>
            <h2>Garden Salad</h2>
        </label>
        <p>A fresh mix of lettuce, tomatoes, cucumbers, and carrots with a light dressing.</p>
    </div>

    <div>
        <button type="submit">Next</button>
    </div>
</form>
    </div>



    <div class="footer">
        Food Express
    </div>
    
</body>
</html> 