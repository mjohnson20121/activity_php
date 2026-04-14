<!DOCTYPE html>
<html lang="en"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exploring WordpPress Customization</title>
</head>
<body>
    <h1>Exploring WordPress Customization</h1>
    <p>Michael Johnson</p>
    <p>04/11/2026</p>
    <?php 
			// integer variables
			$integer1 = 22;
			
			// string variables
			$string1 = "This is the price of the item: ";
			
			// float variables
			$float1 = 2.99;
			
			// a boolean variable
			$bool1 = true;

            function returnItemPrice($string1, $float1)
				{
				    echo "<h2>" . $string1 . "$" . $float1 . "</h2>";
				}

            returnItemPrice($string1, $float1);
   ?>
</body>
</html>