<!-- own code -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Date and Time Functions</title>
</head>
<body>

    <h2>PHP Date and Time Functions</h2>

    <?php

    echo "1. date() : " . date("d-m-Y");
    echo "<br>2. time() : " . time();
    echo "<br>3. Current Time : " . date("h:i:s A");
    $info = getdate();
    echo "<br>4. getdate() : ";
    echo $info['mday'] . "-" . $info['mon'] . "-" . $info['year'];
    echo "<br>5. checkdate() : ";
    if (checkdate(12, 11, 2026)) {
        echo "Valid Date";
    }
    else {
        echo "Invalid Date";
    }
    $timestamp = mktime(10, 30, 0, 12, 11, 2026);
    echo "<br>6. mktime() : " . date("d-m-Y h:i:s A", $timestamp);
    echo "<br>7. date_default_timezone_get() : ";
    echo date_default_timezone_get();

    ?>

</body>
</html>
