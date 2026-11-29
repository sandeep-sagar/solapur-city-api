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
//$aCrimeList = $dbConnect->getCrimeList();
$aState = $dbConnect->getState();
$sSelectedState = 1;
$sSelectedDistrict = 3;
$sSelectedPoliceStation = '';
$aDistrict = $dbConnect->getDistrict($sSelectedState);
$aPoliceStation = $dbConnect->getOfficeName($sSelectedState, $sSelectedDistrict);

$aLaw = $dbConnect->getLaw();
$aPage = array();
$aPage['title']['en-US'] = 'P.G. Portal Record';
$aPage['title']['mr-IN'] = 'पी.जी. पोर्टल रेकॉर्ड';
$aPage['tg1']['en-US'] = 'State';
$aPage['tg1']['mr-IN'] = 'राज्य';
$aPage['tg2']['en-US'] = 'District';
$aPage['tg2']['mr-IN'] = 'जिल्हा';
$aPage['tg3']['en-US'] = 'Office Name';
$aPage['tg3']['mr-IN'] = 'कार्यालयाचे नाव';
$aPage['tg4']['en-US'] = 'Received Last Month';
$aPage['tg4']['mr-IN'] = 'मागील महिना प्राप्त';
$aPage['tg5']['en-US'] = 'Total Pending Cases';
$aPage['tg5']['mr-IN'] = 'एकुण पोलीस ठाणे प्रलंबित';
$aPage['tg6']['en-US'] = 'Total Received Till Last Month';
$aPage['tg6']['mr-IN'] = 'यापुर्वी मागील महिना अखेरपर्यंत एकुण प्राप्त';
$aPage['tg7']['en-US'] = 'Total Output Till Last Month';
$aPage['tg7']['mr-IN'] = 'यापुर्वी मागील महिना अखेरपर्यंत एकुण निर्गंती';
$aPage['tg8']['en-US'] = 'Pending Last 15 Days';
$aPage['tg8']['mr-IN'] = 'आजपर्यंत 15 दिवसावरील प्रलंबित पोलीस ठाणे';
$aPage['tg9']['en-US'] = 'Pending Last 30 Days';
$aPage['tg9']['mr-IN'] = 'आज पर्यंत 30 दिवसावरील प्रलंबित पोलीस ठाणे';
$aPage['tg10']['en-US'] = 'Percentage Till Last Month';
$aPage['tg10']['mr-IN'] = 'या वर्षी मागील महिना अखेरपर्यत टक्केवारी';
$aPage['tg11']['en-US'] = 'Total Received This Month';
$aPage['tg11']['mr-IN'] = 'या महिन्यात प्राप्त';
$aPage['tg12']['en-US'] = 'Total Output This Month';
$aPage['tg12']['mr-IN'] = 'या महिन्यात निर्गती';
$aPage['tg13']['en-US'] = 'Timestamp';
$aPage['tg13']['mr-IN'] = 'टाइमस्टॅम्प';

$aPage['tg14']['en-US'] = 'Select State';
$aPage['tg14']['mr-IN'] = 'राज्य निवडा';
$aPage['tg15']['en-US'] = 'Select District';
$aPage['tg15']['mr-IN'] = 'जिल्हा निवडा';
$aPage['tg16']['en-US'] = 'Select Office';
$aPage['tg16']['mr-IN'] = 'कार्यालय निवडा';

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
            <a href="/">P.G. Portal Record Entry Form</a>
        </li>
    </ul>
</div>
<div class=" row">
    <!-------- New Code Starts Here ----->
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
                <form id="frAddCrimRecord" role="form" action="process_record_pg_portal.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" id="userid" name="userid" value="<?php echo $sUserID; ?>">
                    <div class="form-group col-md-12">
                        <hr>
                        <h4><?php echo $aPage['title'][$sCurrentLang]; ?></h4>
                        <hr>
                    </div>
                    <div class="control-group">
                        <div class="form-group col-md-4">
                            <label for="pg_state"><?php echo $aPage['tg1'][$sCurrentLang]; ?></label>
                            <select name="pg_state" id="pg_state" data-rel="chosen" class="col-md-12" >
                                <option value=""><?php echo $aPage['tg14'][$sCurrentLang]; ?></option>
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
                            <label for="pg_dist"><?php echo $aPage['tg2'][$sCurrentLang]; ?></label>
                            <select name="pg_dist" id="pg_dist" data-rel="chosen" class="col-md-12" >
                                <option value=""><?php echo $aPage['tg15'][$sCurrentLang]; ?></option>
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
                            <label for="pg_on_id"><?php echo $aPage['tg3'][$sCurrentLang]; ?></label>
                            <?php if (!empty($sSelectedPoliceStation) && $sSelectedPoliceStation != '') { 
                                ?>
                                    <select name="pg_on_id" id="pg_on_id" data-rel="chosen" class="col-md-12" >    
                                <?php
                            } else {?>
                            <select name="pg_on_id" id="pg_on_id" data-rel="chosen" class="col-md-12" >
                                <?php } ?>
                                <option value=""><?php echo $aPage['tg16'][$sCurrentLang]; ?></option>
                                <?php
                                foreach ( $aPoliceStation as $aRow) {
                                    if ($aRow['on_id'] == $sSelectedPoliceStation) {
                                        ?>
                                        <option value="<?php echo $aRow['on_id']; ?>" selected><?php echo ($sCurrentLang == 'en-US') ? $aRow['on_name'] : $aRow['on_name_mr']; ?></option>
                                        <?php
                                    } else {
                                        ?>
                                        <option value="<?php echo $aRow['on_id']; ?>"><?php echo ($sCurrentLang == 'en-US') ? $aRow['on_name'] : $aRow['on_name_mr']; ?></option>
                                        <?php
                                    }
                                } ?>
                            </select>
                        </div>
                        
                        <div class="form-group col-md-4">
                            <label for="pg_rec_last_month"><?php echo $aPage['tg4'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="pg_rec_last_month" name="pg_rec_last_month" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="pg_pend"><?php echo $aPage['tg5'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="pg_pend" name="pg_pend" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="pg_total_rec_till_last_month"><?php echo $aPage['tg6'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="pg_total_rec_till_last_month" name="pg_total_rec_till_last_month" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="pg_total_op_till_last_month"><?php echo $aPage['tg7'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="pg_total_op_till_last_month" name="pg_total_op_till_last_month" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="pg_pend_last_ft"><?php echo $aPage['tg8'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="pg_pend_last_ft" name="pg_pend_last_ft" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="pg_pend_last_month"><?php echo $aPage['tg9'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="pg_pend_last_month" name="pg_pend_last_month" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="pg_per_last_month"><?php echo $aPage['tg10'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="pg_per_last_month" name="pg_per_last_month" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="pg_rec_cur_month"><?php echo $aPage['tg11'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="pg_rec_cur_month" name="pg_rec_cur_month" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="pg_op_cur_month"><?php echo $aPage['tg12'][$sCurrentLang]; ?></label>
                            <input type="text" class="form-control" id="pg_op_cur_month" name="pg_op_cur_month" placeholder="">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="pg_reg_date"><?php echo $aPage['tg13'][$sCurrentLang]; ?></label>
                            <input type="date" class="form-control" id="pg_reg_date" name="pg_reg_date" placeholder="">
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