<?php

declare(strict_types=1);

// 1. Set response headers for JSON API
header('Content-Type: application/json; charset=utf-8');

require_once '../config.php';
require_once '../common-db-function.php';
$route = $_GET['route'] ?? '';

//echo API_BEARER_TOKEN;


$authHeader = getAuthorizationHeader();
//echo $authHeader;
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

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendJsonResponse(405, [
        'status' => 'error',
        'message' => 'Method not allowed. Use GET.',
    ]);
}

if ($route === '') {
    sendJsonResponse(400, [
        'status' => 'error',
        'message' => 'Missing required query parameter: table',
    ]);
}

$aColumnName = $aData = array();
if (isset($_REQUEST['start_date']) && !empty($_REQUEST['start_date']) && isset($_REQUEST['end_date']) && !empty($_REQUEST['end_date'])) {
    
    $sDate = $_REQUEST['start_date'];    
    $eDate = $_REQUEST['end_date'];
    if (!isValidDate($sDate)) {
        sendJsonResponse(400, [
            'status' => 'error',
            'message' => 'Invalid Start Date',
        ]);
    }
    if (!isValidDate($eDate)) {
        sendJsonResponse(400, [
            'status' => 'error',
            'message' => 'Invalid End Date',
        ]);
    }
    $start = new DateTime($sDate);
    $end   = new DateTime($eDate);
    if ($start > $end) {
        sendJsonResponse(400, [
            'status' => 'error',
            'message' => 'Start Date cannot be greater than End Date',
        ]);
    }
} else {
    $sDate = date('Y-m-d');
    $eDate = date('Y-m-d');
}

$dbConnect = new commonDbFunction();
switch ($route) {
    case 'ApaleSarkarComplaint' :
         $aData = $dbConnect->getAsDataCMD($sDate, $eDate);
         $aColumnName = APALE_SARKAR_COMPLAINT_COLUMN_NAME;
    break;
    case 'CharacterVerification' :
        $aData = $dbConnect->getCvDataCMD($sDate, $eDate);
         $aColumnName = CHARACTER_VERIFICATION_COLUMN_NAME;
    break;
    case 'CharacterVerificationNotified' :
        $aData = $dbConnect->getCnDataCMD($sDate, $eDate);
         $aColumnName = CHARACTER_VERIFICATION_NOTIFIED_COLUMN_NAME; 
    break;
    case 'ComplaintsApplication' :
        $aData = $dbConnect->getCaDataCMD($sDate, $eDate);
        $aColumnName = COMPLAINTS_APPLICATION_COLUMN_NAME;
    break;
    case 'CrimeDetail' :
        $aData = $dbConnect->getCrimeDataCMD($sDate, $eDate);
        $aColumnName = CRIME_DETAIL_COLUMN_NAME;
    break;
    case 'CrimeStatistic' :
        $aData = $dbConnect->getCrimeStatisticCMD($sDate, $eDate);
        $aColumnName = CRIME_STATISTIC_COLUMN_NAME;
    break;
    case 'Death' :
        $aData = $dbConnect->getDeathDataCMD($sDate, $eDate);
        $aColumnName = DEATH_COLUMN_NAME;
    break;
    case 'Itsso' :
        $aData = $dbConnect->getITSSOCMD($sDate, $eDate);
        $aColumnName = ITSSO_COLUMN_NAME;
    break;
    case 'JailRelease' :
        $aData = $dbConnect->getJailReleaseDataCMD($sDate, $eDate);
        $aColumnName = JAIL_RELEASE_COLUMN_NAME;
    break;
    case 'JmfcCourt' :
        $aData = $dbConnect->getJMFCDataCMD($sDate, $eDate);
        $aColumnName = JMFC_COURT_COLUMN_NAME;
    break;
    case 'JuvenileCourt' : 
        $aData = $dbConnect->getJevDataCMD($sDate, $eDate);
        $aColumnName = JUVENILE_COURT_COLUMN_NAME;
    break;
    case 'Missing' :
        $aData = $dbConnect->getMissingDataCMD($sDate, $eDate);
        $aColumnName = MISSING_COLUMN_NAME;
    break;
    case 'PassportApplication' :
        $aData = $dbConnect->getPaDataCMD($sDate, $eDate);
        $aColumnName = PASSPORT_APPLICATION_COLUMN_NAME;
    break;
    case 'PgPortal' :
        $aData = $dbConnect->getPgDataCMD($sDate, $eDate);
        $aColumnName = PG_PORTAL_COLUMN_NAME;
    break;
    case 'ProbableEvent' :
        $aData = $dbConnect->getProbableEventCMD($sDate, $eDate);
        $aColumnName = PROBABLE_EVENT_COLUMN_NAME;
    break;
    case 'Rti' :
        $aData = $dbConnect->getRTIDataCMD($sDate, $eDate);
        $aColumnName = RTI_COLUMN_NAME;
    break;
    case 'SessionCourt' :
        $aData = $dbConnect->getSesDataCMD($sDate, $eDate);
        $aColumnName = SES_COURT_COLUMN_NAME;
    break;
    case 'SummonsStatus' :
        $aData = $dbConnect->getSumDataCMD($sDate, $eDate);
        $aColumnName = SUMMONS_STATUS_COLUMN_NAME;
    break;
    case 'TrafficInfo' :
        $aData = $dbConnect->getTrafficInfoDataCMD($sDate, $eDate);
        $aColumnName = TRAFFIC_COLUMN_NAME;
    break;
    case 'WarrantStatus' : 
        $aData = $dbConnect->getWarDataCMD($sDate, $eDate);
        $aColumnName = WARRANT_STATUS_COLUMN_NAME;
    break;
    case 'YesterdayArrest' : 
        $aData = $dbConnect->getYesterdayDataCMD($sDate, $eDate);
        $aColumnName = YESTERDAY_ARREST_RECORD_COLUMN_NAME;
    break;

    default:
        sendJsonResponse(400, [
            'status' => 'error',
            'message' => 'Invalid API Method',
        ]);
}


//echo "<pre/>";print_r($aData);print_r($aColumnName);//exit;aColumnName
if (!empty($aData) && sizeof($aData) > 0) {
    foreach($aData as $sIndex => $aRow) {
        foreach($aColumnName['api'] as $sCName) {
            $aDownlaodData[$sIndex][$aColumnName[$sCName]['api']] = $aRow[$sCName];
        }
    }
    sendJsonResponse(200, [
        'status' => 'success',
        'message' => 'Data Found',
        'data' => $aDownlaodData
    ]);
} else {
    sendJsonResponse(402, [
        'status' => 'error',
        'message' => 'No Data Found',
    ]);
}

function isValidDate($date, $format = 'Y-m-d')
{
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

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

function sendJsonResponse(int $statusCode, array $payload): never
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
?>
