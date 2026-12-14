<?php
require_once 'config.php';
require_once 'common-db-function.php';

$sFunc = isset($_REQUEST['fun']) ? trim($_REQUEST['fun']) : '';
$sFileName = '';
$dbConnect = new commonDbFunction();
if (isset($sFunc) && !empty($sFunc) ) {
    switch($sFunc) {
        case 'cs' : 
            $aDownloadData = downloadCrimeStatistic($dbConnect);
            $sFileName = CRIME_STATISTIC_DW_FILE_NAME.date('d_m_Y_H_i_s').'.csv';
            break;
        case 'cd' : 
            $aDownloadData = downloadCrimeDetails($dbConnect);
            $sFileName = CRIME_DETAIL_DW_FILE_NAME.date('d_m_Y_H_i_s').'.csv';
            break;
        case 'mr' : 
            $aDownloadData = downloadMissing($dbConnect);
            $sFileName = MISSING_DW_FILE_NAME.date('d_m_Y_H_i_s').'.csv';
            break;
        case 'dr' : 
            $aDownloadData = downloadDeath($dbConnect);
            $sFileName = DEATH_DW_FILE_NAME.date('d_m_Y_H_i_s').'.csv';
            break;
        case 'yr' : 
            $aDownloadData = downloadYesterdayArrest($dbConnect);
            $sFileName = YESTERDAY_ARREST_RECORD_DW_FILE_NAME.date('d_m_Y_H_i_s').'.csv';
            break;
        case 'jr' : 
            $aDownloadData = downloadJailRelease($dbConnect);
            $sFileName = JAIL_RELEASE_DW_FILE_NAME.date('d_m_Y_H_i_s').'.csv';
            break;
        case 'jm' : 
            $aDownloadData = downloadJmfcCourt($dbConnect);
            $sFileName = JMFC_COURT_DW_FILE_NAME.date('d_m_Y_H_i_s').'.csv';
            break;
        case 'jv' : 
            $aDownloadData = downloadJuvenileCourt($dbConnect);
            $sFileName = JUVENILE_COURT_DW_FILE_NAME.date('d_m_Y_H_i_s').'.csv';
            break;
        case 'se' : 
            $aDownloadData = downloadSesCourt($dbConnect);
            $sFileName = SES_COURT_DW_FILE_NAME.date('d_m_Y_H_i_s').'.csv';
            break;
        case 'ss' : 
            $aDownloadData = downloadSummonsStatus($dbConnect);
            $sFileName = SUMMONS_STATUS_DW_FILE_NAME.date('d_m_Y_H_i_s').'.csv';
            break;
        case 'ws' : 
            $aDownloadData = downloadWarrantStatus($dbConnect);
            $sFileName = WARRANT_STATUS_DW_FILE_NAME.date('d_m_Y_H_i_s').'.csv';
            break;
        case 'ca' : 
            $aDownloadData = downloadComplaintsApplication($dbConnect);
            $sFileName = COMPLAINTS_APPLICATION_DW_FILE_NAME.date('d_m_Y_H_i_s').'.csv';
            break;
        case 'ti' : 
            $aDownloadData = downloadTrafficReport($dbConnect);
            $sFileName = TRAFFIC_REPORT_DW_FILE_NAME.date('d_m_Y_H_i_s').'.csv';
            break;
        case 'pa' : 
            $aDownloadData = downloadPassportApplication($dbConnect);
            $sFileName = PASSPORT_APPLICATION_DW_FILE_NAME.date('d_m_Y_H_i_s').'.csv';
            break;
        case 'cv' : 
            $aDownloadData = downloadCharacterVerification($dbConnect);
            $sFileName = CHARACTER_VERIFICATION_DW_FILE_NAME.date('d_m_Y_H_i_s').'.csv';
            break;
        case 'cn' : 
            $aDownloadData = downloadCharacterVerificationNotified($dbConnect);
            $sFileName = CHARACTER_VERIFICATION_NOTIFIED_DW_FILE_NAME.date('d_m_Y_H_i_s').'.csv';
            break;
        case 'as' : 
            $aDownloadData = downloadApaleSarkarComplaint($dbConnect);
            $sFileName = APALE_SARKAR_COMPLAINT_DW_FILE_NAME.date('d_m_Y_H_i_s').'.csv';
            break;
        case 'pg' : 
            $aDownloadData = downloadPgPortal($dbConnect);
            $sFileName = PG_PORTAL_DW_FILE_NAME.date('d_m_Y_H_i_s').'.csv';
            break;
        case 'rc' : 
            $aDownloadData = downloadRti($dbConnect);
            $sFileName = RTI_DW_FILE_NAME.date('d_m_Y_H_i_s').'.csv';
            break;
        case 'it' : 
            $aDownloadData = downloadItsso($dbConnect);
            $sFileName = ITSSO_DW_FILE_NAME.date('d_m_Y_H_i_s').'.csv';
            break;
        case 'pe' : 
            $aDownloadData = downloadProbableEvent($dbConnect);
            $sFileName = PROBABLE_EVENT_DW_FILE_NAME.date('d_m_Y_H_i_s').'.csv';
            break;
        default : 
            $aMsg['status'] = 'error';
            $aMsg['msg'] = 'Undefined Function';
            $sMsg = base64_encode(json_encode($aMsg)); 
        break;
    }
}

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $sFileName . '"');
$oFileObject = fopen('php://output', 'w');
fprintf($oFileObject, chr(0xEF) . chr(0xBB) . chr(0xBF));
fputcsv($oFileObject, $aDownloadData['title']);
foreach($aDownloadData['data'] as $aRow) {
    fputcsv($oFileObject, $aRow);
}
fclose($oFileObject);
exit;

