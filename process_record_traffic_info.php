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
header("Location: " .BASE_URL. "/add_record_traffic_info.php");
die();


function updateRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['ti_state'] !== '' && $_REQUEST['ti_state'] !== null) {
        $aInput['ti_state'] = trim($_REQUEST['ti_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_state';
    }

    if ($_REQUEST['ti_dist'] !== '' && $_REQUEST['ti_dist'] !== null) {
        $aInput['ti_dist'] = trim($_REQUEST['ti_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_dist';
    }

    if ($_REQUEST['ti_ts_id'] !== '' && $_REQUEST['ti_ts_id'] !== null) {
        $aInput['ti_ts_id'] = trim($_REQUEST['ti_ts_id']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_ts_id';
    }

    if ($_REQUEST['ti_drunk_drive'] !== '' && $_REQUEST['ti_drunk_drive'] !== null) {
        $aInput['ti_drunk_drive'] = trim($_REQUEST['ti_drunk_drive']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_drunk_drive';
    }

    if ($_REQUEST['ti_kalam_18'] !== '' && $_REQUEST['ti_kalam_18'] !== null) {
        $aInput['ti_kalam_18'] = trim($_REQUEST['ti_kalam_18']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_kalam_18';
    }

    if ($_REQUEST['ti_wo_belt'] !== '' && $_REQUEST['ti_wo_belt'] !== null) {
        $aInput['ti_wo_belt'] = trim($_REQUEST['ti_wo_belt']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_wo_belt';
    }

    if ($_REQUEST['ti_triple_seat'] !== '' && $_REQUEST['ti_triple_seat'] !== null) {
        $aInput['ti_triple_seat'] = trim($_REQUEST['ti_triple_seat']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_triple_seat';
    }

    if ($_REQUEST['ti_wo_helmet'] !== '' && $_REQUEST['ti_wo_helmet'] !== null) {
        $aInput['ti_wo_helmet'] = trim($_REQUEST['ti_wo_helmet']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_wo_helmet';
    }

    if ($_REQUEST['ti_signal_jumpping'] !== '' && $_REQUEST['ti_signal_jumpping'] !== null) {
        $aInput['ti_signal_jumpping'] = trim($_REQUEST['ti_signal_jumpping']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_signal_jumpping';
    }

    if ($_REQUEST['ti_wo_license'] !== '' && $_REQUEST['ti_wo_license'] !== null) {
        $aInput['ti_wo_license'] = trim($_REQUEST['ti_wo_license']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_wo_license';
    }

    if ($_REQUEST['ti_wo_law'] !== '' && $_REQUEST['ti_wo_law'] !== null) {
        $aInput['ti_wo_law'] = trim($_REQUEST['ti_wo_law']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_wo_law';
    }

    if ($_REQUEST['ti_autoriksha'] !== '' && $_REQUEST['ti_autoriksha'] !== null) {
        $aInput['ti_autoriksha'] = trim($_REQUEST['ti_autoriksha']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_autoriksha';
    }

    if ($_REQUEST['ti_noparking'] !== '' && $_REQUEST['ti_noparking'] !== null) {
        $aInput['ti_noparking'] = trim($_REQUEST['ti_noparking']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_noparking';
    }

    if ($_REQUEST['ti_e_challan'] !== '' && $_REQUEST['ti_e_challan'] !== null) {
        $aInput['ti_e_challan'] = trim($_REQUEST['ti_e_challan']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_e_challan';
    }

    if ($_REQUEST['ti_e_challan_penalty'] !== '' && $_REQUEST['ti_e_challan_penalty'] !== null) {
        $aInput['ti_e_challan_penalty'] = trim($_REQUEST['ti_e_challan_penalty']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_e_challan_penalty';
    }

    if ($_REQUEST['ti_e_challan_unpaid'] !== '' && $_REQUEST['ti_e_challan_unpaid'] !== null) {
        $aInput['ti_e_challan_unpaid'] = trim($_REQUEST['ti_e_challan_unpaid']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_e_challan_unpaid';
    }

    if ($_REQUEST['ti_e_challan_unpaid_penalty'] !== '' && $_REQUEST['ti_e_challan_unpaid_penalty'] !== null) {
        $aInput['ti_e_challan_unpaid_penalty'] = trim($_REQUEST['ti_e_challan_unpaid_penalty']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_e_challan_unpaid_penalty';
    }

    if ($_REQUEST['ti_total'] !== '' && $_REQUEST['ti_total'] !== null) {
        $aInput['ti_total'] = trim($_REQUEST['ti_total']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_total';
    }

    if ($_REQUEST['ti_reg_date'] !== '' && $_REQUEST['ti_reg_date'] !== null) {
        $aInput['ti_reg_date'] = trim($_REQUEST['ti_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_reg_date';
    }


    $aInput['ti_id'] = isset($_REQUEST['ti_id']) ? trim($_REQUEST['ti_id']) : '';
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
    header("Location: " .BASE_URL. "/master_data_traffic_info.php");
    die();
}
function deleteRecord() {
    $aMsg = array();
    $bError = false;
    
    if (isset($_REQUEST['id']) && !empty($_REQUEST['id']) && preg_match('/^-?\d+$/', $_REQUEST['id']) && $_REQUEST['id'] > 0)  {
        $aInput['ti_id'] = trim($_REQUEST['id']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'dr_E10';
        
    }
    //echo "<pre/>";print_r($aInput);   
    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->deleteTrafficInfoDataCMD($aInput);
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
    header("Location: " .BASE_URL. "/master_data_traffic_info.php");
    die();
    //return base64_encode(json_encode($aMsg));
}

function addRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['ti_state'] !== '' && $_REQUEST['ti_state'] !== null) {
        $aInput['ti_state'] = trim($_REQUEST['ti_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_state';
    }

    if ($_REQUEST['ti_dist'] !== '' && $_REQUEST['ti_dist'] !== null) {
        $aInput['ti_dist'] = trim($_REQUEST['ti_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_dist';
    }

    if ($_REQUEST['ti_ts_id'] !== '' && $_REQUEST['ti_ts_id'] !== null) {
        $aInput['ti_ts_id'] = trim($_REQUEST['ti_ts_id']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_ts_id';
    }

    if ($_REQUEST['ti_drunk_drive'] !== '' && $_REQUEST['ti_drunk_drive'] !== null) {
        $aInput['ti_drunk_drive'] = trim($_REQUEST['ti_drunk_drive']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_drunk_drive';
    }

    if ($_REQUEST['ti_kalam_18'] !== '' && $_REQUEST['ti_kalam_18'] !== null) {
        $aInput['ti_kalam_18'] = trim($_REQUEST['ti_kalam_18']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_kalam_18';
    }

    if ($_REQUEST['ti_wo_belt'] !== '' && $_REQUEST['ti_wo_belt'] !== null) {
        $aInput['ti_wo_belt'] = trim($_REQUEST['ti_wo_belt']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_wo_belt';
    }

    if ($_REQUEST['ti_triple_seat'] !== '' && $_REQUEST['ti_triple_seat'] !== null) {
        $aInput['ti_triple_seat'] = trim($_REQUEST['ti_triple_seat']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_triple_seat';
    }

    if ($_REQUEST['ti_wo_helmet'] !== '' && $_REQUEST['ti_wo_helmet'] !== null) {
        $aInput['ti_wo_helmet'] = trim($_REQUEST['ti_wo_helmet']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_wo_helmet';
    }

    if ($_REQUEST['ti_signal_jumpping'] !== '' && $_REQUEST['ti_signal_jumpping'] !== null) {
        $aInput['ti_signal_jumpping'] = trim($_REQUEST['ti_signal_jumpping']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_signal_jumpping';
    }

    if ($_REQUEST['ti_wo_license'] !== '' && $_REQUEST['ti_wo_license'] !== null) {
        $aInput['ti_wo_license'] = trim($_REQUEST['ti_wo_license']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_wo_license';
    }

    if ($_REQUEST['ti_wo_law'] !== '' && $_REQUEST['ti_wo_law'] !== null) {
        $aInput['ti_wo_law'] = trim($_REQUEST['ti_wo_law']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_wo_law';
    }

    if ($_REQUEST['ti_autoriksha'] !== '' && $_REQUEST['ti_autoriksha'] !== null) {
        $aInput['ti_autoriksha'] = trim($_REQUEST['ti_autoriksha']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_autoriksha';
    }

    if ($_REQUEST['ti_noparking'] !== '' && $_REQUEST['ti_noparking'] !== null) {
        $aInput['ti_noparking'] = trim($_REQUEST['ti_noparking']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_noparking';
    }

    if ($_REQUEST['ti_e_challan'] !== '' && $_REQUEST['ti_e_challan'] !== null) {
        $aInput['ti_e_challan'] = trim($_REQUEST['ti_e_challan']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_e_challan';
    }

    if ($_REQUEST['ti_e_challan_penalty'] !== '' && $_REQUEST['ti_e_challan_penalty'] !== null) {
        $aInput['ti_e_challan_penalty'] = trim($_REQUEST['ti_e_challan_penalty']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_e_challan_penalty';
    }

    if ($_REQUEST['ti_e_challan_unpaid'] !== '' && $_REQUEST['ti_e_challan_unpaid'] !== null) {
        $aInput['ti_e_challan_unpaid'] = trim($_REQUEST['ti_e_challan_unpaid']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_e_challan_unpaid';
    }

    if ($_REQUEST['ti_e_challan_unpaid_penalty'] !== '' && $_REQUEST['ti_e_challan_unpaid_penalty'] !== null) {
        $aInput['ti_e_challan_unpaid_penalty'] = trim($_REQUEST['ti_e_challan_unpaid_penalty']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_e_challan_unpaid_penalty';
    }

    if ($_REQUEST['ti_total'] !== '' && $_REQUEST['ti_total'] !== null) {
        $aInput['ti_total'] = trim($_REQUEST['ti_total']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_total';
    }

    if ($_REQUEST['ti_reg_date'] !== '' && $_REQUEST['ti_reg_date'] !== null) {
        $aInput['ti_reg_date'] = trim($_REQUEST['ti_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = '#ti_reg_date';
    }
    
    
    $aInput['ti_createdby'] = isset($_REQUEST['userid']) ? trim($_REQUEST['userid']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->insertTrafficInfoRecordCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E8';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E9';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/add_record_traffic_info.php");
    die();
}




?>