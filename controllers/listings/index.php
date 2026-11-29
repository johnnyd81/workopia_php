<?php

//import the myDB.php file that contains the custom configuration data to connect to the custom-built local workopia database
$db = new Database($config); //creates a new Database instance using the custom Database class

//the $listings variable contains the fetched available job listings left in the custom workopia database but limits the fetch to 6 listings at a time
$listings = $db->query('SELECT * FROM listings LIMIT 6')->fetchAll();

//loadView method shown below displays the available job-listings in the custom-designed database
loadView('listings/index', [
    'listings' => $listings
]);
