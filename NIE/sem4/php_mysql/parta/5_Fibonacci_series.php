<!-- own code -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fibonacci Series Using Recursion</title>
</head>
<body>

        <h2>Fibonacci Series Using Recursion</h2>

        <form method="POST">
            Enter number of terms:
            <input type="number" name="num" min="1" required>
            <br><br>

            <button type="submit" name="check">Generate</button>
        </form>

        <?php

        // Recursive function
        function fibonacci($n) {

            if ($n == 0) {
                return 0;
            }
            elseif ($n == 1) {
                return 1;
            }
            else {
                return fibonacci($n - 1) + fibonacci($n - 2);
            }

        }

        if (isset($_POST['check'])) {

            $num = (int)$_POST['num'];

            echo "<h3>Fibonacci Series:</h3>";

            for ($i = 0; $i < $num; $i++) {
                echo fibonacci($i) . " ";
            }

        }

        ?>

</body>
</html>
