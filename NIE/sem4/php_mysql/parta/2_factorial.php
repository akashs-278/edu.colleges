<!-- own code -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factorial</title>
</head>

<body>
    <div class="factorial">

            <h2>Factorial of a Number</h2>

            <form action="" method="post">
                <label for="number">Enter a number:</label>
                <input type="number" name="number" id="number">

                <button type="submit" name="find">Find</button>
            </form>

            <?php
            if (isset($_POST['find'])) {

                $number = $_POST['number'];

                $fact = 1;

                for ($i = 1; $i <= $number; $i++) {
                    $fact = $fact * $i;
                }

                echo "<h3>The Factorial of number $number is: $fact</h3>";
            }
            ?>

    </div>
</body>
</html>
