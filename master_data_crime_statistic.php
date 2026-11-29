<?php

$defaultLang = 'mr-IN';
$sCurrentLang = $_COOKIE["lang"] ?? $defaultLang;
//echo "<pre/>";print_r($_REQUEST); 
if (isset($_REQUEST['id']) && !empty($_REQUEST['id']) )  {
    $sID = base64_decode(trim($_REQUEST['id']));
}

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

//echo "Sdate = " . $sDate. '; edate = ' . $eDate;


if ($sCurrentLang == 'en-US') {
    require_once 'header.php';
} else {
    require_once 'header-mr.php';
}
require_once 'common-db-function.php';
$dbConnect = new commonDbFunction();
$aCrime = $dbConnect->getCrimeStatisticCMD($sDate, $eDate, $pStation);
//$aCrime = $dbConnect->getCrimeData();
//echo "<pre/>";print_r($aCrime); exit;
$aYear = $aPoliceStation = array();

foreach ($aCrime as $aRowCr) {
    //print_r($aRowCr);
    $aYearTemp = $aPoliceStationTemp = array();
    $aYearTemp = explode('-', $aRowCr['cs_reg_date']);
    if (!isset($aYear[$aYearTemp[0]])) {
        $aYear[$aYearTemp[0]] = 0;
    }
    $aYear[$aYearTemp[0]]++;
    
   if (!isset($aPoliceStation[$aRowCr['ps_name']])) {
        $aPoliceStation[$aRowCr['ps_name']]['id'] = $aRowCr['cs_id'];
        $aPoliceStation[$aRowCr['ps_name']]['en-US'] = $aRowCr['ps_name'];
        $aPoliceStation[$aRowCr['ps_name']]['mr-IN'] = $aRowCr['ps_name_mr'];
    } 
   
}
//echo "<pre/>";print_r($aPoliceStation); exit;
$aLaw = $dbConnect->getLaw();
$aPage = array();
$aPage['hm']['en-US'] = 'Dashboard';
$aPage['hm']['mr-IN'] = 'डॅशबोर्ड';
$aPage['bc']['en-US'] = 'Crime Statistic Master Data';
$aPage['bc']['mr-IN'] = 'गुन्हेगारी आकडेवारी मास्टर डेटा';
$aPage['al']['en-US'] = 'Notification';
$aPage['al']['mr-IN'] = 'सूचना';
$aPage['title']['en-US'] = 'Crime Statistic Master Data';
$aPage['title']['mr-IN'] = 'गुन्हेगारी आकडेवारी मास्टर डेटा';
$aPage['tg1']['en-US'] = 'State';
$aPage['tg1']['mr-IN'] = 'राज्य';
$aPage['tg2']['en-US'] = 'District';
$aPage['tg2']['mr-IN'] = 'जिल्हा';
$aPage['tg3']['en-US'] = 'Police Station Name';
$aPage['tg3']['mr-IN'] = 'पोलीस स्टेशन नाव';
$aPage['tg4']['en-US'] = 'Part | Part 1 to 5';
$aPage['tg4']['mr-IN'] = 'पार्ट | भाग 1 ते 5';
$aPage['tg5']['en-US'] = 'Part || Part 6';
$aPage['tg5']['mr-IN'] = 'पार्ट || भाग 6';
$aPage['tg6']['en-US'] = 'Part |||';
$aPage['tg6']['mr-IN'] = 'पार्ट |||';
$aPage['tg7']['en-US'] = 'H.M.N.C';
$aPage['tg7']['mr-IN'] = 'एच. एम. एन. सी.';
$aPage['tg8']['en-US'] = 'Sudden Death Report';
$aPage['tg8']['mr-IN'] = 'अकस्मात मृत्यू नोंद';
$aPage['tg9']['en-US'] = 'Missing Report';
$aPage['tg9']['mr-IN'] = 'बेपत्‍ता ';
$aPage['tg10']['en-US'] = 'Weapons Act with Injury';
$aPage['tg10']['mr-IN'] = 'दुखापत सह शस्त्र अधिनियम';
$aPage['tg11']['en-US'] = 'Injuries with Crowd Fights';
$aPage['tg11']['mr-IN'] = 'गर्दी मारामारी सह दुखापत';
$aPage['tg12']['en-US'] = 'Burglary';
$aPage['tg12']['mr-IN'] = 'घरफोडी';
$aPage['tg13']['en-US'] = 'Vehicle Theft';
$aPage['tg13']['mr-IN'] = 'वाहन चोरी';
$aPage['tg14']['en-US'] = 'Fetal';
$aPage['tg14']['mr-IN'] = 'गर्भासंबधी';
$aPage['tg15']['en-US'] = 'Date';
$aPage['tg15']['mr-IN'] = 'तारीख';
$aPage['tg16']['en-US'] = 'Start Date';
$aPage['tg16']['mr-IN'] = 'सुरुवातीची तारीख';
$aPage['tg17']['en-US'] = 'End Date';
$aPage['tg17']['mr-IN'] = 'शेवटची तारीख';
$aPage['tg18']['en-US'] = 'Select Police Station';
$aPage['tg18']['mr-IN'] = 'पोलीस स्टेशन निवडा';
$aPage['tg19']['en-US'] = 'All Police Station';
$aPage['tg19']['mr-IN'] = 'सर्व पोलीस स्टेशन';

