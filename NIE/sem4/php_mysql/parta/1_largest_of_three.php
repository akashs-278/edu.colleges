<!-- own code -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Largest of Three Numbers</title>
</head>

<body>
    <div class="largest">

            <h2>Largest of Three Numbers</h2>

            <form action="" method="POST">

                <label for="num1">Enter number 1:</label>
                <input type="number" name="num1" id="num1" required>
                <br><br>

                <label for="num2">Enter number 2:</label>
                <input type="number" name="num2" id="num2" required>
                <br><br>

                <label for="num3">Enter number 3:</label>
                <input type="number" name="num3" id="num3" required>
                <br><br>

                <button type="submit" name="check">Check</button>

            </form>

            <?php
            if (isset($_POST['check'])) {

                $num1 = $_POST['num1'];
                $num2 = $_POST['num2'];
                $num3 = $_POST['num3'];

                if ($num1 >= $num2 && $num1 >= $num3) {
                    $largest = $num1;
                }
                elseif ($num2 >= $num1 && $num2 >= $num3) {
                    $largest = $num2;
                }
                else {
                    $largest = $num3;
                }

                echo "<h3>Largest number is: $largest</h3>";
            }
            ?>

    </div>
</body>
</html>
