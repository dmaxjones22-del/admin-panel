# PHP syntax check for all .php files under the project root.
$ErrorActionPreference = 'Stop'
$root = Split-Path -Parent $PSScriptRoot
$files = Get-ChildItem -Path $root -Filter '*.php' -Recurse -File
$failed = @()
foreach ($f in $files) {
    & php -l $f.FullName 2>&1 | Out-Null
    if ($LASTEXITCODE -ne 0) {
        $failed += $f.FullName
    }
}
if ($failed.Count -gt 0) {
    Write-Host "PHP lint failed for:" -ForegroundColor Red
    $failed | ForEach-Object { Write-Host $_ }
    exit 1
}
Write-Host "OK: $($files.Count) PHP file(s) passed php -l" -ForegroundColor Green
exit 0
