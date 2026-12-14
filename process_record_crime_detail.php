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
header("Location: " .BASE_URL. "/add_record_crime_detail.php");
die();


function updateRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['cmd_state'] !== '' && $_REQUEST['cmd_state'] !== null) {
        $aInput['cmd_state'] = trim($_REQUEST['cmd_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'CD_E1';
        
    }
    
    if ($_REQUEST['cmd_dist'] !== '' && $_REQUEST['cmd_dist'] !== null) {
        $aInput['cmd_dist'] = trim($_REQUEST['cmd_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E2';
    }

    if ($_REQUEST['cmd_police_station'] !== '' && $_REQUEST['cmd_police_station'] !== null) {
        $aInput['cmd_police_station'] = trim($_REQUEST['cmd_police_station']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E3';
    }

    if ($_REQUEST['cmd_complaint_number'] !== '' && $_REQUEST['cmd_complaint_number'] !== null) {
        $aInput['cmd_complaint_number'] = trim($_REQUEST['cmd_complaint_number']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E4';
    }

    if ($_REQUEST['cmd_start_date'] !== '' && $_REQUEST['cmd_start_date'] !== null) {
        $aInput['cmd_start_date'] = trim($_REQUEST['cmd_start_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E5';
    }

    if ($_REQUEST['cmd_end_date'] !== '' && $_REQUEST['cmd_end_date'] !== null) {
        $aInput['cmd_end_date'] = trim($_REQUEST['cmd_end_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E6';
    }
    
    if ($_REQUEST['cmd_place'] !== '' && $_REQUEST['cmd_place'] !== null) {
        $aInput['cmd_place'] = trim($_REQUEST['cmd_place']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E7';
    }

    if ($_REQUEST['cmd_lang'] !== '' && $_REQUEST['cmd_lang'] !== null) {
        $aInput['cmd_lang'] = trim($_REQUEST['cmd_lang']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E8';
    }

    if ($_REQUEST['cmd_lang'] !== '' && $_REQUEST['cmd_lang'] !== null) {
        $aInput['cmd_type'] = trim($_REQUEST['cmd_lang']);
        $aInput['cmd_name'] = trim($_REQUEST['cmd_lang']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E9';
    }

    if ($_REQUEST['cmd_law'] !== '' && $_REQUEST['cmd_law'] !== null) {
        $aInput['cmd_law'] = trim($_REQUEST['cmd_law']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E10';
    }
    
    if ($_REQUEST['cmd_details'] !== '' && $_REQUEST['cmd_details'] !== null) {
        $aInput['cmd_details'] = trim($_REQUEST['cmd_details']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E11';
    }
    
    if ($_REQUEST['cmd_arrested'] !== '' && $_REQUEST['cmd_arrested'] !== null) {
        $aInput['cmd_arrested'] = trim($_REQUEST['cmd_arrested']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E12';
    }

    
    if ($_REQUEST['cmd_punishment'] !== '' && $_REQUEST['cmd_punishment'] !== null) {
        $aInput['cmd_punishment'] = trim($_REQUEST['cmd_punishment']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E13';
    }
    
    if ($_REQUEST['cmd_e_saksh'] !== '' && $_REQUEST['cmd_e_saksh'] !== null) {
        $aInput['cmd_e_saksh'] = trim($_REQUEST['cmd_e_saksh']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E14';
    }
    
    if ($_REQUEST['cmd_history'] !== '' && $_REQUEST['cmd_history'] !== null) {
        $aInput['cmd_history'] = trim($_REQUEST['cmd_history']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E15';
    }

    if ($_REQUEST['cmd_preventive'] !== '' && $_REQUEST['cmd_preventive'] !== null) {
        $aInput['cmd_preventive'] = trim($_REQUEST['cmd_preventive']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E16';
    }

    if ($_REQUEST['cmd_other_serction'] !== '' && $_REQUEST['cmd_other_serction'] !== null) {
        $aInput['cmd_other_serction'] = trim($_REQUEST['cmd_other_serction']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E17';
    }

    if ($_REQUEST['cmd_other_law'] !== '' && $_REQUEST['cmd_other_law'] !== null) {
        $aInput['cmd_other_law'] = trim($_REQUEST['cmd_other_law']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E18';
    }

    if ($_REQUEST['cmd_crimereg_date'] !== '' && $_REQUEST['cmd_crimereg_date'] !== null) {
        $aInput['cmd_crimereg_date'] = trim($_REQUEST['cmd_crimereg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E19';
    }
    
    $aInput['cmd_id'] = isset($_REQUEST['cmd_id']) ? trim($_REQUEST['cmd_id']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->updateCriminalRecordCMD($aInput);
        //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#CD_E26';
            
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#CD_E27';
            
        }
    }
    ///echo $sMsg. crypt($sMsg, HASH);exit;
    //$sMsg = base64_encode(json_encode($aMsg));
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/master_data_crime_detail.php");
    die();
    //return base64_encode(json_encode($aMsg));
}
function deleteRecord() {
    $aMsg = array();
    $bError = false;
    
    if (isset($_REQUEST['id']) && !empty($_REQUEST['id']) && preg_match('/^-?\d+$/', $_REQUEST['id']) && $_REQUEST['id'] > 0)  {
        $aInput['cmd_id'] = trim($_REQUEST['id']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'CS_E18';
        
    }
    //echo "<pre/>";print_r($aInput);   
    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->deleteCrimeDetailCMD($aInput);
        //echo "<pre/>";print_r($sReturnInsert);exit;
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] = '#CD_E24';
            
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] = '#CD_E25';
            
        }
    }
    ///echo $sMsg. crypt($sMsg, HASH);exit;
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/master_data_crime_detail.php");
    die();
    //return base64_encode(json_encode($aMsg));
}

function addRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['cmd_state'] !== '' && $_REQUEST['cmd_state'] !== null) {
        $aInput['cmd_state'] = trim($_REQUEST['cmd_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'CD_E1';
        
    }
    
    if ($_REQUEST['cmd_dist'] !== '' && $_REQUEST['cmd_dist'] !== null) {
        $aInput['cmd_dist'] = trim($_REQUEST['cmd_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E2';
    }

    if ($_REQUEST['cmd_police_station'] !== '' && $_REQUEST['cmd_police_station'] !== null) {
        $aInput['cmd_police_station'] = trim($_REQUEST['cmd_police_station']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E3';
    }

    if ($_REQUEST['cmd_complaint_number'] !== '' && $_REQUEST['cmd_complaint_number'] !== null) {
        $aInput['cmd_complaint_number'] = trim($_REQUEST['cmd_complaint_number']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E4';
    }

    if ($_REQUEST['cmd_start_date'] !== '' && $_REQUEST['cmd_start_date'] !== null) {
        $aInput['cmd_start_date'] = trim($_REQUEST['cmd_start_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E5';
    }

    if ($_REQUEST['cmd_end_date'] !== '' && $_REQUEST['cmd_end_date'] !== null) {
        $aInput['cmd_end_date'] = trim($_REQUEST['cmd_end_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E6';
    }
    
    if ($_REQUEST['cmd_place'] !== '' && $_REQUEST['cmd_place'] !== null) {
        $aInput['cmd_place'] = trim($_REQUEST['cmd_place']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E7';
    }

    if ($_REQUEST['cmd_lang'] !== '' && $_REQUEST['cmd_lang'] !== null) {
        $aInput['cmd_lang'] = trim($_REQUEST['cmd_lang']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E8';
    }

    if ($_REQUEST['cmd_type'] !== '' && $_REQUEST['cmd_type'] !== null) {
        $aInput['cmd_type'] = trim($_REQUEST['cmd_type']);
        $aInput['cmd_name'] = trim($_REQUEST['cmd_type']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E9';
    }

    if ($_REQUEST['cmd_law'] !== '' && $_REQUEST['cmd_law'] !== null) {
        $aInput['cmd_law'] = trim($_REQUEST['cmd_law']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E10';
    }
    
    if ($_REQUEST['cmd_details'] !== '' && $_REQUEST['cmd_details'] !== null) {
        $aInput['cmd_details'] = trim($_REQUEST['cmd_details']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E11';
    }
    
    if ($_REQUEST['cmd_arrested'] !== '' && $_REQUEST['cmd_arrested'] !== null) {
        $aInput['cmd_arrested'] = trim($_REQUEST['cmd_arrested']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E12';
    }

    
    if ($_REQUEST['cmd_punishment'] !== '' && $_REQUEST['cmd_punishment'] !== null) {
        $aInput['cmd_punishment'] = trim($_REQUEST['cmd_punishment']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E13';
    }
    
    if ($_REQUEST['cmd_e_saksh'] !== '' && $_REQUEST['cmd_e_saksh'] !== null) {
        $aInput['cmd_e_saksh'] = trim($_REQUEST['cmd_e_saksh']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E14';
    }
    
    if ($_REQUEST['cmd_history'] !== '' && $_REQUEST['cmd_history'] !== null) {
        $aInput['cmd_history'] = trim($_REQUEST['cmd_history']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E15';
    }

    if ($_REQUEST['cmd_preventive'] !== '' && $_REQUEST['cmd_preventive'] !== null) {
        $aInput['cmd_preventive'] = trim($_REQUEST['cmd_preventive']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E16';
    }

    if ($_REQUEST['cmd_other_serction'] !== '' && $_REQUEST['cmd_other_serction'] !== null) {
        $aInput['cmd_other_serction'] = trim($_REQUEST['cmd_other_serction']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E17';
    }

    if ($_REQUEST['cmd_other_law'] !== '' && $_REQUEST['cmd_other_law'] !== null) {
        $aInput['cmd_other_law'] = trim($_REQUEST['cmd_other_law']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E18';
    }

    if ($_REQUEST['cmd_crimereg_date'] !== '' && $_REQUEST['cmd_crimereg_date'] !== null) {
        $aInput['cmd_crimereg_date'] = trim($_REQUEST['cmd_crimereg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E19';
    }
    
    $aInput['cmd_createdby'] = isset($_REQUEST['userid']) ? trim($_REQUEST['userid']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;
    error_log("\n".__FILE__." => ". __FUNCTION__ .' => '.__LINE__ . ' => Input Array = ' . print_r($aInput,1), 3, LOG_FILE);
    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->insertCriminalRecordCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#CD_E21';
            
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#CD_E22';
            
        }
    }
    ///echo $sMsg. crypt($sMsg, HASH);exit;
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/add_record_crime_detail.php");
    die();
    //return base64_encode(json_encode($aMsg));
}




?>