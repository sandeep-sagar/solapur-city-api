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
$aCrime = $dbConnect->getSumDataCMD($sDate, $eDate, $pStation);
//$aCrime = $dbConnect->getCrimeData();
//echo "<pre/>";print_r($aCrime); exit;
$aYear = $aPoliceStation = array();
$aDivData = $aDiv = array();
foreach ($aCrime as $aRowCr) {
    //print_r($aRowCr);
    $aYearTemp = $aPoliceStationTemp = array();
    $aYearTemp = explode('-', $aRowCr['ss_reg_date']);
    if (!isset($aYear[$aYearTemp[0]])) {
        $aYear[$aYearTemp[0]] = 0;
    }
    $aYear[$aYearTemp[0]]++;
    
   if (!isset($aPoliceStation[$aRowCr['ps_name']])) {
        $aPoliceStation[$aRowCr['ps_name']]['id'] = $aRowCr['ss_ps'];
        $aPoliceStation[$aRowCr['ps_name']]['en-US'] = $aRowCr['ps_name'];
        $aPoliceStation[$aRowCr['ps_name']]['mr-IN'] = $aRowCr['ps_name_mr'];
    }
    

    $aDiv[$aRowCr['div_id']][] = $aRowCr;
    if (!isset($aDivData[$aRowCr['div_id']]['div_name'])) {
        $aDivData[$aRowCr['div_id']]['div_name'] = $aRowCr['div_name'];
    } 
    if (!isset($aDivData[$aRowCr['div_id']]['div_email'])) {
        $aDivData[$aRowCr['div_id']]['div_email'] = $aRowCr['div_email'];
    }
    
    if (!isset($aDivData[$aRowCr['div_id']]['ss_pre_balance'])) {
        $aDivData[$aRowCr['div_id']]['ss_pre_balance'] = $aRowCr['ss_pre_balance'];
    } else {
        $aDivData[$aRowCr['div_id']]['ss_pre_balance'] += $aRowCr['ss_pre_balance'];
    }
    
    if (!isset($aDivData[$aRowCr['div_id']]['ss_current'])) {
        $aDivData[$aRowCr['div_id']]['ss_current'] = $aRowCr['ss_current'];
    } else {
        $aDivData[$aRowCr['div_id']]['ss_current'] += $aRowCr['ss_current'];
    }
    if (!isset($aDivData[$aRowCr['div_id']]['ss_total'])) {
        $aDivData[$aRowCr['div_id']]['ss_total'] = $aRowCr['ss_total'];
    } else {
        $aDivData[$aRowCr['div_id']]['ss_total'] += $aRowCr['ss_total'];
    }
    if (!isset($aDivData[$aRowCr['div_id']]['ss_summoned'])) {
        $aDivData[$aRowCr['div_id']]['ss_summoned'] = $aRowCr['ss_summoned'];
    } else {
        $aDivData[$aRowCr['div_id']]['ss_summoned'] += $aRowCr['ss_summoned'];
    }
    if (!isset($aDivData[$aRowCr['div_id']]['ss_not_summoned'])) {
        $aDivData[$aRowCr['div_id']]['ss_not_summoned'] = $aRowCr['ss_not_summoned'];
    } else {
        $aDivData[$aRowCr['div_id']]['ss_not_summoned'] += $aRowCr['ss_not_summoned'];
    }
    if (!isset($aDivData[$aRowCr['div_id']]['ss_post'])) {
        $aDivData[$aRowCr['div_id']]['ss_post'] = $aRowCr['ss_post'];
    } else {
        $aDivData[$aRowCr['div_id']]['ss_post'] += $aRowCr['ss_post'];
    }
    if (!isset($aDivData[$aRowCr['div_id']]['ss_balance'])) {
        $aDivData[$aRowCr['div_id']]['ss_balance'] = $aRowCr['ss_balance'];
    } else {
        $aDivData[$aRowCr['div_id']]['ss_balance'] += $aRowCr['ss_balance'];
    }
}
if (!empty($aDivData) && sizeof($aDivData) > 0) {
    foreach ( $aDivData as $index => $aRow) {
        $aDivData[$index]['ss_per'] = ($aRow['ss_summoned']/$aRow['ss_total'])*100;
        $aDivData[$index]['ss_per'] = round($aDivData[$index]['ss_per'], 2);
        //$aDivData[$index]['ss_per_balance'] = $aDivData[$index]['ss_per'] - ($aRow['ss_balance']/100);
        //$aDivData[$index]['ss_per_balance'] = round($aDivData[$index]['ss_per_balance'], 2);
    }
}
//echo "<pre/>";print_r($aDiv);print_r($aDivData); exit;

