<?php
require_once 'config.php';
require_once 'common-db-function.php';
//echo "<pre/>";print_r($_REQUEST);exit;

//exit;
$aInput = array();
$aInput['rc_state'] = isset($_REQUEST['pg_state']) ? trim($_REQUEST['pg_state']) : '';
$aInput['rc_dist'] = isset($_REQUEST['pg_dist']) ? trim($_REQUEST['pg_dist']) : '';
$aInput['rc_on_id'] = isset($_REQUEST['pg_on_id']) ? trim($_REQUEST['pg_on_id']) : '';
$aInput['rc_rec_last_month'] = isset($_REQUEST['pg_rec_last_month']) ? trim($_REQUEST['pg_rec_last_month']) : '';
$aInput['rc_op_last_month'] = isset($_REQUEST['pg_pend']) ? trim($_REQUEST['pg_pend']) : '';
$aInput['rc_pro_last_month'] = isset($_REQUEST['pg_total_rec_till_last_month']) ? trim($_REQUEST['pg_total_rec_till_last_month']) : '';
$aInput['rc_den_last_month'] = isset($_REQUEST['pg_total_op_till_last_month']) ? trim($_REQUEST['pg_total_op_till_last_month']) : '';
$aInput['rc_pend'] = isset($_REQUEST['pg_pend_last_ft']) ? trim($_REQUEST['pg_pend_last_ft']) : '';
$aInput['rc_den_reason'] = isset($_REQUEST['pg_pend_last_month']) ? trim($_REQUEST['pg_pend_last_month']) : '';
$aInput['rc_amt_rec_last_month'] = isset($_REQUEST['pg_per_last_month']) ? trim($_REQUEST['pg_per_last_month']) : '';
$aInput['rc_reg_date'] = isset($_REQUEST['pg_reg_date']) ? trim($_REQUEST['pg_reg_date']) : '';
$aInput['rc_createdby'] = isset($_REQUEST['userid']) ? trim($_REQUEST['userid']) : '';
//print_r($aInput);exit;
$dbConnect = new commonDbFunction();
$sReturnInsert = $dbConnect->insertRITCMD($aInput);
$sMsg = 'e';
if ($sReturnInsert['status']) {
    $sMsg = 's';
}
header("Location: " .BASE_URL. "/add_record_rti.php?m=".$sMsg);
die();
?>