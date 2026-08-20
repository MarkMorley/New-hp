<?php
//Variables 

$my_first_variable = 0;

$x = 5;

$firstname = "Mark";
$lastname = "Morley";

$fullName = $firstname . " " . $lastname;//Mark Morley

echo $fullName;


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My First Php Project</title>
</head>
<body>
    <h1>Welcome</h1>
        <?php
            $name = "Markileleo Morley";
            $age = 21;
             $course = "Information Technology";
            $location = "Saraburi, Thailand";
            $hobby = "Playing basketball, gaming, drawing, and watching anime";
            $goal = "To become a programmer and eventually own my own company";
        ?>

<div class="profile">
    <h1>My Profile</h1>

    <h2><?php echo $name; ?></h2>

    <p><strong>🎂 Age:</strong> <?php echo $age; ?></p>

    <p><strong>📚 Course:</strong> <?php echo $course; ?></p>

    <p><strong>📍 Location:</strong> <?php echo $location; ?></p>

    <p><strong>🎮 Hobbies:</strong> <?php echo $hobby; ?></p>

    <p><strong>💻 Career Goal:</strong> <?php echo $goal; ?></p>
    <p><strong>📍 Location:</strong> <?php echo $location; ?></p>
</div>
</body>
<style>
    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #FFF3E0, #E8F5E9, #EDE7F6);
        margin: 0;
        padding: 40px;
        color: #333;
    }

    .profile {
        width: 500px;
        margin: 40px auto;
        padding: 35px;
        background-color: #FFFFFF;
        border-radius: 20px;
        text-align: center;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        border-top: 8px solid #FF9800;
    }

    .profile h1 {
        color: #7B1FA2;
        font-size: 32px;
        margin-bottom: 10px;
    }

    .profile h2 {
        color: #00897B;
        font-size: 26px;
        margin-bottom: 25px;
    }

    .profile p {
        text-align: left;
        font-size: 18px;
        padding: 12px 15px;
        margin: 10px 0;
        border-radius: 10px;
        background-color: #F5F5F5;
    }

    .profile p strong {
        color: #E65100;
    }

    .profile p:hover {
        background-color: #FFF3E0;
        transform: translateX(5px);
        transition: 0.3s ease;
    }

    .profile h1::after {
        content: " ✦";
        color: #FF9800;
    }
</style>
</html>