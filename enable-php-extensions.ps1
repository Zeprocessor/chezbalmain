# Script PowerShell pour activer les extensions PHP SQLite
# À exécuter en tant qu'Administrateur

$phpIniPath = "C:\Program Files\php\php.ini"

Write-Host "=== Activation des extensions PHP SQLite ===" -ForegroundColor Cyan
Write-Host ""

# Vérifier si le fichier existe
if (-not (Test-Path $phpIniPath)) {
    Write-Host "ERREUR: Le fichier php.ini n'a pas été trouvé à: $phpIniPath" -ForegroundColor Red
    Write-Host "Veuillez vérifier le chemin de votre installation PHP." -ForegroundColor Yellow
    Read-Host "Appuyez sur Entrée pour quitter"
    exit
}

# Lire le contenu du fichier
$content = Get-Content $phpIniPath -Raw

# Créer une sauvegarde
$backupPath = "$phpIniPath.backup-$(Get-Date -Format 'yyyyMMdd-HHmmss')"
Copy-Item $phpIniPath $backupPath
Write-Host "Sauvegarde créée: $backupPath" -ForegroundColor Green

# Activer les extensions
$modified = $false

# Extension fileinfo
if ($content -match ';extension=fileinfo') {
    $content = $content -replace ';extension=fileinfo', 'extension=fileinfo'
    Write-Host "✓ Extension fileinfo activée" -ForegroundColor Green
    $modified = $true
} elseif ($content -match 'extension=fileinfo') {
    Write-Host "✓ Extension fileinfo déjà activée" -ForegroundColor Yellow
} else {
    Write-Host "⚠ Extension fileinfo non trouvée dans php.ini" -ForegroundColor Red
}

# Extension pdo_sqlite
if ($content -match ';extension=pdo_sqlite') {
    $content = $content -replace ';extension=pdo_sqlite', 'extension=pdo_sqlite'
    Write-Host "✓ Extension pdo_sqlite activée" -ForegroundColor Green
    $modified = $true
} elseif ($content -match 'extension=pdo_sqlite') {
    Write-Host "✓ Extension pdo_sqlite déjà activée" -ForegroundColor Yellow
} else {
    Write-Host "⚠ Extension pdo_sqlite non trouvée dans php.ini" -ForegroundColor Red
}

# Extension sqlite3
if ($content -match ';extension=sqlite3') {
    $content = $content -replace ';extension=sqlite3', 'extension=sqlite3'
    Write-Host "✓ Extension sqlite3 activée" -ForegroundColor Green
    $modified = $true
} elseif ($content -match 'extension=sqlite3') {
    Write-Host "✓ Extension sqlite3 déjà activée" -ForegroundColor Yellow
} else {
    Write-Host "⚠ Extension sqlite3 non trouvée dans php.ini" -ForegroundColor Red
}

# Sauvegarder les modifications
if ($modified) {
    try {
        Set-Content -Path $phpIniPath -Value $content -NoNewline
        Write-Host ""
        Write-Host "=== Modifications enregistrées avec succès ===" -ForegroundColor Green
        Write-Host ""
        Write-Host "IMPORTANT:" -ForegroundColor Cyan
        Write-Host "- Fermez TOUS vos terminaux/consoles ouvertes" -ForegroundColor Yellow
        Write-Host "- Ouvrez un NOUVEAU terminal" -ForegroundColor Yellow
        Write-Host "- Exécutez: php -m" -ForegroundColor Yellow
        Write-Host "- Vérifiez que fileinfo, pdo_sqlite et sqlite3 sont listés" -ForegroundColor Yellow
    } catch {
        Write-Host ""
        Write-Host "ERREUR lors de l'enregistrement:" -ForegroundColor Red
        Write-Host $_.Exception.Message -ForegroundColor Red
        Write-Host ""
        Write-Host "Vous devez exécuter ce script en tant qu'Administrateur." -ForegroundColor Yellow
    }
} else {
    Write-Host ""
    Write-Host "Aucune modification nécessaire." -ForegroundColor Yellow
}

Write-Host ""
Read-Host "Appuyez sur Entrée pour quitter"
