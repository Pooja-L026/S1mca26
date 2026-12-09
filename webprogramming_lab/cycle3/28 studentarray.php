<!DOCTYPE html>
<html>
<head><title>Students</title></head>
<body>
    <?php
    $students = ["Pooja", "Nikhitha", "Devu", "Fatima", "Revathy"];

    echo "Original Array:<br>";
    print_r($students);
    echo "<br><br>";

    asort($students);
    echo "Ascending Order:<br>";
    print_r($students);
    echo "<br><br>";

    arsort($students);
    echo "Descending Order:<br>";
    print_r($students);
    ?>
</body>
</html>
