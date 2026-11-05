<?php

$operateurs = ajax_getall_idm_catd();

?>
<div class="modal-header">
    <h5 class="modal-title">Nouveau Dealer</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true"><i class="fal fa-times"></i></span>
    </button>
</div>
<div class="modal-body">
    <input type="hidden" name="idm_comptes_id" id="idm_comptes_id" value="<?php echo $_SESSION['staplus_id_user_TrollRustPlayerNamedThreven']; ?>">
    <input type="hidden" name="get_mon_solde" id="get_mon_solde" value="<?php echo get_mon_solde(); ?>">
    <!--
    <div class="form-group">
        <label class="form-label" for="espace_service" >Espace service : <?php echo $_SESSION['staplus_id_user_type_RustPlayerUnderwaterLabsLastUpdateThreven']; ?></label>
  
    </div>-->

    <div class="form-group">
    	<label class="form-label" for="operateur" >Operateur</label>
        <select class="select2 form-control w-100" id="operateur">
            <optgroup label="Operateurs">
             <option value="">Choisir opérateur</option> </div>
                <?php  while($row=$operateurs->fetch()) { ?>
                    <option value="<?php echo $row['id']; ?>"><?php echo $row['nom_fr']; ?></option>
                <?php } ?>
            </optgroup>
        </select>
    </div>

    <div class="Orange invisible">
	    

	  <div class="form-group">
	    	<label class="form-label" for="numero_de_ligne_orange" required="">Numéro de téléphone Orange</label>
        	<input type="text" id="numero_de_ligne_orange" class="form-control">
	    </div>

	</div>

	<div class="INWI invisible">
	    <div class="form-group">
	    	<label class="form-label" for="numero_de_ligne_inwi" required="">Numéro de téléphone INWI</label>
        	<input type="text" id="numero_de_ligne_inwi" class="form-control">
	    </div>
	</div>

	<div class="IAM invisible">
	   
	    <div class="form-group">
	    	<label class="form-label" for="numero_de_telephone_fix_iam" required="">Numéro de téléphone IAM</label>
        	<input type="text" id="numero_de_telephone_iam" class="form-control">
	    </div>


	</div>










    <div class="form-group">
        <label class="col-form-label form-label text-lg-right" for="date">Date Dealer</label>
        <input type="text" class="form-control" id="date" readonly placeholder="Select date">
    </div>
    <div class="form-group">
        <label class="form-label" for="Montant" required="">Montant</label>
        <input type="text" id="Montant" class="form-control">
    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
    <button type="button" onclick="enregistrer_dealer()" class="btn btn-primary">Enregistrer</button>
</div>

<script type="text/javascript">
    $('#date').datepicker(
                    {
                        todayHighlight: true,
                        orientation: "bottom left",
                        templates: controls,
                        format: 'yyyy-mm-dd'
                    });


</script>

<script type="text/javascript">



$("#operateur").change(function(){
    var Operateur = $('#operateur option:selected').val();

    if(this.value==1){
    	$(".Orange").removeClass('invisible');
    	$(".Orange").addClass("visible");
    	$(".INWI").addClass("invisible");
    	$(".IAM").addClass("invisible");
    	$(".INWI").removeClass("visible");
    	$(".IAM").removeClass("visible");
    }

    if(this.value==2){
    	$('.INWI').removeClass('invisible');
    	$(".INWI").addClass("visible");
    	$(".Orange").addClass("invisible");
    	$(".IAM").addClass("invisible");
    	$(".Orange").removeClass("visible");
    	$(".IAM").removeClass("visible");
    }

    if(this.value==3){
    	$('.IAM').removeClass('invisible');
    	$(".IAM").addClass("visible");
    	$(".INWI").addClass("invisible");
    	$(".Orange").addClass("invisible");
    	$(".INWI").removeClass("visible");
    	$(".Orange").removeClass("visible");
    }
});

var matchesIAM = document.querySelectorAll('.radiosIAM');
var selected_choice_IAM=0;

