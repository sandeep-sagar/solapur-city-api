<?php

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

$defaultLang = 'mr-IN';
$sCurrentLang = $_COOKIE["lang"] ?? $defaultLang;
if ($sCurrentLang == 'en-US') {
    require_once 'header.php';
} else {
    require_once 'header-mr.php';
}

require_once 'common-db-function.php';
$dbConnect = new commonDbFunction();
$aCrime = $dbConnect->getCrimeDataCMD($sDate, $eDate, $pStation);
//$aCrime = $dbConnect->getCrimeData();
//echo "<pre/>";
//print_r($aCrime); 
//exit;
$aYear = $aCrimeType = $aPoliceStation = array();


foreach ($aCrime as $aRowCr) {
    //print_r($aRowCr);
    if (!isset($aPoliceStation[$aRowCr['ps_name']])) {
        $aPoliceStation[$aRowCr['ps_name']]['id'] = $aRowCr['cmd_id'];
        $aPoliceStation[$aRowCr['ps_name']]['en-US'] = $aRowCr['ps_name'];
        $aPoliceStation[$aRowCr['ps_name']]['mr-IN'] = $aRowCr['ps_name_mr'];
    } 
}
$aPage = array();
$aPage = [
    'hm' => [
        'en-US' => 'Dashboard',
        'mr-IN' => 'डॅशबोर्ड ',
    ],
    'al' => [
        'en-US' => 'Notification',
        'mr-IN' => 'सूचना ',
    ],
    'bc' => [
        'en-US' => 'Criminal Details Master Data',
        'mr-IN' => 'गुन्हेगारी तपशील मास्टर डेटा',
    ],
    'fl' => [
        'en-US' => 'Filter',
        'mr-IN' => 'फिल्टर',
    ],
    'fl-sd' => [
        'en-US' => 'Start Date',
        'mr-IN' => 'सुरुवातीची तारीख',
    ],
    'fl-ed' => [
        'en-US' => 'End Date',
        'mr-IN' => 'शेवटची तारीख',
    ],
    'fl-ps' => [
        'en-US' => 'Police Statio',
        'mr-IN' => 'पोलीस स्टेशन ',
    ],
    'fl-aps' => [
        'en-US' => 'All Police Statio',
        'mr-IN' => 'सर्व पोलीस स्टेशन ',
    ],
    'title' => [
        'en-US' => 'Criminal Details Master Data',
        'mr-IN' => 'गुन्हेगारी तपशील मास्टर डेटा',
    ],
    'tg1' => [
        'en-US' => 'State',
        'mr-IN' => 'राज्य',
    ],
    'tg2' => [
        'en-US' => 'District',
        'mr-IN' => 'जिल्हा',
    ],
    'tg3' => [
        'en-US' => 'Police Station Name',
        'mr-IN' => 'पोलीस स्टेशन नाव',
    ],
    'tg4' => [
        'en-US' => 'Complaint Number',
        'mr-IN' => 'गुन्हा रजि. नं',
    ],
    'tg5' => [
        'en-US' => 'Crime Start Date/Time',
        'mr-IN' => 'गुन्हा दाखल तारीख सुरू होण्याची वेळ',
    ],
    'tg6' => [
        'en-US' => 'Crime End Date/Time',
        'mr-IN' => 'गुन्हा दाखल तारीख समाप्तीची वेळ',
    ],
    'tg7' => [
        'en-US' => 'Crime Address',
        'mr-IN' => 'घटनास्थळ',
    ],
    'tg8' => [
        'en-US' => 'Crime Langlatitude and longitude',
        'mr-IN' => 'घटनास्थळाचा (LAT, LONG)',
    ],
    'tg9' => [
        'en-US' => 'Crime Type',
        'mr-IN' => 'गुन्ह्याचा प्रकार',
    ],
    'tg10' => [
        'en-US' => 'Crime Law',
        'mr-IN' => 'कायदा',
    ],
    'tg11' => [
        'en-US' => 'Crime Details',
        'mr-IN' => 'थोडक्यात माहिती',
    ],
    'tg12' => [
        'en-US' => 'Arrested Count',
        'mr-IN' => 'अटक आरोपी संख्या',
    ],
    'tg13' => [
        'en-US' => 'Duration of Punishment',
        'mr-IN' => 'शिक्षा कालावधी',
    ],
    'tg14' => [
        'en-US' => 'Does E Saksh Done?',
        'mr-IN' => 'ई-साक्ष माहिती भरणा झालेली आहे अथवा नाही',
    ],
    'tg15' => [
        'en-US' => 'Criminal History',
        'mr-IN' => 'आरोपी पूर्व इतिहास',
    ],
    'tg16' => [
        'en-US' => 'Any Preventive Action Taken?',
        'mr-IN' => 'प्रतिबंधक कार्यवाही',
    ],
    'tg17' => [
        'en-US' => 'Any Other Sections',
        'mr-IN' => 'इतर कलम',
    ],
    'tg18' => [
        'en-US' => 'Any Other Law',
        'mr-IN' => 'इतर सह कायदे',
    ],
    'tg19' => [
        'en-US' => 'Crime Registration Date',
        'mr-IN' => 'गुन्हा दाखल वेळ',
    ]
    
];
//print_r($aYear);
?>

