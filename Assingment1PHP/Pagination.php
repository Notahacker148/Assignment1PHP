<?php
//Lucky for me, the CatApi has Pagination built in


$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 5;
$offset = ($page - 1) * $limit;

$response = file_get_contents("https://api.thecatapi.com/v1/images/search?limit=25");
$cats = json_decode($response, true);

$cats_on_page = array_slice($cats, $offset, $limit);
$total_pages = ceil(count($cats) / $limit);
