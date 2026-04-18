<?php
$outputDir = 'C:/xampp/htdocs/cineMA/Architecture_Diagrams';

$code = <<<EOD
@startuml
skinparam BackgroundColor white
skinparam defaultFontSize 28
skinparam usecase {
  BackgroundColor #E6E6FA
  BorderColor #483D8B
}
skinparam actor {
  BackgroundColor white
  BorderColor #483D8B
  FontSize 90
}
skinparam database {
  FontSize 36
}
skinparam arrowColor #483D8B

actor "<size:28>User</size>" as U1
actor "<size:28>User</size>" as U2
actor "<size:28>Admin</size>" as A1
database "Database Engine" as DB

usecase "Provide Registration\\nor Login Details" as UC1
usecase "Verify System\\nCredentials" as UC2
usecase "Browse Movie\\nCatalog" as UC3
usecase "Access Admin\\nDashboard" as UC6
usecase "Check User Role" as C1
usecase "Filter Catalog\\nby Language" as UC4
usecase "Select and View\\nTarget Movie" as UC5
usecase "Execute Add / Edit /\\nDelete Movie" as UC7
usecase "Return Operations\\nData Payload" as UC8

U1 --> UC1 : Visit Website
UC1 --> UC2

U2 --> UC3 : Interact
A1 --> UC6 : Manage

UC2 --> C1
C1 --> UC6 : Admin
C1 --> UC3 : Regular User

UC3 --> UC4
UC4 --> UC5

UC6 --> UC7

UC5 --> DB
UC7 --> DB

DB --> UC8
@enduml
EOD;

$filename = '5.3_Use_Case_Matrix.png';

echo "Generating PlantUML UseCase with HUGE stickmen and normal text...\n";
$ch = curl_init('https://kroki.io');

$payload = json_encode([
    'diagram_source' => $code,
    'diagram_type' => 'plantuml',
    'output_format' => 'png'
]);

curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: image/png'
]);
curl_setopt($ch, CURLOPT_URL, "https://kroki.io/plantuml/png?background=white");

$response = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpcode == 200) {
    file_put_contents("$outputDir/$filename", $response);
    echo "SUCCESS: Saved PlantUML huge stickman layout to $filename\n";
} else {
    echo "FAILED: HTTP STATUS: $httpcode\n";
    echo "Response Error: " . substr($response, 0, 500) . "\n";
}
?>
