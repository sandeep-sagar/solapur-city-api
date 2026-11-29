<?php
require_once 'config.php';

$sMessage = (isset($_COOKIE['msg']) && !empty($_COOKIE['msg'])) ? base64_decode($_COOKIE['msg']) : '';
$oMessage = json_decode($sMessage);
setcookie('msg', '', time() - 3600);
unset($_COOKIE['msg']);
$aErrorMessage = array();
if(isset($oMessage) && !empty($oMessage)) {
    $aEr = explode('#', $oMessage->msg);
    foreach($aEr as $sIndex => $sKey) {
        if (isset($sKey) && !empty($sKey)) {
            $aErrorMessage[$sIndex] = ERROR_MESSAGE[$sKey];
        }
    } 
}
?>