$aPage['tg21']['en-US'] = 'State';
$aPage['tg21']['mr-IN'] = 'राज्य';
$aPage['tg22']['en-US'] = ' District';
$aPage['tg22']['mr-IN'] = 'जिल्हा';
$aPage['tg23']['en-US'] = 'Police Station';
$aPage['tg23']['mr-IN'] = 'पोलीस स्टेशन';
$aPage['tg24']['en-US'] = 'Year';
$aPage['tg24']['mr-IN'] = 'वर्ष';
$aPage['tg25']['en-US'] = 'Filter';
$aPage['tg25']['mr-IN'] = 'फिल्टर';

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
    <?php if(isset($oMessage) && !empty($oMessage)) {?>
    <div class="box col-md-12">
        <div class="box-inner">
            <div class="box-header well">
                <h2><i class="glyphicon glyphicon-bullhorn"></i> <?php echo $aPage['al'][$sCurrentLang]; ?></h2>

                <div class="box-icon">
                    <a href="#" class="btn btn-setting btn-round btn-default"><i
                            class="glyphicon glyphicon-cog"></i></a>
                    <a href="#" class="btn btn-minimize btn-round btn-default"><i
                            class="glyphicon glyphicon-chevron-up"></i></a>
                    <a href="#" class="btn btn-close btn-round btn-default"><i
                            class="glyphicon glyphicon-remove"></i></a>
                </div>
            </div>
            <div class="box-content alerts">
                <?php 
                if(isset($oMessage) && !empty($oMessage) && isset($oMessage->status) && $oMessage->status == 'error') {
                    foreach ($aErrorMessage as $aRow) {
                    ?>
                <div class="alert alert-danger">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <?php echo $aRow[$sCurrentLang]; ?>
                </div>
                <?php 
                    }
                } else if (isset($oMessage) && !empty($oMessage) && isset($oMessage->status) && $oMessage->status == 'success') { 
                    foreach ($aErrorMessage as $aRow) {
                    ?>
                    <div class="alert alert-success">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <?php echo $aRow[$sCurrentLang]; ?>
                    </div>
                    <?php 
                    }
                }  ?>
            </div>
        </div>
    </div>
    <?php }  ?>
    
    <div class="box col-md-12">
        <div class="box-inner">
            <div class="box-header well" data-original-title="">
                <h2><i class="glyphicon glyphicon-filter"></i> <?php echo $aPage['tg25'][$sCurrentLang]; ?></h2>
                <div class="box-icon">
                    <a href="#" class="btn btn-minimize btn-round btn-default"><i class="glyphicon glyphicon-chevron-up"></i></a>
                    <a href="#" class="btn btn-close btn-round btn-default"><i class="glyphicon glyphicon-remove"></i></a>
                </div>
            </div>
            <div class="box-content row">
                <form id="frAddCrimRecord" role="form" action="master_data_crime_statistic.php" method="post" enctype="multipart/form-data">
                <div class="control-group">
                    <div class="col-lg-12 col-md-12">
                        <div class="box-content">
                            <div class="form-group col-md-4">
                                <label for="sdate"><h4><?php echo $aPage['tg16'][$sCurrentLang]; ?></h4></label>
                                <input type="date" class="form-control" id="sdate" name="sdate" placeholder="" value="<?php echo $sDate; ?>">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="edate"><h4><?php echo $aPage['tg17'][$sCurrentLang]; ?></h4></label>
                                <input type="date" class="form-control" id="edate" name="edate" placeholder="" value="<?php echo $eDate; ?>">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="pstation"><h4><?php echo $aPage['tg18'][$sCurrentLang]; ?></h4></label>
                                <select name="pstation" id="pstation" data-rel="chosen" class="col-md-12" >
                                <option value=""><?php echo $aPage['tg19'][$sCurrentLang]; ?></option>
                                <?php if (isset($aPoliceStation) && !empty($aPoliceStation) && sizeof($aPoliceStation) > 0) {
                                    foreach($aPoliceStation as $sIndex => $sRowYear) { 
                                        if ($sRowYear['id'] == $pStation) { ?>
                                            <option value="<?php echo $sRowYear['id']; ?>" selected><?php echo $sRowYear[$sCurrentLang];  ?></option>    
                                        <?php } else { ?>
                                        <option value="<?php echo $sRowYear['id']; ?>"><?php echo $sRowYear[$sCurrentLang];  ?></option>
                                <?php
                                        } 
                                    } 
                                }?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12">
                    <div class="box-content">
                    <input type="submit" class="btn btn-success">
                    <input type="reset" class="btn btn-default">
                    </div>
                </div>
                </form>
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
                    <a href="download_csv.php?fun=cs&sdate=<?php echo $sDate; ?>&edate=<?php echo $eDate; ?>&pstation=<?php echo $pStation; ?>" class="btn btn-setting btn-round btn-default"><i class="glyphicon glyphicon-download-alt"></i></a>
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
                                   <span >
                                       <?php echo $row['cs_reg_date']; ?>
                                   </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo ($sCurrentLang == 'en-US') ? $row['ps_name'] : $row['ps_name_mr']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['cs_part1']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['cs_part2']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['cs_part3']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['cs_hmnc']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['cs_death']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['cs_missing']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['cs_weapon_act']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['cs_injuries']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['cs_burglary']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['cs_vehicle_theft']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['cs_fetal']; ?> </span>
                               </td>
                               
                               <td class="center">
                                   <a href="edit_crime_statistic.php?id=<?php echo base64_encode($row['cs_id']) ?>" class="btn btn-info">
                                       <i class="glyphicon glyphicon-edit icon-white"></i>
                                       
                                   </a>
                                   <a href="#" class="btn btn-warning  btn-setting" onClick="deleteRow(<?php echo $row['cs_id'] ?>)">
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
<script>
    function deleteRow(id) {
        if (!confirm('Are you sure you want to delete this record?')) {
            return;
        }
        window.location.href = "process_record_crime_statistic.php?fun=del&id=" + id;
    }
</script>