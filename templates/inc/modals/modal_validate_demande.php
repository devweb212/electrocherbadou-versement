
<div class="modal-header">
    <h5 class="modal-title">Validation Demande <?php echo $ref; ?></h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true"><i class="fal fa-times"></i></span>
    </button>
</div>
<div class="modal-body">
    <input type="hidden" name="idm_comptes_id" id="idm_comptes_id" value="<?php echo $_SESSION['staplus_id_user_TrollRustPlayerNamedThreven']; ?>">
    <input type="hidden" name="id" id="id" value="<?php echo $id; ?>">
    
    <div class="form-group">
        <label class="form-label" for="Montant" required="">Merci de confirmer le montant du forfait Total en DH</label>
        <input type="number" id="Montant" name="Montant" class="form-control">
    </div>

    <div class="form-group">
        <label class="form-label" for="commission" required="">Commission actuelle en %</label>
        <input type="text" id="commission" name="commission" readonly="" value="<?php echo $commission; ?>" class="form-control">
    </div>

    <div class="form-group">
        <label class="form-label" for="calcul" required="">Calcul</label>
        <input type="number" id="calcul" name="calcul" class="form-control">
    </div>
    
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
    <button type="button" onclick="ajax_validate_demande()" class="btn btn-primary">Enregistrer</button>
</div>


<script type="text/javascript">

    $("#Montant").on("change paste keyup", function() {
       if( $("#Montant").val()<1 ) {
            $("#commission").val(0);
       }else{
            $("#calcul").val(($("#Montant").val()*$("#commission").val())/100);
       }
    }); 

    $("#calcul").on("change paste keyup", function() {
        if( $("#Montant").val()<1 ) {
            $("#commission").val(0);
        }else{
            $("#commission").val(($("#calcul").val()*100)/$("#Montant").val());
        }
    }); 
</script>