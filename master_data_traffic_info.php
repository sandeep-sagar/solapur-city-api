<?php
//echo "<pre/>";
//print_r($_SERVER);HTTP_AUTH_TOKEN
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
$aCrime = $dbConnect->getTrafficInfoDataCMD($sDate, $eDate, $pStation);
//$aCrime = $dbConnect->getCrimeData();
//echo "<pre/>";print_r($aCrime); exit;
$aYear = $aPoliceStation = array();
$aDivData = $aDiv = array();
foreach ($aCrime as $aRowCr) {
    //print_r($aRowCr);
    $aYearTemp = $aPoliceStationTemp = array();
   if (!isset($aPoliceStation[$aRowCr['ts_name']])) {
        $aPoliceStation[$aRowCr['ts_name']]['id'] = $aRowCr['ts_id'];
        $aPoliceStation[$aRowCr['ts_name']]['en-US'] = $aRowCr['ts_name'];
        $aPoliceStation[$aRowCr['ts_name']]['mr-IN'] = $aRowCr['ts_name_mr'];
    }
    
}

//echo "<pre/>";print_r($aDiv);print_r($aDivData); exit;

?>

<!-- content starts -->
<div>
    <ul class="breadcrumb">
        <li>
            <a href="#"><?php echo TRAFFIC_COLUMN_NAME['hm'][$sCurrentLang]; ?></a>
        </li>
        <li>
            <a href="#"><?php echo TRAFFIC_COLUMN_NAME['bc-m'][$sCurrentLang]; ?></a>
        </li>
    </ul>
