$phpFiles = Get-ChildItem -Path "." -Filter "*.php"
$includesDir = [System.IO.Path]::GetFullPath("includes")

foreach ($file in $phpFiles) {
    # Skip files inside the includes folder
    if ($file.FullName.StartsWith($includesDir)) { continue }

    $content = Get-Content $file.FullName -Raw

    # Replace Header
    $content = $content -replace '(?si)<!DOCTYPE html>\s*<html.*?</header>', "<?php include_once 'includes/header.php'; ?>"
    
    # Replace Navbar
    $content = $content -replace '(?si)<!-- ===================== NAVBAR ===================== -->\s*<nav class="navbar" id="navbar">.*?</nav>', "<?php include_once 'includes/navbar.php'; ?>"
    
    # Replace Sidebar
    $content = $content -replace '(?si)<!-- ===== SIDEBAR ===== -->\s*<aside class="sidebar">.*?</aside>', "<?php include_once 'includes/sidebar.php'; ?>"
    
    # Replace Footer (and closing tags)
    $content = $content -replace '(?si)<!-- ===================== FOOTER ===================== -->\s*<footer class="site-footer">.*?</html>', "<?php include_once 'includes/footer.php'; ?>"

    Set-Content -Path $file.FullName -Value $content -Encoding UTF8
}

Write-Host "Refactoring completed!"
