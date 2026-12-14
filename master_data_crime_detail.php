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
//echo "<pre/>";
//print_r($aCrime); 
//exit;
$aYear = $aPoliceStation = array();

foreach ($aCrime as $aRowCr) {
    //print_r($aRowCr);
    if (!isset($aPoliceStation[$aRowCr['ps_name']])) {
        $aPoliceStation[$aRowCr['ps_name']]['id'] = $aRowCr['ps_id'];
        $aPoliceStation[$aRowCr['ps_name']]['en-US'] = $aRowCr['ps_name'];
        $aPoliceStation[$aRowCr['ps_name']]['mr-IN'] = $aRowCr['ps_name_mr'];
    } 
}


?>

<!-- content starts -->
<div>
    <ul class="breadcrumb">
        <li>
            <a href="#"><?php echo CRIME_DETAIL_COLUMN_NAME['hm'][$sCurrentLang]; ?></a>
        </li>
        <li>
            <a href="#"><?php echo CRIME_DETAIL_COLUMN_NAME['bc-m'][$sCurrentLang]; ?></a>
        </li>
    </ul>
</div>
<div class=" row">
    <!-------- New Code Starts Here ----->
    <?php if(isset($oMessage) && !empty($oMessage)) {?>
    <div class="box col-md-12">
        <div class="box-inner">
            <div class="box-header well">
                <h2><i class="glyphicon glyphicon-bullhorn"></i> <?php echo CRIME_DETAIL_COLUMN_NAME['al'][$sCurrentLang]; ?></h2>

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
                <h2><i class="glyphicon glyphicon-filter"></i> <?php echo CRIME_DETAIL_COLUMN_NAME['fl'][$sCurrentLang]; ?></h2>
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
                                <label for="sdate"><h4><?php echo CRIME_DETAIL_COLUMN_NAME['fl-sd'][$sCurrentLang]; ?></h4></label>
                                <input type="date" class="form-control" id="sdate" name="sdate" placeholder="" value="<?php echo $sDate; ?>">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="edate"><h4><?php echo CRIME_DETAIL_COLUMN_NAME['fl-ed'][$sCurrentLang]; ?></h4></label>
                                <input type="date" class="form-control" id="edate" name="edate" placeholder="" value="<?php echo $eDate; ?>">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="pstation"><h4><?php echo CRIME_DETAIL_COLUMN_NAME['fl-ps'][$sCurrentLang]; ?></h4></label>
                                <select name="pstation" id="pstation" data-rel="chosen" class="col-md-12" >
                                <option value=""><?php echo CRIME_DETAIL_COLUMN_NAME['fl-aps'][$sCurrentLang]; ?></option>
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
                <h2><i class="glyphicon glyphicon-user"></i> <?php echo CRIME_DETAIL_COLUMN_NAME['tl-m'][$sCurrentLang]; ?></h2>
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
                            <th><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_crimereg_date'][$sCurrentLang]; ?></th>
                            <th><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_police_station'][$sCurrentLang]; ?></th>
                            <th><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_complaint_number'][$sCurrentLang]; ?></th>
                            <th><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_start_date'][$sCurrentLang]; ?></th>
                            <th><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_end_date'][$sCurrentLang]; ?></th>
                            <th><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_place'][$sCurrentLang]; ?></th>
                            <th><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_lang'][$sCurrentLang]; ?></th>
                            <th><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_type'][$sCurrentLang]; ?></th>
                            <th><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_law'][$sCurrentLang]; ?></th>
                            <th><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_details'][$sCurrentLang]; ?></th>
                            <th><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_arrested'][$sCurrentLang]; ?></th>
                            <th><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_punishment'][$sCurrentLang]; ?></th>
                            <th><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_e_saksh'][$sCurrentLang]; ?></th>
                            <th><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_history'][$sCurrentLang]; ?></th>
                            <th><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_preventive'][$sCurrentLang]; ?></th>
                            <th><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_other_serction'][$sCurrentLang]; ?></th>
                            <th><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_other_law'][$sCurrentLang]; ?></th>

                            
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
                                   <span ><?php echo $row['cmd_crimereg_date']; ?></span>
                               </td>
                               <td class="center">
                                   <span > <?php echo ($sCurrentLang == 'en-US') ? $row['ps_name'] : $row['ps_name_mr']; ?> </span>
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
                                   <span > <?php echo $row['cmd_lang']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['cmd_type']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['cmd_law']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['cmd_details']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['cmd_arrested']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['cmd_punishment']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['cmd_e_saksh']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['cmd_history']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['cmd_preventive']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['cmd_other_serction']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['cmd_other_law']; ?> </span>
                               </td>
                               <td class="center">
                                   <!--
                                    <a href="edit_crime_statistic.php?id=<?php echo base64_encode($row['cmd_id']); ?>" class="btn btn-info">
                                       <i class="glyphicon glyphicon-edit icon-white"></i>
                                   </a>
                                    -->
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