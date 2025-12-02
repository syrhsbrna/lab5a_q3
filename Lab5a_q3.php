<!DOCTYPE html>
<html lang="en">
<head>
    <title>LAB 5A Q3</title>
</head>
<body>

    <?php
    function calculateArea($width, $height) {
      
        $area = $width * $height;
        return $area;
    }

    $rect_width = 4;
    $rect_height = 2;

    $result_area = calculateArea($rect_width, $rect_height);

    echo "The area of a rectangle with a width of $rect_width and $rect_height is $result_area";
    ?>

</body>
</html>



