<?php
if (isset($_SERVER['HTTP_AUTH_TOKEN']) && !empty($_SERVER['HTTP_AUTH_TOKEN']) && $_SERVER['HTTP_AUTH_TOKEN'] == '7e4f9a2d1c3b8g5h6j0k2m4n7p9q1r') {
} else {
    header("Location: error.php");
    exit;
}
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
//echo "<pre/>";
//print_r($_SESSION);
require_once 'common_header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="utf-8">
    <title>API Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Criminal Analysis">
    <meta name="author" content="Sandeep Sagar">

    <!-- The styles -->
    <link id="bs-css" href="css/bootstrap-cerulean.min.css" rel="stylesheet">

    <link href="css/charisma-app.css" rel="stylesheet">
    <link href='bower_components/fullcalendar/dist/fullcalendar.css' rel='stylesheet'>
    <link href='bower_components/fullcalendar/dist/fullcalendar.print.css' rel='stylesheet' media='print'>
    <link href='bower_components/chosen/chosen.min.css' rel='stylesheet'>
    <link href='bower_components/colorbox/example3/colorbox.css' rel='stylesheet'>
    <link href='bower_components/responsive-tables/responsive-tables.css' rel='stylesheet'>
    <link href='bower_components/bootstrap-tour/build/css/bootstrap-tour.min.css' rel='stylesheet'>
    <link href='css/jquery.noty.css' rel='stylesheet'>
    <link href='css/noty_theme_default.css' rel='stylesheet'>
    <link href='css/elfinder.min.css' rel='stylesheet'>
    <link href='css/elfinder.theme.css' rel='stylesheet'>
    <link href='css/jquery.iphone.toggle.css' rel='stylesheet'>
    <link href='css/uploadify.css' rel='stylesheet'>
    <link href='css/animate.min.css' rel='stylesheet'>

    <!-- jQuery -->
    <script src="bower_components/jquery/jquery.min.js"></script>

    <!-- The HTML5 shim, for IE6-8 support of HTML5 elements -->
    <!--[if lt IE 9]>
    <script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
    <![endif]-->

    <!-- The fav icon -->
    <link rel="shortcut icon" href="img/nlogo.png">

</head>

<body>
    <!-- topbar starts -->
    <div class="navbar navbar-default" role="navigation">

        <div class="navbar-inner">
            <button type="button" class="navbar-toggle pull-left animated flip">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="index.html">
                <img alt="Charisma Logo" src="img/nlogo.png" class="hidden-xs"/>
                <span>API Dashboard - CM Dashboard</span>
            </a>

            <!-- user dropdown starts -->
            <div class="btn-group pull-right">
                <button class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                    <i class="glyphicon glyphicon-user"></i><span class="hidden-sm hidden-xs"> admin</span>
                    <span class="caret"></span>
                </button>
                <ul class="dropdown-menu">
                    <li><a href="#"><?php echo $_SESSION['user_name'][$sCurrentLang]; ?></a></li>
                    <li class="divider"></li>
                    <li><a href="Logout.php">Logout</a></li>
                </ul>
            </div>
            <!-- user dropdown ends -->

            <!-- theme selector starts -->
             <!--
            <div class="btn-group pull-right theme-container animated tada">
                <button class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                    <i class="glyphicon glyphicon-tint"></i><span
                        class="hidden-sm hidden-xs"> Change Theme / Skin</span>
                    <span class="caret"></span>
                </button>
                <ul class="dropdown-menu" id="themes">
                    <li><a data-value="classic" href="#"><i class="whitespace"></i> Option 1</a></li>
                    <li><a data-value="cerulean" href="#"><i class="whitespace"></i> Option 2</a></li>
                    <li><a data-value="cyborg" href="#"><i class="whitespace"></i> Option 3</a></li>
                    <li><a data-value="simplex" href="#"><i class="whitespace"></i> Option 4</a></li>
                    <li><a data-value="darkly" href="#"><i class="whitespace"></i> Option 5</a></li>
                    <li><a data-value="lumen" href="#"><i class="whitespace"></i> Option 6</a></li>
                    <li><a data-value="slate" href="#"><i class="whitespace"></i> Option 7</a></li>
                    <li><a data-value="spacelab" href="#"><i class="whitespace"></i> Option 8</a></li>
                    <li><a data-value="united" href="#"><i class="whitespace"></i> Option 9</a></li>
                </ul>
            </div>
            -->
            <!-- theme selector ends -->

            <!-- Language selector starts -->
            <div class="btn-group pull-right theme-container animated tada">
                <button class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                    <i class="glyphicon glyphicon-refresh"></i><span
                        class="hidden-sm hidden-xs"> Change Language</span>
                    <span class="caret"></span>
                </button>
                <ul class="dropdown-menu" id="language-change">
                    <li><a data-value="en-US" href="#"><i class="whitespace"></i> English</a></li>
                    <li><a data-value="mr-IN" href="#"><i class="whitespace"></i> मराठी</a></li>
                </ul>
            </div>
            <!-- theme selector ends -->

        </div>
    </div>
    <!-- topbar ends -->
