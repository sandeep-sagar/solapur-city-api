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
header("Location: " .BASE_URL. "/add_record_complaints_application.php");
die();


function updateRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['ca_state'] !== '' && $_REQUEST['ca_state'] !== null) {
        $aInput['ca_state'] = trim($_REQUEST['ca_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'ca_state';
        
    }
    
    if ($_REQUEST['ca_dist'] !== '' && $_REQUEST['ca_dist'] !== null) {
        $aInput['ca_dist'] = trim($_REQUEST['ca_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ca_dist';
    }

    if ($_REQUEST['ca_ps'] !== '' && $_REQUEST['ca_ps'] !== null) {
        $aInput['ca_ps'] = trim($_REQUEST['ca_ps']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ca_ps';
    }

    if ($_REQUEST['ca_one_year'] !== '' && $_REQUEST['ca_one_year'] !== null) {
        $aInput['ca_one_year'] = trim($_REQUEST['ca_one_year']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ca_one_year';
    }

    if ($_REQUEST['ca_six_month'] !== '' && $_REQUEST['ca_six_month'] !== null) {
        $aInput['ca_six_month'] = trim($_REQUEST['ca_six_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ca_six_month';
    }

    if ($_REQUEST['ca_three_month'] !== '' && $_REQUEST['ca_three_month'] !== null) {
        $aInput['ca_three_month'] = trim($_REQUEST['ca_three_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ca_three_month';
    }

    if ($_REQUEST['ca_less_three_month'] !== '' && $_REQUEST['ca_less_three_month'] !== null) {
        $aInput['ca_less_three_month'] = trim($_REQUEST['ca_less_three_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ca_less_three_month';
    }
    
    if ($_REQUEST['ca_total'] !== '' && $_REQUEST['ca_total'] !== null) {
        $aInput['ca_total'] = trim($_REQUEST['ca_total']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ca_total';
    }
    if ($_REQUEST['ca_reg_date'] !== '' && $_REQUEST['ca_reg_date'] !== null) {
        $aInput['ca_reg_date'] = trim($_REQUEST['ca_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ca_reg_date';
    }
    
    
    $aInput['ca_id'] = isset($_REQUEST['ca_id']) ? trim($_REQUEST['ca_id']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->updateCaDataCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E13';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E14';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/master_data_complaints_application.php");
    die();
}
function deleteRecord() {
    $aMsg = array();
    $bError = false;
    
    if (isset($_REQUEST['id']) && !empty($_REQUEST['id']) && preg_match('/^-?\d+$/', $_REQUEST['id']) && $_REQUEST['id'] > 0)  {
        $aInput['ca_id'] = trim($_REQUEST['id']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'dr_E10';
        
    }
    //echo "<pre/>";print_r($aMsg);   
    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->deleteCaDataCMD($aInput);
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
    header("Location: " .BASE_URL. "/master_data_complaints_application.php");
    die();
    //return base64_encode(json_encode($aMsg));
}

function addRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['ca_state'] !== '' && $_REQUEST['ca_state'] !== null) {
        $aInput['ca_state'] = trim($_REQUEST['ca_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'ca_state';
        
    }
    
    if ($_REQUEST['ca_dist'] !== '' && $_REQUEST['ca_dist'] !== null) {
        $aInput['ca_dist'] = trim($_REQUEST['ca_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ca_dist';
    }

    if ($_REQUEST['ca_ps'] !== '' && $_REQUEST['ca_ps'] !== null) {
        $aInput['ca_ps'] = trim($_REQUEST['ca_ps']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ca_ps';
    }

    if ($_REQUEST['ca_one_year'] !== '' && $_REQUEST['ca_one_year'] !== null) {
        $aInput['ca_one_year'] = trim($_REQUEST['ca_one_year']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ca_one_year';
    }

    if ($_REQUEST['ca_six_month'] !== '' && $_REQUEST['ca_six_month'] !== null) {
        $aInput['ca_six_month'] = trim($_REQUEST['ca_six_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ca_six_month';
    }

    if ($_REQUEST['ca_three_month'] !== '' && $_REQUEST['ca_three_month'] !== null) {
        $aInput['ca_three_month'] = trim($_REQUEST['ca_three_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ca_three_month';
    }

    if ($_REQUEST['ca_less_three_month'] !== '' && $_REQUEST['ca_less_three_month'] !== null) {
        $aInput['ca_less_three_month'] = trim($_REQUEST['ca_less_three_month']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ca_less_three_month';
    }
    
    if ($_REQUEST['ca_total'] !== '' && $_REQUEST['ca_total'] !== null) {
        $aInput['ca_total'] = trim($_REQUEST['ca_total']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ca_total';
    }

    if ($_REQUEST['ca_reg_date'] !== '' && $_REQUEST['ca_reg_date'] !== null) {
        $aInput['ca_reg_date'] = trim($_REQUEST['ca_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#ca_reg_date';
    }
    
    
    $aInput['ca_createdby'] = isset($_REQUEST['userid']) ? trim($_REQUEST['userid']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->insertCaRecordCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E8';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E9';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/add_record_complaints_application.php");
    die();
}




?>