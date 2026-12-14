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
header("Location: " .BASE_URL. "/add_record_probable_event.php");
die();


function updateRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['pe_state'] !== '' && $_REQUEST['pe_state'] !== null) {
        $aInput['pe_state'] = trim($_REQUEST['pe_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'pe_state';
        
    }
    
    if ($_REQUEST['pe_dist'] !== '' && $_REQUEST['pe_dist'] !== null) {
        $aInput['pe_dist'] = trim($_REQUEST['pe_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pe_dist';
    }

    if ($_REQUEST['pe_ps'] !== '' && $_REQUEST['pe_ps'] !== null) {
        $aInput['pe_ps'] = trim($_REQUEST['pe_ps']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pe_ps';
    }

    if ($_REQUEST['pe_leader'] !== '' && $_REQUEST['pe_leader'] !== null) {
        $aInput['pe_leader'] = trim($_REQUEST['pe_leader']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pe_leader';
    }

    if ($_REQUEST['pe_strike_type'] !== '' && $_REQUEST['pe_strike_type'] !== null) {
        $aInput['pe_strike_type'] = trim($_REQUEST['pe_strike_type']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pe_strike_type';
    }

    if ($_REQUEST['pe_expected_population'] !== '' && $_REQUEST['pe_expected_population'] !== null) {
        $aInput['pe_expected_population'] = trim($_REQUEST['pe_expected_population']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pe_expected_population';
    }

    if ($_REQUEST['pe_timeline_interval'] !== '' && $_REQUEST['pe_timeline_interval'] !== null) {
        $aInput['pe_timeline_interval'] = trim($_REQUEST['pe_timeline_interval']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pe_timeline_interval';
    }
    
    if ($_REQUEST['pe_permission'] !== '' && $_REQUEST['pe_permission'] !== null) {
        $aInput['pe_permission'] = trim($_REQUEST['pe_permission']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pe_permission';
    }
    
    if ($_REQUEST['pe_reg_date'] !== '' && $_REQUEST['pe_reg_date'] !== null) {
        $aInput['pe_reg_date'] = trim($_REQUEST['pe_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pe_reg_date';
    }
    
    
    $aInput['pe_details'] = isset($_REQUEST['pe_details']) ? trim($_REQUEST['pe_details']) : '';
    $aInput['pe_id'] = isset($_REQUEST['pe_id']) ? trim($_REQUEST['pe_id']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->updateProbableEventCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E13';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E14';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/master_data_probable_event.php");
    die();
}
function deleteRecord() {
    $aMsg = array();
    $bError = false;
    
    if (isset($_REQUEST['id']) && !empty($_REQUEST['id']) && preg_match('/^-?\d+$/', $_REQUEST['id']) && $_REQUEST['id'] > 0)  {
        $aInput['pe_id'] = trim($_REQUEST['id']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'dr_E10';
        
    }
    //echo "<pre/>";print_r($aInput);   
    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->deleteProbableEventCMD($aInput);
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
    header("Location: " .BASE_URL. "/master_data_probable_event.php");
    die();
    //return base64_encode(json_encode($aMsg));
}

function addRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['pe_state'] !== '' && $_REQUEST['pe_state'] !== null) {
        $aInput['pe_state'] = trim($_REQUEST['pe_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'pe_state';
        
    }
    
    if ($_REQUEST['pe_dist'] !== '' && $_REQUEST['pe_dist'] !== null) {
        $aInput['pe_dist'] = trim($_REQUEST['pe_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pe_dist';
    }

    if ($_REQUEST['pe_ps'] !== '' && $_REQUEST['pe_ps'] !== null) {
        $aInput['pe_ps'] = trim($_REQUEST['pe_ps']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pe_ps';
    }

    if ($_REQUEST['pe_leader'] !== '' && $_REQUEST['pe_leader'] !== null) {
        $aInput['pe_leader'] = trim($_REQUEST['pe_leader']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pe_leader';
    }

    if ($_REQUEST['pe_strike_type'] !== '' && $_REQUEST['pe_strike_type'] !== null) {
        $aInput['pe_strike_type'] = trim($_REQUEST['pe_strike_type']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pe_strike_type';
    }

    if ($_REQUEST['pe_expected_population'] !== '' && $_REQUEST['pe_expected_population'] !== null) {
        $aInput['pe_expected_population'] = trim($_REQUEST['pe_expected_population']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pe_expected_population';
    }

    if ($_REQUEST['pe_timeline_interval'] !== '' && $_REQUEST['pe_timeline_interval'] !== null) {
        $aInput['pe_timeline_interval'] = trim($_REQUEST['pe_timeline_interval']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pe_timeline_interval';
    }
    
    if ($_REQUEST['pe_permission'] !== '' && $_REQUEST['pe_permission'] !== null) {
        $aInput['pe_permission'] = trim($_REQUEST['pe_permission']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pe_permission';
    }
    
    if ($_REQUEST['pe_reg_date'] !== '' && $_REQUEST['pe_reg_date'] !== null) {
        $aInput['pe_reg_date'] = trim($_REQUEST['pe_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pe_reg_date';
    }
    
    
    $aInput['pe_details'] = isset($_REQUEST['pe_details']) ? trim($_REQUEST['pe_details']) : '';
    $aInput['pe_createdby'] = isset($_REQUEST['userid']) ? trim($_REQUEST['userid']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->insertProbableEventCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E8';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E9';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/add_record_probable_event.php");
    die();
}




?>