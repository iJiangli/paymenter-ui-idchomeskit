param([string]$Version = '0.4.0')
$ErrorActionPreference = 'Stop'
if ($Version -notmatch '^\d+\.\d+\.\d+$') { throw 'Expected a numeric semantic version.' }
$projectRoot = Split-Path -Parent $PSScriptRoot
$stageDirectory = Join-Path $projectRoot ('output/package-' + [guid]::NewGuid().ToString('N') + '/IdcHomesUiKit')
$artifactDirectory = Join-Path $projectRoot 'output/artifacts'
New-Item -ItemType Directory -Force -Path $stageDirectory, $artifactDirectory | Out-Null
foreach ($name in @('IdcHomesUiKit.php', 'resources', 'third_party', 'LICENSE', 'THIRD_PARTY_NOTICES.md', 'README.md', 'CHANGELOG.md')) {
    Copy-Item -LiteralPath (Join-Path $projectRoot $name) -Destination $stageDirectory -Recurse
}
$archivePath = Join-Path $artifactDirectory "IdcHomesUiKit-$Version.zip"
Add-Type -AssemblyName System.IO.Compression
$zipStream = [IO.File]::Open($archivePath, [IO.FileMode]::Create)
$zip = New-Object IO.Compression.ZipArchive($zipStream, [IO.Compression.ZipArchiveMode]::Create, $false)
try {
    foreach ($file in Get-ChildItem -LiteralPath $stageDirectory -Recurse -File) {
        $relative = $file.FullName.Substring($stageDirectory.Length).TrimStart([char]92, [char]47).Replace([char]92, [char]47)
        $entry = $zip.CreateEntry('IdcHomesUiKit/' + $relative)
        $entryStream = $entry.Open()
        $sourceStream = [IO.File]::OpenRead($file.FullName)
        try { $sourceStream.CopyTo($entryStream) } finally { $sourceStream.Dispose(); $entryStream.Dispose() }
    }
} finally { $zip.Dispose(); $zipStream.Dispose() }
$hash = Get-FileHash -LiteralPath $archivePath -Algorithm SHA256
"$($hash.Hash.ToLower())  $([IO.Path]::GetFileName($archivePath))" | Set-Content -LiteralPath ($archivePath + '.sha256') -Encoding ascii
Write-Output $archivePath
