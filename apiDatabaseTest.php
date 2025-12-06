<?php
require 'rb.php';

// Setup database connection, create a new table called post, write id and onther column called title with title == "My holiday"
R::setup('sqlite:test.db');
// R::freeze( TRUE ); // This will prevent redbean of changing your database schema, so no new tables, if they don't exist
$post = R::dispense('post');
$post->title = 'My holiday';

$id = R::store($post);

// Get the raw content of the request
$jsonStr = file_get_contents('php://input');

if(strlen($jsonStr) == 0)
    return false;

// Create table temps and write timestamp and json file into it
$post2 = R::dispense('temps');


$jsonObj = json_decode($jsonStr);

foreach($jsonObj as $key => $value) {
    $post2->$key = $value;
    print "$key => $value\n" . "<br>";
}

$now = microtime(true);
$post2->timestamp = $now;

$id = R::store($post2);

R::close();

return true;
?>
