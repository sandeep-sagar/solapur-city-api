<?php

declare(strict_types=1);

// 1. Set response headers for JSON API
header('Content-Type: application/json; charset=utf-8');

// =========================================================================
// CONFIGURATION
// =========================================================================
$dbHost = '127.0.0.1';
$dbName = 'caa';
$dbUser = 'root';
$dbPass = '';
$dbCharset = 'utf8mb4';

// Replace with a strong, securely stored secret token (e.g., from $_ENV)
const API_BEARER_TOKEN = '$@!aPuodufedm334343$$#@@3232';

// Whitelist of allowed tables to prevent SQL Injection
// (Table names cannot be bound as PDO parameters)
const ALLOWED_TABLES = [
    'apaleSarkarComplaint' => 'apale_sarkar_complaint_cmd',
    'characterVerification' => 'character_verification_cmd',
    'characterVerificationNotified' => 'character_verification_notified_cmd',
    'complaintsApplication' => 'complaints_application_cmd',
    'criminal' => 'criminal_record_cmd',
    'death' => 'death_record_cmd',
    'jailRelease' => 'jail_release_cmd',
    'jmfcCourt' => 'jmfc_court_cmd',
    'juvenileCourt' => 'juvenile_court_cmd',
    'missing' => 'missing_record_cmd',
    'passportApplication' => 'passport_application_cmd',
    'pgPortal' => 'pg_portal_cmd',
    'sessionCourt' => 'ses_court_cmd',
    'summonsStatus' => 'summons_status_cmd',
    'warrantStatus' => 'warrant_status_cmd',
    'yesterdayArrest' => 'yesterday_arrest_record_cmd',
];

// =========================================================================
// HELPER FUNCTION FOR JSON RESPONSES
// =========================================================================
function sendJsonResponse(int $statusCode, array $payload): never
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

// =========================================================================
// 2. BEARER TOKEN AUTHENTICATION
// =========================================================================
function getAuthorizationHeader(): ?string
{
    if (isset($_SERVER['Authorization'])) {
        return trim($_SERVER['Authorization']);
    }
    if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
        return trim($_SERVER['HTTP_AUTHORIZATION']);
    }
    if (function_exists('apache_request_headers')) {
        $headers = apache_request_headers();
        $headers = array_change_key_case($headers, CASE_LOWER);
        if (isset($headers['authorization'])) {
            return trim($headers['authorization']);
        }
    }
    return null;
}

$authHeader = getAuthorizationHeader();

if (!$authHeader || !preg_match('/^Bearer\s+(\S+)$/i', $authHeader, $matches)) {
    header('WWW-Authenticate: Bearer realm="API"');
    sendJsonResponse(401, [
        'status' => 'error',
        'message' => 'Missing or malformed Authorization header. Expected: Bearer <token>',
    ]);
}

$providedToken = $matches[1];

// Use hash_equals() to prevent timing attacks
if (!hash_equals(API_BEARER_TOKEN, $providedToken)) {
    sendJsonResponse(403, [
        'status' => 'error',
        'message' => 'Invalid Bearer token.',
    ]);
}

// =========================================================================
// 3. VALIDATE REQUEST METHOD & TABLE INPUT
// =========================================================================
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendJsonResponse(405, [
        'status' => 'error',
        'message' => 'Method not allowed. Use GET.',
    ]);
}

$tableName = $_GET['dataSetName'] ?? '';

if ($tableName === '') {
    sendJsonResponse(400, [
        'status' => 'error',
        'message' => 'Missing required query parameter: table',
    ]);
}

// Strictly check against the whitelist
if (!array_key_exists($tableName,ALLOWED_TABLES)) {
    sendJsonResponse(400, [
        'status' => 'error',
        'message' => 'Invalid or unauthorized table name.',
    ]);
}

// =========================================================================
// 4. DATABASE CONNECTION & QUERY EXECUTION
// =========================================================================
$dsn = "mysql:host={$dbHost};dbname={$dbName};charset={$dbCharset}";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throw exceptions on errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Returns [column_name => value]
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Native data types (int, float, etc.)
];

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, $options);

    // Backticks are safe here ONLY because $tableName passed the strict whitelist check
    $sTempName = '';
    $sTempName = ALLOWED_TABLES[$tableName];
    $stmt = $pdo->query("SELECT * FROM `{$sTempName}`");
    $rows = $stmt->fetchAll();

    sendJsonResponse(200, [
        'status' => 'success',
        'table'  => $tableName,
        'count'  => count($rows),
        'data'   => $rows, // Automatically formatted as [{"col1": "val1", "col2": "val2"}, ...]
    ]);

} catch (PDOException $e) {
    // Log the actual error internally; never expose raw DB errors to clients
    error_log('Database Error: ' . $e->getMessage());

    sendJsonResponse(500, [
        'status' => 'error',
        'message' => 'Internal server error while fetching data.',
    ]);
}