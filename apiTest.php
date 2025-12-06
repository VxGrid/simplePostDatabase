<?php
//echo "This is just a drill<br><br>";
//var_dump($_POST); // this will show the contents of the POST parameters - used with form data
//var_dump($_GET); // this will show the contents of the GET parameters - localhost:8000/apiTest.php?whyAmIAlive=true&anotherKey=anotherVal

// Get the raw content of the request
$jsonStr = file_get_contents('php://input');
//var_dump($jsonStr);

// Iterate the json object and show on screen
$jsonObj = json_decode($jsonStr);
foreach($jsonObj as $key => $value) {
    print "$key => $value\n" . "<br>";
}


// Write the content of the request into a file with the current Unix timestamp as name
$now = microtime(true);
$nowStr = strval($now);
echo "<br>Time now: " . $nowStr . "<br>";

if (!file_put_contents($nowStr . ".txt", $jsonStr, FILE_APPEND))
    return false;


echo "<br>Wrote file<br>";
return true;
?>
