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
header("Location: " .BASE_URL. "/add_record_crime_statistic.php");
die();


function updateRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['cs_state'] !== '' && $_REQUEST['cs_state'] !== null) {
        $aInput['cs_state'] = trim($_REQUEST['cs_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'CS_E1';
        
    }
    
    if ($_REQUEST['cs_dist'] !== '' && $_REQUEST['cs_dist'] !== null) {
        $aInput['cs_dist'] = trim($_REQUEST['cs_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CS_E2';
    }

    if ($_REQUEST['cs_ps'] !== '' && $_REQUEST['cs_ps'] !== null) {
        $aInput['cs_ps'] = trim($_REQUEST['cs_ps']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CS_E3';
    }

    if ($_REQUEST['cs_part1'] !== '' && $_REQUEST['cs_part1'] !== null) {
        $aInput['cs_part1'] = trim($_REQUEST['cs_part1']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CS_E4';
    }

    if ($_REQUEST['cs_part2'] !== '' && $_REQUEST['cs_part2'] !== null) {
        $aInput['cs_part2'] = trim($_REQUEST['cs_part2']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CS_E5';
    }

    if ($_REQUEST['cs_part3'] !== '' && $_REQUEST['cs_part3'] !== null) {
        $aInput['cs_part3'] = trim($_REQUEST['cs_part3']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CS_E6';
    }
    
    if ($_REQUEST['cs_hmnc'] !== '' && $_REQUEST['cs_hmnc'] !== null) {
        $aInput['cs_hmnc'] = trim($_REQUEST['cs_hmnc']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CS_E7';
    }

    if ($_REQUEST['cs_death'] !== '' && $_REQUEST['cs_death'] !== null) {
        $aInput['cs_death'] = trim($_REQUEST['cs_death']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CS_E8';
    }

    if ($_REQUEST['cs_missing'] !== '' && $_REQUEST['cs_missing'] !== null) {
        $aInput['cs_missing'] = trim($_REQUEST['cs_missing']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CS_E9';
    }

    if ($_REQUEST['cs_weapon_act'] !== '' && $_REQUEST['cs_weapon_act'] !== null) {
        $aInput['cs_weapon_act'] = trim($_REQUEST['cs_weapon_act']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CS_E10';
    }
    
    if ($_REQUEST['cs_injuries'] !== '' && $_REQUEST['cs_injuries'] !== null) {
        $aInput['cs_injuries'] = trim($_REQUEST['cs_injuries']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CS_E11';
    }
    
    if ($_REQUEST['cs_burglary'] !== '' && $_REQUEST['cs_burglary'] !== null) {
        $aInput['cs_burglary'] = trim($_REQUEST['cs_burglary']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CS_E12';
    }

    
    if ($_REQUEST['cs_vehicle_theft'] !== '' && $_REQUEST['cs_vehicle_theft'] !== null) {
        $aInput['cs_vehicle_theft'] = trim($_REQUEST['cs_vehicle_theft']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CS_E13';
    }
    
    if ($_REQUEST['cs_fetal'] !== '' && $_REQUEST['cs_fetal'] !== null) {
        $aInput['cs_fetal'] = trim($_REQUEST['cs_fetal']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CS_E14';
    }
    
    if ($_REQUEST['cs_reg_date'] !== '' && $_REQUEST['cs_reg_date'] !== null) {
        $aInput['cs_reg_date'] = trim($_REQUEST['cs_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CS_E15';
    }
    
    $aInput['cs_id'] = isset($_REQUEST['cs_id']) ? trim($_REQUEST['cs_id']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->updateCrimeStatisticCMD($aInput);
        //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#CS_E21';
            
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#CS_E22';
            
        }
    }
    ///echo $sMsg. crypt($sMsg, HASH);exit;
    //$sMsg = base64_encode(json_encode($aMsg));
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/master_data_crime_statistic.php");
    die();
    //return base64_encode(json_encode($aMsg));
}
function deleteRecord() {
    $aMsg = array();
    $bError = false;
    
    if (isset($_REQUEST['id']) && !empty($_REQUEST['id']) && preg_match('/^-?\d+$/', $_REQUEST['id']) && $_REQUEST['id'] > 0)  {
        $aInput['cs_id'] = trim($_REQUEST['id']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'CS_E18';
        
    }
    //echo "<pre/>";print_r($aMsg);   
    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->deleteCrimeStatisticCMD($aInput);
        //echo "<pre/>";print_r($sReturnInsert);exit;
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] = '#CS_E19';
            
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] = '#CS_E20';
            
        }
    }
    ///echo $sMsg. crypt($sMsg, HASH);exit;
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/master_data_crime_statistic.php");
    die();
    //return base64_encode(json_encode($aMsg));
}

function addRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['cs_state'] !== '' && $_REQUEST['cs_state'] !== null) {
        $aInput['cs_state'] = trim($_REQUEST['cs_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'CS_E1';
        
    }
    
    if ($_REQUEST['cs_dist'] !== '' && $_REQUEST['cs_dist'] !== null) {
        $aInput['cs_dist'] = trim($_REQUEST['cs_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CS_E2';
    }

    if ($_REQUEST['cs_ps'] !== '' && $_REQUEST['cs_ps'] !== null) {
        $aInput['cs_ps'] = trim($_REQUEST['cs_ps']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CS_E3';
    }

    if ($_REQUEST['cs_part1'] !== '' && $_REQUEST['cs_part1'] !== null) {
        $aInput['cs_part1'] = trim($_REQUEST['cs_part1']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CS_E4';
    }

    if ($_REQUEST['cs_part2'] !== '' && $_REQUEST['cs_part2'] !== null) {
        $aInput['cs_part2'] = trim($_REQUEST['cs_part2']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CS_E5';
    }

    if ($_REQUEST['cs_part3'] !== '' && $_REQUEST['cs_part3'] !== null) {
        $aInput['cs_part3'] = trim($_REQUEST['cs_part3']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CS_E6';
    }
    
    if ($_REQUEST['cs_hmnc'] !== '' && $_REQUEST['cs_hmnc'] !== null) {
        $aInput['cs_hmnc'] = trim($_REQUEST['cs_hmnc']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CS_E7';
    }

    if ($_REQUEST['cs_death'] !== '' && $_REQUEST['cs_death'] !== null) {
        $aInput['cs_death'] = trim($_REQUEST['cs_death']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CS_E8';
    }

    if ($_REQUEST['cs_missing'] !== '' && $_REQUEST['cs_missing'] !== null) {
        $aInput['cs_missing'] = trim($_REQUEST['cs_missing']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CS_E9';
    }

    if ($_REQUEST['cs_weapon_act'] !== '' && $_REQUEST['cs_weapon_act'] !== null) {
        $aInput['cs_weapon_act'] = trim($_REQUEST['cs_weapon_act']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CS_E10';
    }
    
    if ($_REQUEST['cs_injuries'] !== '' && $_REQUEST['cs_injuries'] !== null) {
        $aInput['cs_injuries'] = trim($_REQUEST['cs_injuries']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CS_E11';
    }
    
    if ($_REQUEST['cs_burglary'] !== '' && $_REQUEST['cs_burglary'] !== null) {
        $aInput['cs_burglary'] = trim($_REQUEST['cs_burglary']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CS_E12';
    }

    
    if ($_REQUEST['cs_vehicle_theft'] !== '' && $_REQUEST['cs_vehicle_theft'] !== null) {
        $aInput['cs_vehicle_theft'] = trim($_REQUEST['cs_vehicle_theft']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CS_E13';
    }
    
    if ($_REQUEST['cs_fetal'] !== '' && $_REQUEST['cs_fetal'] !== null) {
        $aInput['cs_fetal'] = trim($_REQUEST['cs_fetal']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CS_E14';
    }
    
    if ($_REQUEST['cs_reg_date'] !== '' && $_REQUEST['cs_reg_date'] !== null) {
        $aInput['cs_reg_date'] = trim($_REQUEST['cs_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#CS_E15';
    }
    
    $aInput['cs_createdby'] = isset($_REQUEST['userid']) ? trim($_REQUEST['userid']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->insertCrimeStatisticCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#CS_E16';
            
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#CS_E17';
            
        }
    }
    ///echo $sMsg. crypt($sMsg, HASH);exit;
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/add_record_crime_statistic.php");
    die();
    //return base64_encode(json_encode($aMsg));
}




?>