for (match in matchesIAM) {
  matchesIAM[match].onchange = function() {
  	

    if(this.value==5551){
    	selected_choice_IAM = "IAM Fixe";
    	$(".5551").removeClass("invisible");
    	$(".5551").addClass("visible");

    	$('.5552').removeClass('visible');
    	$(".5552").addClass("invisible");

    	$('.5553').removeClass('visible');
    	$(".5553").addClass("invisible");


    	$(".555fidelio").addClass("visible");
    	$(".555fidelio").removeClass("invisible");
    }

    if(this.value==5552){
    	$(".5552").removeClass("invisible");
    	$(".5552").addClass("visible");

    	$('.5551').removeClass('visible');
    	$(".5551").addClass("invisible");

    	$('.5553').removeClass('visible');
    	$(".5553").addClass("invisible");


    	$(".555fidelio").addClass("visible");
    	$(".555fidelio").removeClass("invisible");
    }

    if(this.value==5553){
    	selected_choice_IAM = "IAM Internet";
    	$(".5553").removeClass("invisible");
    	$(".5553").addClass("visible");

    	$('.5551').removeClass('visible');
    	$(".5551").addClass("invisible");

    	$('.5552').removeClass('visible');
    	$(".5552").addClass("invisible");


    	$(".555fidelio").addClass("invisible");
    	$(".555fidelio").removeClass("visible");

    }
  }
}








var matches = document.querySelectorAll('.radiosOrange');
var selected_choice_orange=0;
var radiosOrange = 0;

for (match in matches) {
  matches[match].onchange = function() {
	
	radiosOrange = this.value;
  	

    if(this.value==1051){
    	selected_choice_orange = "Orange Particuliers";
    	$(".1051").removeClass("invisible");
    	$(".1051").addClass("visible");

    	$('.2051').removeClass('visible');
    	$(".2051").addClass("invisible");

    	$('.3051').removeClass('visible');
    	$(".3051").addClass("invisible");


    	$(".2003051").addClass("invisible");
    	$(".3003051").addClass("invisible");
    	$(".1003051").addClass("invisible");
    	$(".2003051").removeClass("visible");
    	$(".3003051").removeClass("visible");
    	$(".1003051").removeClass("visible");
    }

    if(this.value==2051){
    	selected_choice_orange = "Orange Entreprise";
    	$('.1051').removeClass('visible');
    	$(".1051").addClass("invisible");


    	$(".2051").removeClass("invisible");
    	$(".2051").addClass("visible");

    	$('.3051').removeClass('visible');
    	$(".3051").addClass("invisible");


    	$(".2003051").addClass("invisible");
    	$(".3003051").addClass("invisible");
    	$(".1003051").addClass("invisible");
    	$(".2003051").removeClass("visible");
    	$(".3003051").removeClass("visible");
    	$(".1003051").removeClass("visible");
    }

    if(this.value==3051){
    	selected_choice_orange = "Paiement Particuliers par CIN ou autre";
    	$('.1051').removeClass('visible');
    	$(".1051").addClass("invisible");

    	$('.2051').removeClass('visible');
    	$(".2051").addClass("invisible");

    	$(".3051").removeClass("invisible");
    	$(".3051").addClass("visible");

    }
  }
}


$("#type_de_piece_orange").change(function(){
    var type_de_piece_orange = $('#type_de_piece_orange option:selected').val();
    if(this.value==1003051){
    	$('.1003051').removeClass('invisible');
    	$(".1003051").addClass("visible");
    	$(".2003051").addClass("invisible");
    	$(".3003051").addClass("invisible");
    	$(".2003051").removeClass("visible");
    	$(".3003051").removeClass("visible");
    }

    if(this.value==2003051){
    	$('.2003051').removeClass('invisible');
    	$(".2003051").addClass("visible");
    	$(".1003051").addClass("invisible");
    	$(".3003051").addClass("invisible");
    	$(".1003051").removeClass("visible");
    	$(".3003051").removeClass("visible");
    }

    if(this.value==3003051){
    	$('.3003051').removeClass('invisible');
    	$(".3003051").addClass("visible");
    	$(".2003051").addClass("invisible");
    	$(".1003051").addClass("invisible");
    	$(".2003051").removeClass("visible");
    	$(".1003051").removeClass("visible");
    }
});
</script>
<style>
.swal-overlay-on-top {
    z-index: 9999 !important; /* Plus élevé que ton modal */
}
.swal2-container.swal2-top-end.swal2-fade.swal2-shown {
    z-index: 99999999;
}
</style>