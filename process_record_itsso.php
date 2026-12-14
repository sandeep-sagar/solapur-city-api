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
header("Location: " .BASE_URL. "/add_record_itsso.php");
die();


function updateRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['it_state'] !== '' && $_REQUEST['it_state'] !== null) {
        $aInput['it_state'] = trim($_REQUEST['it_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'it_state';
        
    }
    
    if ($_REQUEST['it_dist'] !== '' && $_REQUEST['it_dist'] !== null) {
        $aInput['it_dist'] = trim($_REQUEST['it_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#it_dist';
    }

    if ($_REQUEST['it_ps'] !== '' && $_REQUEST['it_ps'] !== null) {
        $aInput['it_ps'] = trim($_REQUEST['it_ps']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#it_ps';
    }

    if ($_REQUEST['it_total_fir'] !== '' && $_REQUEST['it_total_fir'] !== null) {
        $aInput['it_total_fir'] = trim($_REQUEST['it_total_fir']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#it_total_fir';
    }

    if ($_REQUEST['it_cs_fir_compl_investigation'] !== '' && $_REQUEST['it_cs_fir_compl_investigation'] !== null) {
        $aInput['it_cs_fir_compl_investigation'] = trim($_REQUEST['it_cs_fir_compl_investigation']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#it_cs_fir_compl_investigation';
    }

    if ($_REQUEST['it_cs_fir_filled_within_timeline'] !== '' && $_REQUEST['it_cs_fir_filled_within_timeline'] !== null) {
        $aInput['it_cs_fir_filled_within_timeline'] = trim($_REQUEST['it_cs_fir_filled_within_timeline']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#it_cs_fir_filled_within_timeline';
    }

    /*
    if ($_REQUEST['it_cs_fir_filled_beyond_timeline'] !== '' && $_REQUEST['it_cs_fir_filled_beyond_timeline'] !== null) {
        $aInput['it_cs_fir_filled_beyond_timeline'] = trim($_REQUEST['it_cs_fir_filled_beyond_timeline']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#it_cs_fir_filled_beyond_timeline';
    }
    
    if ($_REQUEST['it_fir_within_inves_timeline'] !== '' && $_REQUEST['it_fir_within_inves_timeline'] !== null) {
        $aInput['it_fir_within_inves_timeline'] = trim($_REQUEST['it_fir_within_inves_timeline']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#it_fir_within_inves_timeline';
    }
    if ($_REQUEST['it_fir_beyond_inves_timeline'] !== '' && $_REQUEST['it_fir_beyond_inves_timeline'] !== null) {
        $aInput['it_fir_beyond_inves_timeline'] = trim($_REQUEST['it_fir_beyond_inves_timeline']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#it_fir_beyond_inves_timeline';
    }
    if ($_REQUEST['it_fir_filled_within_timeline'] !== '' && $_REQUEST['it_fir_filled_within_timeline'] !== null) {
        $aInput['it_fir_filled_within_timeline'] = trim($_REQUEST['it_fir_filled_within_timeline']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#it_fir_filled_within_timeline';
    }
    if ($_REQUEST['it_cs_fir_pend'] !== '' && $_REQUEST['it_cs_fir_pend'] !== null) {
        $aInput['it_cs_fir_pend'] = trim($_REQUEST['it_cs_fir_pend']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#it_cs_fir_pend';
    }
    
    if ($_REQUEST['it_total_cs_fir_filled'] !== '' && $_REQUEST['it_total_cs_fir_filled'] !== null) {
        $aInput['it_total_cs_fir_filled'] = trim($_REQUEST['it_total_cs_fir_filled']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#it_total_cs_fir_filled';
    }
    
    if ($_REQUEST['it_inves_dispo_rate'] !== '' && $_REQUEST['it_inves_dispo_rate'] !== null) {
        $aInput['it_inves_dispo_rate'] = trim($_REQUEST['it_inves_dispo_rate']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#it_inves_dispo_rate';
    }
    */
    $aInput['it_fir_beyond_inves_timeline'] = 0;
    $aInput['it_fir_filled_within_timeline'] = 0;
    $aInput['it_cs_fir_pend'] = 0;
    $aInput['it_total_cs_fir_filled'] = 0;
    $aInput['it_inves_dispo_rate'] = 0;
    if ($_REQUEST['it_inves_compli_rate'] !== '' && $_REQUEST['it_inves_compli_rate'] !== null) {
        $aInput['it_inves_compli_rate'] = trim($_REQUEST['it_inves_compli_rate']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#it_inves_compli_rate';
    }
    
    if ($_REQUEST['it_reg_date'] !== '' && $_REQUEST['it_reg_date'] !== null) {
        $aInput['it_reg_date'] = trim($_REQUEST['it_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#it_reg_date';
    }
    
        
    
    $aInput['it_id'] = isset($_REQUEST['it_id']) ? trim($_REQUEST['it_id']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->updateITSSOCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E13';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E14';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/master_data_itsso.php");
    die();
}
function deleteRecord() {
    $aMsg = array();
    $bError = false;
    
    if (isset($_REQUEST['id']) && !empty($_REQUEST['id']) && preg_match('/^-?\d+$/', $_REQUEST['id']) && $_REQUEST['id'] > 0)  {
        $aInput['it_id'] = trim($_REQUEST['id']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'dr_E10';
        
    }
    //echo "<pre/>";print_r($aInput);   
    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->deleteITSSOCMD($aInput);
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
    header("Location: " .BASE_URL. "/master_data_itsso.php");
    die();
    //return base64_encode(json_encode($aMsg));
}

function addRecord() {
    $aInput = array();
    $aMsg = array();
    $bError = false;
    $aMsg['status'] = '';
    $aMsg['msg'] = '';
       
    if ($_REQUEST['it_state'] !== '' && $_REQUEST['it_state'] !== null) {
        $aInput['it_state'] = trim($_REQUEST['it_state']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] = 'it_state';
        
    }
    
    if ($_REQUEST['it_dist'] !== '' && $_REQUEST['it_dist'] !== null) {
        $aInput['it_dist'] = trim($_REQUEST['it_dist']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#it_dist';
    }

    if ($_REQUEST['it_ps'] !== '' && $_REQUEST['it_ps'] !== null) {
        $aInput['it_ps'] = trim($_REQUEST['it_ps']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#it_ps';
    }

    if ($_REQUEST['it_total_fir'] !== '' && $_REQUEST['it_total_fir'] !== null) {
        $aInput['it_total_fir'] = trim($_REQUEST['it_total_fir']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#it_total_fir';
    }

    if ($_REQUEST['it_cs_fir_compl_investigation'] !== '' && $_REQUEST['it_cs_fir_compl_investigation'] !== null) {
        $aInput['it_cs_fir_compl_investigation'] = trim($_REQUEST['it_cs_fir_compl_investigation']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#it_cs_fir_compl_investigation';
    }

    if ($_REQUEST['it_cs_fir_filled_within_timeline'] !== '' && $_REQUEST['it_cs_fir_filled_within_timeline'] !== null) {
        $aInput['it_cs_fir_filled_within_timeline'] = trim($_REQUEST['it_cs_fir_filled_within_timeline']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#it_cs_fir_filled_within_timeline';
    }

    if ($_REQUEST['it_cs_fir_filled_beyond_timeline'] !== '' && $_REQUEST['it_cs_fir_filled_beyond_timeline'] !== null) {
        $aInput['it_cs_fir_filled_beyond_timeline'] = trim($_REQUEST['it_cs_fir_filled_beyond_timeline']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#it_cs_fir_filled_beyond_timeline';
    }
    
    if ($_REQUEST['it_fir_within_inves_timeline'] !== '' && $_REQUEST['it_fir_within_inves_timeline'] !== null) {
        $aInput['it_fir_within_inves_timeline'] = trim($_REQUEST['it_fir_within_inves_timeline']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#it_fir_within_inves_timeline';
    }
    /*
    if ($_REQUEST['it_fir_beyond_inves_timeline'] !== '' && $_REQUEST['it_fir_beyond_inves_timeline'] !== null) {
        $aInput['it_fir_beyond_inves_timeline'] = trim($_REQUEST['it_fir_beyond_inves_timeline']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#it_fir_beyond_inves_timeline';
    }
    if ($_REQUEST['it_fir_filled_within_timeline'] !== '' && $_REQUEST['it_fir_filled_within_timeline'] !== null) {
        $aInput['it_fir_filled_within_timeline'] = trim($_REQUEST['it_fir_filled_within_timeline']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#it_fir_filled_within_timeline';
    }
    if ($_REQUEST['it_cs_fir_pend'] !== '' && $_REQUEST['it_cs_fir_pend'] !== null) {
        $aInput['it_cs_fir_pend'] = trim($_REQUEST['it_cs_fir_pend']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#it_cs_fir_pend';
    }
    
    if ($_REQUEST['it_total_cs_fir_filled'] !== '' && $_REQUEST['it_total_cs_fir_filled'] !== null) {
        $aInput['it_total_cs_fir_filled'] = trim($_REQUEST['it_total_cs_fir_filled']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#it_total_cs_fir_filled';
    }
    
    if ($_REQUEST['it_inves_dispo_rate'] !== '' && $_REQUEST['it_inves_dispo_rate'] !== null) {
        $aInput['it_inves_dispo_rate'] = trim($_REQUEST['it_inves_dispo_rate']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#it_inves_dispo_rate';
    }
    */
    $aInput['it_fir_beyond_inves_timeline'] = 0;
    $aInput['it_fir_filled_within_timeline'] = 0;
    $aInput['it_cs_fir_pend'] = 0;
    $aInput['it_total_cs_fir_filled'] = 0;
    $aInput['it_inves_dispo_rate'] = 0;
    if ($_REQUEST['it_inves_compli_rate'] !== '' && $_REQUEST['it_inves_compli_rate'] !== null) {
        $aInput['it_inves_compli_rate'] = trim($_REQUEST['it_inves_compli_rate']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#it_inves_compli_rate';
    }
    
    if ($_REQUEST['it_reg_date'] !== '' && $_REQUEST['it_reg_date'] !== null) {
        $aInput['it_reg_date'] = trim($_REQUEST['it_reg_date']);
    } else {
        $bError = true;
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#it_reg_date';
    }
    
    
    $aInput['it_createdby'] = isset($_REQUEST['userid']) ? trim($_REQUEST['userid']) : '';
    //echo "<pre/>";print_r($aMsg);print_r($aInput);exit;

    if (!$bError) {
        $dbConnect = new commonDbFunction();
        $sReturnInsert = $dbConnect->insertITSSOCMD($aInput);
        if ($sReturnInsert['status']) {
            $aMsg['status'] = 'success';
            $aMsg['msg'] .= '#dr_E8';
        } else {
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#dr_E9';
        }
    }
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/add_record_itsso.php");
    die();
}




?>