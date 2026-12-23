$ErrorActionPreference='Stop'
Set-Location (Join-Path $PSScriptRoot '..')
$out='dist/v2.1.0'
git archive -o "$out/webbu-spectrum-v2.1.0-source.zip" HEAD webbu-spectrum webbu-core docs tests scripts README.md AGENTS.md NOTES.md DECISIONS.md HANDOVER.md CHANGELOG.md PROJECT-STATUS.md .gitignore
if($LASTEXITCODE){throw 'git archive'}
foreach($name in 'installation','admin','migration','rollback','test-report','performance'){
    $slug=if($name -in 'migration','admin','rollback'){"$name-guide"}else{$name}
    $file=if($name -eq 'installation'){'installation-guide'}else{$slug}
    Copy-Item -LiteralPath ("docs/"+$slug.ToUpperInvariant()+".md") -Destination "$out/$file.md"
}
Push-Location $out
try{
    Get-ChildItem -File -Recurse | Where-Object Name -ne 'checksums.sha256' | Sort-Object FullName | ForEach-Object {
        $rel=[IO.Path]::GetRelativePath($PWD.Path,$_.FullName).Replace('\','/')
        (Get-FileHash -LiteralPath $_.FullName -Algorithm SHA256).Hash.ToLowerInvariant()+'  '+$rel
    } | Set-Content checksums.sha256 -Encoding ascii
}finally{Pop-Location}
