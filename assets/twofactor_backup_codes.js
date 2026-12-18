const button = document.getElementById('twofactor-download-codes');
const list = document.getElementById('twofactor-backup-codes');

if (button && list) {
    // OneEleven replaces the button when applying the native admin theme.
    button.closest('form').addEventListener('click', event => {
        if (!event.target.closest('#twofactor-download-codes')) return;
        const codes = Array.from(list.children, row => row.textContent.trim());
        const file = new Blob([codes.join('\r\n') + '\r\n'], { type: 'text/plain;charset=utf-8' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(file);
        link.download = 'TwoFactor-' + location.hostname + '-backup-codes.txt';
        document.body.appendChild(link);
        link.click();
        link.remove();
        setTimeout(() => URL.revokeObjectURL(link.href), 1000);
    });
    button.hidden = false;
}
