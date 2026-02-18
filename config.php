<?php
/**
 * PacePilot Configuration File
 * 
 * Database, API, and application settings (Windows Version)
 */

// Error reporting (disable in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Session configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 0); // Disabled for local development on Windows
ini_set('session.use_strict_mode', 1);

// Timezone setting
date_default_timezone_set('UTC');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'pacepilot');
define('DB_USER', 'root'); // Change in production
define('DB_PASS', ''); // Change in production
define('DB_CHARSET', 'utf8mb4');

// Hugging Face API Configuration
define('HF_API_KEY', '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'); // Replace with actual key
define('HF_TASK_MODEL', 'distilbert-base-uncased');
define('HF_SENTIMENT_MODEL', 'finiteautomata/bertweet-base-sentiment-analysis');

// Application Paths - Windows specific
define('APP_ROOT', dirname(__DIR__));
define('AI_SCRIPTS_PATH', APP_ROOT . '\pacepilot\ai_integration\\'); // Using Windows backslashes

// Security Configuration
define('PEPPER', 'your_random_pepper_string'); // Add to password hashes
define('CSRF_TOKEN_NAME', 'csrf_token');
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_TIME', 15 * 60); // 15 minutes in seconds

// Database connection function

function getDBConnection() {
    static $conn = null;
    
    if ($conn === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_PERSISTENT         => false,
            ];
            
            $conn = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log("Database connection failed: " . $e->getMessage());
            die("Database connection error. Please try again later.");
        }
    }
    
    return $conn;
}

// Utility function to call Python AI scripts - Windows specific
function callPythonScript($scriptName, $inputData) {
    $scriptPath = AI_SCRIPTS_PATH . $scriptName;
    
    if (!file_exists($scriptPath)) {
        error_log("AI script not found: {$scriptPath}");
        return ['status' => 'error', 'error' => 'Script not found'];
    }

    // Create a temporary file with proper permissions
    $tempFile = tempnam(sys_get_temp_dir(), 'pyinput');
    if ($tempFile === false) {
        error_log("Failed to create temp file");
        return ['status' => 'error', 'error' => 'Failed to create temp file'];
    }

    // Write JSON to temp file
    $jsonInput = json_encode($inputData, JSON_UNESCAPED_SLASHES);
    if (file_put_contents($tempFile, $jsonInput) === false) {
        error_log("Failed to write to temp file");
        unlink($tempFile);
        return ['status' => 'error', 'error' => 'Failed to write input data'];
    }

    // Build command with proper escaping
    $pythonPath = 'C:\Users\Varsha\AppData\Local\Programs\Python\Python311\python.exe';
    $command = escapeshellcmd("{$pythonPath} \"{$scriptPath}\" \"{$tempFile}\" 2>&1");
    
    try {
        $output = shell_exec($command);
        unlink($tempFile); // Clean up
        
        if (empty($output)) {
            error_log("Empty output from script");
            return ['status' => 'error', 'error' => 'Empty script output'];
        }

        // Try to find JSON in output
        $jsonStart = strpos($output, '{');
        $jsonEnd = strrpos($output, '}');
        
        if ($jsonStart === false || $jsonEnd === false) {
            error_log("No JSON found in output: " . $output);
            return [
                'status' => 'error',
                'error' => 'No valid JSON response',
                'raw_output' => $output
            ];
        }

        $jsonString = substr($output, $jsonStart, $jsonEnd - $jsonStart + 1);
        $result = json_decode($jsonString, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log("JSON decode error: " . json_last_error_msg());
            return [
                'status' => 'error',
                'error' => 'Invalid JSON response',
                'raw_output' => $output
            ];
        }
        
        return $result;
    } catch (Exception $e) {
        if (file_exists($tempFile)) {
            unlink($tempFile);
        }
        error_log("Script execution error: " . $e->getMessage());
        return ['status' => 'error', 'error' => $e->getMessage()];
    }
}

// CSRF protection functions
function generateCSRFToken() {
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

function validateCSRFToken($token) {
    return isset($_SESSION[CSRF_TOKEN_NAME]) && 
           hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

// Start session securely
function secureSessionStart() {
    if (session_status() === PHP_SESSION_NONE) {
        session_name('PacePilot_Session');
        
        // Windows-specific session path (optional)
        $sessionPath = sys_get_temp_dir() . '\pacepilot_sessions';
        if (!file_exists($sessionPath)) {
            mkdir($sessionPath, 0700, true);
        }
        ini_set('session.save_path', $sessionPath);
        
        session_start();
        
        // Regenerate ID periodically
        if (!isset($_SESSION['created'])) {
            $_SESSION['created'] = time();
        } elseif (time() - $_SESSION['created'] > 1800) { // 30 minutes
            session_regenerate_id(true);
            $_SESSION['created'] = time();
        }
    }
}

// Initialize session if not already started
secureSessionStart();
?>