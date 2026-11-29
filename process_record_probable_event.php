<?php
require_once 'config.php';
require_once 'common-db-function.php';
//echo "<pre/>";print_r($_REQUEST);exit;

//exit;
$aInput = array();
$aInput['pe_state'] = isset($_REQUEST['tg1']) ? trim($_REQUEST['tg1']) : '';
$aInput['pe_dist'] = isset($_REQUEST['tg2']) ? trim($_REQUEST['tg2']) : '';
$aInput['pe_ps'] = isset($_REQUEST['tg3']) ? trim($_REQUEST['tg3']) : '';
$aInput['pe_leader'] = isset($_REQUEST['tg4']) ? trim($_REQUEST['tg4']) : '';
$aInput['pe_strike_type'] = isset($_REQUEST['tg5']) ? trim($_REQUEST['tg5']) : '';
$aInput['pe_expected_population'] = isset($_REQUEST['tg6']) ? trim($_REQUEST['tg6']) : '';
$aInput['pe_timeline_interval'] = isset($_REQUEST['tg7']) ? trim($_REQUEST['tg7']) : '';
$aInput['pe_permission'] = isset($_REQUEST['tg8']) ? trim($_REQUEST['tg8']) : '';
$aInput['pe_reg_date'] = isset($_REQUEST['tg15']) ? trim($_REQUEST['tg15']) : '';

$aInput['pe_createdby'] = isset($_REQUEST['userid']) ? trim($_REQUEST['userid']) : '';
//print_r($aInput);exit;
$dbConnect = new commonDbFunction();
$sReturnInsert = $dbConnect->insertProbableEventCMD($aInput);
$sMsg = 'e';
if ($sReturnInsert['status']) {
    $sMsg = 's';
}
header("Location: " .BASE_URL. "/add_record_probable_event.php?m=".$sMsg);
die();
?>