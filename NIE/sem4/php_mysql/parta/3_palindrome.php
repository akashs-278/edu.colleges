<!-- own code -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reverse and Palindrome</title>
</head>

<body>

        <h2>Reverse a Number and Check Palindrome</h2>

        <form method="POST">
            Enter a number:
            <input type="number" name="num" min="0" required>

            <button type="submit" name="check">Check</button>
        </form>

        <?php
        if (isset($_POST['check'])) {

            $num = (int) $_POST['num'];
            $temp = $num;
            $rev = 0;

            while ($num > 0) {

                $digit = $num % 10;
                $rev = ($rev * 10) + $digit;
                $num = (int) ($num / 10);

            }

            echo "<h3>Reversed number is: $rev</h3>";

            if ($temp == $rev) {
                echo "<h3>$temp is a Palindrome</h3>";
            }
            else {
                echo "<h3>$temp is Not a Palindrome</h3>";
            }
        }
        ?>

</body>
</html>
