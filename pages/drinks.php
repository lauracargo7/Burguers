<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $_SESSION['drink'] = $_POST['drink'];
    header("Location: sides.php");
    exit;}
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
        <a href=""></a>
    </div> 
    
    
    <div class="content">
    Pick the drink you like best and enjoy your meal!
    </div>


    <div class="burgers-">

    <form method="POST">
    <div>
        <img src="../images/drink1.png" alt="Coke" style="width: 13vw;">
        <label>
            <input type="radio" name="drink" value="coke" required>
            <h2>Coke</h2>
        </label>
        <p>Classic Coca-Cola for a refreshing experience.</p>
    </div>

    <div>
        <img src="../images/drink2.png" alt="Fanta" style="width: 18vw;">
        <label>
            <input type="radio" name="drink" value="fanta" required>
            <h2>Fanta</h2>
        </label>
        <p>Sweet and fruity orange soda, perfect for any meal.</p>
    </div>

    <div>
        <img src="../images/drink3.png" alt="Sprite" style="width: 8vw;">
        <label>
            <input type="radio" name="drink" value="sprite" required>
            <h2>Sprite</h2>
        </label>
        <p>Crisp and clean lemon-lime flavor to quench your thirst.</p>
    </div>

    <button type="submit">Next</button>
</form>
    </div>



    <div class="footer">
        Food Express
    </div>
    
</body>
</html>