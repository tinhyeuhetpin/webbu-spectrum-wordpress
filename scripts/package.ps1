$ErrorActionPreference='Stop'
Set-Location (Join-Path $PSScriptRoot '..')
$out='dist/v2.1.1'
New-Item -ItemType Directory -Force "$out/screenshots" | Out-Null
foreach($slug in 'webbu-spectrum','webbu-core'){
    Get-ChildItem -LiteralPath $slug -Filter *.php -Recurse | ForEach-Object {
        php -l $_.FullName | Out-Null
        if($LASTEXITCODE){throw $_.Name}
    }
    $version=if($slug -eq 'webbu-core'){'2.1.1'}else{'2.1.0'}
    $target="$out/$slug-v$version-install.zip"
    Compress-Archive -LiteralPath $slug -DestinationPath $target -Force
    $zip=[IO.Compression.ZipFile]::OpenRead((Resolve-Path $target))
    try{
        foreach($entry in $zip.Entries){
            if(!$entry.FullName.StartsWith("$slug/") -or $entry.FullName -match '(advanced-custom-fields|polylang-pro|wp-config|node_modules|\.sql|\.git|\.codex|\.env|\.log|\.zip)'){throw $entry.FullName}
        }
    }finally{$zip.Dispose()}
}
