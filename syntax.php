<?php

// This is a single-line comment

/* This is a
multi-line
comment */


// Data types
$int_x = 20;
$float_x = 3.14;
$string_x = "USA";
$bool_x = true;
$array_x = array("one","two","three");
$null_x = NULL;
define("CONSTANT_NAME", "Constant Value");




class Dog_Object {
  public $name;
  public $breed;
  public $color;
  public function __construct($name, $breed, $color) {
    $this->name = $name;
    $this->breed = $breed;
    $this->color = $color;
  }

  public function identify() {
    return "My name is " . $this->name . ". I am a  " . $this->breed . " with a " . $this->color . " coat";
  }
}

$fido = new Dog_Object("Fido", "Golden Retriever", "yellow");



// Data Type Casting
$cast_x = 30;
$casted_x = (string) $cast_x;







?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Syntax</title>
</head>
<body>

<?php

// Data Type Output
echo "<h1>Data Types</h1>";
echo "<br>";
echo 'Int: ' . $int_x;
echo '<br>';
echo 'Type: ' . gettype($int_x);
echo '<br>';
echo 'Constant: ' . CONSTANT_NAME;
echo '<br>';
echo 'Float: ' . $float_x;
echo '<br>';
echo 'String: ' . $string_x;
echo '<br>';
echo 'Boolean: ' . $bool_x;
echo '<br>';
echo 'Array (First Element): ' . $array_x[0];
echo '<br>';
echo 'Object: ' . $fido->identify();
echo '<br>';
echo 'Casted: ' . $casted_x;
echo '<br>';


// String Methods
echo "<h1>String Methods</h1>";
echo strlen("Hello world!");
echo '<br>';
echo str_word_count("Hello world!");
echo '<br>';
echo str_contains("I love PHP", "love");
echo '<br>';
echo str_replace("world", "PHP", "Hello world!");
echo '<br>';
echo strtolower("HELLO");
echo '<br>';
echo "Hello" . " " . "world!";
echo '<br>';


// Aray Methods
echo "<h1>Array Methods</h1>";
echo '<br>';
echo implode(", ", $array_x);
echo '<br>';
echo count($array_x);
echo '<br>';
echo in_array("two", $array_x);
echo '<br>';
array_push($array_x, "four");
echo implode(", ", $array_x);
echo '<br>';
echo array_pop($array_x);
echo implode(", ", $array_x);
echo '<br>';
echo array_shift($array_x);
echo implode(", ", $array_x);
echo '<br>';
echo array_unshift($array_x, "zero");
echo implode(", ", $array_x);
echo '<br>';
echo array_search("two", $array_x);
echo '<br>';


// Math 
echo "<h1>Math Functions</h1>";
echo abs(-5);
echo '<br>';
echo pow(2, 3);
echo '<br>';
echo sqrt(16);
echo '<br>';
echo round(3.14);
echo '<br>';
echo rand(1, 100);
echo '<br>';
echo min(1, 2, 3);
echo '<br>';
echo max(1, 2, 3);
echo '<br>';
echo 1 +1;
echo '<br>';
echo 5 - 2;
echo '<br>';
echo 3 * 4;
echo '<br>';
echo 10 / 2;
echo '<br>';
echo 10 % 3;
echo '<br>';
echo 2 ** 3;
echo '<br>';


// Conditional Statements
echo "<h1>Conditional Statements</h1>";
if ($int_x > 10) {
    echo "x is greater than 10";
    echo '<br>';
} elseif ($int_x == 10) {
    echo "x is equal to 10";
    echo '<br>';
} else {
    echo "x is less than 10";
    echo '<br>';
}

if ($string_x == "USA" && $bool_x == true) {
    echo "I am in the USA";
     echo '<br>';
} else {
    echo "I am not in the USA";
     echo '<br>';
}

switch ($string_x) {
    case "USA":
        echo "I am in the USA";
         echo '<br>';
        break;
    case "Canada":
        echo "I am in Canada";
         echo '<br>';
        break;
    default:
        echo "I am not in the USA or Canada";
         echo '<br>';
}



$result = match ($string_x) {
    "USA" => "I am in the USA",
    "Canada" => "I am in Canada",
    default => "I am not in the USA or Canada",
};

echo $result;



// Loops
echo "<h1>Loops</h1>";
for ($i = 0; $i < 5; $i++) {
    echo $i;
    echo '<br>';
}

foreach ($array_x as $value) {
    echo $value;
    echo '<br>';
}

while ($int_x > 0) {
    echo $int_x;
    echo '<br>';
    $int_x--;
}



// Functions
echo "<h1>Functions</h1>";
function greet($name) {
    return "Hello, " . $name . "!";
}

echo greet("Jim");




?>

    
</body>
</html>