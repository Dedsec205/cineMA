<?php
$outputDir = 'C:/xampp/htdocs/cineMA/Architecture_Diagrams';

$code = <<<EOD
%%{init: {'theme': 'default', 'themeVariables': { 'background': '#ffffff', 'fontSize': '32px'}}}%%
flowchart TD
    U1(("👤<br/>User")) -->|"Visit Website"| UC1(["Provide Registration or Login Details"])
    UC1 --> UC2(["Verify System Credentials"])
    U2(("👤<br/>User")) -->|"Interact"| UC3(["Browse Movie Catalog"])
    A1(("👨‍💼<br/>Admin")) -->|"Manage"| UC6(["Access Admin Dashboard"])
    UC2 --> C1{"Check User Role?"}
    C1 -- "Admin" --> UC6
    C1 -- "Regular User" --> UC3
    UC3 --> UC4(["Filter Catalog by Language"])
    UC4 --> UC5(["Select and View Target Movie"])
    UC6 --> UC7(["Execute Add / Edit / Delete Movie"])
    UC5 --> SYS1(("🗄️<br/>Database Engine"))
    UC7 --> SYS1
    SYS1 --> UC8(["Return Operations Data Payload"])
EOD;

$filename = '5.3_Use_Case_Matrix.png';

echo "Adding actor symbols to use case diagram...\n";
$ch = curl_init('https://kroki.io?background=white');

$payload = json_encode([
    'diagram_source' => $code,
    'diagram_type' => 'mermaid',
    'output_format' => 'png'
]);

curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: image/png'
]);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);

$response = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpcode == 200) {
    file_put_contents("$outputDir/$filename", $response);
    echo "SUCCESS: Saved usecase icons structure to $filename\n";
} else {
    echo "FAILED: HTTP STATUS: $httpcode\n";
    echo "Response Error: " . substr($response, 0, 500) . "\n";
}
?>
