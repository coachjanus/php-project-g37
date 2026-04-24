<?php
/**
 * This is the entry point for the PHP application. It will be served by the web server in the Docker container.
 * You can add your application logic here. For example, you can connect to a database, handle form submissions, or serve dynamic content.
 * Make sure to install any necessary dependencies in your Docker
 */

/**
 * This is a simple PHP application that will run in a Docker container.
 */
echo "Hello, World!";
echo "This is a simple PHP application running in a Docker container.";

$testVariable = "This is a test variable.";
echo "The value of the test variable is: " . $testVariable;

// You can add more functionality here as needed.

?>
<?= "This is a short echo tag example." ?>

<?php
// You can also use short echo tags for quick output.

$test = "This is another test variable.";
var_dump($test);

print_r($test);

echo __DIR__;
echo __FILE__;
echo __LINE__;
echo __FUNCTION__;
echo __CLASS__;
echo __METHOD__;
echo __NAMESPACE__;
echo $_SERVER['REQUEST_METHOD'];

var_dump($_SERVER);

echo realpath(__DIR__);
echo getcwd();
echo dirname(__FILE__);
echo dirname(__DIR__);
// echo phpinfo();