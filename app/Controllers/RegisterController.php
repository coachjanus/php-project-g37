<?php

namespace App\Controllers;

use App\Core\{Controller, Request, Response, QueryBuilder};
use App\Core\Auth\{User, UserManager};

class RegisterController extends Controller
{
    protected string $layout = "auth";
    private Request $request;
    protected QueryBuilder $query;

    public function __construct()
    {
        parent::__construct($this->layout);
        $this->query = new QueryBuilder();
    }

    public function index()
    {
        $title = "Please sign up";
        
        new Response($this->render('auth/register', compact("title")))->send();
    }
    private function checkEmail(string $email)
    {
        return $this->query->table('users')->select()->where("email", "=", $email)->first() ? true : false; 
    }

    public function signup()
    {
        $userManager = new UserManager();

        $request = Request::createFromGlobals();
        if($request->isPost()) {
            $username = $request->input('username', '');
            $email = $request->input('email', '');

            if($this->checkEmail($email)) {
                header("Location: /auth/login");
                exit;
            }
            $password = $userManager->cryptPassword($request->input('password', ''));

            $user = (new User())
                ->setUserName($username)
                ->setUserEmail($email)
                ->setPassword($password)
                ->setRoles(['ROLE_USER']);

            $this->query->table('users')->insert([  
                'username' => $user->getUsername(),
                'email' => $user->getUserEmail(), 
                'roles' => json_encode($user->getRoles()),
                'password' => $user->getPassword(),
            ]);

            $userManager->createUserToken($user);
        }
      
        header("Location: /auth/login");
    }
}