<pre>
<?php

// setcookie("testvalue", time() + (86400 + 30), "/")
include 'libs/load.php';
//include 'libs/includes/session.class.php';

print("_SESSION \n");
print_r($_SESSION);
print("_SERVER \n");
print_r($_SERVER);

if (isset($_GET['clear'])) {
    printf("clearing... \n");
    session_unset();
}

if (session::isset['a'] )
{
    printf("A already exists... value:".session::get('a')."\n");
    
} else {

    session::set('a',time());
    printf("Assigning new value... value: $_SESSION[a] \n");
}

if (isset($_GET['destroy'])) {
    printf("destroying... \n");
    session_destroy();
}



?>
</pre> 