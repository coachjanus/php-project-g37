<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Website</title>
    <link rel="icon" href="/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="/assets/css/main.css">
</head>
<body>
    <!-- navigation -->
    <header class="app-header">
        <div class="app-header-logo">
            <span class="app-header-logo-emphasis">Super pretty </span> store
        </div>
        <input type="checkbox" id="check">
        <label class="btn bars" for="check"><i class="fa-solid fa-bars"></i></label>
        <nav-component></nav-component>
        <?php if (App\Controllers\ProfileController::isAuth()):?> | <a href='/auth/profile'><i class="fa-solid fa-user-gear"></i>Profile</a> | <a href='/auth/logout'><i class="fa-solid fa-user-xmark"></i>Logout</a> <?php else:?> | <a href='/auth/register'><i class="fa-solid fa-user-plus"></i>Sign Up</a> | <a href='/auth/login'><i class="fa-solid fa-user"></i>Sign In</a><?php endif?><nav-icons></nav-icons>
    </header>
    <main id="main-content" class="app-main">

        <section id="hero" class="hero bg-cover bg-center py-4 px-4"
            style="background-image: url(/assets/images/hero-bg.jpg);">
            <div class="container">
                <p>New Inspiration 2026 </p>
                <h1 class="text-shadow">20% off on new season </h1>
                <a href="#!" class="btn btn-hero">Browse collection </a>
            </div>
        </section>

    {{ content }}

    </main>
    <footer-component></footer-component>
    <script type="module" src="/assets/js/main.js"></script>
</body>
</html>