function downloadJmfcCourt($dbConnect) { 
    //$aDownlaodData = array('jm_reg_date', 'ps_email', 'ps_name', 'jm_closed', 'jm_prof', 'jm_release', 'jm_compromis');
    $aDownlaodData = JMFC_COURT_COLUMN_NAME['api'];
    $aCSVColumn = array();
    foreach($aDownlaodData as $sName) {
        $aCSVColumn[$sName] = JMFC_COURT_COLUMN_NAME[$sName]['mr-IN'];
    }
    
    $aDownlaodData['title'] = $aCSVColumn;
    if (isset($_REQUEST['sdate']) && !empty($_REQUEST['sdate']) )  {
        $sDate = (trim($_REQUEST['sdate']));
    } else {
        $sDate = date('Y-m-d');
    }

    if (isset($_REQUEST['edate']) && !empty($_REQUEST['edate']) )  {
        $eDate = (trim($_REQUEST['edate']));
    } else {
        $eDate = date('Y-m-d');
    }

    if (isset($_REQUEST['pstation']) && !empty($_REQUEST['pstation']) )  {
        $pStation = (trim($_REQUEST['pstation']));
    } else {
        $pStation = '';
    }

    $aCrime = $dbConnect->getJMFCDataCMD($sDate, $eDate, $pStation);
    foreach($aCrime as $sIndex => $aRow) {
        foreach($aCSVColumn as $sCIndex => $sCName) {
            $aDownlaodData['data'][$sIndex][$sCIndex] = $aRow[$sCIndex];
        }
    }
    return $aDownlaodData;
}

function downloadJuvenileCourt($dbConnect) { 
    //$aDownlaodData = array('jv_reg_date', 'ps_email', 'ps_name', 'jv_closed', 'jv_prof', 'jv_release', 'jv_compromis', 'jv_per');
    $aDownlaodData = JUVENILE_COURT_COLUMN_NAME['api'];
    $aCSVColumn = array();
    foreach($aDownlaodData as $sName) {
        $aCSVColumn[$sName] = JUVENILE_COURT_COLUMN_NAME[$sName]['mr-IN'];
    }
    
    $aDownlaodData['title'] = $aCSVColumn;
    if (isset($_REQUEST['sdate']) && !empty($_REQUEST['sdate']) )  {
        $sDate = (trim($_REQUEST['sdate']));
    } else {
        $sDate = date('Y-m-d');
    }

    if (isset($_REQUEST['edate']) && !empty($_REQUEST['edate']) )  {
        $eDate = (trim($_REQUEST['edate']));
    } else {
        $eDate = date('Y-m-d');
    }

    if (isset($_REQUEST['pstation']) && !empty($_REQUEST['pstation']) )  {
        $pStation = (trim($_REQUEST['pstation']));
    } else {
        $pStation = '';
    }

    $aCrime = $dbConnect->getJevDataCMD($sDate, $eDate, $pStation);
    foreach($aCrime as $sIndex => $aRow) {
        foreach($aCSVColumn as $sCIndex => $sCName) {
            $aDownlaodData['data'][$sIndex][$sCIndex] = $aRow[$sCIndex];
        }
    }
    return $aDownlaodData;
}

function downloadSesCourt($dbConnect) { 
    //$aDownlaodData = array('se_reg_date', 'ps_email', 'ps_name', 'se_closed', 'se_prof', 'se_release', 'se_compromis');
    $aDownlaodData = SES_COURT_COLUMN_NAME['api'];
    $aCSVColumn = array();
    foreach($aDownlaodData as $sName) {
        $aCSVColumn[$sName] = SES_COURT_COLUMN_NAME[$sName]['mr-IN'];
    }
    
    $aDownlaodData['title'] = $aCSVColumn;
    if (isset($_REQUEST['sdate']) && !empty($_REQUEST['sdate']) )  {
        $sDate = (trim($_REQUEST['sdate']));
    } else {
        $sDate = date('Y-m-d');
    }

    if (isset($_REQUEST['edate']) && !empty($_REQUEST['edate']) )  {
        $eDate = (trim($_REQUEST['edate']));
    } else {
        $eDate = date('Y-m-d');
    }

    if (isset($_REQUEST['pstation']) && !empty($_REQUEST['pstation']) )  {
        $pStation = (trim($_REQUEST['pstation']));
    } else {
        $pStation = '';
    }

    $aCrime = $dbConnect->getSesDataCMD($sDate, $eDate, $pStation);
    foreach($aCrime as $sIndex => $aRow) {
        foreach($aCSVColumn as $sCIndex => $sCName) {
            $aDownlaodData['data'][$sIndex][$sCIndex] = $aRow[$sCIndex];
        }
    }
    return $aDownlaodData;
}

