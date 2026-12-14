<?php 

require_once 'config.php';
require_once 'common-db-function.php';
//echo "<pre/>";print_r($_REQUEST);exit;

//exit;
$aMsg = array();
$aMsg['status'] = '';
$aMsg['msg'] = '';
$sMsg = ''; 
$sFunc = isset($_REQUEST['fun']) ? trim($_REQUEST['fun']) : '';
if (isset($sFunc) && !empty($sFunc) ) {
    switch($sFunc) {
        case 'add' : 
            $sMsg = addRecord();
            break;
        case 'update' : 
            $sMsg = updateRecord();
            break;
        case 'del' :
            $sMsg = deleteRecord();
            break;
        default : 
            $aMsg['status'] = 'error';
            $aMsg['msg'] = 'Undefined Function';
            $sMsg = base64_encode(json_encode($aMsg)); 
        break;
    }
}
//echo "msg = " . $sMsg;exit;
setcookie("msg", $sMsg);
header("Location: " .BASE_URL. "/add_record_warrant_status.php");
die();


function updateRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['ws_state'] !== '' && $_REQUEST['ws_state'] !== null) {
        $aInput['ws_state'] = trim($_REQUEST['ws_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'ws_state';
        
    }
    
    if ($_REQUEST['ws_dist'] !== '' && $_REQUEST['ws_dist'] !== null) {
        $aInput['ws_dist'] = trim($_REQUEST['ws_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ws_dist';
    }

    if ($_REQUEST['ws_ps'] !== '' && $_REQUEST['ws_ps'] !== null) {
        $aInput['ws_ps'] = trim($_REQUEST['ws_ps']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ws_ps';
    }

    if ($_REQUEST['ws_pre_balance'] !== '' && $_REQUEST['ws_pre_balance'] !== null) {
        $aInput['ws_pre_balance'] = trim($_REQUEST['ws_pre_balance']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ws_pre_balance';
    }

    if ($_REQUEST['ws_current'] !== '' && $_REQUEST['ws_current'] !== null) {
        $aInput['ws_current'] = trim($_REQUEST['ws_current']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ws_current';
    }

    if ($_REQUEST['ws_total'] !== '' && $_REQUEST['ws_total'] !== null) {
        $aInput['ws_total'] = trim($_REQUEST['ws_total']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ws_total';
    }

    if ($_REQUEST['ws_summoned'] !== '' && $_REQUEST['ws_summoned'] !== null) {
        $aInput['ws_summoned'] = trim($_REQUEST['ws_summoned']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ws_summoned';
    }
    
    if ($_REQUEST['ws_not_summoned'] !== '' && $_REQUEST['ws_not_summoned'] !== null) {
        $aInput['ws_not_summoned'] = trim($_REQUEST['ws_not_summoned']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ws_not_summoned';
    }

    if ($_REQUEST['ws_post'] !== '' && $_REQUEST['ws_post'] !== null) {
        $aInput['ws_post'] = trim($_REQUEST['ws_post']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ws_post';
    }

    if ($_REQUEST['ws_balance'] !== '' && $_REQUEST['ws_balance'] !== null) {
        $aInput['ws_balance'] = trim($_REQUEST['ws_balance']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ws_balance';
    }

    /*
    if ($_REQUEST['ws_per'] !== '' && $_REQUEST['ws_per'] !== null) {
        $aInput['ws_per'] = trim($_REQUEST['ws_per']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ws_per';
    }
    */
    if (!$bError && isset($aInput['ws_summoned']) && isset($aInput['ws_total'])) {
            $aInput['ws_per'] = (($aInput['ws_summoned']/$aInput['ws_total'])*100);
    }

    $aInput['ws_per_balance'] = 0;
    /*
    if ($_REQUEST['ws_per_balance'] !== '' && $_REQUEST['ws_per_balance'] !== null) {
        $aInput['ws_per_balance'] = trim($_REQUEST['ws_per_balance']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ws_per_balance';
    }
        */

    if ($_REQUEST['ws_reg_date'] !== '' && $_REQUEST['ws_reg_date'] !== null) {
        $aInput['ws_reg_date'] = trim($_REQUEST['ws_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ws_reg_date';
    }
    

    $aInput['ws_id'] = isset($_REQUEST['ws_id']) ? trim($_REQUEST['ws_id']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->updateWarDataCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E13';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E14';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/master_data_warrant_status.php");
    die();
}
function deleteRecord() {
    $aMsg = array();
    $bError = false;
    
    if (isset($_REQUEST['id']) && !empty($_REQUEST['id']) && preg_match('/^-?\d+$/', $_REQUEST['id']) && $_REQUEST['id'] > 0)  {
        $aInput['ws_id'] = trim($_REQUEST['id']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'dr_E10';
        
    }
    //echo "<pre/>";print_r($aMsg);   
    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->deleteWarDataCMD($aInput);
        //echo "<pre/>";print_r($sReturnInsert);exit;
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] = '#dr_E11';
            
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] = '#dr_E12';
            
        }
    }
    ///echo $sMsg. crypt($sMsg, HASH);exit;
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/master_data_warrant_status.php");
    die();
    //return base64_encode(json_encode($aMsg));
}

function addRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['ws_state'] !== '' && $_REQUEST['ws_state'] !== null) {
        $aInput['ws_state'] = trim($_REQUEST['ws_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'ws_state';
        
    }
    
    if ($_REQUEST['ws_dist'] !== '' && $_REQUEST['ws_dist'] !== null) {
        $aInput['ws_dist'] = trim($_REQUEST['ws_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ws_dist';
    }

    if ($_REQUEST['ws_ps'] !== '' && $_REQUEST['ws_ps'] !== null) {
        $aInput['ws_ps'] = trim($_REQUEST['ws_ps']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ws_ps';
    }

    if ($_REQUEST['ws_pre_balance'] !== '' && $_REQUEST['ws_pre_balance'] !== null) {
        $aInput['ws_pre_balance'] = trim($_REQUEST['ws_pre_balance']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ws_pre_balance';
    }

    if ($_REQUEST['ws_current'] !== '' && $_REQUEST['ws_current'] !== null) {
        $aInput['ws_current'] = trim($_REQUEST['ws_current']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ws_current';
    }

    if ($_REQUEST['ws_total'] !== '' && $_REQUEST['ws_total'] !== null) {
        $aInput['ws_total'] = trim($_REQUEST['ws_total']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ws_total';
    }

    if ($_REQUEST['ws_summoned'] !== '' && $_REQUEST['ws_summoned'] !== null) {
        $aInput['ws_summoned'] = trim($_REQUEST['ws_summoned']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ws_summoned';
    }
    
    if ($_REQUEST['ws_not_summoned'] !== '' && $_REQUEST['ws_not_summoned'] !== null) {
        $aInput['ws_not_summoned'] = trim($_REQUEST['ws_not_summoned']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ws_not_summoned';
    }

    if ($_REQUEST['ws_post'] !== '' && $_REQUEST['ws_post'] !== null) {
        $aInput['ws_post'] = trim($_REQUEST['ws_post']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ws_post';
    }

    if ($_REQUEST['ws_balance'] !== '' && $_REQUEST['ws_balance'] !== null) {
        $aInput['ws_balance'] = trim($_REQUEST['ws_balance']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ws_balance';
    }

    /*
    if ($_REQUEST['ws_per'] !== '' && $_REQUEST['ws_per'] !== null) {
        $aInput['ws_per'] = trim($_REQUEST['ws_per']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ws_per';
    }
    */
    if (!$bError && isset($aInput['ws_summoned']) && isset($aInput['ws_total'])) {
            $aInput['ws_per'] = (($aInput['ws_summoned']/$aInput['ws_total'])*100);
    }

    $aInput['ws_per_balance'] = 0;
    /*
    if ($_REQUEST['ws_per_balance'] !== '' && $_REQUEST['ws_per_balance'] !== null) {
        $aInput['ws_per_balance'] = trim($_REQUEST['ws_per_balance']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ws_per_balance';
    }
    */

    if ($_REQUEST['ws_reg_date'] !== '' && $_REQUEST['ws_reg_date'] !== null) {
        $aInput['ws_reg_date'] = trim($_REQUEST['ws_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ws_reg_date';
    }

    
    $aInput['ws_createdby'] = isset($_REQUEST['userid']) ? trim($_REQUEST['userid']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->insertWarRecordCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E8';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E9';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/add_record_warrant_status.php");
    die();
}




?>