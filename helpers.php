

<?php

/*  
Get the base "path" for a specific file i.e. exact file route to the file
@param string $path
@return string
*/
function basePath($path = '')
{
    //return the path as in a string format that can be required into a specific file i.e. index.php
    return __DIR__ . '/' . $path;
}

/*
Load a page view to the webpage i.e. homepage, listings, job listing form etc.

@param string $name
$param array $data
@return void

*/
function loadView($name, $data = [])
{
    $viewPath = basePath("views/{$name}.view.php");
//conditional to check if a path is available
    if (file_exists($viewPath)) {
        //extracts data as variables to be used in the specific view in the form of an associative array i.e. $listings['title']
        extract($data);
        require $viewPath;
    } else {
        //print a suitable error message for the user if a specific view isn't available
        echo "View {$viewPath} not found!";
    }
}

/*
Load a ui partial i.e. a ui component like a navbar, footer etc

@param string $name
@return void

*/
function loadPartial($name)
{
    $partialPath = basePath("views/partials/{$name}.php");
    //check if the file is available or if it exists and then require it into the file
    if (file_exists($partialPath)) {
        require $partialPath;
    } else {
        echo "Partial {$partialPath} not found!!";
    }
}

/* 
Inspect a value(s) to check its contents i.e. what the variable contains

@param mixed $value
@return void

  */
function inspect($value)
{
    echo '<pre>'; // make the output data more readable using the '<pre>' tag
    var_dump($value);
    echo '</pre>';
}

/* 
Inspect a value(s) and die i.e. stop the current script 

@param mixed $value
@return void

  */
function inspectAndDie($value)
{
    echo '<pre>';
    die(var_dump($value));
    echo '</pre>';
}

/**
 * format the salary amount to make it simpler to understand
 * 
 * @param string $salary
 * @return string Formatted salary
 */
function formatSalary($salary)
{
    //the number_format() takes the $salary as a float number value
     return '$' . number_format(floatval($salary));
}
