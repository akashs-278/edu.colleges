<!-- own code -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reverse and Sum of Digits</title>
</head>
<body>

        <h2>Reverse a Number and Sum of Digits</h2>

        <form method="POST">
            Enter a number:
            <input type="number" name="num" min="0" required>
            <button type="submit" name="check">Check</button>
        </form>

        <?php
        if (isset($_POST['check'])) {

            $num = (int)$_POST['num'];
            $rev = 0;
            $sum = 0;

            $temp = $num;

            while ($num > 0) {

                $digit = $num % 10;

                // Reverse the number
                $rev = ($rev * 10) + $digit;

                // Sum of digits
                $sum = $sum + $digit;

                // Remove last digit
                $num = (int)($num / 10);
            }

            echo "<h3>Original number: $temp</h3>";
            echo "<h3>Reversed number: $rev</h3>";
            echo "<h3>Sum of digits: $sum</h3>";
        }
        ?>

</body>
</html>
