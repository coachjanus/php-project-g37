<form method="post" action="/auth/register" class="form-signin w-100 m-auto">
  <h1 class="h3 mb-3 fw-normal">Please sign up</h1>
  <div class="form-floating"> 
    <input type="text" class="form-control" id="username" placeholder="User name" name="username"> 
    <label for="username">User name</label> 
  </div>
  <div class="form-floating"> 
    <input type="email" class="form-control" id="email" placeholder="name@example.com" name="email"> 
    <label for="email">Email address</label> 
  </div>
  <div class="form-floating"> 
    <input type="password" class="form-control" id="password" placeholder="Password" name="password"> 
    <label for="password">Password</label> 
  </div>
  
  <button class="btn btn-primary w-30 py-2" type="submit">Sign up</button>

</form>

<hr>
  <p><a href="/auth/login">Sign In</a></p>