?>

<!-- content starts -->
<div>
    <ul class="breadcrumb">
        <li>
            <a href="#"><?php echo SUMMONS_STATUS_COLUMN_NAME['hm'][$sCurrentLang]; ?></a>
        </li>
        <li>
            <a href="#"><?php echo SUMMONS_STATUS_COLUMN_NAME['bc-m'][$sCurrentLang]; ?></a>
        </li>
    </ul>
</div>
<div class=" row">
    <!-------- New Code Starts Here ----->
    <?php if(isset($oMessage) && !empty($oMessage)) {?>
    <div class="box col-md-12">
        <div class="box-inner">
            <div class="box-header well">
                <h2><i class="glyphicon glyphicon-bullhorn"></i> <?php echo SUMMONS_STATUS_COLUMN_NAME['al'][$sCurrentLang]; ?></h2>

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
                <h2><i class="glyphicon glyphicon-filter"></i> <?php echo SUMMONS_STATUS_COLUMN_NAME['fl'][$sCurrentLang]; ?></h2>
                <div class="box-icon">
                    <a href="#" class="btn btn-minimize btn-round btn-default"><i class="glyphicon glyphicon-chevron-up"></i></a>
                    <a href="#" class="btn btn-close btn-round btn-default"><i class="glyphicon glyphicon-remove"></i></a>
                </div>
            </div>
            <div class="box-content row">
                <form id="frAddCrimRecord" role="form" action="master_data_summons_status.php" method="post" enctype="multipart/form-data">
                <div class="control-group">
                    <div class="col-lg-12 col-md-12">
                        <div class="box-content">
                            <div class="form-group col-md-4">
                                <label for="sdate"><h4><?php echo SUMMONS_STATUS_COLUMN_NAME['fl-sd'][$sCurrentLang]; ?></h4></label>
                                <input type="date" class="form-control" id="sdate" name="sdate" placeholder="" value="<?php echo $sDate; ?>">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="edate"><h4><?php echo SUMMONS_STATUS_COLUMN_NAME['fl-ed'][$sCurrentLang]; ?></h4></label>
                                <input type="date" class="form-control" id="edate" name="edate" placeholder="" value="<?php echo $eDate; ?>">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="pstation"><h4><?php echo SUMMONS_STATUS_COLUMN_NAME['fl-ps'][$sCurrentLang]; ?></h4></label>
                                <select name="pstation" id="pstation" data-rel="chosen" class="col-md-12" >
                                <option value=""><?php echo SUMMONS_STATUS_COLUMN_NAME['fl-aps'][$sCurrentLang]; ?></option>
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
                <h2><i class="glyphicon glyphicon-user"></i> <?php echo SUMMONS_STATUS_COLUMN_NAME['tl-m'][$sCurrentLang]; ?></h2>
                <div class="box-icon">
                    <a href="download_csv.php?fun=ss&sdate=<?php echo $sDate; ?>&edate=<?php echo $eDate; ?>&pstation=<?php echo $pStation; ?>" class="btn btn-setting btn-round btn-default"><i class="glyphicon glyphicon-download-alt"></i></a>
                    <a href="#" class="btn btn-minimize btn-round btn-default"><i class="glyphicon glyphicon-chevron-up"></i></a>
                    <a href="#" class="btn btn-close btn-round btn-default"><i class="glyphicon glyphicon-remove"></i></a>
                </div>
            </div>
            <div class="box-content">
                <div class="box-content">
                    <table class="table table-striped table-bordered bootstrap-datatable datatable responsive">
                        <thead>
                        <tr>
                            <th><?php echo SUMMONS_STATUS_COLUMN_NAME['ss_reg_date'][$sCurrentLang]; ?></th>
                            <th><?php echo SUMMONS_STATUS_COLUMN_NAME['ss_ps'][$sCurrentLang]; ?></th>
                            <th><?php echo SUMMONS_STATUS_COLUMN_NAME['ss_pre_balance'][$sCurrentLang]; ?></th>
                            <th><?php echo SUMMONS_STATUS_COLUMN_NAME['ss_current'][$sCurrentLang]; ?></th>
                            <th><?php echo SUMMONS_STATUS_COLUMN_NAME['ss_total'][$sCurrentLang]; ?></th>
                            <th><?php echo SUMMONS_STATUS_COLUMN_NAME['ss_summoned'][$sCurrentLang]; ?></th>
                            <th><?php echo SUMMONS_STATUS_COLUMN_NAME['ss_not_summoned'][$sCurrentLang]; ?></th>
                            <th><?php echo SUMMONS_STATUS_COLUMN_NAME['ss_post'][$sCurrentLang]; ?></th>
                            <th><?php echo SUMMONS_STATUS_COLUMN_NAME['ss_balance'][$sCurrentLang]; ?></th>
                            <th><?php echo SUMMONS_STATUS_COLUMN_NAME['ss_per'][$sCurrentLang]; ?></th>
                            <!--<th><?php //echo SUMMONS_STATUS_COLUMN_NAME['ss_per_balance'][$sCurrentLang]; ?></th>-->
                        </tr>
                        </thead>
                        <tbody>
                            <?php
                            //print_r($aCrime);
                            foreach($aDiv as $sDivID => $aRow) {
                            //print_r($aRow);
                            foreach($aRow as $row) {
                            //print_r($aImage);
                            ?>
                           <tr role="row">
                               <td class="center">
                                   <span>
                                       <?php echo $row['ss_reg_date']; ?>
                                    </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['ps_name']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['ss_pre_balance']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['ss_current']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['ss_total']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['ss_summoned']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['ss_not_summoned']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['ss_post']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['ss_balance']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $row['ss_per']; ?> </span>
                               </td>
                               <!--
                               <td class="center">
                                   <span > <?php echo $row['ss_per_balance']; ?> </span>
                               </td>
                                -->
                               
                               <td class="center">
                                   <!--
                                    <a href="edit_summons_status_record.php?id=<?php echo $row['ss_id'] ?>" class="btn btn-info">
                                       <i class="glyphicon glyphicon-edit icon-white"></i>
                                       
                                   </a>
-->
                                   <a href="#" class="btn btn-warning  btn-setting" onClick="deleteRow(<?php echo $row['ss_id'];?>)">
                                       <i class="glyphicon glyphicon-trash icon-white"></i>
                                       
                                   </a>
                               </td>

                           </tr>

                            <?php
                            }

                            ?> 
                            <tr role="row">
                               <td class="center">
                               </td>
                               <td class="center">
                                   <span > <?php echo $aDivData[$sDivID]['div_name']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $aDivData[$sDivID]['ss_pre_balance']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $aDivData[$sDivID]['ss_current']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $aDivData[$sDivID]['ss_total']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $aDivData[$sDivID]['ss_summoned']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $aDivData[$sDivID]['ss_not_summoned']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $aDivData[$sDivID]['ss_post']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $aDivData[$sDivID]['ss_balance']; ?> </span>
                               </td>
                               <td class="center">
                                   <span > <?php echo $aDivData[$sDivID]['ss_per']; ?> </span>
                               </td>
                               <!--
                               <td class="center">
                                   <span > <?php echo $aDivData[$sDivID]['ss_per_balance']; ?> </span>
                               </td>
-->
                               <td class="center">
                                   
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
        window.location.href = "process_record_summons_status.php?fun=del&id=" + id;
    }
</script>