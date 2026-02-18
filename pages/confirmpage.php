<?php
session_start();

function getImage($selection, $category) {
    $images = [
        'burger' => [
            'inferno-blaze' => '../images/burger1.png',
            'classic-royale' => '../images/burger3.png',
            'truffle-bliss' => '../images/burger2.png',
        ],
        'drink' => [
            'coke' => '../images/drink1.png',
            'fanta' => '../images/drink2.png',
            'sprite' => '../images/drink3.png',
        ],
        'side' => [
            'fries' => '../images/side1.png',
            'bites' => '../images/side2.png',
            'salad' => '../images/side3.png',
        ],
        'dessert' => [
            'choco-bliss' => '../images/dessert1.png',
            'vanilla-dream-sundae' => '../images/dessert2.png',
            'berry-delight' => '../images/dessert3.png',
        ],
    ];
    return isset($images[$category][$selection]) ? $images[$category][$selection] : '../images/default.png'; 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=z, initial-scale=1.0">
    <title>Food Express - Confirmation</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <div class="header">
        <h1>Food Express</h1>
    </div>

    <div class="nav">
        <a href="burgers.php">Burgers</a>
        <a href="drinks.php">Drinks</a>
        <a href="sides.php">Sides</a>
        <a href="desserts.php">Desserts</a>
        <a href="../index.php">Start New Order</a>
    </div> 

    <div class="content">
        <h2>Your Selection</h2>
        <div class="selection">
            <div class="item">
                <img src="<?php echo getImage($_SESSION['burger'] ?? '', 'burger'); ?>" alt="burger" style="width: 20vw;">
                <p><strong>Burger:</strong> <?php echo htmlspecialchars($_SESSION['burger'] ?? 'Not chosen'); ?></p>
            </div>
            
            <div class="item">
                <img src="<?php echo getImage($_SESSION['drink'] ?? '', 'drink'); ?>" alt="Drink" style="width: 20vw;">
                <p><strong>Drink:</strong> <?php echo htmlspecialchars($_SESSION['drink'] ?? 'Not chosen'); ?></p>
            </div>

            <div class="item">
                <img src="<?php echo getImage($_SESSION['side'] ?? '', 'side'); ?>" alt="Side" style="width: 20vw;">
                <p><strong>Side:</strong> <?php echo htmlspecialchars($_SESSION['side'] ?? 'Not chosen'); ?></p>
            </div>

            <div class="item">
                <img src="<?php echo getImage($_SESSION['dessert'] ?? '', 'dessert'); ?>" alt="Dessert" style="width: 20vw;">
                <p><strong>Dessert:</strong> <?php echo htmlspecialchars($_SESSION['dessert'] ?? 'Not chosen'); ?></p>
            </div>
        </div>
    </div>

    <div class="footer">
        Food Express
    </div>
    
</body>
</html>
