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
header("Location: " .BASE_URL. "/add_record_juvenile_court.php");
die();


function updateRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['jv_state'] !== '' && $_REQUEST['jv_state'] !== null) {
        $aInput['jv_state'] = trim($_REQUEST['jv_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'jv_state';
        
    }
    
    if ($_REQUEST['jv_dist'] !== '' && $_REQUEST['jv_dist'] !== null) {
        $aInput['jv_dist'] = trim($_REQUEST['jv_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jv_dist';
    }

    if ($_REQUEST['jv_ps'] !== '' && $_REQUEST['jv_ps'] !== null) {
        $aInput['jv_ps'] = trim($_REQUEST['jv_ps']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jv_ps';
    }

    if ($_REQUEST['jv_closed'] !== '' && $_REQUEST['jv_closed'] !== null) {
        $aInput['jv_closed'] = trim($_REQUEST['jv_closed']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jv_closed';
    }

    if ($_REQUEST['jv_prof'] !== '' && $_REQUEST['jv_prof'] !== null) {
        $aInput['jv_prof'] = trim($_REQUEST['jv_prof']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jv_prof';
    }

    if ($_REQUEST['jv_release'] !== '' && $_REQUEST['jv_release'] !== null) {
        $aInput['jv_release'] = trim($_REQUEST['jv_release']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jv_release';
    }

    if ($_REQUEST['jv_compromis'] !== '' && $_REQUEST['jv_compromis'] !== null) {
        $aInput['jv_compromis'] = trim($_REQUEST['jv_compromis']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jv_compromis';
    }
    
    if ($_REQUEST['jv_per'] !== '' && $_REQUEST['jv_per'] !== null) {
        $aInput['jv_per'] = trim($_REQUEST['jv_per']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jv_per';
    }
    
    if ($_REQUEST['jv_reg_date'] !== '' && $_REQUEST['jv_reg_date'] !== null) {
        $aInput['jv_reg_date'] = trim($_REQUEST['jv_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jv_reg_date';
    }

    $aInput['jv_id'] = isset($_REQUEST['jv_id']) ? trim($_REQUEST['jv_id']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->updateJevDataCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E13';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E14';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/master_data_juvenile_court.php");
    die();
}
function deleteRecord() {
    $aMsg = array();
    $bError = false;
    
    if (isset($_REQUEST['id']) && !empty($_REQUEST['id']) && preg_match('/^-?\d+$/', $_REQUEST['id']) && $_REQUEST['id'] > 0)  {
        $aInput['jv_id'] = trim($_REQUEST['id']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'dr_E10';
        
    }
    //echo "<pre/>";print_r($aMsg);   
    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->deleteJevDataCMD($aInput);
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
    header("Location: " .BASE_URL. "/master_data_juvenile_court.php");
    die();
    //return base64_encode(json_encode($aMsg));
}

function addRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['jv_state'] !== '' && $_REQUEST['jv_state'] !== null) {
        $aInput['jv_state'] = trim($_REQUEST['jv_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'jv_state';
        
    }
    
    if ($_REQUEST['jv_dist'] !== '' && $_REQUEST['jv_dist'] !== null) {
        $aInput['jv_dist'] = trim($_REQUEST['jv_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jv_dist';
    }

    if ($_REQUEST['jv_ps'] !== '' && $_REQUEST['jv_ps'] !== null) {
        $aInput['jv_ps'] = trim($_REQUEST['jv_ps']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jv_ps';
    }

    if ($_REQUEST['jv_closed'] !== '' && $_REQUEST['jv_closed'] !== null) {
        $aInput['jv_closed'] = trim($_REQUEST['jv_closed']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jv_closed';
    }

    if ($_REQUEST['jv_prof'] !== '' && $_REQUEST['jv_prof'] !== null) {
        $aInput['jv_prof'] = trim($_REQUEST['jv_prof']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jv_prof';
    }

    if ($_REQUEST['jv_release'] !== '' && $_REQUEST['jv_release'] !== null) {
        $aInput['jv_release'] = trim($_REQUEST['jv_release']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jv_release';
    }

    if ($_REQUEST['jv_compromis'] !== '' && $_REQUEST['jv_compromis'] !== null) {
        $aInput['jv_compromis'] = trim($_REQUEST['jv_compromis']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jv_compromis';
    }
    
    if ($_REQUEST['jv_reg_date'] !== '' && $_REQUEST['jv_reg_date'] !== null) {
        $aInput['jv_reg_date'] = trim($_REQUEST['jv_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jv_reg_date';
    }

    
    $aInput['jm_createdby'] = isset($_REQUEST['userid']) ? trim($_REQUEST['userid']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->insertJevRecordCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E8';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E9';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/add_record_juvenile_court.php");
    die();
}




?>