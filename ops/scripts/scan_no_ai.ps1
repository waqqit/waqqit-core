$ErrorActionPreference = "Stop"

$target = "wp-plugin\waqqit-core"
$patterns = @(
  "ollama",
  "openai",
  "anthropic",
  "gemini",
  "llm",
  "langchain",
  "llamaindex"
)

Write-Host "Scanning $target for AI runtime indicators..."

foreach ($pat in $patterns) {
  $hits = Select-String -Path "$target\**\*" -Pattern $pat -SimpleMatch -ErrorAction SilentlyContinue
  if ($hits) {
    Write-Host "FAILED: Found '$pat' in plugin runtime:" -ForegroundColor Red
    $hits | ForEach-Object { Write-Host $_.Path ":" $_.LineNumber ":" $_.Line }
    exit 1
  }
}

Write-Host "OK: No AI runtime indicators found." -ForegroundColor Green
