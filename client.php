<?php

$server_ip = "127.0.0.1"; 
$port = 5000;

// UDP Socket
$socket = socket_create(AF_INET, SOCK_DGRAM, SOL_UDP);

if (!$socket) {
    die("Failed to create socket\n");
}

// Timeout që mos të bllokohet programi
socket_set_option($socket, SOL_SOCKET, SO_RCVTIMEO, [
    "sec" => 2,
    "usec" => 0
]);

echo "Connected to UDP Server $server_ip:$port\n";
echo "Commands: ping | list | read file | write file text | execute cmd | exit\n\n";

while (true) {

    echo "Enter command: ";
    $msg = trim(fgets(STDIN));

    if ($msg === "exit") {
        break;
    }

    // SEND
    socket_sendto($socket, $msg, strlen($msg), 0, $server_ip, $port);

    // RECEIVE SAFE
    $buf = "";
    $from_ip = "";
    $from_port = 0;

    $result = @socket_recvfrom($socket, $buf, 2048, 0, $from_ip, $from_port);

    if ($result === false) {
        echo "⚠ No response from server\n\n";
        continue;
    }

    echo "Server response: $buf\n\n";
}

socket_close($socket);