<!-- content starts -->
<div>
    <ul class="breadcrumb">
        <li>
            <a href="#"><?php echo $aPage['hm'][$sCurrentLang]; ?></a>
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
                <h2><i class="glyphicon glyphicon-filter"></i> <?php echo $aPage['fl'][$sCurrentLang]; ?></h2>
                <div class="box-icon">
                    <a href="#" class="btn btn-minimize btn-round btn-default"><i class="glyphicon glyphicon-chevron-up"></i></a>
                    <a href="#" class="btn btn-close btn-round btn-default"><i class="glyphicon glyphicon-remove"></i></a>
                </div>
            </div>
            <div class="box-content row">
                <form id="frAddCrimRecord" role="form" action="master_data_crime_detail.php" method="post" enctype="multipart/form-data">
                <div class="control-group">
                    <div class="col-lg-12 col-md-12">
                        <div class="box-content">
                            <div class="form-group col-md-4">
                                <label for="sdate"><h4><?php echo $aPage['fl-sd'][$sCurrentLang]; ?></h4></label>
                                <input type="date" class="form-control" id="sdate" name="sdate" placeholder="" value="<?php echo $sDate; ?>">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="edate"><h4><?php echo $aPage['fl-ed'][$sCurrentLang]; ?></h4></label>
                                <input type="date" class="form-control" id="edate" name="edate" placeholder="" value="<?php echo $eDate; ?>">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="pstation"><h4><?php echo $aPage['fl-ps'][$sCurrentLang]; ?></h4></label>
                                <select name="pstation" id="pstation" data-rel="chosen" class="col-md-12" >
                                <option value=""><?php echo $aPage['fl-aps'][$sCurrentLang]; ?></option>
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
                    <a href="download_csv.php?fun=cd&sdate=<?php echo $sDate; ?>&edate=<?php echo $eDate; ?>&pstation=<?php echo $pStation; ?>" class="btn btn-setting btn-round btn-default"><i class="glyphicon glyphicon-download-alt"></i></a>
                    <a href="#" class="btn btn-minimize btn-round btn-default"><i class="glyphicon glyphicon-chevron-up"></i></a>
                    <a href="#" class="btn btn-close btn-round btn-default"><i class="glyphicon glyphicon-remove"></i></a>
                </div>
            </div>
            <div class="box-content">
                <div class="box-content">
                    <table class="table table-striped table-bordered bootstrap-datatable datatable responsive">
                        <thead>
                        <tr>
                            <th>Crime Name</th>
                            <th>Details</th>
                            <th>Number</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Place</th>
                            <th>Police Station</th>
                            <th>Type</th>
                            <th>Law</th>
                            <th>Arrested Count</th>
                            <th>Punishment</th>
                            <th>E Saksh?</th>
                            <th>History</th>
                            <th>Preventive Action</th>
                            <th>Other Section</th>
                            <th>Other Law</th>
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
                                   <a href="view_crime.php?id=<?php echo $row['cmd_id']; ?>">
                                       <?php echo $row['cmd_name']; ?>
                                   </a>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['cmd_details']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['cmd_complaint_number']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['cmd_start_date']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['cmd_end_date']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['cmd_place']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['ps_name']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo ucfirst($row['cmd_type']); ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo ucfirst($row['cmd_law']); ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo ucfirst($row['cmd_arrested']); ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo ucfirst($row['cmd_punishment']); ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo ucfirst($row['cmd_e_saksh']); ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo ucfirst($row['cmd_history']); ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo ucfirst($row['cmd_preventive']); ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo ucfirst($row['cmd_other_serction']); ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo ucfirst($row['cmd_other_law']); ?> </span>
                               </td>
                               <td class="center">
                                   <a href="edit_crime_detail.php?id=<?php echo base64_encode($row['cmd_id']); ?>" class="btn btn-info">
                                       <i class="glyphicon glyphicon-edit icon-white"></i>
                                   </a>
                                   <a href="#" class="btn btn-warning  btn-setting" onClick="deleteRow(<?php echo $row['cmd_id'];?>)">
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
        window.location.href = "process_record_crime_detail.php?fun=del&id=" + id;
    }
</script>