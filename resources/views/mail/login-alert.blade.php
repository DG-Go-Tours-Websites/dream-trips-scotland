<!DOCTYPE html>
<html lang="en">
<body style="font-family: Arial, sans-serif; color: #14212c; line-height: 1.5;">
    <h2 style="margin: 0 0 12px;">Repeated failed sign-ins to the {{ site('brand_name') }} admin</h2>
    <p>An address has been blocked after too many failed attempts.</p>
    <table cellpadding="6" style="border-collapse: collapse;">
        <tr><td><strong>IP address</strong></td><td>{{ $ip }}</td></tr>
        <tr><td><strong>Failed attempts</strong></td><td>{{ $attempts }} in {{ $windowMinutes }} minutes</td></tr>
        <tr><td><strong>Accounts tried</strong></td><td>{{ $emailsTried ? implode(', ', $emailsTried) : 'none (no email given)' }}</td></tr>
        <tr><td><strong>Blocked until</strong></td><td>{{ $blockedUntil ? $blockedUntil->format('j M Y, H:i').' UTC' : 'until someone removes the block' }}</td></tr>
    </table>
    <p>If this was you or a colleague, remove the block here: <a href="{{ $unblockUrl }}">{{ $unblockUrl }}</a></p>
    <p style="color: #5b6b78; font-size: 13px;">No action is needed otherwise. This message is sent by the Security tab of the website admin.</p>
</body>
</html>
