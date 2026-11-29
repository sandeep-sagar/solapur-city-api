<?php
require_once 'config.php';
require_once 'common-db-function.php';
//echo "<pre/>";print_r($_REQUEST);exit;

//exit;
$aInput = array();
$aInput['it_state'] = isset($_REQUEST['tg1']) ? trim($_REQUEST['tg1']) : '';
$aInput['it_dist'] = isset($_REQUEST['tg2']) ? trim($_REQUEST['tg2']) : '';
$aInput['it_ps'] = isset($_REQUEST['tg3']) ? trim($_REQUEST['tg3']) : '';
$aInput['it_total_fir'] = isset($_REQUEST['tg4']) ? trim($_REQUEST['tg4']) : '';
$aInput['it_cs_fir_compl_investigation'] = isset($_REQUEST['tg5']) ? trim($_REQUEST['tg5']) : '';
$aInput['it_cs_fir_filled_within_timeline'] = isset($_REQUEST['tg6']) ? trim($_REQUEST['tg6']) : '';
$aInput['it_cs_fir_filled_beyond_timeline'] = isset($_REQUEST['tg7']) ? trim($_REQUEST['tg7']) : '';
$aInput['it_fir_within_inves_timeline'] = isset($_REQUEST['tg8']) ? trim($_REQUEST['tg8']) : '';
$aInput['it_fir_beyond_inves_timeline'] = isset($_REQUEST['tg9']) ? trim($_REQUEST['tg9']) : '';
$aInput['it_fir_filled_within_timeline'] = isset($_REQUEST['tg10']) ? trim($_REQUEST['tg10']) : '';
$aInput['it_cs_fir_pend'] = isset($_REQUEST['tg11']) ? trim($_REQUEST['tg11']) : '';
$aInput['it_total_cs_fir_filled'] = isset($_REQUEST['tg12']) ? trim($_REQUEST['tg12']) : '';
$aInput['it_inves_dispo_rate'] = isset($_REQUEST['tg13']) ? trim($_REQUEST['tg13']) : '';
$aInput['it_inves_compli_rate'] = isset($_REQUEST['tg14']) ? trim($_REQUEST['tg14']) : '';
$aInput['it_reg_date'] = isset($_REQUEST['tg15']) ? trim($_REQUEST['tg15']) : '';

$aInput['it_createdby'] = isset($_REQUEST['userid']) ? trim($_REQUEST['userid']) : '';
//print_r($aInput);exit;
$dbConnect = new commonDbFunction();
$sReturnInsert = $dbConnect->insertITSSOCMD($aInput);
$sMsg = 'e';
if ($sReturnInsert['status']) {
    $sMsg = 's';
}
header("Location: " .BASE_URL. "/add_record_itsso.php?m=".$sMsg);
die();
?>