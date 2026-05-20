<?php

namespace App\Controllers;

use App\Core\{Controller, Request, Response, QueryBuilder};
use App\Core\Auth\UserManager;

use App\Core\Auth\User;
class LoginController extends Controller {
   protected string $layout = 'auth';
   protected QueryBuilder $query;

   public function __construct()
   {
        parent::__construct($this->layout);
        $this->query = new QueryBuilder();
   }
    public static function isAuth():bool   
    {
        $userManager = new UserManager();
        if ($userManager->hasUserToken()) {
            // connected
            $token = $userManager->getUserToken();
            $user = $token->getUser();
            return true;
        }
        // not connected
        return false;
    }
    
    public function index()   {
        $title = "Please sign in";
        new Response($this->render('auth/login', compact("title")))->send();
    }

    public function signin()   
    {
    $request = Request::createFromGlobals();
        if($request->isPost()) {

            $email = $request->input('email');

            $result = $this->query->table('users')->select()->where("email", '=', $email)->first();

            if ($result) {
                $user = $user = (new User())
                ->setId($result['id'])
                ->setUserEmail($result['email'])
                ->setUserName($result['username'])
                ->setPassword($result['password'])
                ->setRoles(json_decode($result['roles'], true));
                $userManager = new UserManager();
                if ($userManager->isPasswordValid($user, $request->input('password'))) {
                    $userManager->createUserToken($user);
                    header("Location: /auth/profile");
                    exit;
                }
            }
            // login failed , return error
            header("Location: /auth/login");
            exit;
        }
    }

    public function logout():bool   
    {
        $userManager = new UserManager();
        $userManager->logout();
        header("Location: /");
        exit; 
    }
}
