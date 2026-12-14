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
header("Location: " .BASE_URL. "/add_record_missing.php");
die();


function updateRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['mr_state'] !== '' && $_REQUEST['mr_state'] !== null) {
        $aInput['mr_state'] = trim($_REQUEST['mr_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'mr_E';
        
    }
    
    if ($_REQUEST['mr_dist'] !== '' && $_REQUEST['mr_dist'] !== null) {
        $aInput['mr_dist'] = trim($_REQUEST['mr_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#mr_E1';
    }

    if ($_REQUEST['mr_ps'] !== '' && $_REQUEST['mr_ps'] !== null) {
        $aInput['mr_ps'] = trim($_REQUEST['mr_ps']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#mr_E2';
    }

    if ($_REQUEST['mr_count'] !== '' && $_REQUEST['mr_count'] !== null) {
        $aInput['mr_count'] = trim($_REQUEST['mr_count']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#mr_E3';
    }

    if ($_REQUEST['mr_number'] !== '' && $_REQUEST['mr_number'] !== null) {
        $aInput['mr_number'] = trim($_REQUEST['mr_number']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#mr_E4';
    }

    if ($_REQUEST['mr_details'] !== '' && $_REQUEST['mr_details'] !== null) {
        $aInput['mr_details'] = trim($_REQUEST['mr_details']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#mr_E5';
    }
    
    if ($_REQUEST['mr_officer'] !== '' && $_REQUEST['mr_officer'] !== null) {
        $aInput['mr_officer'] = trim($_REQUEST['mr_officer']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#mr_E6';
    }

    if ($_REQUEST['mr_reg_date'] !== '' && $_REQUEST['mr_reg_date'] !== null) {
        $aInput['mr_reg_date'] = trim($_REQUEST['mr_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#mr_E7';
    }

    $aInput['mr_id'] = isset($_REQUEST['mr_id']) ? trim($_REQUEST['mr_id']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->updateMissingRecordCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#mr_E13';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#mr_E14';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/master_data_missing.php");
    die();
}
function deleteRecord() {
    $aMsg = array();
    $bError = false;
    
    if (isset($_REQUEST['id']) && !empty($_REQUEST['id']) && preg_match('/^-?\d+$/', $_REQUEST['id']) && $_REQUEST['id'] > 0)  {
        $aInput['mr_id'] = trim($_REQUEST['id']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'mr_E10';
        
    }
    //echo "<pre/>";print_r($aMsg);   
    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->deleteMissingCMD($aInput);
        //echo "<pre/>";print_r($sReturnInsert);exit;
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] = '#mr_E11';
            
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] = '#mr_E12';
            
        }
    }
    ///echo $sMsg. crypt($sMsg, HASH);exit;
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/master_data_missing.php");
    die();
    //return base64_encode(json_encode($aMsg));
}

function addRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['mr_state'] !== '' && $_REQUEST['mr_state'] !== null) {
        $aInput['mr_state'] = trim($_REQUEST['mr_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'mr_E';
        
    }
    
    if ($_REQUEST['mr_dist'] !== '' && $_REQUEST['mr_dist'] !== null) {
        $aInput['mr_dist'] = trim($_REQUEST['mr_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#mr_E1';
    }

    if ($_REQUEST['mr_ps'] !== '' && $_REQUEST['mr_ps'] !== null) {
        $aInput['mr_ps'] = trim($_REQUEST['mr_ps']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#mr_E2';
    }

    if ($_REQUEST['mr_count'] !== '' && $_REQUEST['mr_count'] !== null) {
        $aInput['mr_count'] = trim($_REQUEST['mr_count']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#mr_E3';
    }

    if ($_REQUEST['mr_number'] !== '' && $_REQUEST['mr_number'] !== null) {
        $aInput['mr_number'] = trim($_REQUEST['mr_number']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#mr_E4';
    }

    if ($_REQUEST['mr_details'] !== '' && $_REQUEST['mr_details'] !== null) {
        $aInput['mr_details'] = trim($_REQUEST['mr_details']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#mr_E5';
    }
    
    if ($_REQUEST['mr_officer'] !== '' && $_REQUEST['mr_officer'] !== null) {
        $aInput['mr_officer'] = trim($_REQUEST['mr_officer']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#mr_E6';
    }

    if ($_REQUEST['mr_reg_date'] !== '' && $_REQUEST['mr_reg_date'] !== null) {
        $aInput['mr_reg_date'] = trim($_REQUEST['mr_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#mr_E7';
    }

    $aInput['mr_createdby'] = isset($_REQUEST['userid']) ? trim($_REQUEST['userid']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->insertMissingRecordCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#mr_E8';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#mr_E9';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/add_record_missing.php");
    die();
}




?>