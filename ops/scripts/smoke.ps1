$ErrorActionPreference = "Stop"

Write-Host "== Waqqit Smoke =="

$repo = (Get-Location).Path
$paths = @(
  "ops\scripts\scan_no_ai.ps1",
  "ops\scripts\scan_secrets.ps1",
  "wp-plugin\waqqit-core\waqqit-core.php",
  "wp-plugin\waqqit-core\includes\db.php",
  "wp-plugin\waqqit-core\includes\prayer.php",
  "wp-plugin\waqqit-core\includes\scheduler.php",
  "wp-plugin\waqqit-core\includes\rest.php",
  "wp-plugin\waqqit-core\includes\admin.php",
  "wp-plugin\waqqit-core\includes\shortcode.php"
)

foreach ($p in $paths) {
  if (-not (Test-Path (Join-Path $repo $p))) {
    Write-Host "Missing: $p" -ForegroundColor Red
    exit 1
  }
}

Write-Host "OK: Required files exist." -ForegroundColor Green