function downloadSummonsStatus($dbConnect) { 
    //$aDownlaodData = array('ss_reg_date', 'ps_email', 'ps_name', 'ss_pre_balance', 'ss_current', 'ss_total', 'ss_summoned', 'ss_not_summoned', 'ss_post', 'ss_balance', 'ss_per');
    $aDownlaodData = SUMMONS_STATUS_COLUMN_NAME['api'];
    $aCSVColumn = array();
    foreach($aDownlaodData as $sName) {
        $aCSVColumn[$sName] = SUMMONS_STATUS_COLUMN_NAME[$sName]['mr-IN'];
    }
    
    $aDownlaodData['title'] = $aCSVColumn;
    if (isset($_REQUEST['sdate']) && !empty($_REQUEST['sdate']) )  {
        $sDate = (trim($_REQUEST['sdate']));
    } else {
        $sDate = date('Y-m-d');
    }

    if (isset($_REQUEST['edate']) && !empty($_REQUEST['edate']) )  {
        $eDate = (trim($_REQUEST['edate']));
    } else {
        $eDate = date('Y-m-d');
    }

    if (isset($_REQUEST['pstation']) && !empty($_REQUEST['pstation']) )  {
        $pStation = (trim($_REQUEST['pstation']));
    } else {
        $pStation = '';
    }

    $aCrime = $dbConnect->getSumDataCMD($sDate, $eDate, $pStation);
    foreach($aCrime as $sIndex => $aRow) {
        foreach($aCSVColumn as $sCIndex => $sCName) {
            $aDownlaodData['data'][$sIndex][$sCIndex] = $aRow[$sCIndex];
        }
    }
    return $aDownlaodData;
}

function downloadWarrantStatus($dbConnect) { 
    //$aDownlaodData = array('ws_reg_date', 'ps_email', 'ps_name', 'ws_pre_balance', 'ws_current', 'ws_total', 'ws_summoned', 'ws_not_summoned', 'ws_post', 'ws_balance', 'ws_per');
    $aDownlaodData = WARRANT_STATUS_COLUMN_NAME['api'];
    $aCSVColumn = array();
    foreach($aDownlaodData as $sName) {
        $aCSVColumn[$sName] = WARRANT_STATUS_COLUMN_NAME[$sName]['mr-IN'];
    }
    
    $aDownlaodData['title'] = $aCSVColumn;
    if (isset($_REQUEST['sdate']) && !empty($_REQUEST['sdate']) )  {
        $sDate = (trim($_REQUEST['sdate']));
    } else {
        $sDate = date('Y-m-d');
    }

    if (isset($_REQUEST['edate']) && !empty($_REQUEST['edate']) )  {
        $eDate = (trim($_REQUEST['edate']));
    } else {
        $eDate = date('Y-m-d');
    }

    if (isset($_REQUEST['pstation']) && !empty($_REQUEST['pstation']) )  {
        $pStation = (trim($_REQUEST['pstation']));
    } else {
        $pStation = '';
    }

    $aCrime = $dbConnect->getWarDataCMD($sDate, $eDate, $pStation);
    foreach($aCrime as $sIndex => $aRow) {
        foreach($aCSVColumn as $sCIndex => $sCName) {
            $aDownlaodData['data'][$sIndex][$sCIndex] = $aRow[$sCIndex];
        }
    }
    return $aDownlaodData;
}

function downloadComplaintsApplication($dbConnect) { 
    //$aDownlaodData = array('ca_reg_date', 'ps_email', 'ps_name', 'ca_one_year', 'ca_six_month', 'ca_three_month', 'ca_less_three_month', 'ca_total');
    $aDownlaodData = COMPLAINTS_APPLICATION_COLUMN_NAME['api'];
    $aCSVColumn = array();
    foreach($aDownlaodData as $sName) {
        $aCSVColumn[$sName] = COMPLAINTS_APPLICATION_COLUMN_NAME[$sName]['mr-IN'];
    }
    
    $aDownlaodData['title'] = $aCSVColumn;
    if (isset($_REQUEST['sdate']) && !empty($_REQUEST['sdate']) )  {
        $sDate = (trim($_REQUEST['sdate']));
    } else {
        $sDate = date('Y-m-d');
    }

    if (isset($_REQUEST['edate']) && !empty($_REQUEST['edate']) )  {
        $eDate = (trim($_REQUEST['edate']));
    } else {
        $eDate = date('Y-m-d');
    }

    if (isset($_REQUEST['pstation']) && !empty($_REQUEST['pstation']) )  {
        $pStation = (trim($_REQUEST['pstation']));
    } else {
        $pStation = '';
    }

    $aCrime = $dbConnect->getCaDataCMD($sDate, $eDate, $pStation);
    foreach($aCrime as $sIndex => $aRow) {
        foreach($aCSVColumn as $sCIndex => $sCName) {
            $aDownlaodData['data'][$sIndex][$sCIndex] = $aRow[$sCIndex];
        }
    }
    return $aDownlaodData;
}

