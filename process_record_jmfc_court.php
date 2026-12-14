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
header("Location: " .BASE_URL. "/add_record_jmfc_court.php");
die();


function updateRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['jm_state'] !== '' && $_REQUEST['jm_state'] !== null) {
        $aInput['jm_state'] = trim($_REQUEST['jm_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'jm_state';
        
    }
    
    if ($_REQUEST['jm_dist'] !== '' && $_REQUEST['jm_dist'] !== null) {
        $aInput['jm_dist'] = trim($_REQUEST['jm_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jm_dist';
    }

    if ($_REQUEST['jm_ps'] !== '' && $_REQUEST['jm_ps'] !== null) {
        $aInput['jm_ps'] = trim($_REQUEST['jm_ps']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jm_ps';
    }

    if ($_REQUEST['jm_closed'] !== '' && $_REQUEST['jm_closed'] !== null) {
        $aInput['jm_closed'] = trim($_REQUEST['jm_closed']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jm_closed';
    }

    if ($_REQUEST['jm_prof'] !== '' && $_REQUEST['jm_prof'] !== null) {
        $aInput['jm_prof'] = trim($_REQUEST['jm_prof']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jm_prof';
    }

    if ($_REQUEST['jm_release'] !== '' && $_REQUEST['jm_release'] !== null) {
        $aInput['jm_release'] = trim($_REQUEST['jm_release']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jm_release';
    }

    if ($_REQUEST['jm_compromis'] !== '' && $_REQUEST['jm_compromis'] !== null) {
        $aInput['jm_compromis'] = trim($_REQUEST['jm_compromis']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jm_compromis';
    }
    
    if ($_REQUEST['jm_reg_date'] !== '' && $_REQUEST['jm_reg_date'] !== null) {
        $aInput['jm_reg_date'] = trim($_REQUEST['jm_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jm_reg_date';
    }

    $aInput['jm_id'] = isset($_REQUEST['jm_id']) ? trim($_REQUEST['jm_id']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->updateJMFCDataCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E13';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E14';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/master_data_jmfc_court.php");
    die();
}
function deleteRecord() {
    $aMsg = array();
    $bError = false;
    
    if (isset($_REQUEST['id']) && !empty($_REQUEST['id']) && preg_match('/^-?\d+$/', $_REQUEST['id']) && $_REQUEST['id'] > 0)  {
        $aInput['jm_id'] = trim($_REQUEST['id']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'dr_E10';
        
    }
    //echo "<pre/>";print_r($aMsg);   
    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->deleteJMFCDataCMD($aInput);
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
    header("Location: " .BASE_URL. "/master_data_jmfc_court.php");
    die();
    //return base64_encode(json_encode($aMsg));
}

function addRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['jm_state'] !== '' && $_REQUEST['jm_state'] !== null) {
        $aInput['jm_state'] = trim($_REQUEST['jm_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'jm_state';
        
    }
    
    if ($_REQUEST['jm_dist'] !== '' && $_REQUEST['jm_dist'] !== null) {
        $aInput['jm_dist'] = trim($_REQUEST['jm_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jm_dist';
    }

    if ($_REQUEST['jm_ps'] !== '' && $_REQUEST['jm_ps'] !== null) {
        $aInput['jm_ps'] = trim($_REQUEST['jm_ps']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jm_ps';
    }

    if ($_REQUEST['jm_closed'] !== '' && $_REQUEST['jm_closed'] !== null) {
        $aInput['jm_closed'] = trim($_REQUEST['jm_closed']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jm_closed';
    }

    if ($_REQUEST['jm_prof'] !== '' && $_REQUEST['jm_prof'] !== null) {
        $aInput['jm_prof'] = trim($_REQUEST['jm_prof']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jm_prof';
    }

    if ($_REQUEST['jm_release'] !== '' && $_REQUEST['jm_release'] !== null) {
        $aInput['jm_release'] = trim($_REQUEST['jm_release']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jm_release';
    }

    if ($_REQUEST['jm_compromis'] !== '' && $_REQUEST['jm_compromis'] !== null) {
        $aInput['jm_compromis'] = trim($_REQUEST['jm_compromis']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jm_compromis';
    }
    
    if ($_REQUEST['jm_reg_date'] !== '' && $_REQUEST['jm_reg_date'] !== null) {
        $aInput['jm_reg_date'] = trim($_REQUEST['jm_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jm_reg_date';
    }

    
    $aInput['jm_createdby'] = isset($_REQUEST['userid']) ? trim($_REQUEST['userid']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->insertJMFCRecordCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E8';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E9';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/add_record_jmfc_court.php");
    die();
}




?>