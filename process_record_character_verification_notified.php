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
header("Location: " .BASE_URL. "/add_record_character_verification_notified.php");
die();


function updateRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['cn_name'] !== '' && $_REQUEST['cn_name'] !== null) {
        $aInput['cn_name'] = trim($_REQUEST['cn_name']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'cn_name';
        
    }
    
    if ($_REQUEST['cn_dura'] !== '' && $_REQUEST['cn_dura'] !== null) {
        $aInput['cn_dura'] = trim($_REQUEST['cn_dura']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cn_dura';
    }

    if ($_REQUEST['cn_total_rec'] !== '' && $_REQUEST['cn_total_rec'] !== null) {
        $aInput['cn_total_rec'] = trim($_REQUEST['cn_total_rec']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cn_total_rec';
    }

    if ($_REQUEST['cn_total_op'] !== '' && $_REQUEST['cn_total_op'] !== null) {
        $aInput['cn_total_op'] = trim($_REQUEST['cn_total_op']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cn_total_op';
    }

    if ($_REQUEST['cn_total_pend'] !== '' && $_REQUEST['cn_total_pend'] !== null) {
        $aInput['cn_total_pend'] = trim($_REQUEST['cn_total_pend']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cn_total_pend';
    }

    if ($_REQUEST['cn_reg_date'] !== '' && $_REQUEST['cn_reg_date'] !== null) {
        $aInput['cn_reg_date'] = trim($_REQUEST['cn_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cn_reg_date';
    }

    
    
    $aInput['cn_id'] = isset($_REQUEST['cn_id']) ? trim($_REQUEST['cn_id']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->updateCnDataCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E13';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E14';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/master_data_character_verification_notified.php");
    die();
}
function deleteRecord() {
    $aMsg = array();
    $bError = false;
    
    if (isset($_REQUEST['id']) && !empty($_REQUEST['id']) && preg_match('/^-?\d+$/', $_REQUEST['id']) && $_REQUEST['id'] > 0)  {
        $aInput['cn_id'] = trim($_REQUEST['id']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'dr_E10';
        
    }
    //echo "<pre/>";print_r($aMsg);   
    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->deleteCnDataCMD($aInput);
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
    header("Location: " .BASE_URL. "/master_data_character_verification_notified.php");
    die();
    //return base64_encode(json_encode($aMsg));
}

function addRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['cn_name'] !== '' && $_REQUEST['cn_name'] !== null) {
        $aInput['cn_name'] = trim($_REQUEST['cn_name']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'cn_name';
        
    }
    
    if ($_REQUEST['cn_dura'] !== '' && $_REQUEST['cn_dura'] !== null) {
        $aInput['cn_dura'] = trim($_REQUEST['cn_dura']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cn_dura';
    }

    if ($_REQUEST['cn_total_rec'] !== '' && $_REQUEST['cn_total_rec'] !== null) {
        $aInput['cn_total_rec'] = trim($_REQUEST['cn_total_rec']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cn_total_rec';
    }

    if ($_REQUEST['cn_total_op'] !== '' && $_REQUEST['cn_total_op'] !== null) {
        $aInput['cn_total_op'] = trim($_REQUEST['cn_total_op']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cn_total_op';
    }

    if ($_REQUEST['cn_total_pend'] !== '' && $_REQUEST['cn_total_pend'] !== null) {
        $aInput['cn_total_pend'] = trim($_REQUEST['cn_total_pend']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cn_total_pend';
    }

    if ($_REQUEST['cn_reg_date'] !== '' && $_REQUEST['cn_reg_date'] !== null) {
        $aInput['cn_reg_date'] = trim($_REQUEST['cn_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cn_reg_date';
    }

    
    
    $aInput['cn_createdby'] = isset($_REQUEST['userid']) ? trim($_REQUEST['userid']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->insertCnRecordCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E8';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E9';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/add_record_character_verification_notified.php");
    die();
}




?>