function downloadTrafficReport($dbConnect) { 
    $aDownlaodData = TRAFFIC_COLUMN_NAME['api'];
    $aCSVColumn = array();
    foreach($aDownlaodData as $sName) {
        $aCSVColumn[$sName] = TRAFFIC_COLUMN_NAME[$sName]['mr-IN'];
    }
    
    $aDownlaodData['title'] = $aCSVColumn;
    if (isset($_REQUEST['sdate']) && !empty($_REQUEST['sdate']) )  {
        $sDate = (trim($_REQUEST['sdate']));
    } else {
        $sDate = date('Y-m-d');
    }

    if (isset($_REQUEST['edate']) && !empty($_REQUEST['edate']) )  {
        $eDate = (trim($_REQUEST['edate']));
    } else {
        $eDate = date('Y-m-d');
    }

    if (isset($_REQUEST['pstation']) && !empty($_REQUEST['pstation']) )  {
        $pStation = (trim($_REQUEST['pstation']));
    } else {
        $pStation = '';
    }

    $aCrime = $dbConnect->getTrafficInfoDataCMD($sDate, $eDate, $pStation);
    //echo "<pre/>";print_r($aCrime); exit;
    foreach($aCrime as $sIndex => $aRow) {
        foreach($aCSVColumn as $sCIndex => $sCName) {
            $aDownlaodData['data'][$sIndex][$sCIndex] = $aRow[$sCIndex];
        }
    }
    return $aDownlaodData;
}

function downloadPassportApplication($dbConnect) { 
    //$aDownlaodData = array('pa_reg_date', 'ps_email', 'ps_name', 'pa_seven_days', 'pa_fifteen_days', 'pa_one_month', 'pa_total_waiting', 'pa_total_received');
    $aDownlaodData = PASSPORT_APPLICATION_COLUMN_NAME['api'];
    $aCSVColumn = array();
    foreach($aDownlaodData as $sName) {
        $aCSVColumn[$sName] = PASSPORT_APPLICATION_COLUMN_NAME[$sName]['mr-IN'];
    }
    
    $aDownlaodData['title'] = $aCSVColumn;
    if (isset($_REQUEST['sdate']) && !empty($_REQUEST['sdate']) )  {
        $sDate = (trim($_REQUEST['sdate']));
    } else {
        $sDate = date('Y-m-d');
    }

    if (isset($_REQUEST['edate']) && !empty($_REQUEST['edate']) )  {
        $eDate = (trim($_REQUEST['edate']));
    } else {
        $eDate = date('Y-m-d');
    }

    if (isset($_REQUEST['pstation']) && !empty($_REQUEST['pstation']) )  {
        $pStation = (trim($_REQUEST['pstation']));
    } else {
        $pStation = '';
    }

    $aCrime = $dbConnect->getPaDataCMD($sDate, $eDate, $pStation);
    foreach($aCrime as $sIndex => $aRow) {
        foreach($aCSVColumn as $sCIndex => $sCName) {
            $aDownlaodData['data'][$sIndex][$sCIndex] = $aRow[$sCIndex];
        }
    }
    return $aDownlaodData;
}

 function downloadCharacterVerification($dbConnect) { 

    //$aDownlaodData = array('cv_reg_date', 'ps_email', 'ps_name', 'cv_rec_last_month', 'cv_pend', 'cv_total_rec_till_last_month', 'cv_total_op_till_last_month', 'cv_pend_last_ft', 'cv_pend_last_month', 'cv_per_last_month', 'cv_rec_cur_month', 'cv_op_cur_month');
    $aDownlaodData = CHARACTER_VERIFICATION_COLUMN_NAME['api'];
    $aCSVColumn = array();
    foreach($aDownlaodData as $sName) {
        $aCSVColumn[$sName] = CHARACTER_VERIFICATION_COLUMN_NAME[$sName]['mr-IN'];
    }
    
    $aDownlaodData['title'] = $aCSVColumn;
    if (isset($_REQUEST['sdate']) && !empty($_REQUEST['sdate']) )  {
        $sDate = (trim($_REQUEST['sdate']));
    } else {
        $sDate = date('Y-m-d');
    }

    if (isset($_REQUEST['edate']) && !empty($_REQUEST['edate']) )  {
        $eDate = (trim($_REQUEST['edate']));
    } else {
        $eDate = date('Y-m-d');
    }

    if (isset($_REQUEST['pstation']) && !empty($_REQUEST['pstation']) )  {
        $pStation = (trim($_REQUEST['pstation']));
    } else {
        $pStation = '';
    }

    $aCrime = $dbConnect->getCvDataCMD($sDate, $eDate, $pStation);
    foreach($aCrime as $sIndex => $aRow) {
        foreach($aCSVColumn as $sCIndex => $sCName) {
            $aDownlaodData['data'][$sIndex][$sCIndex] = $aRow[$sCIndex];
        }
    }
    return $aDownlaodData;
}

