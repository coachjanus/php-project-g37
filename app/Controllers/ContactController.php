<?php
namespace App\Controllers;

use App\Core\{Request, Response, Controller, QueryBuilder};

use \PDO;

class ContactController extends Controller {
    public string $title;
    public $pdo;
    protected string $layout = 'app';
    protected QueryBuilder $query;

    public function __construct() {
        parent::__construct($this->layout);
        $this->title = "Contact Page";
        $this->query = new QueryBuilder();
    }    
    public function index() {
        $messages = $this->query->table('feedback')->get();
        new Response($this->render('contact', ['title' => $this->title, 'messages' => $messages]))->send();
    }

    public function create() {
        $this->title = "Create message";
        new Response($this->render('contact', ['title' => $this->title]))->send();
    }   

    public function store() {
        $this->query->table('feedback')->insert($_POST);
        header("Location: contact");
    }

    // public function create() {
    //     $request = Request::createFromGlobals();
    //     if($request->isPost()) {
    //         $firstName = $request->input('first-name', '');
    //         $lastName = $request->input('last-name', '');
    //         $email = $request->input('email', '');
    //         $message = $request->input('message', '');

    //         $sql = "INSERT INTO feedback (first_name, last_name, message, email) VALUES (?, ?, ?, ?)";
    //         $stmt = $this->pdo->prepare($sql);
    //         $stmt->execute([$firstName, $lastName, $message, $email]);
    //         }
    //         header("Location: /contact"); 
    // }
}