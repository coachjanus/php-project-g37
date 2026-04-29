<?php
require_once dirname(__DIR__) . '/Core/Request.php';
require_once dirname(__DIR__) . '/Core/Response.php';
require_once dirname(__DIR__) . '/Core/Database.php';


class ContactController {
    public $title;
    public $pdo;

    public function __construct() {
        // You can add any initialization code here if needed
        
        $this->title = "Contact Page";
        $config = require_once __DIR__ . '/../../config/db.php';
        // print_r($config);
        $this->pdo = Database::connect($config['db'] ?? []);
        // var_dump($this->pdo);
        }
    public function index() {
        $request = Request::createFromGlobals();
        if($request->isPost()) {
            $firstName = $request->input('first-name', '');
            $lastName = $request->input('last-name', '');
            $email = $request->input('email', '');
            $message = $request->input('message', '');

            $sql = "INSERT INTO feedback (first_name, last_name, message, email) VALUES (?, ?, ?, ?)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$firstName, $lastName, $message, $email]);
            }
        $sql = "SELECT * FROM feedback";
        // $stmt = $this->pdo->query($sql);
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $feedbacks = $stmt->fetchAll(PDO::FETCH_ASSOC);

        new Response(render('contact', ['title' => $this->title, 'messages' => $feedbacks]))->send();

    }
}