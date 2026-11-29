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
header("Location: " .BASE_URL. "/add_record_death.php");
die();


function updateRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['dr_state'] !== '' && $_REQUEST['dr_state'] !== null) {
        $aInput['dr_state'] = trim($_REQUEST['dr_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'dr_E1';
        
    }
    
    if ($_REQUEST['dr_dist'] !== '' && $_REQUEST['dr_dist'] !== null) {
        $aInput['dr_dist'] = trim($_REQUEST['dr_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#dr_E2';
    }

    if ($_REQUEST['dr_ps'] !== '' && $_REQUEST['dr_ps'] !== null) {
        $aInput['dr_ps'] = trim($_REQUEST['dr_ps']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#dr_E3';
    }

    if ($_REQUEST['dr_details'] !== '' && $_REQUEST['dr_details'] !== null) {
        $aInput['dr_details'] = trim($_REQUEST['dr_details']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#dr_E4';
    }

    if ($_REQUEST['dr_reason'] !== '' && $_REQUEST['dr_reason'] !== null) {
        $aInput['dr_reason'] = trim($_REQUEST['dr_reason']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#dr_E5';
    }

    if ($_REQUEST['dr_gender'] !== '' && $_REQUEST['dr_gender'] !== null) {
        $aInput['dr_gender'] = trim($_REQUEST['dr_gender']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#dr_E6';
    }
    
    if ($_REQUEST['dr_reg_date'] !== '' && $_REQUEST['dr_reg_date'] !== null) {
        $aInput['dr_reg_date'] = trim($_REQUEST['dr_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#dr_E7';
    }

    $aInput['dr_id'] = isset($_REQUEST['dr_id']) ? trim($_REQUEST['dr_id']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->updateDeathRecordCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E13';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E14';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/master_data_death.php");
    die();
}
function deleteRecord() {
    $aMsg = array();
    $bError = false;
    
    if (isset($_REQUEST['id']) && !empty($_REQUEST['id']) && preg_match('/^-?\d+$/', $_REQUEST['id']) && $_REQUEST['id'] > 0)  {
        $aInput['dr_id'] = trim($_REQUEST['id']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'dr_E10';
        
    }
    //echo "<pre/>";print_r($aMsg);   
    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->deleteDeathCMD($aInput);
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
    header("Location: " .BASE_URL. "/master_data_death.php");
    die();
    //return base64_encode(json_encode($aMsg));
}

function addRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['dr_state'] !== '' && $_REQUEST['dr_state'] !== null) {
        $aInput['dr_state'] = trim($_REQUEST['dr_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'dr_E1';
        
    }
    
    if ($_REQUEST['dr_dist'] !== '' && $_REQUEST['dr_dist'] !== null) {
        $aInput['dr_dist'] = trim($_REQUEST['dr_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#dr_E2';
    }

    if ($_REQUEST['dr_ps'] !== '' && $_REQUEST['dr_ps'] !== null) {
        $aInput['dr_ps'] = trim($_REQUEST['dr_ps']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#dr_E3';
    }

    if ($_REQUEST['dr_details'] !== '' && $_REQUEST['dr_details'] !== null) {
        $aInput['dr_details'] = trim($_REQUEST['dr_details']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#dr_E4';
    }

    if ($_REQUEST['dr_reason'] !== '' && $_REQUEST['dr_reason'] !== null) {
        $aInput['dr_reason'] = trim($_REQUEST['dr_reason']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#dr_E5';
    }

    if ($_REQUEST['dr_gender'] !== '' && $_REQUEST['dr_gender'] !== null) {
        $aInput['dr_gender'] = trim($_REQUEST['dr_gender']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#dr_E6';
    }
    
    if ($_REQUEST['dr_reg_date'] !== '' && $_REQUEST['dr_reg_date'] !== null) {
        $aInput['dr_reg_date'] = trim($_REQUEST['dr_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#dr_E7';
    }

    
    $aInput['dr_createdby'] = isset($_REQUEST['userid']) ? trim($_REQUEST['userid']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->insertDeathRecordCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E8';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E9';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/add_record_death.php");
    die();
}




?>