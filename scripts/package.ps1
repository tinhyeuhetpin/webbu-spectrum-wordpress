$ErrorActionPreference='Stop'
Set-Location (Join-Path $PSScriptRoot '..')
$out='dist/v2.3.0'
New-Item -ItemType Directory -Force "$out/screenshots" | Out-Null
foreach($slug in 'webbu-spectrum','webbu-core'){
    Get-ChildItem -LiteralPath $slug -Filter *.php -Recurse | ForEach-Object {
        php -l $_.FullName | Out-Null
        if($LASTEXITCODE){throw $_.Name}
    }
    $name=$slug.Replace('webbu','maxlab')
    $target="$out/$name-v2.3.0-install.zip"
    Compress-Archive -LiteralPath $slug -DestinationPath $target -Force
    $zip=[IO.Compression.ZipFile]::OpenRead((Resolve-Path $target))
    try{
        foreach($entry in $zip.Entries){
            if(!$entry.FullName.StartsWith("$slug/") -or $entry.FullName -match '(advanced-custom-fields|polylang-pro|wp-config|node_modules|\.sql|\.git|\.codex|\.env|\.log|\.zip)'){throw $entry.FullName}
        }
    }finally{$zip.Dispose()}
}
