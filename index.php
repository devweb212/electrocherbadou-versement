<?php
session_start();
error_reporting(E_ALL);
ini_set("display_errors", 1); 
require_once('templates/inc/functions/functions.php');
if (is_login()) {
    header("Location: home.php");
}

// session_destroy();
$error=0;
 $message = "";
// $username = isset($_POST['username'])?$_POST['username']:"";
// $password = isset($_POST['password'])?$_POST['password']:"";
if (isset($_POST['password']) and isset($_POST['username'])) {
    if(login($_POST['username'],$_POST['password'])){
        header("Location: home.php");
    }else {
        require_once('templates/inc/partials/login.php');
        $error=1;
    }
}else {
    require_once('templates/inc/partials/login.php');
    $error=0;
}

?>

 <div class="modal modal-alert fade" id="example-modal-alert" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Alert de sécurité</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><i class="fal fa-times"></i></span>
                </button>
            </div>
            <div class="modal-body">
                Login ou mot de passe erroné...
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">OK</button>
                <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
            </div>
        </div>
    </div>
</div>
<?php if($error==1) { ?>
<script type="text/javascript">$('#example-modal-alert').modal('toggle');</script>
<?php } ?>