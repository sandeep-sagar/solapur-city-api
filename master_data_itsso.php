<?php
$defaultLang = 'mr-IN';
$sCurrentLang = $_COOKIE["lang"] ?? $defaultLang;
if ($sCurrentLang == 'en-US') {
    require_once 'header.php';
} else {
    require_once 'header-mr.php';
}
require_once 'common-db-function.php';
$dbConnect = new commonDbFunction();
$aCrime = $dbConnect->getITSSOCMD();
//$aCrime = $dbConnect->getCrimeData();
//echo "<pre/>";print_r($aCrime); exit;
$aYear = $aPoliceStation = array();

foreach ($aCrime as $aRowCr) {
    //print_r($aRowCr);
    $aYearTemp = $aPoliceStationTemp = array();
    $aYearTemp = explode('-', $aRowCr['it_reg_date']);
    if (!isset($aYear[$aYearTemp[0]])) {
        $aYear[$aYearTemp[0]] = 0;
    }
    $aYear[$aYearTemp[0]]++;
    
   if (!isset($aPoliceStation[$aRowCr['ps_name']])) {
        $aPoliceStation[$aRowCr['ps_name']]['id'] = $aRowCr['it_id'];
        $aPoliceStation[$aRowCr['ps_name']]['en-US'] = $aRowCr['ps_name'];
        $aPoliceStation[$aRowCr['ps_name']]['mr-IN'] = $aRowCr['ps_name_mr'];
    } 
   
}
//echo "<pre/>";print_r($aPoliceStation); exit;
$aLaw = $dbConnect->getLaw();
$aPage = array();
$aPage['hm']['en-US'] = 'Dashboard';
$aPage['hm']['mr-IN'] = 'डॅशबोर्ड';
$aPage['bc']['en-US'] = 'ITSSO Application';
$aPage['bc']['mr-IN'] = 'आयटीएसएसओ (ITSSO)';
$aPage['title']['en-US'] = 'ITSSO Application Master Data';
$aPage['title']['mr-IN'] = 'आयटीएसएसओ (ITSSO) मास्टर डेटा';
$aPage['tg1']['en-US'] = 'State';
$aPage['tg1']['mr-IN'] = 'राज्य';
$aPage['tg2']['en-US'] = 'District';
$aPage['tg2']['mr-IN'] = 'जिल्हा';
$aPage['tg3']['en-US'] = 'Police Station Name';
$aPage['tg3']['mr-IN'] = 'पोलीस स्टेशन नाव';
$aPage['tg4']['en-US'] = 'Total FIR';
$aPage['tg4']['mr-IN'] = 'एकूण एफआयआर';
$aPage['tg5']['en-US'] = 'FIRS COMPLETED IN INVESTIGATION TIMELINE';
$aPage['tg5']['mr-IN'] = 'एफआयआर तपासणीच्या कालक्रमानुसार पूर्ण झाले';
$aPage['tg6']['en-US'] = 'CS/FIRS FILED WITHIN TIMELINE';
$aPage['tg6']['mr-IN'] = 'सीएस/एफआयआर मुदतीत दाखल केले';
$aPage['tg7']['en-US'] = 'CS/FIRS FILED BEYOND TIMELINE';
$aPage['tg7']['mr-IN'] = 'सीएस/एफआयआर मुदतीनंतर दाखल केले';
$aPage['tg8']['en-US'] = 'FIRS WITHIN INVESTIGATION TIMELINE';
$aPage['tg8']['mr-IN'] = 'एफआयआरएस तपासणी कालमर्यादेत';
$aPage['tg9']['en-US'] = 'FIRS BEYOND INVESTIGATION TIMELINE';
$aPage['tg9']['mr-IN'] = 'एफआयआरएस तपासणी कालमर्यादा पलीकडील ';
$aPage['tg10']['en-US'] = 'FIRS FILED WITHING TIMELINE';
$aPage['tg10']['mr-IN'] = 'एफआयआर वेळेच्या मर्यादेत दाखल केलेले';
$aPage['tg11']['en-US'] = 'CS/FIRS Pending';
$aPage['tg11']['mr-IN'] = 'सीएस/एफआयआर प्रलंबित अर्जांची संख्या';
$aPage['tg12']['en-US'] = 'TOTOAL CS/FIRS FILLED';
$aPage['tg12']['mr-IN'] = 'एकूण सीएस/एफआयआर दाखल केलेले';
$aPage['tg13']['en-US'] = 'INVESTIGATION DISPOSAL RATE(%)';
$aPage['tg13']['mr-IN'] = 'तपासणी विल्हेवाट दर(%)';
$aPage['tg14']['en-US'] = 'INVESTIGATION COMPLIANCE RATE (%)';
$aPage['tg14']['mr-IN'] = 'तपासणी अनुपालन दर(%)';
$aPage['tg15']['en-US'] = 'Date';
$aPage['tg15']['mr-IN'] = 'तारीख';

$aPage['tg21']['en-US'] = 'State';
$aPage['tg21']['mr-IN'] = 'राज्य';
$aPage['tg22']['en-US'] = ' District';
$aPage['tg22']['mr-IN'] = 'जिल्हा';
$aPage['tg23']['en-US'] = 'Police Station';
$aPage['tg23']['mr-IN'] = 'पोलीस स्टेशन';
$aPage['tg24']['en-US'] = 'Year';
$aPage['tg24']['mr-IN'] = 'वर्ष';

?>

<!-- content starts -->
<div>
    <ul class="breadcrumb">
        <li>
            <a href="index.php"><?php echo $aPage['hm'][$sCurrentLang]; ?></a>
        </li>
        <li>
            <a href="#"><?php echo $aPage['title'][$sCurrentLang]; ?></a>
        </li>
    </ul>
