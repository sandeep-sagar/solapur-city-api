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
       
    if ($_REQUEST['tg1'] !== '' && $_REQUEST['tg1'] !== null) {
        $aInput['cmd_state'] = trim($_REQUEST['tg1']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'CD_E1';
        
    }
    
    if ($_REQUEST['tg2'] !== '' && $_REQUEST['tg2'] !== null) {
        $aInput['cmd_dist'] = trim($_REQUEST['tg2']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E2';
    }

    if ($_REQUEST['tg3'] !== '' && $_REQUEST['tg3'] !== null) {
        $aInput['cmd_police_station'] = trim($_REQUEST['tg3']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E3';
    }

    if ($_REQUEST['tg4'] !== '' && $_REQUEST['tg4'] !== null) {
        $aInput['cmd_complaint_number'] = trim($_REQUEST['tg4']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E4';
    }

    if ($_REQUEST['tg5'] !== '' && $_REQUEST['tg5'] !== null) {
        $aInput['cmd_start_date'] = trim($_REQUEST['tg5']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E5';
    }

    if ($_REQUEST['tg6'] !== '' && $_REQUEST['tg6'] !== null) {
        $aInput['cmd_end_date'] = trim($_REQUEST['tg6']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E6';
    }
    
    if ($_REQUEST['tg7'] !== '' && $_REQUEST['tg7'] !== null) {
        $aInput['cmd_place'] = trim($_REQUEST['tg7']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E7';
    }

    if ($_REQUEST['tg8'] !== '' && $_REQUEST['tg8'] !== null) {
        $aInput['cmd_lang'] = trim($_REQUEST['tg8']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E8';
    }

    if ($_REQUEST['tg9'] !== '' && $_REQUEST['tg9'] !== null) {
        $aInput['cmd_type'] = trim($_REQUEST['tg9']);
        $aInput['cmd_name'] = trim($_REQUEST['tg9']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E9';
    }

    if ($_REQUEST['tg10'] !== '' && $_REQUEST['tg10'] !== null) {
        $aInput['cmd_law'] = trim($_REQUEST['tg10']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E10';
    }
    
    if ($_REQUEST['tg11'] !== '' && $_REQUEST['tg11'] !== null) {
        $aInput['cmd_details'] = trim($_REQUEST['tg11']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E11';
    }
    
    if ($_REQUEST['tg12'] !== '' && $_REQUEST['tg12'] !== null) {
        $aInput['cmd_arrested'] = trim($_REQUEST['tg12']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E12';
    }

    
    if ($_REQUEST['tg13'] !== '' && $_REQUEST['tg13'] !== null) {
        $aInput['cmd_punishment'] = trim($_REQUEST['tg13']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E13';
    }
    
    if ($_REQUEST['tg14'] !== '' && $_REQUEST['tg14'] !== null) {
        $aInput['cmd_e_saksh'] = trim($_REQUEST['tg14']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E14';
    }
    
    if ($_REQUEST['tg15'] !== '' && $_REQUEST['tg15'] !== null) {
        $aInput['cmd_history'] = trim($_REQUEST['tg15']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E15';
    }

    if ($_REQUEST['tg16'] !== '' && $_REQUEST['tg16'] !== null) {
        $aInput['cmd_preventive'] = trim($_REQUEST['tg16']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E16';
    }

    if ($_REQUEST['tg17'] !== '' && $_REQUEST['tg17'] !== null) {
        $aInput['cmd_other_serction'] = trim($_REQUEST['tg17']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E17';
    }

    if ($_REQUEST['tg18'] !== '' && $_REQUEST['tg18'] !== null) {
        $aInput['cmd_other_law'] = trim($_REQUEST['tg18']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E18';
    }

    if ($_REQUEST['tg19'] !== '' && $_REQUEST['tg19'] !== null) {
        $aInput['cmd_crimereg_date'] = trim($_REQUEST['tg19']);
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
        $aInput['cmd_id '] = trim($_REQUEST['id']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'CS_E18';
        
    }
    //echo "<pre/>";print_r($aMsg);   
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
       
    if ($_REQUEST['tg1'] !== '' && $_REQUEST['tg1'] !== null) {
        $aInput['cmd_state'] = trim($_REQUEST['tg1']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'CD_E1';
        
    }
    
    if ($_REQUEST['tg2'] !== '' && $_REQUEST['tg2'] !== null) {
        $aInput['cmd_dist'] = trim($_REQUEST['tg2']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E2';
    }

    if ($_REQUEST['tg3'] !== '' && $_REQUEST['tg3'] !== null) {
        $aInput['cmd_police_station'] = trim($_REQUEST['tg3']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E3';
    }

    if ($_REQUEST['tg4'] !== '' && $_REQUEST['tg4'] !== null) {
        $aInput['cmd_complaint_number'] = trim($_REQUEST['tg4']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E4';
    }

    if ($_REQUEST['tg5'] !== '' && $_REQUEST['tg5'] !== null) {
        $aInput['cmd_start_date'] = trim($_REQUEST['tg5']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E5';
    }

    if ($_REQUEST['tg6'] !== '' && $_REQUEST['tg6'] !== null) {
        $aInput['cmd_end_date'] = trim($_REQUEST['tg6']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E6';
    }
    
    if ($_REQUEST['tg7'] !== '' && $_REQUEST['tg7'] !== null) {
        $aInput['cmd_place'] = trim($_REQUEST['tg7']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E7';
    }

    if ($_REQUEST['tg8'] !== '' && $_REQUEST['tg8'] !== null) {
        $aInput['cmd_lang'] = trim($_REQUEST['tg8']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E8';
    }

    if ($_REQUEST['tg9'] !== '' && $_REQUEST['tg9'] !== null) {
        $aInput['cmd_type'] = trim($_REQUEST['tg9']);
        $aInput['cmd_name'] = trim($_REQUEST['tg9']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E9';
    }

    if ($_REQUEST['tg10'] !== '' && $_REQUEST['tg10'] !== null) {
        $aInput['cmd_law'] = trim($_REQUEST['tg10']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E10';
    }
    
    if ($_REQUEST['tg11'] !== '' && $_REQUEST['tg11'] !== null) {
        $aInput['cmd_details'] = trim($_REQUEST['tg11']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E11';
    }
    
    if ($_REQUEST['tg12'] !== '' && $_REQUEST['tg12'] !== null) {
        $aInput['cmd_arrested'] = trim($_REQUEST['tg12']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E12';
    }

    
    if ($_REQUEST['tg13'] !== '' && $_REQUEST['tg13'] !== null) {
        $aInput['cmd_punishment'] = trim($_REQUEST['tg13']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E13';
    }
    
    if ($_REQUEST['tg14'] !== '' && $_REQUEST['tg14'] !== null) {
        $aInput['cmd_e_saksh'] = trim($_REQUEST['tg14']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E14';
    }
    
    if ($_REQUEST['tg15'] !== '' && $_REQUEST['tg15'] !== null) {
        $aInput['cmd_history'] = trim($_REQUEST['tg15']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E15';
    }

    if ($_REQUEST['tg16'] !== '' && $_REQUEST['tg16'] !== null) {
        $aInput['cmd_preventive'] = trim($_REQUEST['tg16']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E16';
    }

    if ($_REQUEST['tg17'] !== '' && $_REQUEST['tg17'] !== null) {
        $aInput['cmd_other_serction'] = trim($_REQUEST['tg17']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E17';
    }

    if ($_REQUEST['tg18'] !== '' && $_REQUEST['tg18'] !== null) {
        $aInput['cmd_other_law'] = trim($_REQUEST['tg18']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E18';
    }

    if ($_REQUEST['tg19'] !== '' && $_REQUEST['tg19'] !== null) {
        $aInput['cmd_crimereg_date'] = trim($_REQUEST['tg19']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CD_E19';
    }
    
    $aInput['cmd_createdby'] = isset($_REQUEST['userid']) ? trim($_REQUEST['userid']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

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