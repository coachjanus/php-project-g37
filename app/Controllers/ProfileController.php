<?php

namespace App\Controllers;

use App\Core\{Controller, Request, Response, QueryBuilder};
use App\Core\Auth\{User, UserManager};
class ProfileController extends Controller
{
    protected string $layout = "app";

    public function __construct()
   {
        parent::__construct($this->layout);
   }

   public static function isAuth():bool  
   {
       $userManager = new UserManager();
       if ($userManager->hasUserToken()) {
           return true;
       }
       // not connected
       return false;
   }

   public static function auth():mixed  
   {
       $userManager = new UserManager();
       if ($userManager->hasUserToken()) {
           // connected
           $token = $userManager->getUserToken();
           $user = $token->getUser();
           return $user;
       }
       // not connected
       return null;
   }

    public function index()
    {
        if (self::isAuth()) {
            $title = "My profile";
            $user = self::auth();
            new Response($this->render('auth/profile', compact("title", "user")))->send() ;
        }else {
            header("Location: /auth/login");
            exit;
        }

    }
}