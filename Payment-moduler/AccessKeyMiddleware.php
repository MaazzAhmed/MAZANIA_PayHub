<?php 
class AccessKeyMiddleware {
   public function handle() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $keysPath = __DIR__ . '/storage/app/keys.json';
    if (!file_exists($keysPath)) {
        die("Keys file not found at: $keysPath");
    }

    $keysContent = file_get_contents($keysPath);
    $validKeys = json_decode($keysContent, true);

    $currentUri = $_SERVER['REQUEST_URI'] ?? '';
    if (strpos($currentUri, '/denied') !== false) {
        return;
    }

    $encryptedKey = $_GET['key'] ?? null;

    if ($encryptedKey) {
        try {
            $decryptedKey = $this->simpleDecrypt($encryptedKey);

            if ($decryptedKey === $validKeys['admin']) {
                $_SESSION['role'] = 'admin';
                session_write_close(); // ✅ unlock session
                return;
            }

            if ($decryptedKey === $validKeys['user']) {
                $_SESSION['role'] = 'user';
                session_write_close(); // ✅ unlock session
                return;
            }

            session_unset();
            session_destroy();
            header('Location: denied.php');
            exit;

        } catch (Exception $e) {
            session_unset();
            session_destroy();
            header('Location: denied.php');
            exit;
        }
    }

    if (isset($_SESSION['role'])) {
        session_write_close(); // ✅ unlock session before continuing
        return;
    }

    $this->showKeyPrompt();
    exit;
}

    
    private function simpleDecrypt($encryptedText) {
        try {
            $step1 = base64_decode($encryptedText);
            $step2 = substr($step1, 0, -6); 
            $step3 = strrev($step2); 
            $originalKey = base64_decode($step3);
            return $originalKey;
        } catch (Exception $e) {
            throw new Exception('Decryption failed');
        }
    }
    
    private function showKeyPrompt() {
        
        if (headers_sent()) {
            die("Headers already sent - cannot show key prompt");
        }
        
        while (ob_get_level()) {
            ob_end_clean();
        }
        
        include __DIR__ . '/prompt-key.php';
        exit;
    }
}
?>
