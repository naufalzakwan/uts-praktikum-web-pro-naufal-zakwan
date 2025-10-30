
$files = Get-ChildItem -Path "." -Filter "*.php" -Exclude "vendor" | Where-Object { $_.DirectoryName -notlike "*vendor*" }

foreach ($file in $files) {
    Write-Host "Processing: $($file.Name)"
    
    $content = Get-Content $file.FullName -Raw
    

    $content = $content -replace '<!--.*?-->', ''
    
  
    $content = $content -replace '(?m)^\s*//.*$', ''
    
 
    $content = $content -replace '\s+//[^\r\n]*', ''
    
  
    $content = $content -replace '(?m)^\s*$(\r?\n){2,}', "`r`n"
    
    Set-Content -Path $file.FullName -Value $content -NoNewline
}

Write-Host "Done! All comments removed."
