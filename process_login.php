<?php
session_start();
require_once 'config.php';
require_once 'common-db-function.php';
//echo "<pre/>";print_r($_REQUEST);

if ($_REQUEST['username'] !== '' && $_REQUEST['username'] !== null && $_REQUEST['password'] !== '' && $_REQUEST['password'] !== null) {
    $sUserID = trim($_REQUEST['username']);
    $dbConnect = new commonDbFunction();
    echo "<pre/> User I D = ";$sUserID;
    $sReturnInsert = $dbConnect->getUser($sUserID);
    //echo "<pre/>";print_r($sReturnInsert);exit;
    if ($sReturnInsert['status']) {
        if (isset($sReturnInsert['user']) && !empty($sReturnInsert['user']) && sizeof($sReturnInsert['user'])> 0 ) {
            $sPass = md5($_REQUEST['password']);
            //echo " Password = " . $sPass;
            if ($sPass == $sReturnInsert['user'][0]['u_pass']) {
                //$aMsg['status'] = 'success';
                //$aMsg['msg'] .= '#U_E1';
                $_SESSION['user_id'] = $sReturnInsert['user'][0]['u_id'];
                $_SESSION['user_name']['en-US'] = $sReturnInsert['user'][0]['u_name'];
                $_SESSION['user_name']['mr-IN'] = $sReturnInsert['user'][0]['u_name_mr'];
                $_SESSION['user_state'] = $sReturnInsert['user'][0]['u_state'];
                $_SESSION['user_dist'] = $sReturnInsert['user'][0]['u_dist'];
                $_SESSION['user_ps'] = $sReturnInsert['user'][0]['u_ps'];
                //setcookie("msg", base64_encode(json_encode($aMsg)));
                header("Location: " .BASE_URL. "/index.php");
                die();
            } else {
                $aMsg['status'] = 'error';
                $aMsg['msg'] .= '#U_E2';
                setcookie("msg", base64_encode(json_encode($aMsg)));
                header("Location: " .BASE_URL. "/login.php");
                die();
            }
        } else {
            echo "<pre/>";print_r($sReturnInsert);
            $aMsg['status'] = 'error';
            $aMsg['msg'] .= '#U_E3';
            setcookie("msg", base64_encode(json_encode($aMsg)));
            header("Location: " .BASE_URL. "/login.php");
            die();
        }
    } else {
        $aMsg['status'] = 'error';
        $aMsg['msg'] .= '#U_E4';
        setcookie("msg", base64_encode(json_encode($aMsg)));
        header("Location: " .BASE_URL. "/login.php");
        die();
    }

} else {
    $bError = true;
    $aMsg['status'] = 'error';
    $aMsg['msg'] .= '#U_E5';
    setcookie("msg", base64_encode(json_encode($aMsg)));
    header("Location: " .BASE_URL. "/login.php");
    die();
}



?>