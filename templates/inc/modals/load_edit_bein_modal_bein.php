
<div class="modal-header">
    <h5 class="modal-title">Modifier Bein Sport <?php echo $nom_fr; ?></h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true"><i class="fal fa-times"></i></span>
    </button>
</div>

<div class="modal-body">
    <input type="hidden" name="idm_comptes_id" id="idm_comptes_id" value="<?php echo $_SESSION['staplus_id_user_TrollRustPlayerNamedThreven']; ?>">
     <input type="hidden" name="id" id="id" value="<?php echo $id; ?>">
    <div class="form-group">
        <label class="form-label" for="libelle" required="">beIN SPORTS</label>
        <input type="text" id="libelle" name="libelle" class="form-control" value="<?php echo $nom_fr; ?>">
    </div>
	
	 <div class="form-group">
        <label class="form-label" for="libelle" required="">Mantant</label>
        <input type="text" id="price" name="price" class="form-control" value="<?php echo $price; ?>">
    </div>
	
	 <div class="form-group">
        <label class="form-label" for="libelle" required="">Commision%</label>
        <input type="text" id="commision" name="commision" class="form-control" value="<?php echo $commision; ?>">
    </div>  
</div>

<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
    <button type="button" onclick="edit_bein_bein()" class="btn btn-primary">Enregistrer</button>
</div>




