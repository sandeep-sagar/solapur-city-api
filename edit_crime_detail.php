<?php
$sID = '';
if (isset($_REQUEST['id']) && !empty($_REQUEST['id']) )  {
    $sID = base64_decode(trim($_REQUEST['id']));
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

$aCrime = $dbConnect->getCrimeDataCMD('', '', '', $sID);
if (!isset($aCrime) && empty($aCrime)) {
    $aMsg['status'] = 'error';
    $aMsg['msg'] = 'CD_E28';
    $sMsg = base64_encode(json_encode($aMsg));
    setcookie("msg", $sMsg);
    header("Location: " .BASE_URL. "/master_data_crime_detail.php");
    die();
}
$sUserID = $aCrime[0]['cmd_createdby'];
$sSelectedState = $aCrime[0]['cmd_state'];
$sSelectedDistrict = $aCrime[0]['cmd_dist'];
$sSelectedPoliceStation = $aCrime[0]['cmd_police_station'];
$aState = $dbConnect->getState();
$aDistrict = $dbConnect->getDistrict($sSelectedState);
$aPoliceStation = $dbConnect->getPoliceStation($sSelectedState, $sSelectedDistrict);


//echo "<pre/>";print_r($aCrime);exit;
//$aLaw = $dbConnect->getLaw();
$aPage = array();
$aPage = [
    'hm' => [
        'en-US' => 'Dashboard',
        'mr-IN' => 'डॅशबोर्ड ',
    ],
    'al' => [
        'en-US' => 'Notification',
        'mr-IN' => 'सूचना ',
    ],
    'bc-e' => [
        'en-US' => 'Edit Criminal Details',
        'mr-IN' => 'गुन्हेगारी तपशील अद्ययावत करा',
    ],
    'fl' => [
        'en-US' => 'Filter',
        'mr-IN' => 'फिल्टर',
    ],
    'fl-sd' => [
        'en-US' => 'Start Date',
        'mr-IN' => 'सुरुवातीची तारीख',
    ],
    'fl-ed' => [
        'en-US' => 'End Date',
        'mr-IN' => 'शेवटची तारीख',
    ],
    'fl-ps' => [
        'en-US' => 'Police Statio',
        'mr-IN' => 'पोलीस स्टेशन ',
    ],
    'fl-aps' => [
        'en-US' => 'All Police Statio',
        'mr-IN' => 'सर्व पोलीस स्टेशन ',
    ],
    'title' => [
        'en-US' => 'Edit Criminal Details',
        'mr-IN' => 'गुन्हेगारी तपशील अद्ययावत करा',
    ],
    'tg1' => [
        'en-US' => 'State',
        'mr-IN' => 'राज्य',
    ],
    'tg2' => [
        'en-US' => 'District',
        'mr-IN' => 'जिल्हा',
    ],
    'tg3' => [
        'en-US' => 'Police Station Name',
        'mr-IN' => 'पोलीस स्टेशन नाव',
    ],
    'tg4' => [
        'en-US' => 'Complaint Number',
        'mr-IN' => 'गुन्हा रजि. नं',
    ],
    'tg5' => [
        'en-US' => 'Crime Start Date/Time',
        'mr-IN' => 'गुन्हा दाखल तारीख सुरू होण्याची वेळ',
    ],
    'tg6' => [
        'en-US' => 'Crime End Date/Time',
        'mr-IN' => 'गुन्हा दाखल तारीख समाप्तीची वेळ',
    ],
    'tg7' => [
        'en-US' => 'Crime Address',
        'mr-IN' => 'घटनास्थळ',
    ],
    'tg8' => [
        'en-US' => 'Crime Langlatitude and longitude',
        'mr-IN' => 'घटनास्थळाचा (LAT, LONG)',
    ],
    'tg9' => [
        'en-US' => 'Crime Type',
        'mr-IN' => 'गुन्ह्याचा प्रकार',
    ],
    'tg10' => [
        'en-US' => 'Crime Law',
        'mr-IN' => 'कायदा',
    ],
    'tg11' => [
        'en-US' => 'Crime Details',
        'mr-IN' => 'थोडक्यात माहिती',
    ],
    'tg12' => [
        'en-US' => 'Arrested Count',
        'mr-IN' => 'अटक आरोपी संख्या',
    ],
    'tg13' => [
        'en-US' => 'Duration of Punishment',
        'mr-IN' => 'शिक्षा कालावधी',
    ],
    'tg14' => [
        'en-US' => 'Does E Saksh Done?',
        'mr-IN' => 'ई-साक्ष माहिती भरणा झालेली आहे अथवा नाही',
    ],
    'tg15' => [
        'en-US' => 'Criminal History',
        'mr-IN' => 'आरोपी पूर्व इतिहास',
    ],
    'tg16' => [
        'en-US' => 'Any Preventive Action Taken?',
        'mr-IN' => 'प्रतिबंधक कार्यवाही',
    ],
    'tg17' => [
        'en-US' => 'Any Other Sections',
        'mr-IN' => 'इतर कलम',
    ],
    'tg18' => [
        'en-US' => 'Any Other Law',
        'mr-IN' => 'इतर सह कायदे',
    ],
    'tg19' => [
        'en-US' => 'Crime Registration Date',
        'mr-IN' => 'गुन्हा दाखल वेळ',
    ]
    
];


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
            <a href="/"><?php echo $aPage['bc-e'][$sCurrentLang]; ?></a>
        </li>
    </ul>
</div>
<div class=" row">
    <!-------- New Code Starts Here ----->
    
    <?php if(isset($oMessage) && !empty($oMessage)) {?>
    <div class="box col-md-12">
        <div class="box-inner">
            <div class="box-header well">
                <h2><i class="glyphicon glyphicon-bullhorn"></i> <?php echo $aPage['al'][$sCurrentLang]; ?></h2>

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
                <form id="frAddCrimRecord" role="form" action="process_record_crime_detail.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" id="cmd_id" name="cmd_id" value="<?php echo $aCrime[0]['cmd_id']; ?>">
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
                            <label for="tg-2"><?php echo $aPage['tg2'][$sCurrentLang]; ?></label>
                            <select name="tg-2" id="tg-2" data-rel="chosen" class="col-md-12" disabled>
                                <option value=""><?php echo $aPage['tg22'][$sCurrentLang]; ?></option>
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
                            <?php if (!empty($sSelectedPoliceStation) && $sSelectedPoliceStation != '') { 
                                ?>
                                    <select name="tg3" id="tg3" data-rel="chosen" class="col-md-12" >    
                                <?php
                            } else {?>
                            <select name="tg3" id="tg3" data-rel="chosen" class="col-md-12" >
                                <?php } ?>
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
                            <input type="text" class="form-control" id="tg4" name="tg4" placeholder="" value="<?php echo $aCrime[0]['cmd_complaint_number']; ?>">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="tg5"><?php echo $aPage['tg5'][$sCurrentLang]; ?></label>
                            <input type="datetime-local" class="form-control" id="tg5" name="tg5" placeholder="" value="<?php echo $aCrime[0]['cmd_start_date']; ?>">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="tg6"><?php echo $aPage['tg6'][$sCurrentLang]; ?></label>
                            <input type="datetime-local" class="form-control" id="tg6" name="tg6" placeholder="" value="<?php echo $aCrime[0]['cmd_end_date']; ?>">
                        </div>
                        <div class="form-group col-md-12">
                            <label for="tg7"><?php echo $aPage['tg7'][$sCurrentLang]; ?></label>
                            <input type="textarea" class="form-control" id="tg7" name="tg7" placeholder="" value="<?php echo $aCrime[0]['cmd_place']; ?>">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="tg8"><?php echo $aPage['tg8'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="tg8" name="tg8" placeholder="" value="<?php echo $aCrime[0]['cmd_lang']; ?>">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="tg9"><?php echo $aPage['tg9'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="tg9" name="tg9" placeholder="" value="<?php echo $aCrime[0]['cmd_type']; ?>">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="tg10"><?php echo $aPage['tg10'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="tg10" name="tg10" placeholder="" value="<?php echo $aCrime[0]['cmd_law']; ?>">
                        </div>
                        <div class="form-group col-md-12">
                            <label for="tg11"><?php echo $aPage['tg11'][$sCurrentLang]; ?></label>
                            <textarea class="form-control" id="tg11" name="tg11" placeholder="" placeholder="" rows="5"><?php echo $aCrime[0]['cmd_details']; ?></textarea>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="tg12"><?php echo $aPage['tg12'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="tg12" name="tg12" placeholder="" value="<?php echo $aCrime[0]['cmd_arrested']; ?>" >
                        </div>
                        <div class="form-group col-md-4">
                            <label for="tg13"><?php echo $aPage['tg13'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="tg13" name="tg13" placeholder="" value="<?php echo $aCrime[0]['cmd_punishment']; ?>">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="tg14"><?php echo $aPage['tg14'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="tg14" name="tg14" placeholder="" value="<?php echo $aCrime[0]['cmd_e_saksh']; ?>">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="tg15"><?php echo $aPage['tg15'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="tg15" name="tg15" placeholder="" value="<?php echo $aCrime[0]['cmd_history']; ?>">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="tg16"><?php echo $aPage['tg16'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="tg16" name="tg16" placeholder="" value="<?php echo $aCrime[0]['cmd_preventive']; ?>">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="tg17"><?php echo $aPage['tg17'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="tg17" name="tg17" placeholder="" value="<?php echo $aCrime[0]['cmd_other_serction']; ?>">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="tg18"><?php echo $aPage['tg18'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="tg18" name="tg18" placeholder="" value="<?php echo $aCrime[0]['cmd_other_law']; ?>">
                        </div>
                        
                        <div class="form-group col-md-4">
                            <label for="tg19"><?php echo $aPage['tg19'][$sCurrentLang]; ?></label>
                            <input type="date" class="form-control" id="tg19" name="tg19" placeholder="" value="<?php echo $aCrime[0]['cmd_crimereg_date']; ?>">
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