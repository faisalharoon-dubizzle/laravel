```mermaid
graph TD
    %% Define the primary flowchart structure
    Start([User Requests Page]) --> Router[Laravel Route activates Controller]
    Router --> ViewCall[Controller calls view 'home']
    
    %% Cache Decision
    ViewCall --> CheckCache{Does cached PHP file<br>exist in storage?}
    
    %% No path (Compilation process)
    CheckCache -- No / File Modified --> FindBlade[Locate home.blade.php]
    FindBlade --> CompileEngine[Blade Engine parses file]
    CompileEngine --> ReplaceDirectives[Replace @if, @foreach with standard PHP]
    ReplaceDirectives --> StripSyntax[Convert {{ $var }} to htmlspecialchars]
    StripSyntax --> SaveCache[Save compiled file to<br>storage/framework/views/]
    
    %% Yes path & merging paths
    CheckCache -- Yes / Unchanged --> LoadCache[Load existing cached PHP file]
    SaveCache --> LoadCache
    
    %% Execution process
    LoadCache --> PHPExec[PHP Engine executes the file]
    PHPExec --> InjectData[Inject Controller variables into HTML]
    InjectData --> GenerateHTML[Generate final clean HTML string]
    GenerateHTML --> Response([Send HTML Response to Browser])

    %% Visual Styling for clarity
    style Start fill:#2ecc71,stroke:#27ae60,stroke-width:2px,color:#fff
    style CheckCache fill:#f1c40f,stroke:#f39c12,stroke-width:2px,color:#000
    style SaveCache fill:#e67e22,stroke:#d35400,stroke-width:2px,color:#fff
    style LoadCache fill:#3498db,stroke:#2980b9,stroke-width:2px,color:#fff
    style Response fill:#e74c3c,stroke:#c0392b,stroke-width:2px,color:#fff
```