function downloadCharacterVerificationNotified($dbConnect) { 
    //$aDownlaodData = array('cn_reg_date', 'cn_name', 'cn_dura', 'cn_total_rec', 'cn_total_op', 'cn_total_pend');
    $aDownlaodData = CHARACTER_VERIFICATION_NOTIFIED_COLUMN_NAME['api'];
    $aCSVColumn = array();
    foreach($aDownlaodData as $sName) {
        $aCSVColumn[$sName] = CHARACTER_VERIFICATION_NOTIFIED_COLUMN_NAME[$sName]['mr-IN'];
    }
    
    $aDownlaodData['title'] = $aCSVColumn;
    if (isset($_REQUEST['sdate']) && !empty($_REQUEST['sdate']) )  {
        $sDate = (trim($_REQUEST['sdate']));
    } else {
        $sDate = date('Y-m-d');
    }

    if (isset($_REQUEST['edate']) && !empty($_REQUEST['edate']) )  {
        $eDate = (trim($_REQUEST['edate']));
    } else {
        $eDate = date('Y-m-d');
    }

    $aCrime = $dbConnect->getCnDataCMD($sDate, $eDate);
    foreach($aCrime as $sIndex => $aRow) {
        foreach($aCSVColumn as $sCIndex => $sCName) {
            $aDownlaodData['data'][$sIndex][$sCIndex] = $aRow[$sCIndex];
        }
    }
    return $aDownlaodData;
}

function downloadApaleSarkarComplaint($dbConnect) { 
    //$aDownlaodData = array('as_reg_date','on_name', 'on_email', 'as_pend_last_month','as_comp_today','as_total','as_op_today','as_pend_today');
    $aDownlaodData = APALE_SARKAR_COMPLAINT_COLUMN_NAME['api'];
    $aCSVColumn = array();
    foreach($aDownlaodData as $sName) {
        $aCSVColumn[$sName] = APALE_SARKAR_COMPLAINT_COLUMN_NAME[$sName]['mr-IN'];
    }
    
    $aDownlaodData['title'] = $aCSVColumn;
    if (isset($_REQUEST['sdate']) && !empty($_REQUEST['sdate']) )  {
        $sDate = (trim($_REQUEST['sdate']));
    } else {
        $sDate = date('Y-m-d');
    }

    if (isset($_REQUEST['edate']) && !empty($_REQUEST['edate']) )  {
        $eDate = (trim($_REQUEST['edate']));
    } else {
        $eDate = date('Y-m-d');
    }

    if (isset($_REQUEST['pstation']) && !empty($_REQUEST['pstation']) )  {
        $pStation = (trim($_REQUEST['pstation']));
    } else {
        $pStation = '';
    }

    $aCrime = $dbConnect->getAsDataCMD($sDate, $eDate, $pStation);
    foreach($aCrime as $sIndex => $aRow) {
        foreach($aCSVColumn as $sCIndex => $sCName) {
            $aDownlaodData['data'][$sIndex][$sCIndex] = $aRow[$sCIndex];
        }
    }
    return $aDownlaodData;
}

function downloadPgPortal($dbConnect) { 
    //$aDownlaodData = array('pg_reg_date','on_name', 'on_email',  'pg_rec_last_month', 'pg_pend', 'pg_total_rec_till_last_month', 'pg_total_op_till_last_month', 'pg_pend_last_ft', 'pg_pend_last_month', 'pg_per_last_month', 'pg_rec_cur_month', 'pg_op_cur_month');
    $aDownlaodData = PG_PORTAL_COLUMN_NAME['api'];
    $aCSVColumn = array();
    foreach($aDownlaodData as $sName) {
        $aCSVColumn[$sName] = PG_PORTAL_COLUMN_NAME[$sName]['mr-IN'];
    }
    
    $aDownlaodData['title'] = $aCSVColumn;
    if (isset($_REQUEST['sdate']) && !empty($_REQUEST['sdate']) )  {
        $sDate = (trim($_REQUEST['sdate']));
    } else {
        $sDate = date('Y-m-d');
    }

    if (isset($_REQUEST['edate']) && !empty($_REQUEST['edate']) )  {
        $eDate = (trim($_REQUEST['edate']));
    } else {
        $eDate = date('Y-m-d');
    }

    if (isset($_REQUEST['pstation']) && !empty($_REQUEST['pstation']) )  {
        $pStation = (trim($_REQUEST['pstation']));
    } else {
        $pStation = '';
    }

    $aCrime = $dbConnect->getPgDataCMD($sDate, $eDate, $pStation);
    foreach($aCrime as $sIndex => $aRow) {
        foreach($aCSVColumn as $sCIndex => $sCName) {
            $aDownlaodData['data'][$sIndex][$sCIndex] = $aRow[$sCIndex];
        }
    }
    return $aDownlaodData;
}

