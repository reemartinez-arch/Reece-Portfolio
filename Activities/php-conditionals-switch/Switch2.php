<?php

$num1 = 20;
$num2 = 5;
$operator = "*";

switch ($operator) {
    case "+":
        $result = $num1 + $num2;
        break;
    case "-":
        $result = $num1 - $num2;
        break;
    case "*":
        $result = $num1 * $num2;
        break;
    case "/":
        if ($num2 != 0) {
            $result = $num1 / $num2;
        } else {
            echo "Cannot divide by zero.";
            exit;
        }
        break;
    default:
        echo "Invalid operator.";
        exit;
}

echo $num1 . " " . $operator . " " . $num2 . " = " . $result;

?>