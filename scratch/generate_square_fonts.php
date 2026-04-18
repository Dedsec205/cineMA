<?php
$outputDir = 'C:/xampp/htdocs/cineMA/Architecture_Diagrams';

$diagrams = [
    '5.6.3_DFD_Level_2.png' => <<<EOD
%%{init: {'theme': 'default', 'themeVariables': { 'background': '#ffffff', 'fontSize': '56px'}}}%%
flowchart TD
    in((Request)) --> N1[Validate<br>Session]
    N1 --> N2[Extract<br>Role]
    N2 --> C1{Admin?}
    C1 -- Yes --> A1[Admin<br>Operation]
    C1 -- No --> U1{Search?}
    U1 -- Yes --> U2[Query<br>Catalog]
    U1 -- No --> U3[User<br>Auth]
    A1 --> O((Generate<br>Response))
    U2 --> O
    U3 --> O
EOD,

    '5.8.4_Overall_System_Flow.png' => <<<EOD
%%{init: {'theme': 'default', 'themeVariables': { 'background': '#ffffff', 'fontSize': '48px'}}}%%
flowchart TD
    L1((Website<br>Visit)) --> C1{Active<br>Session?}
    C1 -- Yes --> L2[Load<br>State]
    C1 -- No --> L3[Login /<br>Register]
    L3 --> L4[Auth<br>Database]
    L4 --> L2
    
    L2 --> C2{Role?}
    
    C2 -- Admin --> A1[Admin<br>Panel]
    C2 -- User --> U1[User<br>Home]
    
    A1 --> AA{Action?}
    AA -- Add --> AM[Add Movie]
    AA -- Edit --> EM[Edit Grid]
    AA -- Delete --> DM[Delete]
    AM --> AS[Commit<br>to DB]
    EM --> AS
    DM --> AS
    
    U1 --> UA{Action?}
    UA -- Lang --> SL[Filter]
    UA -- Search --> S[Keyword]
    UA -- View --> VD[Details]
    SL --> SR[Fetch<br>Data]
    S --> SR
    VD --> SR
    
    AS --> DB3((System<br>Sync))
    SR --> DB3
EOD,

    '5.3_Use_Case_Matrix.png' => <<<EOD
%%{init: {'theme': 'default', 'themeVariables': { 'background': '#ffffff', 'fontSize': '32px'}}}%%
flowchart TD
    U1(("User")) -->|"Visit Website"| UC1(["Provide Registration or Login Details"])
    UC1 --> UC2(["Verify System Credentials"])
    U2(("User")) -->|"Interact"| UC3(["Browse Movie Catalog"])
    A1(("Admin")) -->|"Manage"| UC6(["Access Admin Dashboard"])
    UC2 --> C1{"Check User Role?"}
    C1 -- "Admin" --> UC6
    C1 -- "Regular User" --> UC3
    UC3 --> UC4(["Filter Catalog by Language"])
    UC4 --> UC5(["Select and View Target Movie"])
    UC6 --> UC7(["Execute Add / Edit / Delete Movie"])
    UC5 --> SYS1(("Database Engine"))
    UC7 --> SYS1
    SYS1 --> UC8(["Return Operations Data Payload"])
EOD
];

foreach ($diagrams as $filename => $code) {
    echo "Creating dense, high-visibility output for $filename...\n";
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
