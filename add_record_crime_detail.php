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
            <a href="/"><?php echo CRIME_DETAIL_COLUMN_NAME['hm'][$sCurrentLang]; ?></a>
        </li>
        <li>
            <a href="/"><?php echo CRIME_DETAIL_COLUMN_NAME['bc-a'][$sCurrentLang]; ?></a>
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
                <h2><i class="glyphicon glyphicon-user"></i> <?php echo CRIME_DETAIL_COLUMN_NAME['tl-a'][$sCurrentLang]; ?></h2>
                <div class="box-icon">
                    <a href="#" class="btn btn-minimize btn-round btn-default"><i class="glyphicon glyphicon-chevron-up"></i></a>
                    <a href="#" class="btn btn-close btn-round btn-default"><i class="glyphicon glyphicon-remove"></i></a>
                </div>
            </div>
            <div class="box-content row">
                <form id="frAddCrimRecord" role="form" action="process_record_crime_detail.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" id="userid" name="userid" value="<?php echo $sUserID; ?>">
                    <input type="hidden" id="fun" name="fun" value="add">
                    <div class="control-group">
                        <div class="form-group col-md-4">
                            <label for="tg"><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_state'][$sCurrentLang]; ?></label>
                            <input type="hidden" id="cmd_state" name="cmd_state" value="<?php echo $sSelectedState; ?>">
                            <input type="hidden" id="cmd_dist" name="cmd_dist" value="<?php echo $sSelectedDistrict; ?>">
                            <select name="tg" id="tg" data-rel="chosen" class="col-md-12" disabled>
                                <option value=""><?php echo CRIME_DETAIL_COLUMN_NAME['state-select'][$sCurrentLang]; ?></option>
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
                            <label for="tg-2"><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_dist'][$sCurrentLang]; ?></label>
                            <select name="tg-2" id="tg-2" data-rel="chosen" class="col-md-12" disabled>
                                <option value=""><?php echo CRIME_DETAIL_COLUMN_NAME['distict-select'][$sCurrentLang]; ?></option>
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
                            <label for="cmd_police_station"><?php echo CRIME_DETAIL_COLUMN_NAME['ps_name'][$sCurrentLang]; ?></label>
                            <?php if (!empty($sSelectedPoliceStation) && $sSelectedPoliceStation != '') { 
                                ?>
                                    <select name="cmd_police_station" id="cmd_police_station" data-rel="chosen" class="col-md-12" >    
                                <?php
                            } else {?>
                            <select name="cmd_police_station" id="cmd_police_station" data-rel="chosen" class="col-md-12" >
                                <?php } ?>
                                <option value=""><?php echo CRIME_DETAIL_COLUMN_NAME['ps-select'][$sCurrentLang]; ?></option>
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
                            <label for="cmd_complaint_number"><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_complaint_number'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="cmd_complaint_number" name="cmd_complaint_number" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="cmd_start_date"><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_start_date'][$sCurrentLang]; ?></label>
                            <input type="datetime-local" class="form-control" id="cmd_start_date" name="cmd_start_date" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="cmd_end_date"><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_end_date'][$sCurrentLang]; ?></label>
                            <input type="datetime-local" class="form-control" id="cmd_end_date" name="cmd_end_date" placeholder="">
                        </div>
                        <div class="form-group col-md-12">
                            <label for="cmd_place"><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_place'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="cmd_place" name="cmd_place" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="cmd_lang"><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_lang'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="cmd_lang" name="cmd_lang" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="cmd_type"><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_type'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="cmd_type" name="cmd_type" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="cmd_law"><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_law'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="cmd_law" name="cmd_law" placeholder="">
                        </div>
                        <div class="form-group col-md-12">
                            <label for="cmd_details"><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_details'][$sCurrentLang]; ?></label>
                            <textarea class="form-control" id="cmd_details" name="cmd_details" placeholder=""  rows="5"></textarea>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="cmd_arrested"><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_arrested'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="cmd_arrested" name="cmd_arrested" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="cmd_punishment"><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_punishment'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="cmd_punishment" name="cmd_punishment" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="cmd_e_saksh"><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_e_saksh'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="cmd_e_saksh" name="cmd_e_saksh" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="cmd_history"><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_history'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="cmd_history" name="cmd_history" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="cmd_preventive"><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_preventive'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="cmd_preventive" name="cmd_preventive" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="cmd_other_serction"><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_other_serction'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="cmd_other_serction" name="cmd_other_serction" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="cmd_other_law"><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_other_law'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="cmd_other_law" name="cmd_other_law" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="cmd_crimereg_date"><?php echo CRIME_DETAIL_COLUMN_NAME['cmd_crimereg_date'][$sCurrentLang]; ?></label>
                            <input type="date" class="form-control" id="cmd_crimereg_date" name="cmd_crimereg_date" placeholder="">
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
