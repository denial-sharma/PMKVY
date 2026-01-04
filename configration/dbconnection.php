<?php
    // $db_host = 'localhost:3306';
    // $db_user = 'u937865059_user_pmkvy';
    // $db_pass = '2PFd0wwh>';
    // $db_database = 'u937865059_pmkvy_bio';

    // $db_host = 'localhost';
    // $db_user = 'root';
    // $db_pass = '';
    // $db_database = 'u937865059_pmkvy_db';

      $db_host = 'localhost';
    $db_user = 'root';
    $db_pass = 'mySQL@1234';
    $db_database = 'u937865059_pmkvy_db';

/* Database config */

try{
    $conn = new PDO('mysql:host='.$db_host.';dbname='.$db_database, $db_user, $db_pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    date_default_timezone_set('Asia/Kolkata');
   //  echo " connection successfully";
}
catch(PDOException $e){
    echo "connection faild";
}
?>