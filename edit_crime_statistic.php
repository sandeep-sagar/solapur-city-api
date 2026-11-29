<?php
require_once 'config.php';


$defaultLang = 'mr-IN';
$sCurrentLang = $_COOKIE["lang"] ?? $defaultLang;
//echo "<pre/>";
//print_r($_COOKIE);//exit;
$sID = '';
$sMessage = (isset($_COOKIE['msg']) && !empty($_COOKIE['msg'])) ? base64_decode($_COOKIE['msg']) : '';
if (isset($_REQUEST['id']) && !empty($_REQUEST['id']) )  {
    $sID = base64_decode(trim($_REQUEST['id']));
}
$oMessage = json_decode($sMessage);
setcookie('msg', '', time() - 3600);
unset($_COOKIE['msg']);
$aErrorMessage = array();
if(isset($oMessage) && !empty($oMessage)) {
    $aEr = explode('#', $oMessage->msg);
    foreach($aEr as $sIndex => $sKey) {
        //echo "<br/> sIndex = " . $sIndex. '; sKey = ' . $sKey;
        if (isset($sKey) && !empty($sKey)) {
            $aErrorMessage[$sIndex] = ERROR_MESSAGE[$sKey];
        }
    } 
}

//echo "Message = " . $sMessage;
//print_r($aErrorMessage);
//print_r($_COOKIE);//exit;

if ($sCurrentLang == 'en-US') {
    require_once 'header.php';
} else {
    require_once 'header-mr.php';
}
require_once 'common-db-function.php';
$dbConnect = new commonDbFunction();

//$aCrimeList = $dbConnect->getCrimeList();
$aCrime = $dbConnect->getCrimeStatisticCMD('', '', '', $sID);
if (!isset($aCrime) && empty($aCrime)) {
    $aMsg['status'] = 'error';
    $aMsg['msg'] = 'Undefined Function';
    $sMsg = base64_encode(json_encode($aMsg));
    setcookie("msg", $sMsg);
    header("Location: " .BASE_URL. "/master_data_crime_statistic.php");
    die();
} 
$sUserID = $aCrime[0]['cs_createdby'];
$sSelectedState = $aCrime[0]['cs_state'];
$sSelectedDistrict = $aCrime[0]['cs_dist'];
$sSelectedPoliceStation = $aCrime[0]['cs_ps'];
$aState = $dbConnect->getState();
$aDistrict = $dbConnect->getDistrict($sSelectedState);
$aPoliceStation = $dbConnect->getPoliceStation($sSelectedState, $sSelectedDistrict);

//echo "<pre/>";print_r($aCrime);exit;
$aLaw = $dbConnect->getLaw();
$aPage = array();
$aPage['bc']['en-US'] = 'Crime Statistic';
$aPage['bc']['mr-IN'] = 'गुन्हेगारी आकडेवारी';
$aPage['title']['en-US'] = 'Update Crime Statistic';
$aPage['title']['mr-IN'] = 'गुन्हेगारी आकडेवारी अद्ययावत करा';
$aPage['tg1']['en-US'] = 'State';
$aPage['tg1']['mr-IN'] = 'राज्य';
$aPage['tg2']['en-US'] = 'District';
$aPage['tg2']['mr-IN'] = 'जिल्हा';
$aPage['tg3']['en-US'] = 'Police Station Name';
$aPage['tg3']['mr-IN'] = 'पोलीस स्टेशन नाव';
$aPage['tg4']['en-US'] = 'Part | Part 1 to 5';
$aPage['tg4']['mr-IN'] = 'पार्ट | भाग 1 ते 5';
$aPage['tg5']['en-US'] = 'Part || Part 6';
$aPage['tg5']['mr-IN'] = 'पार्ट || भाग 6';
$aPage['tg6']['en-US'] = 'Part |||';
$aPage['tg6']['mr-IN'] = 'पार्ट |||';
$aPage['tg7']['en-US'] = 'H.M.N.C';
$aPage['tg7']['mr-IN'] = 'एच. एम. एन. सी.';
$aPage['tg8']['en-US'] = 'Sudden Death Report';
$aPage['tg8']['mr-IN'] = 'अकस्मात मृत्यू नोंद';
$aPage['tg9']['en-US'] = 'Missing Report';
$aPage['tg9']['mr-IN'] = 'बेपत्‍ता ';
$aPage['tg10']['en-US'] = 'Weapons Act with Injury';
$aPage['tg10']['mr-IN'] = 'दुखापत सह शस्त्र अधिनियम';
$aPage['tg11']['en-US'] = 'Injuries with Crowd Fights';
$aPage['tg11']['mr-IN'] = 'गर्दी मारामारी सह दुखापत';
$aPage['tg12']['en-US'] = 'Burglary';
$aPage['tg12']['mr-IN'] = 'घरफोडी';
$aPage['tg13']['en-US'] = 'Vehicle Theft';
$aPage['tg13']['mr-IN'] = 'वाहन चोरी';
$aPage['tg14']['en-US'] = 'Fetal';
$aPage['tg14']['mr-IN'] = 'गर्भासंबधी';
$aPage['tg15']['en-US'] = 'Date';
$aPage['tg15']['mr-IN'] = 'तारीख';

