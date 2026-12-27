<?php

//import the myDB.php file that has the required configuration data to connect to the custom local workopia database for the application
$config = require basePath('config/myDB.php');//the custom made basePath method found in the helpers.php file

//create a new database instance by using the custom built Database class and using the imported $config array as the only argument to the custom Database class
$db = new Database($config);

//fetches all the remaining job-listings found in the custom-designed local workopia database but limits them to 6 job results for each request
$listings = $db->query('SELECT * FROM listings LIMIT 6')->fetchAll();

//the code below shows the main homepage using the custom-designed loadView helper method
loadView('home', [
    'listings' => $listings
]);
