<!-- own code -->


<?php
try {
    $a = 10;
    $b = 0;

    if ($b == 0) {
        throw new Exception("Division by zero is not allowed");
    }

    $result = $a / $b;
    echo "Result: " . $result;
}
catch (Exception $e) {
    echo "Exception caught: " . $e->getMessage();
}
?>
