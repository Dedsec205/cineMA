<?php
$outputDir = 'C:/xampp/htdocs/cineMA/Architecture_Diagrams';

$diagrams = [
    '5.6.3_DFD_Level_2.png' => <<<EOD
%%{init: {'theme': 'default', 'themeVariables': { 'background': '#ffffff', 'fontSize': '42px', 'fontFamily': 'arial, sans-serif'}}}%%
flowchart LR
    subgraph DFD_Level_2 ["DFD Level 2 - Pipeline"]
        input["Request"] --> N1["2.1: Validate Input"]
        N1 --> N2["2.2: Extract Role"]
        N2 --> C1{"Admin Node?"}
        C1 -- "Yes" --> A1["2.3: Admin Ops"]
        C1 -- "No" --> U1{"Is Search?"}
        U1 -- "Yes" --> U2["2.4: Query Catalog"]
        U1 -- "No" --> U3["2.5: User Home"]
        A1 --> O["Response + State Update"]
        U2 --> O
        U3 --> O
    end
EOD,

    '5.8.4_Overall_System_Flow.png' => <<<EOD
%%{init: {'theme': 'default', 'themeVariables': { 'background': '#ffffff', 'fontSize': '42px', 'fontFamily': 'arial, sans-serif'}}}%%
flowchart LR
    L1(["App Launch"]) --> C1{"Active Session?"}
    C1 -- "Yes" --> L2["Load Auth State"]
    C1 -- "No" --> L3["Login/Register"]
    L3 --> L4["Auth Database"]
    L4 --> L2
    
    L2 --> C2{"Role?"}
    
    C2 -- "Admin" --> A1["Admin Panel"]
    C2 -- "User" --> U1["User Home"]
    
    A1 --> AA{"Action"}
    AA -- "Add" --> AM["Add Movie"]
    AA -- "Edit" --> EM["Edit Grid"]
    AA -- "Delete" --> DM["Delete"]
    AM --> AS["Commit DB"]
    EM --> AS
    DM --> AS
    
    U1 --> UA{"Action"}
    UA -- "Language" --> SL["Filter"]
    UA -- "Search" --> S["Keyword"]
    UA -- "Details" --> VD["View Info"]
    SL --> SR["Fetch Data"]
    S --> SR
    VD --> SR
    
    AS --> DB3(["System Sync"])
    SR --> DB3
EOD
];

foreach ($diagrams as $filename => $code) {
    if (file_exists("$outputDir/$filename")) {
        echo "Injecting massive fonts into $filename...\n";
    }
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
        echo "Successfully output High-Visibility $filename\n";
    } else {
        echo "Failed $filename. HTTP STATUS: $httpcode\n";
        echo "Response Error: " . substr($response, 0, 500) . "\n";
    }
}
?>
