<?php
header('Content-Type: application/json');

// Pull details cleanly using a relative file system link
$config_path = __DIR__ . '/config.ini';
$config = parse_ini_file($config_path, true);

if (!$config || !isset($config['database'])) {
    die(json_encode(["error" => "Configuration file missing or corrupt."]));
}

$conn = new mysqli(
    $config['database']['host'], 
    $config['database']['user'], 
    $config['database']['password'], 
    $config['database']['name']
);

if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed."]));
}

$sql = "SELECT category, COUNT(*) as count FROM web_history GROUP BY category";
$result = $conn->query($sql);

$data = ["Porn" => 0, "Social Media" => 0, "Communication" => 0, "Productive" => 0, "Other" => 0];

if ($result) {
    while($row = $result->fetch_assoc()) {
        $data[$row['category']] = (int)$row['count'];
    }
}

echo json_encode($data);
$conn->close();
?>
