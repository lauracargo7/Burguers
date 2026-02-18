<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $_SESSION['dessert'] = $_POST['dessert'];
    header("Location: confirmpage.php");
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
        Pick a dessert to finish your meal with a sweet treat!
    </div>


    <div class="burgers-">
    <form method="POST">
    <div>
        <img src="../images/dessert1.png" alt="chococake" style="width: 20vw;">
        <label>
            <input type="radio" name="dessert" value="choco-bliss-cake" required>
            <h2>Choco Bliss Cake</h2>
        </label>
        <p>A rich chocolate cake with a creamy frosting for chocolate lovers.</p>
    </div>

    <div>
        <img src="../images/dessert2.png" alt="vanilla-sundae" style="width: 16vw;">
        <label>
            <input type="radio" name="dessert" value="vanilla-dream-sundae" required>
            <h2>Vanilla Dream Sundae</h2>
        </label>
        <p>Smooth vanilla ice cream topped with caramel sauce and sprinkles.</p>
    </div>

    <div>
        <img src="../images/dessert3.png" alt="berrytart" style="width: 18vw;">
        <label>
            <input type="radio" name="dessert" value="berry-delight-tart" required>
            <h2>Berry Delight Tart</h2>
        </label>
        <p>A flaky tart filled with fresh berries and a hint of sweet cream.</p>
    </div>

    <button type="submit">Next</button>
</form>
    </div>



    <div class="footer">
        Food Express
    </div>
    
</body>
</html>