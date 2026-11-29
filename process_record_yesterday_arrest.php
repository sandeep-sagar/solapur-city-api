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
header("Location: " .BASE_URL. "/add_record_yesterday_arrest.php");
die();


function updateRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['yr_state'] !== '' && $_REQUEST['yr_state'] !== null) {
        $aInput['yr_state'] = trim($_REQUEST['yr_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'yr_state';
        
    }
    
    if ($_REQUEST['yr_dist'] !== '' && $_REQUEST['yr_dist'] !== null) {
        $aInput['yr_dist'] = trim($_REQUEST['yr_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#yr_dist';
    }

    if ($_REQUEST['yr_ps'] !== '' && $_REQUEST['yr_ps'] !== null) {
        $aInput['yr_ps'] = trim($_REQUEST['yr_ps']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#yr_ps';
    }

    if ($_REQUEST['yr_fir'] !== '' && $_REQUEST['yr_fir'] !== null) {
        $aInput['yr_fir'] = trim($_REQUEST['yr_fir']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#yr_fir';
    }

    if ($_REQUEST['yr_law'] !== '' && $_REQUEST['yr_law'] !== null) {
        $aInput['yr_law'] = trim($_REQUEST['yr_law']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#yr_law';
    }

    if ($_REQUEST['yr_count'] !== '' && $_REQUEST['yr_count'] !== null) {
        $aInput['yr_count'] = trim($_REQUEST['yr_count']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#yr_count';
    }

    if ($_REQUEST['yr_arrest'] !== '' && $_REQUEST['yr_arrest'] !== null) {
        $aInput['yr_arrest'] = trim($_REQUEST['yr_arrest']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#yr_arrest';
    }
    
    if ($_REQUEST['yr_reg_date'] !== '' && $_REQUEST['yr_reg_date'] !== null) {
        $aInput['yr_reg_date'] = trim($_REQUEST['yr_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#yr_reg_date';
    }

    $aInput['yr_id'] = isset($_REQUEST['yr_id']) ? trim($_REQUEST['yr_id']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->updateYesterdayRecordCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E13';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E14';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/master_data_yesterday_arrest.php");
    die();
}
function deleteRecord() {
    $aMsg = array();
    $bError = false;
    
    if (isset($_REQUEST['id']) && !empty($_REQUEST['id']) && preg_match('/^-?\d+$/', $_REQUEST['id']) && $_REQUEST['id'] > 0)  {
        $aInput['yr_id'] = trim($_REQUEST['id']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'dr_E10';
        
    }
    //echo "<pre/>";print_r($aMsg);   
    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->deleteYesterdayRecordCMD($aInput);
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
    header("Location: " .BASE_URL. "/master_data_yesterday_arrest.php");
    die();
    //return base64_encode(json_encode($aMsg));
}

function addRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['yr_state'] !== '' && $_REQUEST['yr_state'] !== null) {
        $aInput['yr_state'] = trim($_REQUEST['yr_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'yr_state';
        
    }
    
    if ($_REQUEST['yr_dist'] !== '' && $_REQUEST['yr_dist'] !== null) {
        $aInput['yr_dist'] = trim($_REQUEST['yr_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#yr_dist';
    }

    if ($_REQUEST['yr_ps'] !== '' && $_REQUEST['yr_ps'] !== null) {
        $aInput['yr_ps'] = trim($_REQUEST['yr_ps']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#yr_ps';
    }

    if ($_REQUEST['yr_fir'] !== '' && $_REQUEST['yr_fir'] !== null) {
        $aInput['yr_fir'] = trim($_REQUEST['yr_fir']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#yr_fir';
    }

    if ($_REQUEST['yr_law'] !== '' && $_REQUEST['yr_law'] !== null) {
        $aInput['yr_law'] = trim($_REQUEST['yr_law']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#yr_law';
    }

    if ($_REQUEST['yr_count'] !== '' && $_REQUEST['yr_count'] !== null) {
        $aInput['yr_count'] = trim($_REQUEST['yr_count']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#yr_count';
    }

    if ($_REQUEST['yr_arrest'] !== '' && $_REQUEST['yr_arrest'] !== null) {
        $aInput['yr_arrest'] = trim($_REQUEST['yr_arrest']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#yr_arrest';
    }
    
    if ($_REQUEST['yr_reg_date'] !== '' && $_REQUEST['yr_reg_date'] !== null) {
        $aInput['yr_reg_date'] = trim($_REQUEST['yr_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#yr_reg_date';
    }

    
    $aInput['yr_createdby'] = isset($_REQUEST['userid']) ? trim($_REQUEST['userid']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->insertYesterdayRecordCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E8';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E9';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/add_record_yesterday_arrest.php");
    die();
}




?>