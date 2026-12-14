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
$aPoliceStation = $dbConnect->getPoliceStation($sSelectedState, $sSelectedDistrict);
//echo "<pre/>";print_r($aPoliceStation);exit;
//$aLaw = $dbConnect->getLaw();
//echo "<pre/>";
//print_r($aState);
?>

<!-- content starts -->
<div>
    <ul class="breadcrumb">
        <li>
            <a href="/"><?php echo PROBABLE_EVENT_COLUMN_NAME['hm'][$sCurrentLang]; ?></a>
        </li>
        <li>
            <a href="/"><?php echo PROBABLE_EVENT_COLUMN_NAME['bc-a'][$sCurrentLang]; ?></a>
        </li>
    </ul>
</div>
<div class=" row">
    <!-------- New Code Starts Here ----->
    
    <?php if(isset($oMessage) && !empty($oMessage)) {?>
    <div class="box col-md-12">
        <div class="box-inner">
            <div class="box-header well">
                <h2><i class="glyphicon glyphicon-bullhorn"></i> <?php echo PROBABLE_EVENT_COLUMN_NAME['al'][$sCurrentLang]; ?></h2>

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
                <h2><i class="glyphicon glyphicon-user"></i> <?php echo PROBABLE_EVENT_COLUMN_NAME['tl-a'][$sCurrentLang]; ?></h2>
                <div class="box-icon">
                    <a href="#" class="btn btn-minimize btn-round btn-default"><i class="glyphicon glyphicon-chevron-up"></i></a>
                    <a href="#" class="btn btn-close btn-round btn-default"><i class="glyphicon glyphicon-remove"></i></a>
                </div>
            </div>
            <div class="box-content row">
                <form id="frAddCrimRecord" role="form" action="process_record_probable_event.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" id="userid" name="userid" value="<?php echo $sUserID; ?>">
                    <input type="hidden" id="fun" name="fun" value="add">
                    <div class="control-group">
                        <div class="form-group col-md-4">
                            <label for="tg"><?php echo PROBABLE_EVENT_COLUMN_NAME['pe_state'][$sCurrentLang]; ?></label>
                            <input type="hidden" id="pe_state" name="pe_state" value="<?php echo $sSelectedState; ?>">
                            <input type="hidden" id="pe_dist" name="pe_dist" value="<?php echo $sSelectedDistrict; ?>">
                            <select name="tg" id="tg" data-rel="chosen" class="col-md-12" disabled>
                                <option value=""><?php echo PROBABLE_EVENT_COLUMN_NAME['state-select'][$sCurrentLang]; ?></option>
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
                            <label for="tg-2"><?php echo PROBABLE_EVENT_COLUMN_NAME['pe_dist'][$sCurrentLang]; ?></label>
                            <select name="tg-2" id="tg-2" data-rel="chosen" class="col-md-12" disabled>
                                <option value=""><?php echo PROBABLE_EVENT_COLUMN_NAME['distict-select'][$sCurrentLang]; ?></option>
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
                            <label for="pe_ps"><?php echo PROBABLE_EVENT_COLUMN_NAME['ps_name'][$sCurrentLang]; ?></label>
                            <?php if (!empty($sSelectedPoliceStation) && $sSelectedPoliceStation != '') { 
                                ?>
                                    <select name="pe_ps" id="pe_ps" data-rel="chosen" class="col-md-12" >    
                                <?php
                            } else {?>
                            <select name="pe_ps" id="pe_ps" data-rel="chosen" class="col-md-12" >
                                <?php } ?>
                                <option value=""><?php echo PROBABLE_EVENT_COLUMN_NAME['ps-select'][$sCurrentLang]; ?></option>
                                <?php
                                foreach ( $aPoliceStation as $aRow) {
                                    
                                    if ($aRow['ps_id'] == $sSelectedPoliceStation) {
                                        ?>
                                        <option value="<?php echo $aRow['ps_id']; ?>" selected><?php echo ($sCurrentLang == 'en-US') ? $aRow['ps_name'] : $aRow['ps_name_mr']; ?></option>
                                        <?php
                                    } else {
                                        ?>
                                        <option value="<?php echo $aRow['ps_id']; ?>"><?php echo ($sCurrentLang == 'en-US') ? $aRow['ps_name'] : $aRow['ps_name_mr']; ?></option>
                                        <?php
                                    }
                                } ?>
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="pe_leader"><?php echo PROBABLE_EVENT_COLUMN_NAME['pe_leader'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="pe_leader" name="pe_leader" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="pe_strike_type"><?php echo PROBABLE_EVENT_COLUMN_NAME['pe_strike_type'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="pe_strike_type" name="pe_strike_type" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="pe_expected_population"><?php echo PROBABLE_EVENT_COLUMN_NAME['pe_expected_population'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="pe_expected_population" name="pe_expected_population" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="pe_timeline_interval"><?php echo PROBABLE_EVENT_COLUMN_NAME['pe_timeline_interval'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="pe_timeline_interval" name="pe_timeline_interval" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="pe_permission"><?php echo PROBABLE_EVENT_COLUMN_NAME['pe_permission'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="pe_permission" name="pe_permission" placeholder="">
                        </div>
                        <div class="form-group col-md-12">
                            <label for="pe_details"><?php echo PROBABLE_EVENT_COLUMN_NAME['pe_details'][$sCurrentLang]; ?></label>
                            <textarea class="form-control" id="pe_details" name="pe_details" placeholder=""  rows="5"></textarea>
                        </div>
                        
                        <div class="form-group col-md-4">
                            <label for="pe_reg_date"><?php echo PROBABLE_EVENT_COLUMN_NAME['pe_reg_date'][$sCurrentLang]; ?></label>
                            <input type="date" class="form-control" id="pe_reg_date" name="pe_reg_date" placeholder="">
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
