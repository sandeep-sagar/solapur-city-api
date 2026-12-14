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
header("Location: " .BASE_URL. "/add_record_rti.php");
die();


function updateRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['rc_state'] !== '' && $_REQUEST['rc_state'] !== null) {
        $aInput['rc_state'] = trim($_REQUEST['rc_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'rc_state';
        
    }
    
    if ($_REQUEST['rc_dist'] !== '' && $_REQUEST['rc_dist'] !== null) {
        $aInput['rc_dist'] = trim($_REQUEST['rc_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#rc_dist';
    }

    if ($_REQUEST['rc_on_id'] !== '' && $_REQUEST['rc_on_id'] !== null) {
        $aInput['rc_on_id'] = trim($_REQUEST['rc_on_id']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#rc_on_id';
    }

    if ($_REQUEST['rc_rec_last_month'] !== '' && $_REQUEST['rc_rec_last_month'] !== null) {
        $aInput['rc_rec_last_month'] = trim($_REQUEST['rc_rec_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#rc_rec_last_month';
    }

    if ($_REQUEST['rc_op_last_month'] !== '' && $_REQUEST['rc_op_last_month'] !== null) {
        $aInput['rc_op_last_month'] = trim($_REQUEST['rc_op_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#rc_op_last_month';
    }

    if ($_REQUEST['rc_pro_last_month'] !== '' && $_REQUEST['rc_pro_last_month'] !== null) {
        $aInput['rc_pro_last_month'] = trim($_REQUEST['rc_pro_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#rc_pro_last_month';
    }

    if ($_REQUEST['rc_den_last_month'] !== '' && $_REQUEST['rc_den_last_month'] !== null) {
        $aInput['rc_den_last_month'] = trim($_REQUEST['rc_den_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#rc_den_last_month';
    }
    
    if ($_REQUEST['rc_pend'] !== '' && $_REQUEST['rc_pend'] !== null) {
        $aInput['rc_pend'] = trim($_REQUEST['rc_pend']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#rc_pend';
    }
    if ($_REQUEST['rc_den_reason'] !== '' && $_REQUEST['rc_den_reason'] !== null) {
        $aInput['rc_den_reason'] = trim($_REQUEST['rc_den_reason']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#rc_den_reason';
    }
    if ($_REQUEST['rc_amt_rec_last_month'] !== '' && $_REQUEST['rc_amt_rec_last_month'] !== null) {
        $aInput['rc_amt_rec_last_month'] = trim($_REQUEST['rc_amt_rec_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#rc_amt_rec_last_month';
    }
    if ($_REQUEST['rc_reg_date'] !== '' && $_REQUEST['rc_reg_date'] !== null) {
        $aInput['rc_reg_date'] = trim($_REQUEST['rc_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#rc_reg_date';
    }
    
    
    
    $aInput['rc_id'] = isset($_REQUEST['rc_id']) ? trim($_REQUEST['rc_id']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->updateRTIDataCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E13';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E14';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/master_data_rti.php");
    die();
}
function deleteRecord() {
    $aMsg = array();
    $bError = false;
    
    if (isset($_REQUEST['id']) && !empty($_REQUEST['id']) && preg_match('/^-?\d+$/', $_REQUEST['id']) && $_REQUEST['id'] > 0)  {
        $aInput['rc_id'] = trim($_REQUEST['id']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'dr_E10';
        
    }
    //echo "<pre/>";print_r($aInput);   
    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->deleteRTIDataCMD($aInput);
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
    header("Location: " .BASE_URL. "/master_data_rti.php");
    die();
    //return base64_encode(json_encode($aMsg));
}

function addRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['rc_state'] !== '' && $_REQUEST['rc_state'] !== null) {
        $aInput['rc_state'] = trim($_REQUEST['rc_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'rc_state';
        
    }
    
    if ($_REQUEST['rc_dist'] !== '' && $_REQUEST['rc_dist'] !== null) {
        $aInput['rc_dist'] = trim($_REQUEST['rc_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#rc_dist';
    }

    if ($_REQUEST['rc_on_id'] !== '' && $_REQUEST['rc_on_id'] !== null) {
        $aInput['rc_on_id'] = trim($_REQUEST['rc_on_id']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#rc_on_id';
    }

    if ($_REQUEST['rc_rec_last_month'] !== '' && $_REQUEST['rc_rec_last_month'] !== null) {
        $aInput['rc_rec_last_month'] = trim($_REQUEST['rc_rec_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#rc_rec_last_month';
    }

    if ($_REQUEST['rc_op_last_month'] !== '' && $_REQUEST['rc_op_last_month'] !== null) {
        $aInput['rc_op_last_month'] = trim($_REQUEST['rc_op_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#rc_op_last_month';
    }

    if ($_REQUEST['rc_pro_last_month'] !== '' && $_REQUEST['rc_pro_last_month'] !== null) {
        $aInput['rc_pro_last_month'] = trim($_REQUEST['rc_pro_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#rc_pro_last_month';
    }

    if ($_REQUEST['rc_den_last_month'] !== '' && $_REQUEST['rc_den_last_month'] !== null) {
        $aInput['rc_den_last_month'] = trim($_REQUEST['rc_den_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#rc_den_last_month';
    }
    
    if ($_REQUEST['rc_pend'] !== '' && $_REQUEST['rc_pend'] !== null) {
        $aInput['rc_pend'] = trim($_REQUEST['rc_pend']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#rc_pend';
    }
    if ($_REQUEST['rc_den_reason'] !== '' && $_REQUEST['rc_den_reason'] !== null) {
        $aInput['rc_den_reason'] = trim($_REQUEST['rc_den_reason']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#rc_den_reason';
    }
    if ($_REQUEST['rc_amt_rec_last_month'] !== '' && $_REQUEST['rc_amt_rec_last_month'] !== null) {
        $aInput['rc_amt_rec_last_month'] = trim($_REQUEST['rc_amt_rec_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#rc_amt_rec_last_month';
    }
    if ($_REQUEST['rc_reg_date'] !== '' && $_REQUEST['rc_reg_date'] !== null) {
        $aInput['rc_reg_date'] = trim($_REQUEST['rc_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#rc_reg_date';
    }
    
    
    $aInput['rc_createdby'] = isset($_REQUEST['userid']) ? trim($_REQUEST['userid']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->insertRITCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E8';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E9';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/add_record_rti.php");
    die();
}




?>