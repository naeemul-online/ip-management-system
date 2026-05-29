<?php

$serverName = "localhost,1433";

$connectionOptions = [
    "Database" => "ip_management",
    "Uid" => "sa",
    "PWD" => "StrongPassword123!",
    "TrustServerCertificate" => true
];

$conn = sqlsrv_connect($serverName, $connectionOptions);

if (!$conn) {
    die(print_r(sqlsrv_errors(), true));
}