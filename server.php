<?php
set_time_limit(0);

// config
$server_ip = "0.0.0.0";
$port = 5000;

$admin_ip = "127.0.0.1"; 

// Folder për file
$folder = __DIR__ . "/files";

if (!file_exists($folder)) {
    mkdir($folder);
}

// socket
$socket = socket_create(AF_INET, SOCK_DGRAM, SOL_UDP);

if (!$socket) {
    die("Socket creation failed\n");
}

socket_bind($socket, $server_ip, $port);

echo "UDP Server running on $server_ip:$port...\n";