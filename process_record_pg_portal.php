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
header("Location: " .BASE_URL. "/add_record_pg_portal.php");
die();


function updateRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['pg_state'] !== '' && $_REQUEST['pg_state'] !== null) {
        $aInput['pg_state'] = trim($_REQUEST['pg_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'pg_state';
        
    }
    
    if ($_REQUEST['pg_dist'] !== '' && $_REQUEST['pg_dist'] !== null) {
        $aInput['pg_dist'] = trim($_REQUEST['pg_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pg_dist';
    }

    if ($_REQUEST['pg_on_id'] !== '' && $_REQUEST['pg_on_id'] !== null) {
        $aInput['pg_on_id'] = trim($_REQUEST['pg_on_id']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pg_on_id';
    }

    if ($_REQUEST['pg_rec_last_month'] !== '' && $_REQUEST['pg_rec_last_month'] !== null) {
        $aInput['pg_rec_last_month'] = trim($_REQUEST['pg_rec_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pg_rec_last_month';
    }

    if ($_REQUEST['pg_pend'] !== '' && $_REQUEST['pg_pend'] !== null) {
        $aInput['pg_pend'] = trim($_REQUEST['pg_pend']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pg_pend';
    }

    if ($_REQUEST['pg_total_rec_till_last_month'] !== '' && $_REQUEST['pg_total_rec_till_last_month'] !== null) {
        $aInput['pg_total_rec_till_last_month'] = trim($_REQUEST['pg_total_rec_till_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pg_total_rec_till_last_month';
    }

    if ($_REQUEST['pg_total_op_till_last_month'] !== '' && $_REQUEST['pg_total_op_till_last_month'] !== null) {
        $aInput['pg_total_op_till_last_month'] = trim($_REQUEST['pg_total_op_till_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pg_total_op_till_last_month';
    }
    
    if ($_REQUEST['pg_pend_last_ft'] !== '' && $_REQUEST['pg_pend_last_ft'] !== null) {
        $aInput['pg_pend_last_ft'] = trim($_REQUEST['pg_pend_last_ft']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pg_pend_last_ft';
    }
    if ($_REQUEST['pg_pend_last_month'] !== '' && $_REQUEST['pg_pend_last_month'] !== null) {
        $aInput['pg_pend_last_month'] = trim($_REQUEST['pg_pend_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pg_pend_last_month';
    }
    if ($_REQUEST['pg_per_last_month'] !== '' && $_REQUEST['pg_per_last_month'] !== null) {
        $aInput['pg_per_last_month'] = trim($_REQUEST['pg_per_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pg_per_last_month';
    }
    if ($_REQUEST['pg_rec_cur_month'] !== '' && $_REQUEST['pg_rec_cur_month'] !== null) {
        $aInput['pg_rec_cur_month'] = trim($_REQUEST['pg_rec_cur_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pg_rec_cur_month';
    }
    if ($_REQUEST['pg_op_cur_month'] !== '' && $_REQUEST['pg_op_cur_month'] !== null) {
        $aInput['pg_op_cur_month'] = trim($_REQUEST['pg_op_cur_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pg_op_cur_month';
    }
    if ($_REQUEST['pg_reg_date'] !== '' && $_REQUEST['pg_reg_date'] !== null) {
        $aInput['pg_reg_date'] = trim($_REQUEST['pg_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pg_reg_date';
    }
    
    
    $aInput['pg_id'] = isset($_REQUEST['pg_id']) ? trim($_REQUEST['pg_id']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->updatePgDataCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E13';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E14';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/master_data_pg_portal.php");
    die();
}
function deleteRecord() {
    $aMsg = array();
    $bError = false;
    
    if (isset($_REQUEST['id']) && !empty($_REQUEST['id']) && preg_match('/^-?\d+$/', $_REQUEST['id']) && $_REQUEST['id'] > 0)  {
        $aInput['pg_id'] = trim($_REQUEST['id']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'dr_E10';
        
    }
    //echo "<pre/>";print_r($aMsg);   
    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->deletePgDataCMD($aInput);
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
    header("Location: " .BASE_URL. "/master_data_pg_portal.php");
    die();
    //return base64_encode(json_encode($aMsg));
}

function addRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['pg_state'] !== '' && $_REQUEST['pg_state'] !== null) {
        $aInput['pg_state'] = trim($_REQUEST['pg_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'pg_state';
        
    }
    
    if ($_REQUEST['pg_dist'] !== '' && $_REQUEST['pg_dist'] !== null) {
        $aInput['pg_dist'] = trim($_REQUEST['pg_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pg_dist';
    }

    if ($_REQUEST['pg_on_id'] !== '' && $_REQUEST['pg_on_id'] !== null) {
        $aInput['pg_on_id'] = trim($_REQUEST['pg_on_id']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pg_on_id';
    }

    if ($_REQUEST['pg_rec_last_month'] !== '' && $_REQUEST['pg_rec_last_month'] !== null) {
        $aInput['pg_rec_last_month'] = trim($_REQUEST['pg_rec_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pg_rec_last_month';
    }

    if ($_REQUEST['pg_pend'] !== '' && $_REQUEST['pg_pend'] !== null) {
        $aInput['pg_pend'] = trim($_REQUEST['pg_pend']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pg_pend';
    }

    if ($_REQUEST['pg_total_rec_till_last_month'] !== '' && $_REQUEST['pg_total_rec_till_last_month'] !== null) {
        $aInput['pg_total_rec_till_last_month'] = trim($_REQUEST['pg_total_rec_till_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pg_total_rec_till_last_month';
    }

    if ($_REQUEST['pg_total_op_till_last_month'] !== '' && $_REQUEST['pg_total_op_till_last_month'] !== null) {
        $aInput['pg_total_op_till_last_month'] = trim($_REQUEST['pg_total_op_till_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pg_total_op_till_last_month';
    }
    
    if ($_REQUEST['pg_pend_last_ft'] !== '' && $_REQUEST['pg_pend_last_ft'] !== null) {
        $aInput['pg_pend_last_ft'] = trim($_REQUEST['pg_pend_last_ft']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pg_pend_last_ft';
    }
    if ($_REQUEST['pg_pend_last_month'] !== '' && $_REQUEST['pg_pend_last_month'] !== null) {
        $aInput['pg_pend_last_month'] = trim($_REQUEST['pg_pend_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pg_pend_last_month';
    }
    if ($_REQUEST['pg_per_last_month'] !== '' && $_REQUEST['pg_per_last_month'] !== null) {
        $aInput['pg_per_last_month'] = trim($_REQUEST['pg_per_last_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pg_per_last_month';
    }
    if ($_REQUEST['pg_rec_cur_month'] !== '' && $_REQUEST['pg_rec_cur_month'] !== null) {
        $aInput['pg_rec_cur_month'] = trim($_REQUEST['pg_rec_cur_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pg_rec_cur_month';
    }
    if ($_REQUEST['pg_op_cur_month'] !== '' && $_REQUEST['pg_op_cur_month'] !== null) {
        $aInput['pg_op_cur_month'] = trim($_REQUEST['pg_op_cur_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pg_op_cur_month';
    }
    if ($_REQUEST['pg_reg_date'] !== '' && $_REQUEST['pg_reg_date'] !== null) {
        $aInput['pg_reg_date'] = trim($_REQUEST['pg_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#pg_reg_date';
    }
    
    
    $aInput['pg_createdby'] = isset($_REQUEST['userid']) ? trim($_REQUEST['userid']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->insertPgRecordCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E8';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E9';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/add_record_pg_portal.php");
    die();
}




?>