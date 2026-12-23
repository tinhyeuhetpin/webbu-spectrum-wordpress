$ErrorActionPreference='Stop'
Set-Location (Join-Path $PSScriptRoot '..')
$out='dist/v2.2.0'
git archive -o "$out/maxlab-spectrum-v2.2.0-source.zip" HEAD webbu-spectrum webbu-core docs tests scripts README.md AGENTS.md NOTES.md DECISIONS.md HANDOVER.md CHANGELOG.md PROJECT-STATUS.md .gitignore
if($LASTEXITCODE){throw 'git archive'}
$docs=@{
    'UPGRADE-2.1-TO-2.2'='upgrade-guide'
    'ADMIN-GUIDE'='admin-guide'
    'WB-004-AUDIT-REPORT'='audit-report'
    'TEST-REPORT'='test-report'
    'WB-004-TEST-MATRIX'='WB-004-TEST-MATRIX'
    'CATEGORY-GUIDE'='CATEGORY-GUIDE'
    'FEATURED-NEWS-GUIDE'='FEATURED-NEWS-GUIDE'
    'PERFORMANCE'='performance'
    'ROLLBACK-GUIDE'='rollback-guide'
}
foreach($name in $docs.Keys){
    $text=Get-Content -LiteralPath "docs/$name.md" -Raw -Encoding utf8
    $text.Replace('](images/','](screenshots/') | Set-Content -LiteralPath "$out/$($docs[$name]).md" -Encoding utf8 -NoNewline
}
Push-Location $out
try{
    Get-ChildItem -File -Recurse | Where-Object Name -ne 'checksums.sha256' | Sort-Object FullName | ForEach-Object {
        $rel=[IO.Path]::GetRelativePath($PWD.Path,$_.FullName).Replace('\','/')
        (Get-FileHash -LiteralPath $_.FullName -Algorithm SHA256).Hash.ToLowerInvariant()+'  '+$rel
    } | Set-Content checksums.sha256 -Encoding ascii
}finally{Pop-Location}
