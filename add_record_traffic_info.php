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
$sUserID = 1;
$aState = $dbConnect->getState();
$sSelectedState = 1;
$sSelectedDistrict = 3;
$sSelectedPoliceStation = '';
$aDistrict = $dbConnect->getDistrict($sSelectedState);
$aPoliceStation = $dbConnect->getTrafficStation($sSelectedState, $sSelectedDistrict);
//echo "<pre/>";print_r($aPoliceStation);exit;
//$aLaw = $dbConnect->getLaw();
//echo "<pre/>";
//print_r($aState);
?>

<!-- content starts -->
<div>
    <ul class="breadcrumb">
        <li>
            <a href="/"><?php echo TRAFFIC_COLUMN_NAME['hm'][$sCurrentLang]; ?></a>
        </li>
        <li>
            <a href="/"><?php echo TRAFFIC_COLUMN_NAME['bc-a'][$sCurrentLang]; ?></a>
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
                <h2><i class="glyphicon glyphicon-user"></i> <?php echo TRAFFIC_COLUMN_NAME['tl-a'][$sCurrentLang]; ?></h2>
                <div class="box-icon">
                    <a href="#" class="btn btn-minimize btn-round btn-default"><i class="glyphicon glyphicon-chevron-up"></i></a>
                    <a href="#" class="btn btn-close btn-round btn-default"><i class="glyphicon glyphicon-remove"></i></a>
                </div>
            </div>
            <div class="box-content row">
                <form id="frAddCrimRecord" role="form" action="process_record_traffic_info.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" id="userid" name="userid" value="<?php echo $sUserID; ?>">
                    <input type="hidden" id="fun" name="fun" value="add">
                    <div class="control-group">
                        <div class="form-group col-md-4">
                            <label for="tg"><?php echo TRAFFIC_COLUMN_NAME['ti_state'][$sCurrentLang]; ?></label>
                            <input type="hidden" id="ti_state" name="ti_state" value="<?php echo $sSelectedState; ?>">
                            <input type="hidden" id="ti_dist" name="ti_dist" value="<?php echo $sSelectedDistrict; ?>">
                            <select name="tg" id="tg" data-rel="chosen" class="col-md-12" disabled>
                                <option value=""><?php echo TRAFFIC_COLUMN_NAME['state-select'][$sCurrentLang]; ?></option>
                                <?php
                                foreach ( $aState as $aRow) { 
                                    if ($aRow['state_id'] == $sSelectedState) { ?>
                                        
                                        <option value="<?php echo $aRow['state_id']; ?>" selected ><?php echo ($sCurrentLang == 'en-US') ? $aRow['state_name'] : $aRow['state_name_mr']; ?></option>
                                    <?php
                                    } else {
                                    ?>
                                    <option value="<?php echo $aRow['state_id']; ?>"><?php echo ($sCurrentLang == 'en-US') ? $aRow['state_name'] : $aRow['state_name_mr']; ?></option>
                                <?php } 
                                }?>
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="tg-2"><?php echo TRAFFIC_COLUMN_NAME['ti_dist'][$sCurrentLang]; ?></label>
                            <select name="tg-2" id="tg-2" data-rel="chosen" class="col-md-12" disabled>
                                <option value=""><?php echo TRAFFIC_COLUMN_NAME['distict-select'][$sCurrentLang]; ?></option>
                                <?php
                                foreach ( $aDistrict as $aRow) {
                                    if ($aRow['dist_id'] == $sSelectedDistrict) {
                                        ?>
                                        <option value="<?php echo $aRow['dist_id']; ?>" selected><?php echo ($sCurrentLang == 'en-US') ? $aRow['dist_name'] : $aRow['dist_name_mr']; ?></option>
                                        <?php
                                    } else {
                                        ?>
                                        <option value="<?php echo $aRow['dist_id']; ?>"><?php echo ($sCurrentLang == 'en-US') ? $aRow['dist_name'] : $aRow['dist_name_mr']; ?></option>
                                        <?php
                                    }
                                } ?>
                            </select>
                        </div>
                        
                        <div class="form-group col-md-4">
                            <label for="ti_ts_id"><?php echo TRAFFIC_COLUMN_NAME['ts_name'][$sCurrentLang]; ?></label>
                            <?php if (!empty($sSelectedPoliceStation) && $sSelectedPoliceStation != '') { 
                                ?>
                                    <select name="ti_ts_id" id="ti_ts_id" data-rel="chosen" class="col-md-12" >    
                                <?php
                            } else {?>
                            <select name="ti_ts_id" id="ti_ts_id" data-rel="chosen" class="col-md-12" >
                                <?php } ?>
                                <option value=""><?php echo TRAFFIC_COLUMN_NAME['ps-select'][$sCurrentLang]; ?></option>
                                <?php
                                foreach ( $aPoliceStation as $aRow) {
                                    
                                    if ($aRow['ts_id'] == $sSelectedPoliceStation) {
                                        ?>
                                        <option value="<?php echo $aRow['ts_id']; ?>" selected><?php echo ($sCurrentLang == 'en-US') ? $aRow['ts_name'] : $aRow['ts_name_mr']; ?></option>
                                        <?php
                                    } else {
                                        ?>
                                        <option value="<?php echo $aRow['ts_id']; ?>"><?php echo ($sCurrentLang == 'en-US') ? $aRow['ts_name'] : $aRow['ts_name_mr']; ?></option>
                                        <?php
                                    }
                                } ?>
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="ti_drunk_drive"><?php echo TRAFFIC_COLUMN_NAME['ti_drunk_drive'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="ti_drunk_drive" name="ti_drunk_drive" placeholder="">
                        </div>

                        <div class="form-group col-md-4">
                            <label for="ti_kalam_18"><?php echo TRAFFIC_COLUMN_NAME['ti_kalam_18'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="ti_kalam_18" name="ti_kalam_18" placeholder="">
                        </div>

                        <div class="form-group col-md-4">
                            <label for="ti_wo_belt"><?php echo TRAFFIC_COLUMN_NAME['ti_wo_belt'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="ti_wo_belt" name="ti_wo_belt" placeholder="">
                        </div>

                        <div class="form-group col-md-4">
                            <label for="ti_triple_seat"><?php echo TRAFFIC_COLUMN_NAME['ti_triple_seat'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="ti_triple_seat" name="ti_triple_seat" placeholder="">
                        </div>

                        <div class="form-group col-md-4">
                            <label for="ti_wo_helmet"><?php echo TRAFFIC_COLUMN_NAME['ti_wo_helmet'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="ti_wo_helmet" name="ti_wo_helmet" placeholder="">
                        </div>

                        <div class="form-group col-md-4">
                            <label for="ti_signal_jumpping"><?php echo TRAFFIC_COLUMN_NAME['ti_signal_jumpping'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="ti_signal_jumpping" name="ti_signal_jumpping" placeholder="">
                        </div>

                        <div class="form-group col-md-4">
                            <label for="ti_wo_license"><?php echo TRAFFIC_COLUMN_NAME['ti_wo_license'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="ti_wo_license" name="ti_wo_license" placeholder="">
                        </div>

                        <div class="form-group col-md-4">
                            <label for="ti_wo_law"><?php echo TRAFFIC_COLUMN_NAME['ti_wo_law'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="ti_wo_law" name="ti_wo_law" placeholder="">
                        </div>

                        <div class="form-group col-md-4">
                            <label for="ti_autoriksha"><?php echo TRAFFIC_COLUMN_NAME['ti_autoriksha'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="ti_autoriksha" name="ti_autoriksha" placeholder="">
                        </div>

                        <div class="form-group col-md-4">
                            <label for="ti_noparking"><?php echo TRAFFIC_COLUMN_NAME['ti_noparking'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="ti_noparking" name="ti_noparking" placeholder="">
                        </div>

                        <div class="form-group col-md-4">
                            <label for="ti_e_challan"><?php echo TRAFFIC_COLUMN_NAME['ti_e_challan'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="ti_e_challan" name="ti_e_challan" placeholder="">
                        </div>

                        <div class="form-group col-md-4">
                            <label for="ti_e_challan_penalty"><?php echo TRAFFIC_COLUMN_NAME['ti_e_challan_penalty'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="ti_e_challan_penalty" name="ti_e_challan_penalty" placeholder="">
                        </div>

                        <div class="form-group col-md-4">
                            <label for="ti_e_challan_unpaid"><?php echo TRAFFIC_COLUMN_NAME['ti_e_challan_unpaid'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="ti_e_challan_unpaid" name="ti_e_challan_unpaid" placeholder="">
                        </div>

                        <div class="form-group col-md-4">
                            <label for="ti_e_challan_unpaid_penalty"><?php echo TRAFFIC_COLUMN_NAME['ti_e_challan_unpaid_penalty'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="ti_e_challan_unpaid_penalty" name="ti_e_challan_unpaid_penalty" placeholder="">
                        </div>

                        <div class="form-group col-md-4">
                            <label for="ti_total"><?php echo TRAFFIC_COLUMN_NAME['ti_total'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="ti_total" name="ti_total" placeholder="">
                        </div>

                        <div class="form-group col-md-4">
                            <label for="ti_reg_date"><?php echo TRAFFIC_COLUMN_NAME['ti_reg_date'][$sCurrentLang]; ?></label>
                            <input type="date" class="form-control" id="ti_reg_date" name="ti_reg_date" placeholder="">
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
<?php
require_once 'footer.php';
?>
