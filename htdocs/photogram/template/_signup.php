<?php
$signup = false;
if (isset($_POST["username"]) and isset($_POST["password"]) and isset($_POST["email_address"]) and isset($_POST["phone"])) {
  //print (clear);
  $username = $_POST["username"];
  $password = $_POST["password"];
  $email = $_POST["email_address"];
  $phone = $_POST["phone"];
  $error = user::signup($username,$password,$email,$phone);
  $signup = true;
}

?>
<?php
    if ($signup) {
      if ($error) {
      ?>
<main class="container">
    <div class="bg-body-tertiary p-5 rounded mt-3">
        <h1>signin successfully</h1>
        <p class="lead"> Now you can login form <a href="/login.php">here </a>.</p>
    </div>
</main>
<?php
    } else {
        ?>
        <main class="container">
    <div class="bg-body-tertiary p-5 rounded mt-3">
        <h1>sigin fail</h1>
        <p class="lead"> something went wrong,<?=$error?></p>
        
    </div>
</main>
        <?php
      }
      ?>

<?php
    } else {
      

        ?>
<main class="form-signup w-100 m-auto">
  <form method="post" action="signup.php">
    <img class="mb-4" src="https://academy.selfmade.ninja/assets/brand/logo-text-2.svg" alt=""height="50">
    <h1 class="h3 mb-3 fw-normal">Please sign up here</h1>

    <div class="form-floating">
      <input name="username" type="text" class="form-control" id="floatingInputUsername" placeholder="name@example.com">
      <label for="floatingInputUsername">Username</label>
    </div>
    <div class="form-floating">
      <input name="phone" type="phone" class="form-control" id="floatingInputphone" placeholder="name@example.com">
      <label for="floatingInputphone">phone</label>
    </div>
    <div class="form-floating">
      <input name="email_address" type="email" class="form-control" id="floatingInput" placeholder="name@example.com">
      <label for="floatingInput">Email address</label>
    </div>
    <div class="form-floating">
      <input name="password" type="password" class="form-control" id="floatingPassword" placeholder="Password">
      <label for="floatingPassword">Password</label>
    </div>


    <button class="btn btn-primary w-100 py-2" type="submit">Sign up</button>
    
  </form>
</main>
<?php
    }
    ?>