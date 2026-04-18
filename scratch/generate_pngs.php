<?php
$outputDir = 'C:/xampp/htdocs/cineMA/Architecture_Diagrams';
if (!is_dir($outputDir)) {
    mkdir($outputDir, 0777, true);
}

$diagrams = [
    '5.2_System_Architecture.png' => <<<EOD
%%{init: {'theme': 'default', 'themeVariables': { 'background': '#ffffff'}}}%%
flowchart TD
    subgraph Client Layer
        U["Web Browser (Device)"]
        H["HTML5 / CSS / UI Components"]
        JS["JavaScript Client Logic"]
        U --> H
        H <--> JS
    end
    subgraph Backend Services
        PHP["PHP Apache Web Server"]
        Auth["Authentication & Session Engine"]
        Ctrl["Routing & Logic Controllers"]
        PHP <--> Auth
        PHP <--> Ctrl
    end
    subgraph Data & Storage Layer
        MySQL[("MySQL (Local Database)")]
        LocalFS["Local File Storage / Assets"]
    end
    JS <-->|"HTTP GET/POST"| PHP
    Ctrl <-->|"SQL/PDO"| MySQL
    Ctrl -->|"Read"| LocalFS
EOD,

    '5.3_Use_Case_Matrix.png' => <<<EOD
%%{init: {'theme': 'default', 'themeVariables': { 'background': '#ffffff'}}}%%
flowchart TD
    U1(("User")) -->|"Open App"| UC1(["Provide Registration or Login Details"])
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
EOD,

    '5.4_Sequence_Diagram.png' => <<<EOD
%%{init: {'theme': 'default', 'themeVariables': { 'background': '#ffffff'}}}%%
sequenceDiagram
    actor U as User / Admin
    participant UI as Frontend (Browser)
    participant Auth as Auth Component
    participant PHP as PHP Backend
    participant DB as MySQL Database

    U->>UI: Submit Login or Search Query
    UI->>Auth: Validate Input & Session
    Auth-->>UI: Return Role & Access Status
    
    alt Admin Access Request
        U->>UI: Request Movie Modification (CRUD)
        UI->>PHP: Route to Admin Validation Rules
        PHP->>DB: Execute UPDATE/INSERT SQL Array
        DB-->>PHP: Acknowledge Success or Failure
        PHP-->>UI: Reload Admin Dashboard View
    else Standard User Browse Mode
        U->>UI: Select Region / Language Tab
        UI->>PHP: Request Filtered Movie Selection
        PHP->>DB: Process SELECT Movies by Language
        DB-->>PHP: Return Dataset List
        PHP-->>UI: Render HTML Movie Grid Elements
    end
    UI-->>U: Present Final Visual View to Actor
EOD,

    '5.5_Activity_Diagram.png' => <<<EOD
%%{init: {'theme': 'default', 'themeVariables': { 'background': '#ffffff'}}}%%
stateDiagram-v2
    [*] --> System_Access
    System_Access --> Authenticate_Session
    Authenticate_Session --> Verify_Credentials
    Verify_Credentials --> Check_User_Role
    
    state Check_User_Role <<choice>>
    Check_User_Role --> Admin_Flow: IF Admin User
    Check_User_Role --> User_Flow: IF Standard User
    
    Admin_Flow --> Access_Admin_Dashboard
    Access_Admin_Dashboard --> Manage_Movies
    Manage_Movies --> Run_Database_Updates
    Run_Database_Updates --> Show_Confirmation
    
    User_Flow --> Access_Movie_Catalog
    Access_Movie_Catalog --> Filter_Language_Category
    Filter_Language_Category --> Fetch_Filtered_Data
    Fetch_Filtered_Data --> Show_Movie_List
    Show_Movie_List --> View_Specific_Movie_Details
    
    Show_Confirmation --> End_Interaction
    View_Specific_Movie_Details --> End_Interaction
    
    End_Interaction --> [*]
EOD,

    '5.6.1_DFD_Level_0.png' => <<<EOD
%%{init: {'theme': 'default', 'themeVariables': { 'background': '#ffffff'}}}%%
flowchart LR
    subgraph DFD_Level_0 ["DFD Level 0 - cineMA Interaction Context"]
        direction LR
        U(("User")) <--> |"Movie Input / Browse"| SYS["cineMA System"]
        A(("Admin")) <--> |"Management Commands"| SYS
        SYS --> |"Store & Query Data"| DB1[("MySQL Database")]
        SYS <--> |"Auth & Sessions"| DB2[("Session Storage")]
        SYS --> |"Fetch Media"| API["Local File System"]
    end
EOD,

    '5.6.2_DFD_Level_1.png' => <<<EOD
%%{init: {'theme': 'default', 'themeVariables': { 'background': '#ffffff'}}}%%
flowchart TD
    subgraph DFD_Level_1 ["DFD Level 1 - Major Internal Processes"]
        direction TD
        U(("User"))
        A(("Admin"))
        U --> |"Interacts via UI"| P1["P1: Auth & Routing"]
        A --> |"Provides Credentials"| P1
        P1 --> |"Session Token"| D2[("D2: Local Session")]
        P1 --> |"User Role Detected"| P2["P2: User Navigation"]
        P1 --> |"Admin Role Detected"| P5["P5: Admin Handler"]
        P2 --> |"Select Language/Movie"| P3["P3: Query Processing"]
        P3 <--> |"Fetch Movie Data"| D1[("D1: MySQL DB")]
        P5 <--> |"CRUD Operations"| D1
        P3 --> |"Dataset"| P4["P4: Web Rendering Engine"]
        P5 --> |"Admin Dataset"| P4
        P4 --> |"Browser View Output"| U
        P4 --> |"Dashboard Output"| A
    end
EOD,

    '5.6.3_DFD_Level_2.png' => <<<EOD
%%{init: {'theme': 'default', 'themeVariables': { 'background': '#ffffff'}}}%%
flowchart TD
    subgraph DFD_Level_2 ["DFD Level 2 - cineMA Operation Pipeline"]
        input["Incoming Request"] --> N1["2.1: Validate Session & Input"]
        N1 --> N2["2.2: Extract Role Context"]
        N2 --> C1{"Is Admin Role?"}
        C1 -- "Yes" --> A1["2.3: Admin Operation Branch"]
        C1 -- "No" --> U1{"Is Search/Filter?"}
        U1 -- "Yes" --> U2["2.4: Query Catalog"]
        U1 -- "No" --> U3["2.5: User Auth / Default View"]
        A1 --> O["Generate UI Response + Update State"]
        U2 --> O
        U3 --> O
    end
EOD,

    '5.7_ER_Diagram.png' => <<<EOD
%%{init: {'theme': 'default', 'themeVariables': { 'background': '#ffffff'}}}%%
erDiagram
    ADMIN {
        int admin_id PK
        string admin_name
        string email
        string password
        string role
    }
    USER {
        int user_id PK
        string name
        string email
        string device_type
        datetime created_at
    }
    LANGUAGE {
        int language_id PK
        string language_name
        string language_code
    }
    MOVIE {
        int movie_id PK
        int language_id FK
        int admin_id FK
        string title
        string description
        string release_date
    }
    SESSION {
        int session_id PK
        int user_id FK
        datetime session_start
        string device_info
    }
    REVIEW {
        int review_id PK
        int user_id FK
        int movie_id FK
        string comment
        datetime created_at
    }

    ADMIN ||--o{ MOVIE : "manages"
    USER ||--o{ SESSION : "initiates"
    LANGUAGE ||--o{ MOVIE : "categorized_under"
    MOVIE ||--o{ REVIEW : "contains"
    USER ||--o{ REVIEW : "writes"
EOD,

    '5.8.4_Overall_System_Flow.png' => <<<EOD
%%{init: {'theme': 'default', 'themeVariables': { 'background': '#ffffff'}}}%%
flowchart TD
    L1(["Web App Launch"]) --> C1{"Active Session Valid?"}
    C1 -- "Yes" --> L2["Load User/Admin State"]
    C1 -- "No" --> L3["Login / Registration Page"]
    L3 --> L4["Authenticate against MySQL"]
    L4 --> L2
    L2 --> C2{"Determine Active Role?"}
    C2 -- "Admin Flow" --> A1["Admin Management Home"]
    C2 -- "User Flow" --> U1["User Browsing Home"]
    A1 --> AA{"Admin Action?"}
    AA -- "Add Movie" --> AM["Show Movie Entry Form"]
    AA -- "Edit Movie" --> EM["Show Editor Grid"]
    AA -- "Delete Movie" --> DM["Prompt Deletion"]
    AM --> AS["Commit to Database"]
    EM --> AS
    DM --> AS
    U1 --> UA{"User Action?"}
    UA -- "Pick Language" --> SL["Filter Movie List"]
    UA -- "Search By Title" --> S["Keyword Match DB"]
    UA -- "View Movie" --> VD["Load Detail Page"]
    SL --> SR["Retrieve Results"]
    S --> SR
    VD --> SR
    AS --> DB3(["System Updated & Synced"])
    SR --> DB3
EOD
];

foreach ($diagrams as $filename => $code) {
    // Append background query parameter to the URL to force solid white canvas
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
    // Allow large diagrams to be processed without immediate timeout
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $response = curl_exec($ch);
    $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpcode == 200) {
        file_put_contents("$outputDir/$filename", $response);
        echo "Generated $filename\n";
    } else {
        echo "Failed to generate $filename. HTTP STATUS: $httpcode\n";
        $errorPreview = substr($response, 0, 500);
        echo "Response Error: " . $errorPreview . "\n";
    }
}
?>
