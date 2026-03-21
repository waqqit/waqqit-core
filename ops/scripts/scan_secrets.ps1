$ErrorActionPreference = "Stop"

Write-Host "Scanning repo for secrets patterns..."

$patterns = @(
  "BEGIN OPENSSH PRIVATE KEY",
  "BEGIN RSA PRIVATE KEY",
  "AKIA[0-9A-Z]{16}",
  "ghp_[A-Za-z0-9]{30,}",
  "github_pat_[A-Za-z0-9_]{20,}",
  "xox[baprs]-[A-Za-z0-9-]{10,}",
  "AIza[0-9A-Za-z\-_]{35}"
)

$files = Get-ChildItem -Recurse -File | Where-Object {
  $_.FullName -notmatch "\\ops\\scripts\\" -and
  $_.FullName -notmatch "\\.github\\workflows\\"
}

foreach ($pattern in $patterns) {
  $hits = $files | Select-String -Pattern $pattern -AllMatches -ErrorAction SilentlyContinue
  if ($hits) {
    Write-Host "FAILED: Potential secret found for pattern: $pattern" -ForegroundColor Red
    $hits | ForEach-Object { Write-Host $_.Path ":" $_.LineNumber ":" $_.Line }
    exit 1
  }
}

Write-Host "OK: No secrets found." -ForegroundColor Green
