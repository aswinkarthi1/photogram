<?php

$email = $_POST['email_address'];
$password = $_POST['password'];

$result = validate_credentials($email,$password);
if($result) {
  ?>
  <main class="container">
    <div class="bg-body-tertiary p-5 rounded mt-3">
      <h1>login successfully</h1>
      <p class="lead">This example is a quick exercise to do login with  html form.</p>
    </div>
  </main>
<?php
} else{
       ?>
<main class="form-signup w-100 m-auto">
  <form method="post" action="login.php">
    <img class="mb-4" src="https://academy.selfmade.ninja/assets/brand/logo-text-2.svg" alt=""height="50">
    <h1 class="h3 mb-3 fw-normal">Please sign in</h1>

    <div class="form-floating">
      <input name="email_address" type="email" class="form-control" id="floatingInput" placeholder="name@example.com">
      <label for="floatingInput">Email address</label>
    </div>
    <div class="form-floating">
      <input name="password" type="password" class="form-control" id="floatingPassword" placeholder="Password">
      <label for="floatingPassword">Password</label>
    </div>

    <div class="form-check text-start my-3">
      <input class="form-check-input" type="checkbox" value="remember-me" id="flexCheckDefault">
      <label class="form-check-label" for="flexCheckDefault">
        Remember me
      </label>
    </div>
    <button class="btn btn-primary w-100 py-2" type="submit">login in</button>
    
  </form>
</main>

<?php
}
?>