</div>
<div class=" row">
    <!-------- New Code Starts Here ----->
    <?php if(isset($oMessage) && !empty($oMessage)) {?>
    <div class="box col-md-12">
        <div class="box-inner">
            <div class="box-header well">
                <h2><i class="glyphicon glyphicon-bullhorn"></i> <?php echo TRAFFIC_COLUMN_NAME['al'][$sCurrentLang]; ?></h2>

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
                <h2><i class="glyphicon glyphicon-filter"></i> <?php echo TRAFFIC_COLUMN_NAME['fl'][$sCurrentLang]; ?></h2>
                <div class="box-icon">
                    <a href="#" class="btn btn-minimize btn-round btn-default"><i class="glyphicon glyphicon-chevron-up"></i></a>
                    <a href="#" class="btn btn-close btn-round btn-default"><i class="glyphicon glyphicon-remove"></i></a>
                </div>
            </div>
            <div class="box-content row">
                <form id="frAddCrimRecord" role="form" action="master_data_traffic_info.php" method="post" enctype="multipart/form-data">
                <div class="control-group">
                    <div class="col-lg-12 col-md-12">
                        <div class="box-content">
                            <div class="form-group col-md-4">
                                <label for="sdate"><h4><?php echo TRAFFIC_COLUMN_NAME['fl-sd'][$sCurrentLang]; ?></h4></label>
                                <input type="date" class="form-control" id="sdate" name="sdate" placeholder="" value="<?php echo $sDate; ?>">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="edate"><h4><?php echo TRAFFIC_COLUMN_NAME['fl-ed'][$sCurrentLang]; ?></h4></label>
                                <input type="date" class="form-control" id="edate" name="edate" placeholder="" value="<?php echo $eDate; ?>">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="pstation"><h4><?php echo TRAFFIC_COLUMN_NAME['fl-ps'][$sCurrentLang]; ?></h4></label>
                                <select name="pstation" id="pstation" data-rel="chosen" class="col-md-12" >
                                <option value=""><?php echo TRAFFIC_COLUMN_NAME['fl-aps'][$sCurrentLang]; ?></option>
                                <?php if (isset($aPoliceStation) && !empty($aPoliceStation) && sizeof($aPoliceStation) > 0) {
                                    foreach($aPoliceStation as $sIndex => $sRowYear) { 
                                        if ($sRowYear['ts_id '] == $pStation) { ?>
                                            <option value="<?php echo $sRowYear['ts_id ']; ?>" selected><?php echo $sRowYear[$sCurrentLang];  ?></option>    
                                        <?php } else { ?>
                                        <option value="<?php echo $sRowYear['ts_id ']; ?>"><?php echo $sRowYear[$sCurrentLang];  ?></option>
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
                <h2><i class="glyphicon glyphicon-user"></i> <?php echo TRAFFIC_COLUMN_NAME['tl-m'][$sCurrentLang]; ?></h2>
                <div class="box-icon">
                    <a href="download_csv.php?fun=ti&sdate=<?php echo $sDate; ?>&edate=<?php echo $eDate; ?>&pstation=<?php echo $pStation; ?>" class="btn btn-setting btn-round btn-default"><i class="glyphicon glyphicon-download-alt"></i></a>
                    <a href="#" class="btn btn-minimize btn-round btn-default"><i class="glyphicon glyphicon-chevron-up"></i></a>
                    <a href="#" class="btn btn-close btn-round btn-default"><i class="glyphicon glyphicon-remove"></i></a>
                </div>
            </div>
            <div class="box-content">
                <div class="box-content">
                    <table class="table table-striped table-bordered bootstrap-datatable datatable responsive">
                        <thead>
                        <tr>
                            <th><?php echo TRAFFIC_COLUMN_NAME['ti_reg_date'][$sCurrentLang]; ?></th>
                            <th><?php echo TRAFFIC_COLUMN_NAME['ts_name'][$sCurrentLang]; ?></th>
                            <th><?php echo TRAFFIC_COLUMN_NAME['ti_drunk_drive'][$sCurrentLang]; ?></th>
                            <th><?php echo TRAFFIC_COLUMN_NAME['ti_kalam_18'][$sCurrentLang]; ?></th>
                            <th><?php echo TRAFFIC_COLUMN_NAME['ti_wo_belt'][$sCurrentLang]; ?></th>
                            <th><?php echo TRAFFIC_COLUMN_NAME['ti_triple_seat'][$sCurrentLang]; ?></th>
                            <th><?php echo TRAFFIC_COLUMN_NAME['ti_wo_helmet'][$sCurrentLang]; ?></th>
                            <th><?php echo TRAFFIC_COLUMN_NAME['ti_signal_jumpping'][$sCurrentLang]; ?></th>
                            <th><?php echo TRAFFIC_COLUMN_NAME['ti_wo_license'][$sCurrentLang]; ?></th>
                            <th><?php echo TRAFFIC_COLUMN_NAME['ti_wo_law'][$sCurrentLang]; ?></th>
                            <th><?php echo TRAFFIC_COLUMN_NAME['ti_autoriksha'][$sCurrentLang]; ?></th>
                            <th><?php echo TRAFFIC_COLUMN_NAME['ti_noparking'][$sCurrentLang]; ?></th>
                            <th><?php echo TRAFFIC_COLUMN_NAME['ti_e_challan'][$sCurrentLang]; ?></th>
                            <th><?php echo TRAFFIC_COLUMN_NAME['ti_e_challan_penalty'][$sCurrentLang]; ?></th>
                            <th><?php echo TRAFFIC_COLUMN_NAME['ti_e_challan_unpaid'][$sCurrentLang]; ?></th>
                            <th><?php echo TRAFFIC_COLUMN_NAME['ti_e_challan_unpaid_penalty'][$sCurrentLang]; ?></th>
                            <th><?php echo TRAFFIC_COLUMN_NAME['ti_total'][$sCurrentLang]; ?></th>
                            
                        </tr>
                        </thead>
                        <tbody>
                            <?php
                            //print_r($aCrime);
                            foreach($aCrime as $row) {
                            //print_r($aImage);
                            ?>
                           <tr role="row">
                               <td class="center">
                                   <span>
                                       <?php echo $row['ti_reg_date']; ?>
                                    </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo ($sCurrentLang == 'en-US') ? $row['ts_name'] : $row['ts_name_mr']; ?>  </span>
                               </td>
                               <td class="center"><span><?php echo $row['ti_drunk_drive']; ?></span></td>
                                <td class="center"><span><?php echo $row['ti_kalam_18']; ?></span></td>
                                <td class="center"><span><?php echo $row['ti_wo_belt']; ?></span></td>
                                <td class="center"><span><?php echo $row['ti_triple_seat']; ?></span></td>
                                <td class="center"><span><?php echo $row['ti_wo_helmet']; ?></span></td>
                                <td class="center"><span><?php echo $row['ti_signal_jumpping']; ?></span></td>
                                <td class="center"><span><?php echo $row['ti_wo_license']; ?></span></td>
                                <td class="center"><span><?php echo $row['ti_wo_law']; ?></span></td>
                                <td class="center"><span><?php echo $row['ti_autoriksha']; ?></span></td>
                                <td class="center"><span><?php echo $row['ti_noparking']; ?></span></td>
                                <td class="center"><span><?php echo $row['ti_e_challan']; ?></span></td>
                                <td class="center"><span><?php echo $row['ti_e_challan_penalty']; ?></span></td>
                                <td class="center"><span><?php echo $row['ti_e_challan_unpaid']; ?></span></td>
                                <td class="center"><span><?php echo $row['ti_e_challan_unpaid_penalty']; ?></span></td>
                                <td class="center"><span><?php echo $row['ti_total']; ?></span></td>
                                
                               
                               <td class="center">
                                   <!--
                                    <a href="edit_summons_status_record.php?id=<?php echo $row['pe_id'] ?>" class="btn btn-info">
                                       <i class="glyphicon glyphicon-edit icon-white"></i>
                                       
                                   </a>
-->
                                   <a href="#" class="btn btn-warning  btn-setting" onClick="deleteRow(<?php echo $row['ti_id'];?>)">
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
        window.location.href = "process_record_traffic_info.php?fun=del&id=" + id;
    }
</script>