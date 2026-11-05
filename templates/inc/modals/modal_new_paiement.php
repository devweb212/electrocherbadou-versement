<?php

$operateurs = ajax_getall_idm_catp();

?>
<div class="modal-header">
    <h5 class="modal-title">Nouveau Paiement</h5>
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
			 <?php while($row=$operateurs->fetch()) { ?> 
			
			 
			 <option value="<?php echo $row['id']; ?>"><?php echo $row['nom_fr']; ?></option>
			 
			 <?php } ?> 
			 </optgroup>

        </select>
    </div>

    <div class="Orange invisible">
	    <div class="form-group">
	    	<label class="form-label">Type Paiement</label><br>
	        <div class="custom-control custom-radio custom-control-inline">
	            <input type="radio" selected="1" value="1051" class="custom-control-input radiosOrange" id="defaultInline1Radio" name="radiosOrange" checked="">
	            <label class="custom-control-label" for="defaultInline1Radio">Orange Particuliers</label>
	        </div>
	        <div class="custom-control custom-radio custom-control-inline">
	            <input type="radio" value="2051" class="custom-control-input radiosOrange" id="defaultInline2Radio" name="radiosOrange">
	            <label class="custom-control-label" for="defaultInline2Radio">Orange Entreprise</label>
	        </div>
	        <div class="custom-control custom-radio custom-control-inline">
	            <input type="radio" value="3051" class="custom-control-input radiosOrange" id="defaultInline3Radio" name="radiosOrange">
	            <label class="custom-control-label" for="defaultInline3Radio">Paiement Particuliers par CIN ou autre</label>
	        </div>
	    </div>

	    <div class="form-group invisible 1051">
	    	<label class="form-label" for="numero_de_ligne_orange" required="">Numero de ligne</label>
        	<input type="text" id="numero_de_ligne_orange" class="form-control">
	    </div>

	    <div class="form-group invisible 2051">
	    	<label class="form-label" for="rc_orange" required="">RC</label>
        	<input type="text" id="rc_orange" class="form-control">
	    </div>

	    <div class="form-group invisible 3051">
	    	<label class="form-label" for="type_de_piece_orange" >Type de Piece</label>
	        <select class="select2 form-control w-100" id="type_de_piece_orange">
	            <optgroup label="Merci de choisire le type de piece">
	            		<option value="0">...</option>
	                    <option value="1003051">Numéro CIN</option>
	                    <option value="2003051">Numéro Carte Séjour</option>
	                    <option value="3003051">Numéro Passeport</option>
	            </optgroup>
	        </select>
    	</div>

		<div class="form-group invisible 1003051">
	    	<label class="form-label" for="numero_cin_orange" required="">Numéro CIN</label>
        	<input type="text" id="numero_cin_orange" class="form-control">
	    </div>

		<div class="form-group invisible 2003051">
	    	<label class="form-label" for="numero_carte_sejour_orange" required="">Numéro Carte Séjour</label>
        	<input type="text" id="numero_carte_sejour_orange" class="form-control">
	    </div>

		<div class="form-group invisible 3003051">
	    	<label class="form-label" for="numero_passeport_orange" required="">Numéro Passeport</label>
        	<input type="text" id="numero_passeport_orange" class="form-control">
	    </div>

	</div>

	<div class="INWI invisible">
	    <div class="form-group">
	    	<label class="form-label" for="numero_de_ligne_inwi" required="">Numero de ligne</label>
        	<input type="text" id="numero_de_ligne_inwi" class="form-control">
	    </div>
	</div>

	<div class="IAM invisible">
	    <div class="form-group">
	    	<label class="form-label">Type Operation</label><br>
	        <div class="custom-control custom-radio custom-control-inline">
	            <input type="radio" value="5551" class="custom-control-input radiosIAM" id="defaultInline4Radio" name="radiosIAM" checked="">
	            <label class="custom-control-label" for="defaultInline4Radio">IAM Fixe</label>
	        </div>
	        <div class="custom-control custom-radio custom-control-inline">
	            <input type="radio" value="5552" class="custom-control-input radiosIAM" id="defaultInline5Radio" name="radiosIAM">
	            <label class="custom-control-label" for="defaultInline5Radio">IAM Mobile</label>
	        </div>
	        <div class="custom-control custom-radio custom-control-inline">
	            <input type="radio" value="5553" class="custom-control-input radiosIAM" id="defaultInline6Radio" name="radiosIAM">
	            <label class="custom-control-label" for="defaultInline6Radio">IAM Internet</label>
	        </div>
	    </div>

	    <div class="form-group invisible 5551">
	    	<label class="form-label" for="numero_de_telephone_fix_iam" required="">Numéro de téléphone fix</label>
        	<input type="text" id="numero_de_telephone_fix_iam" class="form-control">
	    </div>

	    <div class="form-group invisible 5552">
	    	<label class="form-label" for="numero_de_telephone_mobile_iam" required="">Numéro de téléphone mobile</label>
        	<input type="text" id="numero_de_telephone_mobile_iam" class="form-control">
	    </div>

	    <div class="form-group invisible 5553">
	    	<label class="form-label" for="identifiant_de_paiement_iam" required="">Identifiant de paiement</label>
        	<input type="text" id="identifiant_de_paiement_iam" class="form-control">
	    </div>






	    <div class="form-group invisible 555fidelio">
	    	<label class="form-label" for="code_fidelio_iam" required="">Code fidelio</label>
        	<input type="text" id="code_fidelio_iam" value="1111" class="form-control">
	    </div>





	</div>










    <div class="form-group">
        <label class="col-form-label form-label text-lg-right" for="date">Date Paiement</label>
        <input type="text" class="form-control" id="date" readonly placeholder="Select date">
    </div>
	
	 <div class="form-group">
        <label class="col-form-label form-label text-lg-right" for="date">Mois de Facture</label>
        <input type="text" class="form-control" id="datee" readonly placeholder="Select date">
    </div>
	
    <div class="form-group">
        <label class="form-label" for="Montant" required="">Montant</label>
        <input type="text" id="Montant" class="form-control">
    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
    <button type="button" onclick="enregistrer_paiement()" class="btn btn-primary">Enregistrer</button>
</div>

<script type="text/javascript">
    $('#date').datepicker(
                    {
                        todayHighlight: true,
                        orientation: "bottom left",
                        templates: controls,
                        format: 'yyyy-mm-dd'
                    });
				 $('#datee').datepicker({
					todayHighlight: true,
					orientation: "bottom left",
					format: 'yyyy-mm',  // Format Année-Mois
					minViewMode: 1,      // Désactiver la sélection des jours
					autoclose: true      // Fermer automatiquement après sélection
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
