<?php

$Server = "sql102.infinityfree.com";
$username = "if0_43539247";
$password = "0cZfVt63HwBze";
$dbname = "if0_43539247_uv";

$conn = new mysqli($Server,$username,$password,$dbname);

if (!$conn) {
    echo "db is not connected";
}


?>