function downloadRti($dbConnect) { 
    //$aDownlaodData = array('rc_reg_date', 'ro_name', 'ro_email',  'rc_rec_last_month', 'rc_op_last_month', 'rc_pro_last_month', 'rc_den_last_month', 'rc_pend', 'rc_den_reason', 'rc_amt_rec_last_month');
    $aDownlaodData = RTI_COLUMN_NAME['api'];
    $aCSVColumn = array();
    foreach($aDownlaodData as $sName) {
        $aCSVColumn[$sName] = RTI_COLUMN_NAME[$sName]['mr-IN'];
    }
    
    $aDownlaodData['title'] = $aCSVColumn;
    if (isset($_REQUEST['sdate']) && !empty($_REQUEST['sdate']) )  {
        $sDate = (trim($_REQUEST['sdate']));
    } else {
        $sDate = date('Y-m-d');
    }

    if (isset($_REQUEST['edate']) && !empty($_REQUEST['edate']) )  {
        $eDate = (trim($_REQUEST['edate']));
    } else {
        $eDate = date('Y-m-d');
    }

    if (isset($_REQUEST['pstation']) && !empty($_REQUEST['pstation']) )  {
        $pStation = (trim($_REQUEST['pstation']));
    } else {
        $pStation = '';
    }

    $aCrime = $dbConnect->getRTIDataCMD($sDate, $eDate, $pStation);
    foreach($aCrime as $sIndex => $aRow) {
        foreach($aCSVColumn as $sCIndex => $sCName) {
            $aDownlaodData['data'][$sIndex][$sCIndex] = $aRow[$sCIndex];
        }
    }
    return $aDownlaodData;
}

function downloadItsso($dbConnect) { 
    //$aDownlaodData = array('it_reg_date', 'ps_email', 'ps_name', 'it_total_fir', 'it_cs_fir_compl_investigation', 'it_cs_fir_filled_within_timeline', 'it_cs_fir_filled_beyond_timeline', 'it_fir_within_inves_timeline', 'it_inves_compli_rate');
    $aDownlaodData = ITSSO_COLUMN_NAME['api'];
    $aCSVColumn = array();
    foreach($aDownlaodData as $sName) {
        $aCSVColumn[$sName] = ITSSO_COLUMN_NAME[$sName]['mr-IN'];
    }
    
    $aDownlaodData['title'] = $aCSVColumn;
    if (isset($_REQUEST['sdate']) && !empty($_REQUEST['sdate']) )  {
        $sDate = (trim($_REQUEST['sdate']));
    } else {
        $sDate = date('Y-m-d');
    }

    if (isset($_REQUEST['edate']) && !empty($_REQUEST['edate']) )  {
        $eDate = (trim($_REQUEST['edate']));
    } else {
        $eDate = date('Y-m-d');
    }

    if (isset($_REQUEST['pstation']) && !empty($_REQUEST['pstation']) )  {
        $pStation = (trim($_REQUEST['pstation']));
    } else {
        $pStation = '';
    }

    $aCrime = $dbConnect->getITSSOCMD($sDate, $eDate, $pStation);
    foreach($aCrime as $sIndex => $aRow) {
        foreach($aCSVColumn as $sCIndex => $sCName) {
            $aDownlaodData['data'][$sIndex][$sCIndex] = $aRow[$sCIndex];
        }
    }
    return $aDownlaodData;
}

function downloadProbableEvent($dbConnect) { 
    //$aDownlaodData = array('pe_reg_date', 'ps_name', 'ps_email',  'pe_leader', 'pe_strike_type', 'pe_expected_population', 'pe_timeline_interval', 'pe_permission', 'pe_details');
    $aDownlaodData = PROBABLE_EVENT_COLUMN_NAME['api'];
    $aCSVColumn = array();
    foreach($aDownlaodData as $sName) {
        $aCSVColumn[$sName] = PROBABLE_EVENT_COLUMN_NAME[$sName]['mr-IN'];
    }
    
    $aDownlaodData['title'] = $aCSVColumn;
    if (isset($_REQUEST['sdate']) && !empty($_REQUEST['sdate']) )  {
        $sDate = (trim($_REQUEST['sdate']));
    } else {
        $sDate = date('Y-m-d');
    }

    if (isset($_REQUEST['edate']) && !empty($_REQUEST['edate']) )  {
        $eDate = (trim($_REQUEST['edate']));
    } else {
        $eDate = date('Y-m-d');
    }

    if (isset($_REQUEST['pstation']) && !empty($_REQUEST['pstation']) )  {
        $pStation = (trim($_REQUEST['pstation']));
    } else {
        $pStation = '';
    }

    $aCrime = $dbConnect->getProbableEventCMD($sDate, $eDate, $pStation);
    foreach($aCrime as $sIndex => $aRow) {
        foreach($aCSVColumn as $sCIndex => $sCName) {
            $aDownlaodData['data'][$sIndex][$sCIndex] = $aRow[$sCIndex];
        }
    }
    return $aDownlaodData;
}