<div class="ch-container">
    <div class="row">

        <!-- left menu starts -->
        <div class="col-sm-2 col-lg-2">
            <div class="sidebar-nav">
                <div class="nav-canvas">
                    <div class="nav-sm nav nav-stacked">
                    </div>
                    <ul class="nav nav-pills nav-stacked main-menu">
                        <li><a class="ajax-link" href="index.php"><i class="glyphicon glyphicon-home"></i><span> Dashboard</span></a></li>
                        <li class="accordion">
                            <a href="#"><i class="glyphicon"></i><span> Crime Statistic </span></a>
                            <ul class="nav nav-pills nav-stacked">
                                <li><a class="ajax-link" href="add_record_crime_statistic.php"><i class="glyphicon glyphicon-plus-sign"></i><span> Add Crime Statistic </span></a></li>
                                <li><a class="ajax-link" href="master_data_crime_statistic.php"><i class="glyphicon glyphicon-list"></i><span> Master Data</span></a></li>
                            </ul>
                        </li>
                        <li class="accordion">
                            <a href="#"><i class="glyphicon"></i><span> Crime Details </span></a>
                            <ul class="nav nav-pills nav-stacked">
                                <li><a class="ajax-link" href="add_record_crime_detail.php"><i class="glyphicon glyphicon-plus-sign"></i><span> Add Crime Details </span></a></li>
                                <li><a class="ajax-link" href="master_data_crime_detail.php"><i class="glyphicon glyphicon-list"></i><span> Master Data</span></a></li>
                            </ul>
                        </li>
                        <li class="accordion">
                            <a href="#"><i class="glyphicon "></i><span> Missing </span></a>
                            <ul class="nav nav-pills nav-stacked">
                                <li><a class="ajax-link" href="add_record_missing.php"><i class="glyphicon glyphicon-plus-sign"></i><span> Add Missing </span></a></li>
                                <li><a class="ajax-link" href="master_data_missing.php"><i class="glyphicon glyphicon-list-alt"></i><span> Master Data</span></a></li>
                            </ul>
                        </li>
                        <li class="accordion">
                            <a href="#"><i class="glyphicon "></i><span> Death </span></a>
                            <ul class="nav nav-pills nav-stacked">
                                <li><a class="ajax-link" href="add_record_death.php"><i class="glyphicon glyphicon-plus-sign"></i><span> Add Death </span></a></li>
                                <li><a class="ajax-link" href="master_data_death.php"><i class="glyphicon glyphicon-list-alt"></i><span> Master Data</span></a></li>
                            </ul>
                        </li>
                        <li class="accordion">
                            <a href="#"><i class="glyphicon "></i><span> Yesterday's Arrest </span></a>
                            <ul class="nav nav-pills nav-stacked">
                                <li><a class="ajax-link" href="add_record_yesterday_arrest.php"><i class="glyphicon glyphicon-plus-sign"></i><span> Add Yesterday's Arrest </span></a></li>
                                <li><a class="ajax-link" href="master_data_yesterday_arrest.php"><i class="glyphicon glyphicon-list-alt"></i><span>  Master Data</span></a></li>
                            </ul>
                        </li>
                        <li class="accordion">
                            <a href="#"><i class="glyphicon "></i><span> Jail Release </span></a>
                            <ul class="nav nav-pills nav-stacked">
                                <li><a class="ajax-link" href="add_record_jail_release.php"><i class="glyphicon glyphicon-plus-sign"></i><span> Add Jail Release </span></a></li>
                                <li><a class="ajax-link" href="master_data_jail_release.php"><i class="glyphicon glyphicon-list-alt"></i><span> Master Data</span></a></li>
                            </ul>
                        </li>
                        <li class="accordion">
                            <a href="#"><i class="glyphicon "></i><span> JMFC Court </span></a>
                            <ul class="nav nav-pills nav-stacked">
                                <li><a class="ajax-link" href="add_record_jmfc_court.php"><i class="glyphicon glyphicon-plus-sign"></i><span> Add JMFC Court Record </span></a></li>
                                <li><a class="ajax-link" href="master_data_jmfc_court.php"><i class="glyphicon glyphicon-list-alt"></i><span>  Master Data</span></a></li>
                            </ul>
                        </li>
                        <li class="accordion">
                            <a href="#"><i class="glyphicon "></i><span> Session Court </span></a>
                            <ul class="nav nav-pills nav-stacked">
                                <li><a class="ajax-link" href="add_record_session_court.php"><i class="glyphicon glyphicon-plus-sign"></i><span> Add Session Court Record </span></a></li>
                                <li><a class="ajax-link" href="master_data_session_court.php"><i class="glyphicon glyphicon-list-alt"></i><span> Master Data</span></a></li>
                            </ul>
                        </li>
                        <li class="accordion">
                            <a href="#"><i class="glyphicon "></i><span> Juvenile Court </span></a>
                            <ul class="nav nav-pills nav-stacked">
                                <li><a class="ajax-link" href="add_record_juvenile_court.php"><i class="glyphicon glyphicon-plus-sign"></i><span> Add Juvenile Court Record </span></a></li>
                                <li><a class="ajax-link" href="master_data_juvenile_court.php"><i class="glyphicon glyphicon-list-alt"></i><span>  Master Data</span></a></li>
                           </ul>
                        </li>
                        <li class="accordion">
                            <a href="#"><i class="glyphicon "></i><span> Summons Status </span></a>
                            <ul class="nav nav-pills nav-stacked">
                                <li><a class="ajax-link" href="add_record_summons_status.php"><i class="glyphicon glyphicon-plus-sign"></i><span> Add Summons Status Record </span></a></li>
                                <li><a class="ajax-link" href="master_data_summons_status.php"><i class="glyphicon glyphicon-list-alt"></i><span> Master Data</span></a></li>
                            </ul>
                        </li>
                        <li class="accordion">
                            <a href="#"><i class="glyphicon "></i><span> Warrant Status </span></a>
                            <ul class="nav nav-pills nav-stacked">
                                <li><a class="ajax-link" href="add_record_warrant_status.php"><i class="glyphicon glyphicon-plus-sign"></i><span> Add Warrant Status Record </span></a></li>
                                <li><a class="ajax-link" href="master_data_warrant_status.php"><i class="glyphicon glyphicon-list-alt"></i><span>  Master Data</span></a></li>
                            </ul>
                        </li>
                        
                        <li class="accordion">
                            <a href="#"><i class="glyphicon "></i><span> Traffic Information </span></a>
                            <ul class="nav nav-pills nav-stacked">
                                <li><a class="ajax-link" href="add_record_traffic_info.php"><i class="glyphicon glyphicon-plus-sign"></i><span> Add Complaints Application Record </span></a></li>
                                <li><a class="ajax-link" href="master_data_traffic_info.php"><i class="glyphicon glyphicon-list-alt"></i><span>Master Data</span></a></li>
                            </ul>
                        </li>
                        
                        <li class="accordion">
                            <a href="#"><i class="glyphicon "></i><span> Complaints Application </span></a>
                            <ul class="nav nav-pills nav-stacked">
                                <li><a class="ajax-link" href="add_record_complaints_application.php"><i class="glyphicon glyphicon-plus-sign"></i><span> Add Complaints Application Record </span></a></li>
                                <li><a class="ajax-link" href="master_data_complaints_application.php"><i class="glyphicon glyphicon-list-alt"></i><span>Master Data</span></a></li>
                            </ul>
                        </li>
                        <li class="accordion">
                            <a href="#"><i class="glyphicon "></i><span> Passport Application </span></a>
                            <ul class="nav nav-pills nav-stacked">
                                <li><a class="ajax-link" href="add_record_passport_application.php"><i class="glyphicon glyphicon-plus-sign"></i><span> Add Passport Application Record</span></a></li>
                                <li><a class="ajax-link" href="master_data_passport_application.php"><i class="glyphicon glyphicon-list-alt"></i><span> Master Data</span></a></li>
                            </ul>
                        </li>
                        <li class="accordion">
                            <a href="#"><i class="glyphicon "></i><span> Character Verification </span></a>
                            <ul class="nav nav-pills nav-stacked">
                                <li><a class="ajax-link" href="add_record_character_verification.php"><i class="glyphicon glyphicon-plus-sign"></i><span> Add Character Verification Record</span></a></li>
                                <li><a class="ajax-link" href="add_record_character_verification_notified.php"><i class="glyphicon glyphicon-plus-sign"></i><span> Add Character Verification Notified Services</span></a></li>
                                <li><a class="ajax-link" href="master_data_character_verification.php"><i class="glyphicon glyphicon-list-alt"></i><span> Master Data</span></a></li>
                                <li><a class="ajax-link" href="master_data_character_verification_notified.php"><i class="glyphicon glyphicon-list-alt"></i><span> Master Data Notified Service</span></a></li>
                            </ul>
                        </li>
                        <li class="accordion">
                            <a href="#"><i class="glyphicon "></i><span> Aaple Sarkar 2.0 Complaint Resolution </span></a>
                            <ul class="nav nav-pills nav-stacked">
                                <li><a class="ajax-link" href="add_record_apale_sarkar_complaint.php"><i class="glyphicon glyphicon-plus-sign"></i><span> Add Aaple Sarkar 2.0 Complaint Record</span></a></li>
                                <li><a class="ajax-link" href="master_data_apale_sarkar_complaint.php"><i class="glyphicon glyphicon-list-alt"></i><span> Master Data</span></a></li>
                            </ul>
                        </li>
                        <li class="accordion">
                            <a href="#"><i class="glyphicon "></i><span> P.G. Portal </span></a>
                            <ul class="nav nav-pills nav-stacked">
                                <li><a class="ajax-link" href="add_record_pg_portal.php"><i class="glyphicon glyphicon-plus-sign"></i><span> Add P.G. Portal Record</span></a></li>
                                <li><a class="ajax-link" href="master_data_pg_portal.php"><i class="glyphicon glyphicon-list-alt"></i><span> Master Data</span></a></li>
                            </ul>
                        </li>
                        <li class="accordion">
                            <a href="#"><i class="glyphicon "></i><span> RTI </span></a>
                            <ul class="nav nav-pills nav-stacked">
                                <li><a class="ajax-link" href="add_record_rti.php"><i class="glyphicon glyphicon-plus-sign"></i><span> Add RTI Record</span></a></li>
                                <li><a class="ajax-link" href="master_data_rti.php"><i class="glyphicon glyphicon-list-alt"></i><span> Master Data</span></a></li>
                            </ul>
                        </li>
                        <li class="accordion">
                            <a href="#"><i class="glyphicon "></i><span> ITSSO </span></a>
                            <ul class="nav nav-pills nav-stacked">
                                <li><a class="ajax-link" href="add_record_itsso.php"><i class="glyphicon glyphicon-plus-sign"></i><span> Add ITSSO Record</span></a></li>
                                <li><a class="ajax-link" href="master_data_itsso.php"><i class="glyphicon glyphicon-list-alt"></i><span> Master Data</span></a></li>
                            </ul>
                        </li>
                        <li class="accordion">
                            <a href="#"><i class="glyphicon "></i><span> Probable Events </span></a>
                            <ul class="nav nav-pills nav-stacked">
                                <li><a class="ajax-link" href="add_record_probable_event.php"><i class="glyphicon glyphicon-plus-sign"></i><span> Add Probable Events</span></a></li>
                                <li><a class="ajax-link" href="master_data_probable_event.php"><i class="glyphicon glyphicon-list-alt"></i><span> Master Data</span></a></li>
                            </ul>
                        </li>
                        
                    </ul>
                </div>
            </div>
        </div>
        <!--/span-->
        <!-- left menu ends -->

        <noscript>
            <div class="alert alert-block col-md-12">
                <h4 class="alert-heading">Warning!</h4>

                <p>You need to have <a href="http://en.wikipedia.org/wiki/JavaScript" target="_blank">JavaScript</a>
                    enabled to use this site.</p>
            </div>
        </noscript>
        <div id="content" class="col-lg-10 col-sm-10 ">