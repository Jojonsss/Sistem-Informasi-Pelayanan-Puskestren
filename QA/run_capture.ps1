$phpPath = "C:\laragon\bin\php\php-8.3.35-Win32-vs16-x64\php.exe"
$artisanPath = "c:\laragon\www\Sistem-Informasi-Pelayanan-Puskestren\myApp\artisan"
$nodePath = "C:\Program Files\nodejs\node.exe"
$scriptPath = "c:\laragon\www\Sistem-Informasi-Pelayanan-Puskestren\QA\capture_screenshots.js"

Write-Host "Memulai Laravel development server di port 8000..."
$serverProcess = Start-Process -FilePath $phpPath -ArgumentList "$artisanPath serve --port=8000" -PassThru

Start-Sleep -Seconds 3

try {
    Write-Host "Menjalankan script Puppeteer capture screenshots..."
    & $nodePath $scriptPath
} finally {
    Write-Host "Menghentikan server Laravel..."
    Stop-Process -Id $serverProcess.Id -Force
}
