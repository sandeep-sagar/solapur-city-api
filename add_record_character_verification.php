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
            <a href="/"><?php echo CHARACTER_VERIFICATION_COLUMN_NAME['hm'][$sCurrentLang]; ?></a>
        </li>
        <li>
            <a href="/"><?php echo CHARACTER_VERIFICATION_COLUMN_NAME['bc-a'][$sCurrentLang]; ?></a>
        </li>
    </ul>
</div>
<div class=" row">
    <!-------- New Code Starts Here ----->
    
    <?php if(isset($oMessage) && !empty($oMessage)) {?>
    <div class="box col-md-12">
        <div class="box-inner">
            <div class="box-header well">
                <h2><i class="glyphicon glyphicon-bullhorn"></i> <?php echo CHARACTER_VERIFICATION_COLUMN_NAME['al'][$sCurrentLang]; ?></h2>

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
                <h2><i class="glyphicon glyphicon-user"></i> <?php echo CHARACTER_VERIFICATION_COLUMN_NAME['tl-a'][$sCurrentLang]; ?></h2>
                <div class="box-icon">
                    <a href="#" class="btn btn-minimize btn-round btn-default"><i class="glyphicon glyphicon-chevron-up"></i></a>
                    <a href="#" class="btn btn-close btn-round btn-default"><i class="glyphicon glyphicon-remove"></i></a>
                </div>
            </div>
            <div class="box-content row">
                <form id="frAddCrimRecord" role="form" action="process_record_character_verification.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" id="userid" name="userid" value="<?php echo $sUserID; ?>">
                    <input type="hidden" id="fun" name="fun" value="add">
                    <div class="control-group">
                        <div class="form-group col-md-4">
                            <label for="tg"><?php echo CHARACTER_VERIFICATION_COLUMN_NAME['cv_state'][$sCurrentLang]; ?></label>
                            <input type="hidden" id="cv_state" name="cv_state" value="<?php echo $sSelectedState; ?>">
                            <input type="hidden" id="cv_dist" name="cv_dist" value="<?php echo $sSelectedDistrict; ?>">
                            <select name="tg" id="tg" data-rel="chosen" class="col-md-12" disabled>
                                <option value=""><?php echo CHARACTER_VERIFICATION_COLUMN_NAME['state-select'][$sCurrentLang]; ?></option>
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
                            <label for="tg-2"><?php echo CHARACTER_VERIFICATION_COLUMN_NAME['cv_dist'][$sCurrentLang]; ?></label>
                            <select name="tg-2" id="tg-2" data-rel="chosen" class="col-md-12" disabled>
                                <option value=""><?php echo CHARACTER_VERIFICATION_COLUMN_NAME['distict-select'][$sCurrentLang]; ?></option>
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
                            <label for="cv_ps"><?php echo CHARACTER_VERIFICATION_COLUMN_NAME['cv_ps'][$sCurrentLang]; ?></label>
                            <?php if (!empty($sSelectedPoliceStation) && $sSelectedPoliceStation != '') { 
                                ?>
                                    <select name="cv_ps" id="cv_ps" data-rel="chosen" class="col-md-12" >    
                                <?php
                            } else {?>
                            <select name="cv_ps" id="cv_ps" data-rel="chosen" class="col-md-12" >
                                <?php } ?>
                                <option value=""><?php echo CHARACTER_VERIFICATION_COLUMN_NAME['ps-select'][$sCurrentLang]; ?></option>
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
                            <label for="cv_rec_last_month"><?php echo CHARACTER_VERIFICATION_COLUMN_NAME['cv_rec_last_month'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="cv_rec_last_month" name="cv_rec_last_month" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="cv_pend"><?php echo CHARACTER_VERIFICATION_COLUMN_NAME['cv_pend'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="cv_pend" name="cv_pend" placeholder="">
                            
                        </div>
                        <div class="form-group col-md-4">
                            <label for="cv_total_rec_till_last_month"><?php echo CHARACTER_VERIFICATION_COLUMN_NAME['cv_total_rec_till_last_month'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="cv_total_rec_till_last_month" name="cv_total_rec_till_last_month" placeholder="">
                            
                        </div>
                        <div class="form-group col-md-4">
                            <label for="cv_total_op_till_last_month"><?php echo CHARACTER_VERIFICATION_COLUMN_NAME['cv_total_op_till_last_month'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="cv_total_op_till_last_month" name="cv_total_op_till_last_month" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="cv_pend_last_ft"><?php echo CHARACTER_VERIFICATION_COLUMN_NAME['cv_pend_last_ft'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="cv_pend_last_ft" name="cv_pend_last_ft" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="cv_pend_last_month"><?php echo CHARACTER_VERIFICATION_COLUMN_NAME['cv_pend_last_month'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="cv_pend_last_month" name="cv_pend_last_month" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="cv_per_last_month"><?php echo CHARACTER_VERIFICATION_COLUMN_NAME['cv_per_last_month'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="cv_per_last_month" name="cv_per_last_month" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="cv_rec_cur_month"><?php echo CHARACTER_VERIFICATION_COLUMN_NAME['cv_rec_cur_month'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="cv_rec_cur_month" name="cv_rec_cur_month" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="cv_op_cur_month"><?php echo CHARACTER_VERIFICATION_COLUMN_NAME['cv_op_cur_month'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="cv_op_cur_month" name="cv_op_cur_month" placeholder="">
                        </div>
                        
                        <div class="form-group col-md-4">
                            <label for="cv_reg_date"><?php echo CHARACTER_VERIFICATION_COLUMN_NAME['cv_reg_date'][$sCurrentLang]; ?></label>
                            <input type="date" class="form-control" id="cv_reg_date" name="cv_reg_date" placeholder="">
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
