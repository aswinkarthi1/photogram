<?php

include 'libs/load.php';

$username = "gopi";
$password =isset($_GET['password']) ? $_GET['password'] : '';
$result = null;

if(isset($_GET['logout'])) {
    session::destroy();
    die("session destroyed, login again <a href='logintest.php'>login again</a>");
}
if(session::get('is_loggedin')){
    $username = session::get('session_username');
    // print($username);
    $userobj = new user($username);
    print("welcome back".$userobj->getlastname());
    print("<br>".$userobj->getbio());
    //print_r($_SESSION);
} else {
    printf(" no session found,trying to login now.");
    $result = user::login($username,$password);
    // $userobj = new user ($username);
    // print($result['username']);
    if ($result) {
        $userobj = new user ($username);
        echo "login success".$userobj->getUsername();
        session::set('is_loggedin',true);
        print_r($result);   
        session::set('session_username',$result);
    } else {
        echo "login fail, $username <br>";
    }
}

echo <<<EQL
<br><br><a href="logintest.php?logout">logout</a>
EQL;
// $result = user::login($username,$password);

// print($result);