function downloadJailRelease($dbConnect) {
    //$aDownlaodData = array('jr_reg_date',  'ps_email', 'ps_name', 'jr_fir',  'jr_law',  'jr_name',  'jr_release_date');
    $aDownlaodData = JAIL_RELEASE_COLUMN_NAME['api'];
    $aCSVColumn = array();
    foreach($aDownlaodData as $sName) {
        $aCSVColumn[$sName] = JAIL_RELEASE_COLUMN_NAME[$sName]['mr-IN'];
    }
    
    $aDownlaodData['title'] = $aCSVColumn;
    if (isset($_REQUEST['sdate']) && !empty($_REQUEST['sdate']) )  {
        $sDate = (trim($_REQUEST['sdate']));
    } else {
        $sDate = date('Y-m-d');
    }

    if (isset($_REQUEST['edate']) && !empty($_REQUEST['edate']) )  {
        $eDate = (trim($_REQUEST['edate']));
    } else {
        $eDate = date('Y-m-d');
    }

    if (isset($_REQUEST['pstation']) && !empty($_REQUEST['pstation']) )  {
        $pStation = (trim($_REQUEST['pstation']));
    } else {
        $pStation = '';
    }

    $aCrime = $dbConnect->getJailReleaseDataCMD($sDate, $eDate, $pStation);
    foreach($aCrime as $sIndex => $aRow) {
        foreach($aCSVColumn as $sCIndex => $sCName) {
            $aDownlaodData['data'][$sIndex][$sCIndex] = $aRow[$sCIndex];
        }
    }
    return $aDownlaodData;
}

function downloadYesterdayArrest($dbConnect) {
    //$aDownlaodData = array('yr_reg_date', 'ps_email', 'ps_name', 'yr_fir', 'yr_law', 'yr_count', 'yr_arrest');
    $aDownlaodData = YESTERDAY_ARREST_RECORD_COLUMN_NAME['api'];
    $aCSVColumn = array();
    foreach($aDownlaodData as $sName) {
        $aCSVColumn[$sName] = YESTERDAY_ARREST_RECORD_COLUMN_NAME[$sName]['mr-IN'];
    }
    
    $aDownlaodData['title'] = $aCSVColumn;
    if (isset($_REQUEST['sdate']) && !empty($_REQUEST['sdate']) )  {
        $sDate = (trim($_REQUEST['sdate']));
    } else {
        $sDate = date('Y-m-d');
    }

    if (isset($_REQUEST['edate']) && !empty($_REQUEST['edate']) )  {
        $eDate = (trim($_REQUEST['edate']));
    } else {
        $eDate = date('Y-m-d');
    }

    if (isset($_REQUEST['pstation']) && !empty($_REQUEST['pstation']) )  {
        $pStation = (trim($_REQUEST['pstation']));
    } else {
        $pStation = '';
    }

    $aCrime = $dbConnect->getYesterdayDataCMD($sDate, $eDate, $pStation);
    foreach($aCrime as $sIndex => $aRow) {
        foreach($aCSVColumn as $sCIndex => $sCName) {
            $aDownlaodData['data'][$sIndex][$sCIndex] = $aRow[$sCIndex];
        }
    }
    return $aDownlaodData;
}

function downloadDeath($dbConnect) {
    //$aDownlaodData = array('dr_reg_date', 'ps_email', 'ps_name', 'dr_details', 'dr_reason', 'dr_gender');
    $aDownlaodData = DEATH_COLUMN_NAME['api'];
    $aCSVColumn = array();
    foreach($aDownlaodData as $sName) {
        $aCSVColumn[$sName] = DEATH_COLUMN_NAME[$sName]['mr-IN'];
    }
    
    $aDownlaodData['title'] = $aCSVColumn;
    if (isset($_REQUEST['sdate']) && !empty($_REQUEST['sdate']) )  {
        $sDate = (trim($_REQUEST['sdate']));
    } else {
        $sDate = date('Y-m-d');
    }

    if (isset($_REQUEST['edate']) && !empty($_REQUEST['edate']) )  {
        $eDate = (trim($_REQUEST['edate']));
    } else {
        $eDate = date('Y-m-d');
    }

    if (isset($_REQUEST['pstation']) && !empty($_REQUEST['pstation']) )  {
        $pStation = (trim($_REQUEST['pstation']));
    } else {
        $pStation = '';
    }

    $aCrime = $dbConnect->getDeathDataCMD($sDate, $eDate, $pStation);
    foreach($aCrime as $sIndex => $aRow) {
        foreach($aCSVColumn as $sCIndex => $sCName) {
            $aDownlaodData['data'][$sIndex][$sCIndex] = $aRow[$sCIndex];
        }
    }
    return $aDownlaodData;
}

