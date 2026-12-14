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
            <a href="/"><?php echo ITSSO_COLUMN_NAME['hm'][$sCurrentLang]; ?></a>
        </li>
        <li>
            <a href="/"><?php echo ITSSO_COLUMN_NAME['bc-a'][$sCurrentLang]; ?></a>
        </li>
    </ul>
</div>
<div class=" row">
    <!-------- New Code Starts Here ----->
    
    <?php if(isset($oMessage) && !empty($oMessage)) {?>
    <div class="box col-md-12">
        <div class="box-inner">
            <div class="box-header well">
                <h2><i class="glyphicon glyphicon-bullhorn"></i> <?php echo ITSSO_COLUMN_NAME['al'][$sCurrentLang]; ?></h2>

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
                <h2><i class="glyphicon glyphicon-user"></i> <?php echo ITSSO_COLUMN_NAME['tl-a'][$sCurrentLang]; ?></h2>
                <div class="box-icon">
                    <a href="#" class="btn btn-minimize btn-round btn-default"><i class="glyphicon glyphicon-chevron-up"></i></a>
                    <a href="#" class="btn btn-close btn-round btn-default"><i class="glyphicon glyphicon-remove"></i></a>
                </div>
            </div>
            <div class="box-content row">
                <form id="frAddCrimRecord" role="form" action="process_record_itsso.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" id="userid" name="userid" value="<?php echo $sUserID; ?>">
                    <input type="hidden" id="fun" name="fun" value="add">
                    <div class="control-group">
                        <div class="form-group col-md-4">
                            <label for="tg"><?php echo ITSSO_COLUMN_NAME['it_state'][$sCurrentLang]; ?></label>
                            <input type="hidden" id="it_state" name="it_state" value="<?php echo $sSelectedState; ?>">
                            <input type="hidden" id="it_dist" name="it_dist" value="<?php echo $sSelectedDistrict; ?>">
                            <select name="tg" id="tg" data-rel="chosen" class="col-md-12" disabled>
                                <option value=""><?php echo ITSSO_COLUMN_NAME['state-select'][$sCurrentLang]; ?></option>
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
                            <label for="tg-2"><?php echo ITSSO_COLUMN_NAME['it_dist'][$sCurrentLang]; ?></label>
                            <select name="tg-2" id="tg-2" data-rel="chosen" class="col-md-12" disabled>
                                <option value=""><?php echo ITSSO_COLUMN_NAME['distict-select'][$sCurrentLang]; ?></option>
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
                            <label for="it_ps"><?php echo ITSSO_COLUMN_NAME['it_ps'][$sCurrentLang]; ?></label>
                            <?php if (!empty($sSelectedPoliceStation) && $sSelectedPoliceStation != '') { 
                                ?>
                                    <select name="it_ps" id="it_ps" data-rel="chosen" class="col-md-12" >    
                                <?php
                            } else {?>
                            <select name="it_ps" id="it_ps" data-rel="chosen" class="col-md-12" >
                                <?php } ?>
                                <option value=""><?php echo ITSSO_COLUMN_NAME['ps-select'][$sCurrentLang]; ?></option>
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
                            <label for="it_total_fir"><?php echo ITSSO_COLUMN_NAME['it_total_fir'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="it_total_fir" name="it_total_fir" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="it_cs_fir_compl_investigation"><?php echo ITSSO_COLUMN_NAME['it_cs_fir_compl_investigation'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="it_cs_fir_compl_investigation" name="it_cs_fir_compl_investigation" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="it_cs_fir_filled_within_timeline"><?php echo ITSSO_COLUMN_NAME['it_cs_fir_filled_within_timeline'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="it_cs_fir_filled_within_timeline" name="it_cs_fir_filled_within_timeline" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="it_cs_fir_filled_beyond_timeline"><?php echo ITSSO_COLUMN_NAME['it_cs_fir_filled_beyond_timeline'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="it_cs_fir_filled_beyond_timeline" name="it_cs_fir_filled_beyond_timeline" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="it_fir_within_inves_timeline"><?php echo ITSSO_COLUMN_NAME['it_fir_within_inves_timeline'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="it_fir_within_inves_timeline" name="it_fir_within_inves_timeline" placeholder="">
                        </div>
                        <!--
                        <div class="form-group col-md-4">
                            <label for="it_fir_beyond_inves_timeline"><?php echo ITSSO_COLUMN_NAME['it_fir_beyond_inves_timeline'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="it_fir_beyond_inves_timeline" name="it_fir_beyond_inves_timeline" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="it_fir_filled_within_timeline"><?php echo ITSSO_COLUMN_NAME['it_fir_filled_within_timeline'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="it_fir_filled_within_timeline" name="it_fir_filled_within_timeline" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="it_cs_fir_pend"><?php echo ITSSO_COLUMN_NAME['it_cs_fir_pend'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="it_cs_fir_pend" name="it_cs_fir_pend" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="it_total_cs_fir_filled"><?php echo ITSSO_COLUMN_NAME['it_total_cs_fir_filled'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="it_total_cs_fir_filled" name="it_total_cs_fir_filled" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="it_inves_dispo_rate"><?php echo ITSSO_COLUMN_NAME['it_inves_dispo_rate'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="it_inves_dispo_rate" name="it_inves_dispo_rate" placeholder="">
                        </div>
                        -->
                        <div class="form-group col-md-4">
                            <label for="it_inves_compli_rate"><?php echo ITSSO_COLUMN_NAME['it_inves_compli_rate'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="it_inves_compli_rate" name="it_inves_compli_rate" placeholder="">
                        </div>
                        
                        <div class="form-group col-md-4">
                            <label for="it_reg_date"><?php echo ITSSO_COLUMN_NAME['it_reg_date'][$sCurrentLang]; ?></label>
                            <input type="date" class="form-control" id="it_reg_date" name="it_reg_date" placeholder="">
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
