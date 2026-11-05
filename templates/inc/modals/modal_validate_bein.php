            <div class="modal-header">
                <h5 class="modal-title">Validation Paiement N° : <?php echo $id_fichier; ?> de <?php echo $post_user; ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><i class="fal fa-times"></i></span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="id_paiement" name="id_paiement" value="<?php echo $id_fichier; ?>">
                
                <div class="form-group">
                    <label for="operateur">Bein Sport</label>
                    <input type="text" id="operateur" value="<?php echo $beinsport; ?>" class="form-control" readonly>
                </div>
          
                <div class="form-group">
                    <label for="montant">Montant</label>
                    <input type="number" id="montant" value="<?php echo $montant; ?>" readonly class="form-control">
                </div>
                <div class="form-group">
                    <label for="commission">Commission (DHS)</label>					
                    <input type="text" id="commission" class="form-control" value="<?php echo $commission; ?>"> <!-- Default Commission -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                <button type="button" onclick="ajax_validate_bein()" class="btn btn-primary">Valider</button>
            </div>
