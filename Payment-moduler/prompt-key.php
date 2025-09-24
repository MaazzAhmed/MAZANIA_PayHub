<!DOCTYPE html>
<html>
<head>
    <title>Enter Access Key</title>
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.27/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        body {
            background: transparent !important;
        }
    </style>
</head>
<body>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.27/dist/sweetalert2.all.min.js"></script>
    <script>
        function simpleEncrypt(text) {
            const encoded = btoa(text);
            const obfuscated = encoded.split('').reverse().join('') + 'XYZ123';
            return btoa(obfuscated);
        }

        // Show prompt immediately when page loads
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: 'Access Key Required',
                input: 'text',
                inputLabel: 'Enter your access key',
                inputPlaceholder: 'admin123456 or user123456',
                showCancelButton: false,
                confirmButtonText: 'Submit',
                allowOutsideClick: false,
                allowEscapeKey: false,
                backdrop: 'rgba(0,0,0,0.8)',
                preConfirm: (key) => {
                    if (!key) {
                        Swal.showValidationMessage('Key is required');
                        return false;
                    }
                    
                    try {
                        const encryptedKey = simpleEncrypt(key);
                        window.location.href = window.location.pathname + '?key=' + encodeURIComponent(encryptedKey);
                    } catch (error) {
                        Swal.showValidationMessage('Encryption failed');
                        return false;
                    }
                }
            });
        });
    </script>
</body>
</html>