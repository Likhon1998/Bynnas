# Run once as Administrator to enable http://bynnas.test
$ErrorActionPreference = 'Stop'

$hosts = "$env:SystemRoot\System32\drivers\etc\hosts"
$line = '127.0.0.1      bynnas.test #laragon magic!'
$content = Get-Content $hosts -Raw
if ($content -notmatch 'bynnas\.test') {
    Add-Content -Path $hosts -Value "`r`n$line"
    Write-Host 'Added bynnas.test to hosts'
} else {
    Write-Host 'hosts already has bynnas.test'
}

$httpd = 'C:\xampp\apache\bin\httpd.exe'
if (Test-Path $httpd) {
    & $httpd -k restart
    Write-Host 'Apache restarted'
} else {
    Write-Host 'httpd.exe not found at C:\xampp\apache\bin\httpd.exe'
}

Write-Host 'Open http://bynnas.test'
