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
header("Location: " .BASE_URL. "/add_record_apale_sarkar_complaint.php");
die();


function updateRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['as_state'] !== '' && $_REQUEST['as_state'] !== null) {
        $aInput['as_state'] = trim($_REQUEST['as_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'as_state';
        
    }
    
    if ($_REQUEST['as_dist'] !== '' && $_REQUEST['as_dist'] !== null) {
        $aInput['as_dist'] = trim($_REQUEST['as_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#as_dist';
    }

    if ($_REQUEST['as_on_id'] !== '' && $_REQUEST['as_on_id'] !== null) {
        $aInput['as_on_id'] = trim($_REQUEST['as_on_id']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#as_on_id';
    }

    if ($_REQUEST['as_pend_last_month'] !== '' && $_REQUEST['as_pend_last_month'] !== null) {
        $aInput['as_pend_last_month'] = trim($_REQUEST['as_pend_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#as_pend_last_month';
    }

    if ($_REQUEST['as_comp_today'] !== '' && $_REQUEST['as_comp_today'] !== null) {
        $aInput['as_comp_today'] = trim($_REQUEST['as_comp_today']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#as_comp_today';
    }

    if ($_REQUEST['as_total'] !== '' && $_REQUEST['as_total'] !== null) {
        $aInput['as_total'] = trim($_REQUEST['as_total']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#as_total';
    }

    if ($_REQUEST['as_op_today'] !== '' && $_REQUEST['as_op_today'] !== null) {
        $aInput['as_op_today'] = trim($_REQUEST['as_op_today']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#as_op_today';
    }
    
    if ($_REQUEST['as_pend_today'] !== '' && $_REQUEST['as_pend_today'] !== null) {
        $aInput['as_pend_today'] = trim($_REQUEST['as_pend_today']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#as_pend_today';
    }
    if ($_REQUEST['as_reg_date'] !== '' && $_REQUEST['as_reg_date'] !== null) {
        $aInput['as_reg_date'] = trim($_REQUEST['as_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#as_reg_date';
    }
    
    
    $aInput['as_id'] = isset($_REQUEST['as_id']) ? trim($_REQUEST['as_id']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->updateAsDataCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E13';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E14';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/master_data_apale_sarkar_complaint.php");
    die();
}
function deleteRecord() {
    $aMsg = array();
    $bError = false;
    
    if (isset($_REQUEST['id']) && !empty($_REQUEST['id']) && preg_match('/^-?\d+$/', $_REQUEST['id']) && $_REQUEST['id'] > 0)  {
        $aInput['as_id'] = trim($_REQUEST['id']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'dr_E10';
        
    }
    //echo "<pre/>";print_r($aMsg);   
    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->deleteAsDataCMD($aInput);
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
    header("Location: " .BASE_URL. "/master_data_apale_sarkar_complaint.php");
    die();
    //return base64_encode(json_encode($aMsg));
}

function addRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['as_state'] !== '' && $_REQUEST['as_state'] !== null) {
        $aInput['as_state'] = trim($_REQUEST['as_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'as_state';
        
    }
    
    if ($_REQUEST['as_dist'] !== '' && $_REQUEST['as_dist'] !== null) {
        $aInput['as_dist'] = trim($_REQUEST['as_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#as_dist';
    }

    if ($_REQUEST['as_on_id'] !== '' && $_REQUEST['as_on_id'] !== null) {
        $aInput['as_on_id'] = trim($_REQUEST['as_on_id']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#as_on_id';
    }

    if ($_REQUEST['as_pend_last_month'] !== '' && $_REQUEST['as_pend_last_month'] !== null) {
        $aInput['as_pend_last_month'] = trim($_REQUEST['as_pend_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#as_pend_last_month';
    }

    if ($_REQUEST['as_comp_today'] !== '' && $_REQUEST['as_comp_today'] !== null) {
        $aInput['as_comp_today'] = trim($_REQUEST['as_comp_today']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#as_comp_today';
    }

    if ($_REQUEST['as_total'] !== '' && $_REQUEST['as_total'] !== null) {
        $aInput['as_total'] = trim($_REQUEST['as_total']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#as_total';
    }

    if ($_REQUEST['as_op_today'] !== '' && $_REQUEST['as_op_today'] !== null) {
        $aInput['as_op_today'] = trim($_REQUEST['as_op_today']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#as_op_today';
    }
    
    if ($_REQUEST['as_pend_today'] !== '' && $_REQUEST['as_pend_today'] !== null) {
        $aInput['as_pend_today'] = trim($_REQUEST['as_pend_today']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#as_pend_today';
    }

    if ($_REQUEST['as_reg_date'] !== '' && $_REQUEST['as_reg_date'] !== null) {
        $aInput['as_reg_date'] = trim($_REQUEST['as_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#as_reg_date';
    }
    
    
    $aInput['as_createdby'] = isset($_REQUEST['userid']) ? trim($_REQUEST['userid']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->insertAsRecordCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E8';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E9';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/add_record_apale_sarkar_complaint.php");
    die();
}




?>