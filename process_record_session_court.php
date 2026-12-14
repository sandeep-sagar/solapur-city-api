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
header("Location: " .BASE_URL. "/add_record_session_court.php");
die();


function updateRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['se_state'] !== '' && $_REQUEST['se_state'] !== null) {
        $aInput['se_state'] = trim($_REQUEST['se_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'se_state';
        
    }
    
    if ($_REQUEST['se_dist'] !== '' && $_REQUEST['se_dist'] !== null) {
        $aInput['se_dist'] = trim($_REQUEST['se_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#se_dist';
    }

    if ($_REQUEST['se_ps'] !== '' && $_REQUEST['se_ps'] !== null) {
        $aInput['se_ps'] = trim($_REQUEST['se_ps']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#se_ps';
    }

    if ($_REQUEST['se_closed'] !== '' && $_REQUEST['se_closed'] !== null) {
        $aInput['se_closed'] = trim($_REQUEST['se_closed']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#se_closed';
    }

    if ($_REQUEST['se_prof'] !== '' && $_REQUEST['se_prof'] !== null) {
        $aInput['se_prof'] = trim($_REQUEST['se_prof']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#se_prof';
    }

    if ($_REQUEST['se_release'] !== '' && $_REQUEST['se_release'] !== null) {
        $aInput['se_release'] = trim($_REQUEST['se_release']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#se_release';
    }

    if ($_REQUEST['se_compromis'] !== '' && $_REQUEST['se_compromis'] !== null) {
        $aInput['se_compromis'] = trim($_REQUEST['se_compromis']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#se_compromis';
    }
    
    if ($_REQUEST['se_reg_date'] !== '' && $_REQUEST['se_reg_date'] !== null) {
        $aInput['se_reg_date'] = trim($_REQUEST['se_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#se_reg_date';
    }

    $aInput['se_id'] = isset($_REQUEST['se_id']) ? trim($_REQUEST['se_id']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->updateSesDataCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E13';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E14';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/master_data_session_court.php");
    die();
}
function deleteRecord() {
    $aMsg = array();
    $bError = false;
    
    if (isset($_REQUEST['id']) && !empty($_REQUEST['id']) && preg_match('/^-?\d+$/', $_REQUEST['id']) && $_REQUEST['id'] > 0)  {
        $aInput['se_id'] = trim($_REQUEST['id']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'dr_E10';
        
    }
    //echo "<pre/>";print_r($aMsg);   
    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->deleteSesDataCMD($aInput);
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
    header("Location: " .BASE_URL. "/master_data_session_court.php");
    die();
    //return base64_encode(json_encode($aMsg));
}

function addRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['se_state'] !== '' && $_REQUEST['se_state'] !== null) {
        $aInput['se_state'] = trim($_REQUEST['se_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'se_state';
        
    }
    
    if ($_REQUEST['se_dist'] !== '' && $_REQUEST['se_dist'] !== null) {
        $aInput['se_dist'] = trim($_REQUEST['se_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#se_dist';
    }

    if ($_REQUEST['se_ps'] !== '' && $_REQUEST['se_ps'] !== null) {
        $aInput['se_ps'] = trim($_REQUEST['se_ps']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#se_ps';
    }

    if ($_REQUEST['se_closed'] !== '' && $_REQUEST['se_closed'] !== null) {
        $aInput['se_closed'] = trim($_REQUEST['se_closed']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#se_closed';
    }

    if ($_REQUEST['se_prof'] !== '' && $_REQUEST['se_prof'] !== null) {
        $aInput['se_prof'] = trim($_REQUEST['se_prof']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#se_prof';
    }

    if ($_REQUEST['se_release'] !== '' && $_REQUEST['se_release'] !== null) {
        $aInput['se_release'] = trim($_REQUEST['se_release']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#se_release';
    }

    if ($_REQUEST['se_compromis'] !== '' && $_REQUEST['se_compromis'] !== null) {
        $aInput['se_compromis'] = trim($_REQUEST['se_compromis']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#se_compromis';
    }
    
    if ($_REQUEST['se_reg_date'] !== '' && $_REQUEST['se_reg_date'] !== null) {
        $aInput['se_reg_date'] = trim($_REQUEST['se_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#se_reg_date';
    }

    
    $aInput['se_createdby'] = isset($_REQUEST['userid']) ? trim($_REQUEST['userid']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->insertSesRecordCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E8';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E9';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/add_record_session_court.php");
    die();
}




?>