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
header("Location: " .BASE_URL. "/add_record_summons_status.php");
die();


function updateRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['ss_state'] !== '' && $_REQUEST['ss_state'] !== null) {
        $aInput['ss_state'] = trim($_REQUEST['ss_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'ss_state';
        
    }
    
    if ($_REQUEST['ss_dist'] !== '' && $_REQUEST['ss_dist'] !== null) {
        $aInput['ss_dist'] = trim($_REQUEST['ss_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ss_dist';
    }

    if ($_REQUEST['ss_ps'] !== '' && $_REQUEST['ss_ps'] !== null) {
        $aInput['ss_ps'] = trim($_REQUEST['ss_ps']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ss_ps';
    }

    if ($_REQUEST['ss_pre_balance'] !== '' && $_REQUEST['ss_pre_balance'] !== null) {
        $aInput['ss_pre_balance'] = trim($_REQUEST['ss_pre_balance']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ss_pre_balance';
    }

    if ($_REQUEST['ss_current'] !== '' && $_REQUEST['ss_current'] !== null) {
        $aInput['ss_current'] = trim($_REQUEST['ss_current']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ss_current';
    }

    if ($_REQUEST['ss_total'] !== '' && $_REQUEST['ss_total'] !== null) {
        $aInput['ss_total'] = trim($_REQUEST['ss_total']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ss_total';
    }

    if ($_REQUEST['ss_summoned'] !== '' && $_REQUEST['ss_summoned'] !== null) {
        $aInput['ss_summoned'] = trim($_REQUEST['ss_summoned']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ss_summoned';
    }
    
    if ($_REQUEST['ss_not_summoned'] !== '' && $_REQUEST['ss_not_summoned'] !== null) {
        $aInput['ss_not_summoned'] = trim($_REQUEST['ss_not_summoned']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ss_not_summoned';
    }
    if ($_REQUEST['ss_post'] !== '' && $_REQUEST['ss_post'] !== null) {
        $aInput['ss_post'] = trim($_REQUEST['ss_post']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ss_post';
    }
    if ($_REQUEST['ss_balance'] !== '' && $_REQUEST['ss_balance'] !== null) {
        $aInput['ss_balance'] = trim($_REQUEST['ss_balance']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ss_balance';
    }
    /*
    if ($_REQUEST['ss_per'] !== '' && $_REQUEST['ss_per'] !== null) {
        $aInput['ss_per'] = trim($_REQUEST['ss_per']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ss_per';
    }
    */
    if (!$bError && isset($aInput['ss_summoned']) && isset($aInput['ss_total'])) {
            $aInput['ss_per'] = (($aInput['ss_summoned']/$aInput['ss_total'])*100);
    }
    $aInput['ss_per_balance'] = 0;
    /*
    if ($_REQUEST['ss_per_balance'] !== '' && $_REQUEST['ss_per_balance'] !== null) {
        $aInput['ss_per_balance'] = trim($_REQUEST['ss_per_balance']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ss_per_balance';
    }
    */
    if ($_REQUEST['ss_reg_date'] !== '' && $_REQUEST['ss_reg_date'] !== null) {
        $aInput['ss_reg_date'] = trim($_REQUEST['ss_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ss_reg_date';
    }
    
    $aInput['ss_id'] = isset($_REQUEST['ss_id']) ? trim($_REQUEST['ss_id']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->updateSumDataCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E13';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E14';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/master_data_summons_status.php");
    die();
}
function deleteRecord() {
    $aMsg = array();
    $bError = false;
    
    if (isset($_REQUEST['id']) && !empty($_REQUEST['id']) && preg_match('/^-?\d+$/', $_REQUEST['id']) && $_REQUEST['id'] > 0)  {
        $aInput['ss_id'] = trim($_REQUEST['id']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'dr_E10';
        
    }
    //echo "<pre/>";print_r($aMsg);   
    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->deleteSumDataCMD($aInput);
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
    header("Location: " .BASE_URL. "/master_data_summons_status.php");
    die();
    //return base64_encode(json_encode($aMsg));
}

function addRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['ss_state'] !== '' && $_REQUEST['ss_state'] !== null) {
        $aInput['ss_state'] = trim($_REQUEST['ss_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'ss_state';
        
    }
    
    if ($_REQUEST['ss_dist'] !== '' && $_REQUEST['ss_dist'] !== null) {
        $aInput['ss_dist'] = trim($_REQUEST['ss_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ss_dist';
    }

    if ($_REQUEST['ss_ps'] !== '' && $_REQUEST['ss_ps'] !== null) {
        $aInput['ss_ps'] = trim($_REQUEST['ss_ps']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ss_ps';
    }

    if ($_REQUEST['ss_pre_balance'] !== '' && $_REQUEST['ss_pre_balance'] !== null) {
        $aInput['ss_pre_balance'] = trim($_REQUEST['ss_pre_balance']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ss_pre_balance';
    }

    if ($_REQUEST['ss_current'] !== '' && $_REQUEST['ss_current'] !== null) {
        $aInput['ss_current'] = trim($_REQUEST['ss_current']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ss_current';
    }

    if ($_REQUEST['ss_total'] !== '' && $_REQUEST['ss_total'] !== null) {
        $aInput['ss_total'] = trim($_REQUEST['ss_total']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ss_total';
    }

    if ($_REQUEST['ss_summoned'] !== '' && $_REQUEST['ss_summoned'] !== null) {
        $aInput['ss_summoned'] = trim($_REQUEST['ss_summoned']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ss_summoned';
    }
    
    if ($_REQUEST['ss_not_summoned'] !== '' && $_REQUEST['ss_not_summoned'] !== null) {
        $aInput['ss_not_summoned'] = trim($_REQUEST['ss_not_summoned']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ss_not_summoned';
    }

    if ($_REQUEST['ss_post'] !== '' && $_REQUEST['ss_post'] !== null) {
        $aInput['ss_post'] = trim($_REQUEST['ss_post']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ss_post';
    }
    if ($_REQUEST['ss_balance'] !== '' && $_REQUEST['ss_balance'] !== null) {
        $aInput['ss_balance'] = trim($_REQUEST['ss_balance']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ss_balance';
    }
    /*
    if ($_REQUEST['ss_per'] !== '' && $_REQUEST['ss_per'] !== null) {
        $aInput['ss_per'] = trim($_REQUEST['ss_per']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ss_per';
    }
    */
    if (!$bError && isset($aInput['ss_summoned']) && isset($aInput['ss_total'])) {
            $aInput['ss_per'] = (($aInput['ss_summoned']/$aInput['ss_total'])*100);
    }

    $aInput['ss_per_balance'] = 0;
    /*
    if ($_REQUEST['ss_per_balance'] !== '' && $_REQUEST['ss_per_balance'] !== null) {
        $aInput['ss_per_balance'] = trim($_REQUEST['ss_per_balance']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ss_per_balance';
    }
    */
    if ($_REQUEST['ss_reg_date'] !== '' && $_REQUEST['ss_reg_date'] !== null) {
        $aInput['ss_reg_date'] = trim($_REQUEST['ss_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ss_reg_date';
    }
    
    
    $aInput['ss_createdby'] = isset($_REQUEST['userid']) ? trim($_REQUEST['userid']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->insertSumRecordCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E8';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E9';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/add_record_summons_status.php");
    die();
}




?>