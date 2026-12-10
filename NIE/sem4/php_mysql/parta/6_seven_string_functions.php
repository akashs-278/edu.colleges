<!-- own code -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Seven String Functions</title>
</head>
<body>

    <h2>PHP String Functions</h2>

    <?php

    $str = "Hello World!";

    echo "Original String : $str";
    echo "<br>1. strlen() : " . strlen($str);
    echo "<br>2. str_word_count() : " . str_word_count($str);
    echo "<br>3. strrev() : " . strrev($str);
    echo "<br>4. strtoupper() : " . strtoupper($str);
    echo "<br>5. strtolower() : " . strtolower($str);
    echo "<br>6. str_replace() : " . str_replace("World", "PHP", $str);
    echo "<br>7. strpos() : " . strpos($str, "World");

    ?>

</body>
</html>
