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

while (true) {

    $buf = "";
    $client_ip = "";
    $client_port = 0;

    $bytes = socket_recvfrom($socket, $buf, 2048, 0, $client_ip, $client_port);

    if ($bytes === false) {
        continue;
    }

    echo "\nReceived from $client_ip:$client_port -> $buf\n";

    $parts = explode(" ", trim($buf));
    $cmd = strtolower($parts[0]);

    $isAdmin = ($client_ip === $admin_ip);
    $response = "";

    // commands

    if ($cmd === "ping") {

        $response = "pong from server";

    } elseif ($cmd === "list") {

        $files = scandir($folder);
        $response = implode("\n", $files);

    } elseif ($cmd === "read") {

        $file = $folder . "/" . ($parts[1] ?? "");

        if (file_exists($file)) {
            $response = file_get_contents($file);
        } else {
            $response = "File not found";
        }

    } elseif ($cmd === "write") {

        if (!$isAdmin) {
            $response = "Permission denied (admin only)";
        } else {
            $file = $folder . "/" . ($parts[1] ?? "file.txt");
            $content = implode(" ", array_slice($parts, 2));
            file_put_contents($file, $content);
            $response = "File written successfully";
        }

    } elseif ($cmd === "execute") {

        if (!$isAdmin) {
            $response = "Permission denied (admin only)";
        } else {
            $cmdExec = implode(" ", array_slice($parts, 1));
            $output = shell_exec($cmdExec);
            $response = $output ?: "Executed";
        }

    } else {
        $response = "Unknown command";
    }

    socket_sendto($socket, $response, strlen($response), 0, $client_ip, $client_port);
}