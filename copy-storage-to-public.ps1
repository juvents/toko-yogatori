$src = Join-Path $PSScriptRoot 'storage\app\public'
$dst = Join-Path $PSScriptRoot 'public\storage'
if (-Not (Test-Path $dst)) {
    New-Item -ItemType Directory -Path $dst | Out-Null
}
Get-ChildItem -Path $src -Recurse | ForEach-Object {
    $relative = $_.FullName.Substring($src.Length + 1)
    $target = Join-Path $dst $relative
    $dir = Split-Path $target
    if (-Not (Test-Path $dir)) {
        New-Item -ItemType Directory -Path $dir | Out-Null
    }
    Copy-Item -Path $_.FullName -Destination $target -Force
}
Write-Host 'copied'