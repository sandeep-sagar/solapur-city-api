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
header("Location: " .BASE_URL. "/add_record_character_verification.php");
die();


function updateRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['cv_state'] !== '' && $_REQUEST['cv_state'] !== null) {
        $aInput['cv_state'] = trim($_REQUEST['cv_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'cv_state';
        
    }
    
    if ($_REQUEST['cv_dist'] !== '' && $_REQUEST['cv_dist'] !== null) {
        $aInput['cv_dist'] = trim($_REQUEST['cv_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cv_dist';
    }

    if ($_REQUEST['cv_ps'] !== '' && $_REQUEST['cv_ps'] !== null) {
        $aInput['cv_ps'] = trim($_REQUEST['cv_ps']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cv_ps';
    }

    if ($_REQUEST['cv_rec_last_month'] !== '' && $_REQUEST['cv_rec_last_month'] !== null) {
        $aInput['cv_rec_last_month'] = trim($_REQUEST['cv_rec_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cv_rec_last_month';
    }

    if ($_REQUEST['cv_pend'] !== '' && $_REQUEST['cv_pend'] !== null) {
        $aInput['cv_pend'] = trim($_REQUEST['cv_pend']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cv_pend';
    }

    if ($_REQUEST['cv_total_rec_till_last_month'] !== '' && $_REQUEST['cv_total_rec_till_last_month'] !== null) {
        $aInput['cv_total_rec_till_last_month'] = trim($_REQUEST['cv_total_rec_till_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cv_total_rec_till_last_month';
    }

    if ($_REQUEST['cv_total_op_till_last_month'] !== '' && $_REQUEST['cv_total_op_till_last_month'] !== null) {
        $aInput['cv_total_op_till_last_month'] = trim($_REQUEST['cv_total_op_till_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cv_total_op_till_last_month';
    }
    
    if ($_REQUEST['cv_pend_last_ft'] !== '' && $_REQUEST['cv_pend_last_ft'] !== null) {
        $aInput['cv_pend_last_ft'] = trim($_REQUEST['cv_pend_last_ft']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cv_pend_last_ft';
    }
    if ($_REQUEST['cv_pend_last_month'] !== '' && $_REQUEST['cv_pend_last_month'] !== null) {
        $aInput['cv_pend_last_month'] = trim($_REQUEST['cv_pend_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cv_pend_last_month';
    }
    
    if ($_REQUEST['cv_per_last_month'] !== '' && $_REQUEST['cv_per_last_month'] !== null) {
        $aInput['cv_per_last_month'] = trim($_REQUEST['cv_per_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cv_per_last_month';
    }
    if ($_REQUEST['cv_rec_cur_month'] !== '' && $_REQUEST['cv_rec_cur_month'] !== null) {
        $aInput['cv_rec_cur_month'] = trim($_REQUEST['cv_rec_cur_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cv_rec_cur_month';
    }
    if ($_REQUEST['cv_op_cur_month'] !== '' && $_REQUEST['cv_op_cur_month'] !== null) {
        $aInput['cv_op_cur_month'] = trim($_REQUEST['cv_op_cur_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cv_op_cur_month';
    }
    if ($_REQUEST['cv_reg_date'] !== '' && $_REQUEST['cv_reg_date'] !== null) {
        $aInput['cv_reg_date'] = trim($_REQUEST['cv_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cv_reg_date';
    }
    
    $aInput['cv_id'] = isset($_REQUEST['cv_id']) ? trim($_REQUEST['cv_id']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->updateCvDataCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E13';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E14';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/master_data_character_verification.php");
    die();
}
function deleteRecord() {
    $aMsg = array();
    $bError = false;
    
    if (isset($_REQUEST['id']) && !empty($_REQUEST['id']) && preg_match('/^-?\d+$/', $_REQUEST['id']) && $_REQUEST['id'] > 0)  {
        $aInput['cv_id'] = trim($_REQUEST['id']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'dr_E10';
        
    }
    //echo "<pre/>";print_r($aMsg);   
    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->deleteCvDataCMD($aInput);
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
    header("Location: " .BASE_URL. "/master_data_character_verification.php");
    die();
    //return base64_encode(json_encode($aMsg));
}

function addRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['cv_state'] !== '' && $_REQUEST['cv_state'] !== null) {
        $aInput['cv_state'] = trim($_REQUEST['cv_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'cv_state';
        
    }
    
    if ($_REQUEST['cv_dist'] !== '' && $_REQUEST['cv_dist'] !== null) {
        $aInput['cv_dist'] = trim($_REQUEST['cv_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cv_dist';
    }

    if ($_REQUEST['cv_ps'] !== '' && $_REQUEST['cv_ps'] !== null) {
        $aInput['cv_ps'] = trim($_REQUEST['cv_ps']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cv_ps';
    }

    if ($_REQUEST['cv_rec_last_month'] !== '' && $_REQUEST['cv_rec_last_month'] !== null) {
        $aInput['cv_rec_last_month'] = trim($_REQUEST['cv_rec_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cv_rec_last_month';
    }

    if ($_REQUEST['cv_pend'] !== '' && $_REQUEST['cv_pend'] !== null) {
        $aInput['cv_pend'] = trim($_REQUEST['cv_pend']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cv_pend';
    }

    if ($_REQUEST['cv_total_rec_till_last_month'] !== '' && $_REQUEST['cv_total_rec_till_last_month'] !== null) {
        $aInput['cv_total_rec_till_last_month'] = trim($_REQUEST['cv_total_rec_till_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cv_total_rec_till_last_month';
    }

    if ($_REQUEST['cv_total_op_till_last_month'] !== '' && $_REQUEST['cv_total_op_till_last_month'] !== null) {
        $aInput['cv_total_op_till_last_month'] = trim($_REQUEST['cv_total_op_till_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cv_total_op_till_last_month';
    }
    
    if ($_REQUEST['cv_pend_last_ft'] !== '' && $_REQUEST['cv_pend_last_ft'] !== null) {
        $aInput['cv_pend_last_ft'] = trim($_REQUEST['cv_pend_last_ft']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cv_pend_last_ft';
    }

    if ($_REQUEST['cv_pend_last_month'] !== '' && $_REQUEST['cv_pend_last_month'] !== null) {
        $aInput['cv_pend_last_month'] = trim($_REQUEST['cv_pend_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cv_pend_last_month';
    }
    
    if ($_REQUEST['cv_per_last_month'] !== '' && $_REQUEST['cv_per_last_month'] !== null) {
        $aInput['cv_per_last_month'] = trim($_REQUEST['cv_per_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cv_per_last_month';
    }
    if ($_REQUEST['cv_rec_cur_month'] !== '' && $_REQUEST['cv_rec_cur_month'] !== null) {
        $aInput['cv_rec_cur_month'] = trim($_REQUEST['cv_rec_cur_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cv_rec_cur_month';
    }
    if ($_REQUEST['cv_op_cur_month'] !== '' && $_REQUEST['cv_op_cur_month'] !== null) {
        $aInput['cv_op_cur_month'] = trim($_REQUEST['cv_op_cur_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cv_op_cur_month';
    }
    if ($_REQUEST['cv_reg_date'] !== '' && $_REQUEST['cv_reg_date'] !== null) {
        $aInput['cv_reg_date'] = trim($_REQUEST['cv_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#cv_reg_date';
    }
    
    $aInput['cv_createdby'] = isset($_REQUEST['userid']) ? trim($_REQUEST['userid']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->insertCvRecordCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E8';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E9';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/add_record_character_verification.php");
    die();
}




?>