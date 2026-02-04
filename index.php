<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
   
<?php 
$result = "";
if(isset($_POST['calculate'])){
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $operator = $_POST['operator'];

    if ($operator == "+"){
        $result = $num1 + $num2;
    } elseif($operator == "-"){
        $result = $num1 - $num2;
    } elseif($operator == "*"){
        $result = $num1 * $num2;
    } elseif($operator == "/"){
        if($num2 == 0){
            $result = "cannot divided by zero!";
        } else{
            $result = $num1 / $num2 ;
        }
    }
    elseif($operator="none"){
        $result = "please select operator";
    }
}
?>
<div class="calculator-box">
    <h2>Simple PHP Calculator</h2>
        <form method ="post">
    <input type="number" name="num1" placeholder=" First Number" required>
    <select name="operator" id="">
        <option value="none">None</option>
        <option value="+">+</option>
        <option value="-">-</option>
        <option value="*">*</option>
        <option value="/">/</option>
        
    </select>
    <input type="number" name="num2" placeholder=" Second Number" required>
    <button type="submit" name="calculate">Submit</button> 

        <div class="result">
            <h3> Result :<?php echo $result; ?>    </h3>
        </div>
    </form>
</div>
 
</body>
</html>