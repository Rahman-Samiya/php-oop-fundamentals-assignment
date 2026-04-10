<?php
$users = [" rAHim@gmail.com ", " kArim@outlook.com ", " sUmi@yahoo.com "];
foreach ($users as $user) {
    // Trim 
    $user = trim($user);
    $parts = explode("@", $user);
    //split name & domain
    $name = $parts[0];
    $domain = $parts[1];
    //format name
    $name = strtolower($name);
    $name = ucfirst($name);  
    // Output   
    echo "Name: $name, Domain: $domain\n";
}

?>