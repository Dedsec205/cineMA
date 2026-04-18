<?php
$outputDir = 'C:/xampp/htdocs/cineMA/Architecture_Diagrams';

$code = <<<EOD
%%{init: {'theme': 'default', 'themeVariables': { 'background': '#ffffff', 'fontSize': '64px', 'fontFamily': 'arial'}}}%%
flowchart TD
    subgraph DFD_Level_2 ["DFD Level 2 - cineMA Operation Pipeline"]
        input["Incoming Request"] --> N1["2.1: Validate Session & Input"]
        N1 --> N2["2.2: Extract Role Context"]
        
        N2 --> C1{"Is Admin Role?"}
        
        C1 -- Yes --> A1["2.3: Admin Operation Branch"]
        C1 -- No --> U1{"Is Search/Filter?"}
        
        U1 -- Yes --> U2["2.4: Query Catalog"]
        U1 -- No --> U3["2.5: User Auth / Default View"]
        
        A1 --> O["Generate UI Response + Update State"]
        U2 --> O
        U3 --> O
    end
EOD;

$filename = '5.6.3_DFD_Level_2_Large_Font.png'; // Will save as new file to avoid caching issues in Word

echo "Generating DFD 2 with MASSIVE fonts...\n";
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
    file_put_contents("$outputDir/5.6.3_DFD_Level_2.png", $response);
    echo "SUCCESS: Saved exclusively big-word structure to 5.6.3_DFD_Level_2.png\n";
} else {
    echo "FAILED: HTTP STATUS: $httpcode\n";
    echo "Response Error: " . substr($response, 0, 500) . "\n";
}
?>
