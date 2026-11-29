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
$aCrime = $dbConnect->getProbableEventCMD();
//$aCrime = $dbConnect->getCrimeData();
//echo "<pre/>";print_r($aCrime); exit;
$aYear = $aPoliceStation = array();

foreach ($aCrime as $aRowCr) {
    //print_r($aRowCr);
    $aYearTemp = $aPoliceStationTemp = array();
    $aYearTemp = explode('-', $aRowCr['pe_reg_date']);
    if (!isset($aYear[$aYearTemp[0]])) {
        $aYear[$aYearTemp[0]] = 0;
    }
    $aYear[$aYearTemp[0]]++;
    
   if (!isset($aPoliceStation[$aRowCr['ps_name']])) {
        $aPoliceStation[$aRowCr['ps_name']]['id'] = $aRowCr['pe_id'];
        $aPoliceStation[$aRowCr['ps_name']]['en-US'] = $aRowCr['ps_name'];
        $aPoliceStation[$aRowCr['ps_name']]['mr-IN'] = $aRowCr['ps_name_mr'];
    } 
   
}
//echo "<pre/>";print_r($aPoliceStation); exit;
$aLaw = $dbConnect->getLaw();
$aPage = array();
$aPage['hm']['en-US'] = 'Dashboard';
$aPage['hm']['mr-IN'] = 'डॅशबोर्ड';
$aPage['bc']['en-US'] = 'Probable Events';
$aPage['bc']['mr-IN'] = 'संभाव्य घटना';
$aPage['title']['en-US'] = 'Probable Events Master Data';
$aPage['title']['mr-IN'] = 'संभाव्य घटना  मास्टर डेटा';
$aPage['tg1']['en-US'] = 'State';
$aPage['tg1']['mr-IN'] = 'राज्य';
$aPage['tg2']['en-US'] = 'District';
$aPage['tg2']['mr-IN'] = 'जिल्हा';
$aPage['tg3']['en-US'] = 'Police Station Name';
$aPage['tg3']['mr-IN'] = 'पोलीस स्टेशन नाव';
$aPage['tg4']['en-US'] = 'Leader Name';
$aPage['tg4']['mr-IN'] = 'नेतृत्व';
$aPage['tg5']['en-US'] = 'Type of Protest/Potential Incident';
$aPage['tg5']['mr-IN'] = 'आंदोलनाचा / संभाव्य घटनेचा प्रकार';
$aPage['tg6']['en-US'] = 'Crowd Count';
$aPage['tg6']['mr-IN'] = 'जनसमुदाय';
$aPage['tg7']['en-US'] = 'Event Time (Start - End)';
$aPage['tg7']['mr-IN'] = 'वेळ (पासून-पर्यन्त)';
$aPage['tg8']['en-US'] = 'Permission and Notice';
$aPage['tg8']['mr-IN'] = 'परवानगी व नोटीस';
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
            <a href="#"><?php echo $aPage['bc'][$sCurrentLang]; ?></a>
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
                                   <a href="view_record_probable_event.php?id=<?php echo $row['pe_id']; ?>">
                                       <?php echo $row['pe_reg_date']; ?>
                                   </a>
                               </td>
                               <td class="center">
                                   <span > <?php echo ($sCurrentLang == 'en-US') ? $row['ps_name'] : $row['ps_name_mr']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['pe_leader']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['pe_strike_type']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['pe_expected_population']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['pe_timeline_interval']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['pe_permission']; ?> </span>
                               </td>
                               <td class="center">
                                   <a href="edit_record_character_verification.php?id=<?php echo $row['pe_id'] ?>" class="btn btn-info">
                                       <i class="glyphicon glyphicon-edit icon-white"></i>
                                       
                                   </a>
                                   <a href="edit_record_character_verification.php?id=<?php echo $row['pe_id'] ?>" class="btn btn-warning  btn-setting" >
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