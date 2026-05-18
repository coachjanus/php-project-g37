<?php
use App\Core\Auth\{UserManager};

function redirect($destination = "/")
{
    header("Location: {$destination}");
    exit;
}


function isAuth():bool  
   {
       $userManager = new UserManager();
       if ($userManager->hasUserToken()) {
           // connected
           return true;
       }
       // not connected
       return false;
   }

   function auth():mixed  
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