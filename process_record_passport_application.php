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
header("Location: " .BASE_URL. "/add_record_passport_application.php");
die();


function updateRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['pa_state'] !== '' && $_REQUEST['pa_state'] !== null) {
        $aInput['pa_state'] = trim($_REQUEST['pa_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'pa_state';
        
    }
    
    if ($_REQUEST['pa_dist'] !== '' && $_REQUEST['pa_dist'] !== null) {
        $aInput['pa_dist'] = trim($_REQUEST['pa_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pa_dist';
    }

    if ($_REQUEST['pa_ps'] !== '' && $_REQUEST['pa_ps'] !== null) {
        $aInput['pa_ps'] = trim($_REQUEST['pa_ps']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pa_ps';
    }

    if ($_REQUEST['pa_seven_days'] !== '' && $_REQUEST['pa_seven_days'] !== null) {
        $aInput['pa_seven_days'] = trim($_REQUEST['pa_seven_days']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pa_seven_days';
    }

    if ($_REQUEST['pa_fifteen_days'] !== '' && $_REQUEST['pa_fifteen_days'] !== null) {
        $aInput['pa_fifteen_days'] = trim($_REQUEST['pa_fifteen_days']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pa_fifteen_days';
    }

    if ($_REQUEST['pa_one_month'] !== '' && $_REQUEST['pa_one_month'] !== null) {
        $aInput['pa_one_month'] = trim($_REQUEST['pa_one_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pa_one_month';
    }

    if ($_REQUEST['pa_total_waiting'] !== '' && $_REQUEST['pa_total_waiting'] !== null) {
        $aInput['pa_total_waiting'] = trim($_REQUEST['pa_total_waiting']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pa_total_waiting';
    }
    
    if ($_REQUEST['pa_total_received'] !== '' && $_REQUEST['pa_total_received'] !== null) {
        $aInput['pa_total_received'] = trim($_REQUEST['pa_total_received']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pa_total_received';
    }
    if ($_REQUEST['pa_reg_date'] !== '' && $_REQUEST['pa_reg_date'] !== null) {
        $aInput['pa_reg_date'] = trim($_REQUEST['pa_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pa_reg_date';
    }
    
    
    $aInput['pa_id'] = isset($_REQUEST['pa_id']) ? trim($_REQUEST['pa_id']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->updatePaDataCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E13';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E14';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/master_data_passport_application.php");
    die();
}
function deleteRecord() {
    $aMsg = array();
    $bError = false;
    
    if (isset($_REQUEST['id']) && !empty($_REQUEST['id']) && preg_match('/^-?\d+$/', $_REQUEST['id']) && $_REQUEST['id'] > 0)  {
        $aInput['pa_id'] = trim($_REQUEST['id']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'dr_E10';
        
    }
    //echo "<pre/>";print_r($aMsg);   
    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->deletePaDataCMD($aInput);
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
    header("Location: " .BASE_URL. "/master_data_passport_application.php");
    die();
    //return base64_encode(json_encode($aMsg));
}

function addRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['pa_state'] !== '' && $_REQUEST['pa_state'] !== null) {
        $aInput['pa_state'] = trim($_REQUEST['pa_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'pa_state';
        
    }
    
    if ($_REQUEST['pa_dist'] !== '' && $_REQUEST['pa_dist'] !== null) {
        $aInput['pa_dist'] = trim($_REQUEST['pa_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pa_dist';
    }

    if ($_REQUEST['pa_ps'] !== '' && $_REQUEST['pa_ps'] !== null) {
        $aInput['pa_ps'] = trim($_REQUEST['pa_ps']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pa_ps';
    }

    if ($_REQUEST['pa_seven_days'] !== '' && $_REQUEST['pa_seven_days'] !== null) {
        $aInput['pa_seven_days'] = trim($_REQUEST['pa_seven_days']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pa_seven_days';
    }

    if ($_REQUEST['pa_fifteen_days'] !== '' && $_REQUEST['pa_fifteen_days'] !== null) {
        $aInput['pa_fifteen_days'] = trim($_REQUEST['pa_fifteen_days']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pa_fifteen_days';
    }

    if ($_REQUEST['pa_one_month'] !== '' && $_REQUEST['pa_one_month'] !== null) {
        $aInput['pa_one_month'] = trim($_REQUEST['pa_one_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pa_one_month';
    }

    if ($_REQUEST['pa_total_waiting'] !== '' && $_REQUEST['pa_total_waiting'] !== null) {
        $aInput['pa_total_waiting'] = trim($_REQUEST['pa_total_waiting']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pa_total_waiting';
    }
    
    if ($_REQUEST['pa_total_received'] !== '' && $_REQUEST['pa_total_received'] !== null) {
        $aInput['pa_total_received'] = trim($_REQUEST['pa_total_received']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pa_total_received';
    }

    if ($_REQUEST['pa_reg_date'] !== '' && $_REQUEST['pa_reg_date'] !== null) {
        $aInput['pa_reg_date'] = trim($_REQUEST['pa_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pa_reg_date';
    }
    
    
    $aInput['pa_createdby'] = isset($_REQUEST['userid']) ? trim($_REQUEST['userid']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->insertPaRecordCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E8';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E9';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/add_record_passport_application.php");
    die();
}




?>