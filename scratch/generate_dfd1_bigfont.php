<?php
$outputDir = 'C:/xampp/htdocs/cineMA/Architecture_Diagrams';

$code = <<<EOD
%%{init: {'theme': 'default', 'themeVariables': { 'background': '#ffffff', 'fontSize': '56px', 'fontFamily': 'arial'}}}%%
flowchart TD
    subgraph DFD_Level_1 ["DFD Level 1 - Major Internal Processes"]
        U(("User"))
        A(("Admin"))
        U --> |"Interacts via UI"| P1["P1: Auth & Routing"]
        A --> |"Provides Credentials"| P1
        P1 --> |"Session Token"| D2[("Local Session")]
        P1 --> |"User Role"| P2["P2: User Navigation"]
        P1 --> |"Admin Role"| P5["P5: Admin Handler"]
        P2 --> |"Select Movie"| P3["P3: Query Processing"]
        P3 --> |"Request Data"| D1[("MySQL DB")]
        D1 --> |"Return Result"| P3
        P5 --> |"Commands"| D1
        D1 --> |"Status"| P5
        P3 --> |"Dataset"| P4["P4: Web Rendering Engine"]
        P5 --> |"Admin Dataset"| P4
        P4 --> |"Browser View"| U
        P4 --> |"Dashboard"| A
    end
EOD;

$filename = '5.6.2_DFD_Level_1.png';

echo "Generating DFD 1 with MASSIVE fonts...\n";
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
    echo "SUCCESS: Saved exclusively big-word structure to $filename\n";
} else {
    echo "FAILED: HTTP STATUS: $httpcode\n";
    echo "Response Error: " . substr($response, 0, 500) . "\n";
}
?>
