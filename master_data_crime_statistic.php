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
$aCrime = $dbConnect->getCrimeStatisticCMD($sDate, $eDate, $pStation);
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
            <a href="#"><?php echo CRIME_STATISTIC_COLUMN_NAME['hm'][$sCurrentLang]; ?></a>
        </li>
        <li>
            <a href="#"><?php echo CRIME_STATISTIC_COLUMN_NAME['bc-m'][$sCurrentLang]; ?></a>
        </li>
    </ul>
</div>
<div class=" row">
    <!-------- New Code Starts Here ----->
    <?php if(isset($oMessage) && !empty($oMessage)) {?>
    <div class="box col-md-12">
        <div class="box-inner">
            <div class="box-header well">
                <h2><i class="glyphicon glyphicon-bullhorn"></i> <?php echo CRIME_STATISTIC_COLUMN_NAME['al'][$sCurrentLang]; ?></h2>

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
                <h2><i class="glyphicon glyphicon-filter"></i> <?php echo CRIME_STATISTIC_COLUMN_NAME['fl'][$sCurrentLang]; ?></h2>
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
                                <label for="sdate"><h4><?php echo CRIME_STATISTIC_COLUMN_NAME['fl-sd'][$sCurrentLang]; ?></h4></label>
                                <input type="date" class="form-control" id="sdate" name="sdate" placeholder="" value="<?php echo $sDate; ?>">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="edate"><h4><?php echo CRIME_STATISTIC_COLUMN_NAME['fl-ed'][$sCurrentLang]; ?></h4></label>
                                <input type="date" class="form-control" id="edate" name="edate" placeholder="" value="<?php echo $eDate; ?>">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="pstation"><h4><?php echo CRIME_STATISTIC_COLUMN_NAME['fl-ps'][$sCurrentLang]; ?></h4></label>
                                <select name="pstation" id="pstation" data-rel="chosen" class="col-md-12" >
                                <option value=""><?php echo CRIME_STATISTIC_COLUMN_NAME['fl-aps'][$sCurrentLang]; ?></option>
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
                <h2><i class="glyphicon glyphicon-user"></i> <?php echo CRIME_STATISTIC_COLUMN_NAME['tl-m'][$sCurrentLang]; ?></h2>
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
                            <th><?php echo CRIME_STATISTIC_COLUMN_NAME['cs_reg_date'][$sCurrentLang]; ?></th>
                            <th><?php echo CRIME_STATISTIC_COLUMN_NAME['cs_ps'][$sCurrentLang]; ?></th>
                            <th><?php echo CRIME_STATISTIC_COLUMN_NAME['cs_part1'][$sCurrentLang]; ?></th>
                            <th><?php echo CRIME_STATISTIC_COLUMN_NAME['cs_part2'][$sCurrentLang]; ?></th>
                            <th><?php echo CRIME_STATISTIC_COLUMN_NAME['cs_part3'][$sCurrentLang]; ?></th>
                            <th><?php echo CRIME_STATISTIC_COLUMN_NAME['cs_hmnc'][$sCurrentLang]; ?></th>
                            <th><?php echo CRIME_STATISTIC_COLUMN_NAME['cs_death'][$sCurrentLang]; ?></th>
                            <th><?php echo CRIME_STATISTIC_COLUMN_NAME['cs_missing'][$sCurrentLang]; ?></th>
                            <th><?php echo CRIME_STATISTIC_COLUMN_NAME['cs_weapon_act'][$sCurrentLang]; ?></th>
                            <th><?php echo CRIME_STATISTIC_COLUMN_NAME['cs_injuries'][$sCurrentLang]; ?></th>
                            <th><?php echo CRIME_STATISTIC_COLUMN_NAME['cs_burglary'][$sCurrentLang]; ?></th>
                            <th><?php echo CRIME_STATISTIC_COLUMN_NAME['cs_vehicle_theft'][$sCurrentLang]; ?></th>
                            <th><?php echo CRIME_STATISTIC_COLUMN_NAME['cs_fetal'][$sCurrentLang]; ?></th>

                            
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
                                   <span ><?php echo $row['cs_reg_date']; ?></span>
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
                                   <!--
                                    <a href="edit_crime_statistic.php?id=<?php echo base64_encode($row['cs_id']); ?>" class="btn btn-info">
                                       <i class="glyphicon glyphicon-edit icon-white"></i>
                                   </a>
                                    -->
                                   <a href="#" class="btn btn-warning  btn-setting" onClick="deleteRow(<?php echo $row['cs_id'];?>)">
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