</div>
<div class=" row">
    <!-------- New Code Starts Here ----->
    <div class="box col-md-12">
        <div class="box-inner">
            <div class="box-header well" data-original-title="">
                <h2><i class="glyphicon glyphicon-filter"></i> Filter</h2>
                <div class="box-icon">
                    <a href="#" class="btn btn-minimize btn-round btn-default"><i class="glyphicon glyphicon-chevron-up"></i></a>
                    <a href="#" class="btn btn-close btn-round btn-default"><i class="glyphicon glyphicon-remove"></i></a>
                </div>
            </div>
            <div class="box-content row">
                <div class="col-lg-4 col-md-4">
                    <div class="box-content">
                        <div class="col-md-12"> <h4><?php echo $aPage['tg24'][$sCurrentLang]; ?></h4></div>
                        <?php if (isset($aYear) && !empty($aYear) && sizeof($aYear) > 0) {
                            foreach($aYear as $sIndex => $sRowYear) {
                            ?>
                            <button class="btn btn-default button_mr"><?php echo $sIndex; ?></button>
                        <?php
                            }
                        } ?>
                        
                    </div>
                </div>
                <div class="col-lg-4 col-md-4">
                    <div class="box-content">
                        <div class="col-md-12"> <h4><?php echo $aPage['tg23'][$sCurrentLang]; ?></h4></div>
                        <?php if (isset($aPoliceStation) && !empty($aPoliceStation) && sizeof($aPoliceStation) > 0) {
                            foreach($aPoliceStation as $sIndex => $sRowYear) {
                            ?>
                            <button class="btn btn-default button_mr" id='btn_<?php echo $sRowYear["id"];  ?>'><?php echo $sRowYear[$sCurrentLang];  ?></button>
                        <?php
                            }
                        } ?>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12">
                    <div class="box-content">
                    <input type="submit" class="btn btn-success">
                    <input type="reset" class="btn btn-default">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-------- New Code Ends Here ----->
</div>
<div class=" row">
    <!-------- New Code Starts Here ----->
    <div class="box col-md-12">
        <div class="box-inner">
            <div class="box-header well" data-original-title="">
                <h2><i class="glyphicon glyphicon-user"></i> <?php echo $aPage['title'][$sCurrentLang]; ?></h2>
                <div class="box-icon">
                    <a href="#" class="btn btn-minimize btn-round btn-default"><i class="glyphicon glyphicon-chevron-up"></i></a>
                    <a href="#" class="btn btn-close btn-round btn-default"><i class="glyphicon glyphicon-remove"></i></a>
                </div>
            </div>
            <div class="box-content">
                <div class="box-content">
                    <table class="table table-striped table-bordered bootstrap-datatable datatable responsive">
                        <thead>
                        <tr>
                            <th><?php echo $aPage['tg15'][$sCurrentLang]; ?></th>
                            <th><?php echo $aPage['tg3'][$sCurrentLang]; ?></th>
                            <th><?php echo $aPage['tg4'][$sCurrentLang]; ?></th>
                            <th><?php echo $aPage['tg5'][$sCurrentLang]; ?></th>
                            <th><?php echo $aPage['tg6'][$sCurrentLang]; ?></th>
                            <th><?php echo $aPage['tg7'][$sCurrentLang]; ?></th>
                            <th><?php echo $aPage['tg8'][$sCurrentLang]; ?></th>
                            <th><?php echo $aPage['tg9'][$sCurrentLang]; ?></th>
                            <th><?php echo $aPage['tg10'][$sCurrentLang]; ?></th>
                            <th><?php echo $aPage['tg11'][$sCurrentLang]; ?></th>
                            <th><?php echo $aPage['tg12'][$sCurrentLang]; ?></th>
                            <th><?php echo $aPage['tg13'][$sCurrentLang]; ?></th>
                            <th><?php echo $aPage['tg14'][$sCurrentLang]; ?></th>
                            
                        </tr>
                        </thead>
                        <tbody>
                            <?php
                            //print_r($aCrime);
                            foreach($aCrime as $row) {
                            //print_r($row);
                            //print_r($aImage);
                            ?>
                           <tr role="row">
                               <td class="center">
                                   <a href="view_record_itsso.php?id=<?php echo $row['it_id']; ?>">
                                       <?php echo $row['it_reg_date']; ?>
                                   </a>
                               </td>
                               <td class="center">
                                   <span > <?php echo ($sCurrentLang == 'en-US') ? $row['ps_name'] : $row['ps_name_mr']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['it_total_fir']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['it_cs_fir_compl_investigation']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['it_cs_fir_filled_within_timeline']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['it_cs_fir_filled_beyond_timeline']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['it_fir_within_inves_timeline']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['it_fir_beyond_inves_timeline']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['it_fir_filled_within_timeline']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['it_cs_fir_pend']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['it_total_cs_fir_filled']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['it_inves_dispo_rate']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['it_inves_compli_rate']; ?> </span>
                               </td>
                               
                               <td class="center">
                                   <a href="edit_record_character_verification.php?id=<?php echo $row['it_id'] ?>" class="btn btn-info">
                                       <i class="glyphicon glyphicon-edit icon-white"></i>
                                       
                                   </a>
                                   <a href="edit_record_character_verification.php?id=<?php echo $row['it_id'] ?>" class="btn btn-warning  btn-setting" >
                                       <i class="glyphicon glyphicon-trash icon-white"></i>
                                       
                                   </a>
                               </td>

                           </tr>

                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-------- New Code Ends Here ----->
</div>
<?php
require_once 'footer.php';
?>