<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $_SESSION['burger'] = $_POST['burger'];  
    header("Location: drinks.php");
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
        <a href=""></a>
    </div> 
    
    
    <div class="content">
        Craving the ultimate burger experience? Choose from our handcrafted, flavor-packed burgers made to satisfy every appetite. Your perfect bite starts here!
    </div>

    <div class="burgers-">

    <form method="POST">
    <div>
        <img src="../images/burger1.png" alt="burger-inferno-blaze" style="width: 20vw;">
        <label>
            <input type="radio" name="burger" value="inferno-blaze" required> 
            <h2>Inferno Blaze</h2>
        </label>
        <p>A fiery delight with a juicy beef patty, spicy jalapeños, smoky chipotle mayo, and melted pepper jack cheese, served on a toasted brioche bun.</p>
    </div>

    <div>
        <img src="../images/burger3.png" alt="burger-royale" style="width: 16vw;">
        <label>
            <input type="radio" name="burger" value="classic-royale" required>
            <h2>Classic Royale</h2>
        </label>
        <p>The timeless favorite: a perfectly grilled beef patty, crisp lettuce, fresh tomato, cheddar cheese, and our signature sauce on a sesame seed bun.</p>
    </div>

    <div>
        <img src="../images/burger2.png" alt="burger-truffle-bliss" style="width: 18vw;">
        <label>
            <input type="radio" name="burger" value="truffle-bliss" required>
            <h2>Truffle Bliss</h2>
        </label>
        <p>An indulgent twist with a beef patty, caramelized onions, truffle aioli, wild mushrooms, and Swiss cheese, all nestled in a soft potato bun.</p>
    </div>

    <button type="submit">Next</button>
</form>

    </div>

    <div class="footer">
        Food Express
    </div>
    
</body>
</html>
