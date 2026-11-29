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
$aCrime = $dbConnect->getRTIDataCMD();
//$aCrime = $dbConnect->getCrimeData();
//echo "<pre/>";print_r($aCrime); exit;
$aYear = $aPoliceStation = array();

foreach ($aCrime as $aRowCr) {
    //print_r($aRowCr);
    $aYearTemp = $aPoliceStationTemp = array();
    $aYearTemp = explode('-', $aRowCr['rc_reg_date']);
    if (!isset($aYear[$aYearTemp[0]])) {
        $aYear[$aYearTemp[0]] = 0;
    }
    $aYear[$aYearTemp[0]]++;
    
   if (!isset($aPoliceStation[$aRowCr['ro_name']])) {
        $aPoliceStation[$aRowCr['ro_name']]['id'] = $aRowCr['ro_id'];
        $aPoliceStation[$aRowCr['ro_name']]['en-US'] = $aRowCr['ro_name'];
        $aPoliceStation[$aRowCr['ro_name']]['mr-IN'] = $aRowCr['ro_name_mr'];
    } 
   
}
//echo "<pre/>";print_r($aPoliceStation); exit;
$aLaw = $dbConnect->getLaw();
$aPage = array();
$aPage['hm']['en-US'] = 'Dashboard';
$aPage['hm']['mr-IN'] = 'डॅशबोर्ड';
$aPage['title']['en-US'] = 'CP Office RTI Application Master Data';
$aPage['title']['mr-IN'] = 'जनशासकीय माहिती अधिकार मास्टर डेटा';
$aPage['tg1']['en-US'] = 'State';
$aPage['tg1']['mr-IN'] = 'राज्य';
$aPage['tg2']['en-US'] = 'District';
$aPage['tg2']['mr-IN'] = 'जिल्हा';
$aPage['tg3']['en-US'] = 'Office Name';
$aPage['tg3']['mr-IN'] = 'कार्यालयाचे नाव';
$aPage['tg4']['en-US'] = 'Received Last Month';
$aPage['tg4']['mr-IN'] = 'मागील महिना प्राप्त';
$aPage['tg5']['en-US'] = 'Total Output Till Last Month';
$aPage['tg5']['mr-IN'] = 'निकाली काढलेल्या मा. अधि. अर्जाची संख्या';
$aPage['tg6']['en-US'] = 'Total RTI Info Provided Till Last Month';
$aPage['tg6']['mr-IN'] = 'माहिती उपलब्ध करून देण्यात आलेल्या मा. अधि. अर्जांची संख्या';
$aPage['tg7']['en-US'] = 'Total RTI Info Not-Provided Till Last Month';
$aPage['tg7']['mr-IN'] = 'माहिती नाकारण्यात आलेल्या मा. अधि. अर्जांची संख्या';
$aPage['tg8']['en-US'] = 'Total Pending RTI';
$aPage['tg8']['mr-IN'] = 'प्रलंबित अर्जांची संख्या';
$aPage['tg9']['en-US'] = 'RTI Denial Reason';
$aPage['tg9']['mr-IN'] = 'अधिनियमातील कोणत्या कलमान्वये माहिती नाकारली आहे';
$aPage['tg10']['en-US'] = 'Amount Received For RTI';
$aPage['tg10']['mr-IN'] = 'माहितीपोटी जमा झालेली रक्कम';
$aPage['tg13']['en-US'] = 'Date';
$aPage['tg13']['mr-IN'] = 'तारीख';

$aPage['tg14']['en-US'] = 'Select State';
$aPage['tg14']['mr-IN'] = 'राज्य निवडा';
$aPage['tg15']['en-US'] = 'Select District';
$aPage['tg15']['mr-IN'] = 'जिल्हा निवडा';
$aPage['tg16']['en-US'] = 'Select Office';
$aPage['tg16']['mr-IN'] = 'कार्यालय निवडा';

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
                        <div class="col-md-12"> <h4>Year</h4></div>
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
                        <div class="col-md-12"> <h4>Office Name</h4></div>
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
                            <th><?php echo $aPage['tg13'][$sCurrentLang]; ?></th>
                            <th><?php echo $aPage['tg3'][$sCurrentLang]; ?></th>
                            <th><?php echo $aPage['tg4'][$sCurrentLang]; ?></th>
                            <th><?php echo $aPage['tg5'][$sCurrentLang]; ?></th>
                            <th><?php echo $aPage['tg6'][$sCurrentLang]; ?></th>
                            <th><?php echo $aPage['tg7'][$sCurrentLang]; ?></th>
                            <th><?php echo $aPage['tg8'][$sCurrentLang]; ?></th>
                            <th><?php echo $aPage['tg9'][$sCurrentLang]; ?></th>
                            <th><?php echo $aPage['tg10'][$sCurrentLang]; ?></th>
                            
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
                                   <a href="view_record_rti.php?id=<?php echo $row['rc_id']; ?>">
                                       <?php echo $row['rc_reg_date']; ?>
                                   </a>
                               </td>
                               <td class="center">
                                   <span > <?php echo ($sCurrentLang == 'en-US') ? $row['ro_name'] : $row['ro_name_mr']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['rc_rec_last_month']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['rc_op_last_month']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['rc_pro_last_month']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['rc_den_last_month']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['rc_pend']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['rc_den_reason']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['rc_amt_rec_last_month']; ?> </span>
                               </td>
                               
                               <td class="center">
                                   <a href="edit_record_character_verification.php?id=<?php echo $row['rc_id'] ?>" class="btn btn-info">
                                       <i class="glyphicon glyphicon-edit icon-white"></i>
                                       
                                   </a>
                                   <a href="edit_record_character_verification.php?id=<?php echo $row['rc_id'] ?>" class="btn btn-warning  btn-setting" >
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