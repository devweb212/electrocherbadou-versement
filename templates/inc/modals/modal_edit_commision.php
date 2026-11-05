
<div class="modal-header">
    <h5 class="modal-title">Modifier Commision <?php echo $nom_fr; ?></h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true"><i class="fal fa-times"></i></span>
    </button>
</div>
<div class="modal-body">
    <input type="hidden" name="id" id="id" value="<?php echo $id; ?>">
    
    <div class="form-group">
        <label class="form-label" for="commision" required="">Nouveau commision</label>
        <input type="text" id="commision" class="form-control">
    </div>
    
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
    <button type="button" onclick="edit_commision()" class="btn btn-primary">Enregistrer</button>
</div>


