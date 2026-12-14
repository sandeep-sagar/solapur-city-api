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
//echo "<pre/>";print_r($aPoliceStation);exit;
//$aLaw = $dbConnect->getLaw();
//echo "<pre/>";
//print_r($aState);
?>

<!-- content starts -->
<div>
    <ul class="breadcrumb">
        <li>
            <a href="/"><?php echo CHARACTER_VERIFICATION_NOTIFIED_COLUMN_NAME['hm'][$sCurrentLang]; ?></a>
        </li>
        <li>
            <a href="/"><?php echo CHARACTER_VERIFICATION_NOTIFIED_COLUMN_NAME['bc-a'][$sCurrentLang]; ?></a>
        </li>
    </ul>
</div>
<div class=" row">
    <!-------- New Code Starts Here ----->
    
    <?php if(isset($oMessage) && !empty($oMessage)) {?>
    <div class="box col-md-12">
        <div class="box-inner">
            <div class="box-header well">
                <h2><i class="glyphicon glyphicon-bullhorn"></i> <?php echo CHARACTER_VERIFICATION_NOTIFIED_COLUMN_NAME['al'][$sCurrentLang]; ?></h2>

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
                <h2><i class="glyphicon glyphicon-user"></i> <?php echo CHARACTER_VERIFICATION_NOTIFIED_COLUMN_NAME['tl-a'][$sCurrentLang]; ?></h2>
                <div class="box-icon">
                    <a href="#" class="btn btn-minimize btn-round btn-default"><i class="glyphicon glyphicon-chevron-up"></i></a>
                    <a href="#" class="btn btn-close btn-round btn-default"><i class="glyphicon glyphicon-remove"></i></a>
                </div>
            </div>
            <div class="box-content row">
                <form id="frAddCrimRecord" role="form" action="process_record_character_verification_notified.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" id="userid" name="userid" value="<?php echo $sUserID; ?>">
                    <input type="hidden" id="fun" name="fun" value="add">
                    <div class="control-group">
                        <div class="form-group col-md-12">
                            <label for="cn_name"><?php echo CHARACTER_VERIFICATION_NOTIFIED_COLUMN_NAME['cn_name'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="cn_name" name="cn_name" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="cn_dura"><?php echo CHARACTER_VERIFICATION_NOTIFIED_COLUMN_NAME['cn_dura'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="cn_dura" name="cn_dura" placeholder="">
                            
                        </div>
                        <div class="form-group col-md-4">
                            <label for="cn_total_rec"><?php echo CHARACTER_VERIFICATION_NOTIFIED_COLUMN_NAME['cn_total_rec'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="cn_total_rec" name="cn_total_rec" placeholder="">
                            
                        </div>
                        <div class="form-group col-md-4">
                            <label for="cn_total_op"><?php echo CHARACTER_VERIFICATION_NOTIFIED_COLUMN_NAME['cn_total_op'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="cn_total_op" name="cn_total_op" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="cn_total_pend"><?php echo CHARACTER_VERIFICATION_NOTIFIED_COLUMN_NAME['cn_total_pend'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="cn_total_pend" name="cn_total_pend" placeholder="">
                        </div>
                        
                        <div class="form-group col-md-4">
                            <label for="cn_reg_date"><?php echo CHARACTER_VERIFICATION_NOTIFIED_COLUMN_NAME['cn_reg_date'][$sCurrentLang]; ?></label>
                            <input type="date" class="form-control" id="cn_reg_date" name="cn_reg_date" placeholder="">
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
