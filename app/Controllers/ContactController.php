<?php
require_once dirname(__DIR__) . '/Core/Request.php';
require_once dirname(__DIR__) . '/Core/Response.php';
// echo "<h1>Welcome to the contact page!</h1>";

class ContactController {
    public $title;
    public function __construct() {
        // You can add any initialization code here if needed
        // echo '<h1>The class "' . __CLASS__ . '" was initiated!</h1>';
        $this->title = "Contact Page";
    }
    public function index() {
        $request = Request::createFromGlobals();
        if($request->isPost()) {
            $firstName = $request->input('first-name', '');
            $lastName = $request->input('last-name', '');
            $email = $request->input('email', '');
            $message = $request->input('message', '');

            // // Process the form data here
            // $firstName = $_POST['first-name'] ?? '';
            // $lastName = $_POST['last-name'] ?? '';
            // $email = $_POST['email'] ?? '';
            // $message = $_POST['message'] ?? '';

            // For demonstration, we'll just display the submitted data
            // echo "<h2>Form Submitted!</h2>";
            // echo "<p><strong>First Name:</strong> " . htmlspecialchars($firstName) . "</p>";
            // echo "<p><strong>Last Name:</strong> " . htmlspecialchars($lastName) . "</p>";
            // echo "<p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>";
            // echo "<p><strong>Message:</strong> " . nl2br(htmlspecialchars($message)) . "</p>";

            // In a real application, you would typically save this data to a database or send an email
            }

        new Response(render('contact', ['title' => $this->title]))->send();
        // echo render('contact', ['title' => $this->title]);
    }
}