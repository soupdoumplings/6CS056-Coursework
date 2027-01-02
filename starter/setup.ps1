param([string]$Workspace = 'C:\Developer\FYP')
$ErrorActionPreference = 'Stop'
$target = Join-Path $Workspace 'aurea'
if (Test-Path $target) { throw "Already exists: $target. Setup will not overwrite your work." }
foreach ($cmd in @('php','composer','node','npm')) {
    if (-not (Get-Command $cmd -ErrorAction SilentlyContinue)) { throw "$cmd is required. Install it before setup." }
}
& php -r 'exit(PHP_VERSION_ID < 80200 ? 1 : 0);'
if ($LASTEXITCODE -ne 0) { throw 'Laravel 12 needs PHP 8.2 or newer.' }
New-Item -ItemType Directory -Force -Path $Workspace | Out-Null
& composer create-project 'laravel/laravel' $target '^12.0' --no-interaction
if ($LASTEXITCODE -ne 0) { throw 'Composer failed. Inspect its output before retrying.' }
Get-ChildItem -Path (Join-Path $PSScriptRoot 'overlay') -Force | ForEach-Object {
    Copy-Item $_.FullName -Destination $target -Recurse -Force
}
Push-Location $target
try {
    & npm install
    if ($LASTEXITCODE -ne 0) { throw 'npm install failed.' }
    & npm run build
    if ($LASTEXITCODE -ne 0) { throw 'Vite build failed.' }
    Write-Host "AUREA initialized in $target" -ForegroundColor Green
    Write-Host 'Next: configure MySQL in .env using .env.mysql.example (in starter), then run php artisan config:clear, php artisan migrate, php artisan aurea:check-database and php artisan serve.'
} finally { Pop-Location }
