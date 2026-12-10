<!-- own code -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Insert Element into Array</title>
</head>
<body>

    <h2>Insert Element into an Array</h2>

    <?php

    // Original array
    $arr = array(10, 20, 30, 40, 50);

    echo "Original Array: ";
    print_r($arr);

    // New element and position
    $element = 25;
    $position = 2;

    // Insert element at specified position
    array_splice($arr, $position, 0, $element);

    echo "<br><br>New Array: ";
    print_r($arr);

    ?>

</body>
</html>
