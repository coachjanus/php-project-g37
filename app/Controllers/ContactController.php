<?php
namespace App\Controllers;

use App\Core\{Request, Response, Database};

use \PDO;

class ContactController {
    public $title;
    public $pdo;

    public function __construct() {
        $this->title = "Contact Page";
        $config = require_once __DIR__ . '/../../config/db.php';
        $this->pdo = Database::connect($config['db'] ?? []);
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
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $feedbacks = $stmt->fetchAll(PDO::FETCH_ASSOC);
        new Response(render('contact', ['title' => $this->title, 'messages' => $feedbacks]))->send();
    }

    public function create() {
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
            header("Location: /contact"); 
    }
}