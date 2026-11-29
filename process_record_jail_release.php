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
header("Location: " .BASE_URL. "/add_record_jail_release.php");
die();


function updateRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['jr_state'] !== '' && $_REQUEST['jr_state'] !== null) {
        $aInput['jr_state'] = trim($_REQUEST['jr_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'jr_state';
        
    }
    
    if ($_REQUEST['jr_dist'] !== '' && $_REQUEST['jr_dist'] !== null) {
        $aInput['jr_dist'] = trim($_REQUEST['jr_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jr_dist';
    }

    if ($_REQUEST['jr_ps'] !== '' && $_REQUEST['jr_ps'] !== null) {
        $aInput['jr_ps'] = trim($_REQUEST['jr_ps']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jr_ps';
    }

    if ($_REQUEST['jr_fir'] !== '' && $_REQUEST['jr_fir'] !== null) {
        $aInput['jr_fir'] = trim($_REQUEST['jr_fir']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jr_fir';
    }

    if ($_REQUEST['jr_law'] !== '' && $_REQUEST['jr_law'] !== null) {
        $aInput['jr_law'] = trim($_REQUEST['jr_law']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jr_law';
    }

    if ($_REQUEST['jr_name'] !== '' && $_REQUEST['jr_name'] !== null) {
        $aInput['jr_name'] = trim($_REQUEST['jr_name']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jr_name';
    }

    if ($_REQUEST['jr_release_date'] !== '' && $_REQUEST['jr_release_date'] !== null) {
        $aInput['jr_release_date'] = trim($_REQUEST['jr_release_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jr_release_date';
    }
    
    if ($_REQUEST['jr_reg_date'] !== '' && $_REQUEST['jr_reg_date'] !== null) {
        $aInput['jr_reg_date'] = trim($_REQUEST['jr_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jr_reg_date';
    }

    $aInput['jr_id'] = isset($_REQUEST['jr_id']) ? trim($_REQUEST['jr_id']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->updateJailReleaseDataCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E13';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E14';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/master_data_jail_release.php");
    die();
}
function deleteRecord() {
    $aMsg = array();
    $bError = false;
    
    if (isset($_REQUEST['id']) && !empty($_REQUEST['id']) && preg_match('/^-?\d+$/', $_REQUEST['id']) && $_REQUEST['id'] > 0)  {
        $aInput['jr_id'] = trim($_REQUEST['id']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'dr_E10';
        
    }
    //echo "<pre/>";print_r($aMsg);   
    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->deleteJailReleaseDataCMD($aInput);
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
    header("Location: " .BASE_URL. "/master_data_jail_release.php");
    die();
    //return base64_encode(json_encode($aMsg));
}

function addRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['jr_state'] !== '' && $_REQUEST['jr_state'] !== null) {
        $aInput['jr_state'] = trim($_REQUEST['jr_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'jr_state';
        
    }
    
    if ($_REQUEST['jr_dist'] !== '' && $_REQUEST['jr_dist'] !== null) {
        $aInput['jr_dist'] = trim($_REQUEST['jr_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jr_dist';
    }

    if ($_REQUEST['jr_ps'] !== '' && $_REQUEST['jr_ps'] !== null) {
        $aInput['jr_ps'] = trim($_REQUEST['jr_ps']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jr_ps';
    }

    if ($_REQUEST['jr_fir'] !== '' && $_REQUEST['jr_fir'] !== null) {
        $aInput['jr_fir'] = trim($_REQUEST['jr_fir']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jr_fir';
    }

    if ($_REQUEST['jr_law'] !== '' && $_REQUEST['jr_law'] !== null) {
        $aInput['jr_law'] = trim($_REQUEST['jr_law']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jr_law';
    }

    if ($_REQUEST['jr_name'] !== '' && $_REQUEST['jr_name'] !== null) {
        $aInput['jr_name'] = trim($_REQUEST['jr_name']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jr_name';
    }

    if ($_REQUEST['jr_release_date'] !== '' && $_REQUEST['jr_release_date'] !== null) {
        $aInput['jr_release_date'] = trim($_REQUEST['jr_release_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jr_release_date';
    }
    
    if ($_REQUEST['jr_reg_date'] !== '' && $_REQUEST['jr_reg_date'] !== null) {
        $aInput['jr_reg_date'] = trim($_REQUEST['jr_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#jr_reg_date';
    }

    
    $aInput['jr_createdby'] = isset($_REQUEST['userid']) ? trim($_REQUEST['userid']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->insertJailReleaseRecordCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E8';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E9';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/add_record_jail_release.php");
    die();
}




?>