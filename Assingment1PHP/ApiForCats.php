<?php

// I have never been so frustrated at something, my website wouldn't load even after I used XAMP for the server to run it with the PHP,
// I made an error, that I left here to commemorate the moment, my file name is 'Assingment1PHP', but when I wrote the http, it was
// Assignment1PHP, the proper spelling, and I ran through the code multiple times trying to find where the error was, because
// it seemed to be absolutely fine, genuinely frustrating to all hell


error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "config.php";

$api_url = "https://api.thecatapi.com/v1/images/search?limit=25";
$options = [
    'http' => [
        "header" => "x-api-key: " . Api_Key
    ]
];

$context = stream_context_create($options);
$response = file_get_contents($api_url, false, $context);
$cats = json_decode($response, true);

echo "<section class = 'Hero'> 
   <img src = 'images/cat%20image%20for%20assignment.jpg' alt='Ai Cat Image'>
        
</section>";

echo "<section class = Body>";

for($cat = 0; $cat < count($cats); $cat++){
    if($cat % 5 == 0) {
        echo "<div class = NextRow>";
    }
    // The API uses specifically the 'url' portion for this part and I didn't know, talk about a bloody headache on this one.
$image_call =  $cats[$cat]['url'];
echo "<div class = 'cat_image'>
        <img src = '$image_call' alt = 'Cat Pic'>
      </div>";

if (($cat + 1) % 5 == 0) {
    echo "</div>";
    }
}

// Didnt close the outer container, this one wasn't fun either but here we are
echo "</div>";