function downloadMissing($dbConnect) {
    //$aDownlaodData = array('mr_reg_date', 'ps_email', 'ps_name', 'mr_count', 'mr_number', 'mr_details', 'mr_officer');
    $aDownlaodData = MISSING_COLUMN_NAME['api'];
    $aCSVColumn = array();
    foreach($aDownlaodData as $sName) {
        $aCSVColumn[$sName] = MISSING_COLUMN_NAME[$sName]['mr-IN'];
    }
    
    $aDownlaodData['title'] = $aCSVColumn;
    if (isset($_REQUEST['sdate']) && !empty($_REQUEST['sdate']) )  {
        $sDate = (trim($_REQUEST['sdate']));
    } else {
        $sDate = date('Y-m-d');
    }

    if (isset($_REQUEST['edate']) && !empty($_REQUEST['edate']) )  {
        $eDate = (trim($_REQUEST['edate']));
    } else {
        $eDate = date('Y-m-d');
    }

    if (isset($_REQUEST['pstation']) && !empty($_REQUEST['pstation']) )  {
        $pStation = (trim($_REQUEST['pstation']));
    } else {
        $pStation = '';
    }

    $aCrime = $dbConnect->getMissingDataCMD($sDate, $eDate, $pStation);
    foreach($aCrime as $sIndex => $aRow) {
        foreach($aCSVColumn as $sCIndex => $sCName) {
            $aDownlaodData['data'][$sIndex][$sCIndex] = $aRow[$sCIndex];
        }
    }
    return $aDownlaodData;
}

function downloadCrimeDetails($dbConnect) {
    $aDownlaodData = array();
    //$aDownlaodData = array('cmd_crimereg_date', 'ps_name', 'ps_email', 'cmd_complaint_number', 'cmd_start_date', 'cmd_end_date', 'cmd_place', 'cmd_lang', 'cmd_type', 'cmd_law', 'cmd_details', 'cmd_arrested', 'cmd_punishment', 'cmd_e_saksh', 'cmd_history', 'cmd_preventive', 'cmd_other_serction', 'cmd_other_law');
    $aDownlaodData = CRIME_DETAIL_COLUMN_NAME['api'];

    $aCSVColumn = array();
    foreach($aDownlaodData as $sName) {
        $aCSVColumn[$sName] = CRIME_DETAIL_COLUMN_NAME[$sName]['mr-IN'];
    }

    $aDownlaodData['title'] = $aCSVColumn;
    if (isset($_REQUEST['sdate']) && !empty($_REQUEST['sdate']) )  {
        $sDate = (trim($_REQUEST['sdate']));
    } else {
        $sDate = date('Y-m-d');
    }

    if (isset($_REQUEST['edate']) && !empty($_REQUEST['edate']) )  {
        $eDate = (trim($_REQUEST['edate']));
    } else {
        $eDate = date('Y-m-d');
    }

    if (isset($_REQUEST['pstation']) && !empty($_REQUEST['pstation']) )  {
        $pStation = (trim($_REQUEST['pstation']));
    } else {
        $pStation = '';
    }

    $aCrime = $dbConnect->getCrimeDataCMD($sDate, $eDate, $pStation);
    foreach($aCrime as $sIndex => $aRow) {
        foreach($aCSVColumn as $sCIndex => $sCName) {
            $aDownlaodData['data'][$sIndex][$sCIndex] = $aRow[$sCIndex];
        }
    }
    return $aDownlaodData;
}

function downloadCrimeStatistic($dbConnect) {
    $aDownlaodData = array();
    
    //$aDownlaodData = array('cs_reg_date', 'ps_email', 'ps_name', 'cs_part1', 'cs_part2', 'cs_part3', 'cs_hmnc', 'cs_death', 'cs_missing', 'cs_weapon_act', 'cs_injuries', 'cs_burglary', 'cs_vehicle_theft', 'cs_fetal');
    $aDownlaodData = CRIME_STATISTIC_COLUMN_NAME['api'];
    $aCSVColumn = array();
    foreach($aDownlaodData as $sName) {
        $aCSVColumn[$sName] = CRIME_STATISTIC_COLUMN_NAME[$sName]['mr-IN'];
    }
    
    $aDownlaodData['title'] = $aCSVColumn;
    if (isset($_REQUEST['sdate']) && !empty($_REQUEST['sdate']) )  {
        $sDate = (trim($_REQUEST['sdate']));
    } else {
        $sDate = date('Y-m-d');
    }

    if (isset($_REQUEST['edate']) && !empty($_REQUEST['edate']) )  {
        $eDate = (trim($_REQUEST['edate']));
    } else {
        $eDate = date('Y-m-d');
    }

    if (isset($_REQUEST['pstation']) && !empty($_REQUEST['pstation']) )  {
        $pStation = (trim($_REQUEST['pstation']));
    } else {
        $pStation = '';
    }

    $aCrime = $dbConnect->getCrimeStatisticCMD($sDate, $eDate, $pStation);
    foreach($aCrime as $sIndex => $aRow) {
        foreach($aCSVColumn as $sCIndex => $sCName) {
            $aDownlaodData['data'][$sIndex][$sCIndex] = $aRow[$sCIndex];
        }
    }
    return $aDownlaodData;
}




?> 