$aPage['tg21']['en-US'] = 'Select State';
$aPage['tg21']['mr-IN'] = 'राज्य निवडा';
$aPage['tg22']['en-US'] = 'Select District';
$aPage['tg22']['mr-IN'] = 'जिल्हा निवडा';
$aPage['tg23']['en-US'] = 'Select Police Station';
$aPage['tg23']['mr-IN'] = 'पोलीस स्टेशन निवडा';

//echo "<pre/>";
//print_r($aState);
?>

<!-- content starts -->
<div>
    <ul class="breadcrumb">
        <li>
            <a href="/">Home</a>
        </li>
        <li>
            <a href="/"><?php echo $aPage['bc'][$sCurrentLang]; ?></a>
        </li>
    </ul>
</div>
<div class=" row">
    <!-------- New Code Starts Here ----->
    
    <?php if(isset($oMessage) && !empty($oMessage)) {?>
    <div class="box col-md-12">
        <div class="box-inner">
            <div class="box-header well">
                <h2><i class="glyphicon glyphicon-bullhorn"></i> Alerts</h2>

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
                <h2><i class="glyphicon glyphicon-user"></i> <?php echo $aPage['title'][$sCurrentLang]; ?></h2>
                <div class="box-icon">
                    <a href="#" class="btn btn-minimize btn-round btn-default"><i class="glyphicon glyphicon-chevron-up"></i></a>
                    <a href="#" class="btn btn-close btn-round btn-default"><i class="glyphicon glyphicon-remove"></i></a>
                </div>
            </div>
            <div class="box-content row">
                <form id="frAddCrimRecord" role="form" action="process_record_crime_statistic.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" id="cs_id" name="cs_id" value="<?php echo $aCrime[0]['cs_id']; ?>">
                    <input type="hidden" id="fun" name="fun" value="update">
                    <input type="hidden" id="tg1" name="tg1" value="<?php echo $sSelectedState; ?>">
                    <input type="hidden" id="tg2" name="tg2" value="<?php echo $sSelectedDistrict; ?>">
                    
                    <!--
                    <div class="form-group col-md-12">
                        <hr>
                        <h4><?php echo $aPage['title'][$sCurrentLang]; ?></h4>
                        <hr>
                    </div>
                    -->
                    <div class="control-group">
                        <div class="form-group col-md-4">
                            <label for="tg-1"><?php echo $aPage['tg1'][$sCurrentLang]; ?></label>
                            <select name="tg-1" id="tg-1" data-rel="chosen" class="col-md-12" disabled>
                                <option value=""><?php echo $aPage['tg21'][$sCurrentLang]; ?></option>
                                <?php
                                foreach ( $aState as $aRow) { 
                                    if ($aRow['state_id'] == $sSelectedState) { ?>
                                        <option value="<?php echo $aRow['state_id']; ?>" selected><?php echo ($sCurrentLang == 'en-US') ? $aRow['state_name'] : $aRow['state_name_mr']; ?></option>
                                    <?php
                                    } else {
                                    ?>
                                    <option value="<?php echo $aRow['state_id']; ?>"><?php echo ($sCurrentLang == 'en-US') ? $aRow['state_name'] : $aRow['state_name_mr']; ?></option>
                                <?php } 
                                }?>
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="tg-2"><?php echo $aPage['tg2'][$sCurrentLang]; ?></label>
                            <select name="tg-2" id="tg-2" data-rel="chosen" class="col-md-12" disabled >
                                <option value=""><?php echo $aPage['tg-2'][$sCurrentLang]; ?></option>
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
                            <label for="tg3"><?php echo $aPage['tg3'][$sCurrentLang]; ?></label>
                            <select name="tg3" id="tg3" data-rel="chosen" class="col-md-12" >
                                <option value=""><?php echo $aPage['tg23'][$sCurrentLang]; ?></option>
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
                            <label for="tg4"><?php echo $aPage['tg4'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="tg4" name="tg4" placeholder="" value="<?php echo $aCrime[0]['cs_part1']; ?>">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="tg5"><?php echo $aPage['tg5'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="tg5" name="tg5" placeholder="" value="<?php echo $aCrime[0]['cs_part2']; ?>">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="tg6"><?php echo $aPage['tg6'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="tg6" name="tg6" placeholder="" value="<?php echo $aCrime[0]['cs_part3']; ?>">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="tg7"><?php echo $aPage['tg7'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="tg7" name="tg7" placeholder="" value="<?php echo $aCrime[0]['cs_hmnc']; ?>">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="tg8"><?php echo $aPage['tg8'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="tg8" name="tg8" placeholder="" value="<?php echo $aCrime[0]['cs_death']; ?>">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="tg9"><?php echo $aPage['tg9'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="tg9" name="tg9" placeholder="" value="<?php echo $aCrime[0]['cs_missing']; ?>">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="tg10"><?php echo $aPage['tg10'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="tg10" name="tg10" placeholder="" value="<?php echo $aCrime[0]['cs_weapon_act']; ?>">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="tg11"><?php echo $aPage['tg11'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="tg11" name="tg11" placeholder="" value="<?php echo $aCrime[0]['cs_injuries']; ?>">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="tg12"><?php echo $aPage['tg12'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="tg12" name="tg12" placeholder="" value="<?php echo $aCrime[0]['cs_burglary']; ?>">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="tg13"><?php echo $aPage['tg13'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="tg13" name="tg13" placeholder="" value="<?php echo $aCrime[0]['cs_vehicle_theft']; ?>">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="tg14"><?php echo $aPage['tg14'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="tg14" name="tg14" placeholder="" value="<?php echo $aCrime[0]['cs_fetal']; ?>">
                        </div>
                        
                        <div class="form-group col-md-4">
                            <label for="tg15"><?php echo $aPage['tg15'][$sCurrentLang]; ?></label>
                            <input type="date" class="form-control" id="tg15" name="tg15" placeholder="" value="<?php echo $aCrime[0]['cs_reg_date']; ?>">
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
<script>
$(document).ready(function() {

    $("#criminalState").on("change",function () {
        var stateId = $("#criminalState").val();
        //alert("State Value got changed = State ID = " + stateId);
        $.ajax({
            type: "GET",
            url: "common_function.php?fn=getstate&state=" + stateId,
            dataType: 'json',
            success: function(response){
                $(".response").empty();
                $.each(response, function(key, value){
                    if (key === 'status') {
                        success = 1;;
                    } else if (key == 'data') {
                        //var sDistrictOption = ('#crimesDist');
                        $("#criminalDist").empty();
                        $('<option value="">Select District</option>').appendTo("#criminalDist");
                        $.each(value, function(key1, value1){
                            //console.log(" Key = " + key1 + " District ID = " + value1['dist_id'] + "; Name = " + value1['dist_name']);
                            $('<option value="' + value1['dist_id'] + '">' + value1['dist_name'] + '</option>').appendTo("#criminalDist");
                            $('#criminalDist').prop('disabled', false);
                            $("#criminalDist").trigger("chosen:updated");
                        });
                    }
                });
            }
        });
    });
    $("#crimesDist").on("change",function () {
        var stateId = $("#crimeState").val();
        var distId = $("#crimesDist").val();
        //alert("State Value got changed = State ID = " + stateId);
        $.ajax({
            type: "GET",
            url: "common_function.php?fn=getps&state=" + stateId +"&dist=" + distId,
            dataType: 'json',
            success: function(response){
                $(".response").empty();
                $.each(response, function(key, value){
                    if (key === 'status') {
                        success = 1;;
                    } else if (key == 'data') {
                        //var sDistrictOption = ('#crimesDist');
                        $("#policeStation").empty();
                        $('<option value="">Select Police Station</option>').appendTo("#policeStation");
                        $.each(value, function(key1, value1){
                            //console.log(" Key = " + key1 + " District ID = " + value1['dist_id'] + "; Name = " + value1['dist_name']);
                            $('<option value="' + value1['ps_id'] + '">' + value1['ps_name'] + '</option>').appendTo("#policeStation");
                            $('#policeStation').prop('disabled', false);
                            $("#policeStation").trigger("chosen:updated");
                        });
                    }
                });
            }
        });
    });
    $("#crimeState").on("change",function () {
        var stateId = $("#crimeState").val();
        $("#policeStation").empty();
        $('#policeStation').prop('disabled', true);
        $("#policeStation").trigger("chosen:updated");
        //alert("State Value got changed = State ID = " + stateId);
        $.ajax({
            type: "GET",
            url: "common_function.php?fn=getstate&state=" + stateId,
            dataType: 'json',
            success: function(response){
                $(".response").empty();
                $.each(response, function(key, value){
                    if (key === 'status') {
                        success = 1;;
                    } else if (key == 'data') {
                        //var sDistrictOption = ('#crimesDist');
                        $("#crimesDist").empty();
                        $('<option value="">Select District</option>').appendTo("#crimesDist");
                        $.each(value, function(key1, value1){
                            //console.log(" Key = " + key1 + " District ID = " + value1['dist_id'] + "; Name = " + value1['dist_name']);
                            $('<option value="' + value1['dist_id'] + '">' + value1['dist_name'] + '</option>').appendTo("#crimesDist");
                            $('#crimesDist').prop('disabled', false);
                            $("#crimesDist").trigger("chosen:updated");
                        });
                    }
                });
            }
        });
    });
    $("#law").on("change",function () {
        var lawId = $("#law").val();
        $('#addLaw').prop('disabled', true);
        $("#section").empty();
        $("#section").trigger("chosen:updated");
        //alert("State Value got changed = State ID = " + stateId);
        $.ajax({
            type: "GET",
            url: "common_function.php?fn=getsection&law=" + lawId,
            dataType: 'json',
            success: function(response){
                $(".response").empty();
                $.each(response, function(key, value){
                    if (key === 'status') {
                        success = 1;;
                    } else if (key == 'data') {
                        //var sDistrictOption = ('#crimesDist');
                        $("#section").empty();
                        $("#sectionH").empty();
                        $('<option value="">Select Section</option>').appendTo("#section");
                        $.each(value, function(key1, value1){
                            //console.log(" Key = " + key1 + " District ID = " + value1['dist_id'] + "; Name = " + value1['dist_name']);
                            $('<option value="' + value1['section_id'] + '">' + value1['section_no'] + " - " +  value1['section_name'] + '</option>').appendTo("#section");
                            $('<input type="hidden" id="section_' + value1['section_id'] +  '" value="' + value1['section_no'] + " - " +  value1['section_name'] +  '">').appendTo("#sectionH");
                            $('#section').prop('disabled', false);
                            $("#section").trigger("chosen:updated");
                        });
                    }
                });
            }
        });
    });
    $("#section").on("change",function () {
        var section = $("#section").val();
        if (section != '' ) {
            $('#addLaw').prop('disabled', false);
        } else {
            $('#addLaw').prop('disabled', true);
        }

    });
    $("#addLaw").on("click",function () {
        var lawId = $("#law").val();
        var sectionId = $("#section").val();
        var lawSelected = $("#law_" + lawId).val();
        var sectionSelected = $("#section_" + sectionId).val();
        //alert("Law Selected = " + lawSelected + ' Section Selected = ' + sectionSelected);
        if (!document.getElementById("row_" + lawId + '_' + sectionId)) {
            
            var newRow = '<tr id="row_' + lawId + '_' + sectionId +'">' +
                            '<td class="col-md-4">' +
                                '<input type="text" class="form-control" id="law_selected_' + lawId + '" name="law_selected_' + lawId + '"  value="' + lawSelected + '" />' +
                            '</td>' +
                            '<td class="col-md-4"> ' +
                                '<input type="text" class="form-control" id="section_selected_' + sectionId + '" name="section_selected_' + lawId + '_' + sectionId + '" value="' + sectionSelected + '"  /> ' +
                            '</td>' +
                            '<td class="col-md-4">' +
                            '<button type="button" ID="removeLaw_' + lawId + '_' + sectionId +'" class="btn btn-danger" onclick="removeLaw('+sectionId +')">Delete</button>' +
                            '</td> ' +
                        '</tr>';
            $('#law_section_table').append(newRow);
        } else {
            alert ("Section already added");
        }
    });
    $("#criminalReligion").on("change",function () {
        var criminalReligion = $("#criminalReligion").val();
        if (criminalReligion == 'Other' ) {
            $('#crimOther').show();
        } else {
            $('#crimOther').hide();
        }
    });
 });

 function removeLaw(id) {
    //alert("Remove ID = " + id);
    $("#row_1_" + id).remove();
 }

</script>