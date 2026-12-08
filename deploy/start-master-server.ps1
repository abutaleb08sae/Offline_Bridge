[CmdletBinding()]
param(
    [ValidateRange(1, 65535)]
    [int]$Port = 8000
)

$ErrorActionPreference = 'Stop'

$repositoryRoot = Resolve-Path (Join-Path $PSScriptRoot '..')
$artisanPath = Join-Path $repositoryRoot 'artisan'
if (-not (Test-Path -LiteralPath $artisanPath -PathType Leaf)) {
    throw "Laravel artisan was not found at '$artisanPath'."
}

$php = Get-Command php -ErrorAction Stop
$getNetIPAddress = Get-Command Get-NetIPAddress -ErrorAction SilentlyContinue
if ($getNetIPAddress) {
    $lanAddresses = @(
        Get-NetIPAddress -AddressFamily IPv4 |
            Where-Object {
                $_.AddressState -eq 'Preferred' -and
                $_.IPAddress -notmatch '^(127\.|169\.254\.)'
            } |
            Select-Object -ExpandProperty IPAddress -Unique
    )

    if ($lanAddresses.Count -gt 0) {
        Write-Host 'Open OfflineBridge from student workstations at:'
        foreach ($address in $lanAddresses) {
            Write-Host "  http://${address}:$Port"
        }
    } else {
        Write-Warning 'No active non-loopback IPv4 address was detected.'
    }
} else {
    Write-Warning 'Get-NetIPAddress is unavailable; the server will start without listing LAN addresses.'
}

Write-Host "Starting OfflineBridge on 0.0.0.0:$Port. Allow inbound TCP $Port on the private firewall profile if needed."
Set-Location -LiteralPath $repositoryRoot
& $php.Source artisan serve --host=0.0.0.0 "--port=$Port"
exit $LASTEXITCODE