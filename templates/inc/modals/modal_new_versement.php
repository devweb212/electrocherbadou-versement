<?php

$banques = ajax_getall_banques_active();

?>
<div class="modal-header">
    <h5 class="modal-title">Nouveau Versement</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true"><i class="fal fa-times"></i></span>
    </button>
</div>
<div class="modal-body">
    <input type="hidden" name="idm_comptes_id" id="idm_comptes_id" value="<?php echo $_SESSION['staplus_id_user_TrollRustPlayerNamedThreven']; ?>">
    <div class="form-group">
        <label class="form-label" for="espace_service" >Espace service</label>
        <input type="text" id="espace_service" class="form-control" readonly="" value="<?php echo $_SESSION['staplus_id_user_type_RustPlayerUnderwaterLabsLastUpdateThreven']; ?>">
    </div>
    <div class="form-group">
        <select class="select2 form-control w-100" id="id_banque">
            <optgroup label="Banques">
                <?php  while($row=$banques->fetch()) { ?>
                    <option value="<?php echo $row['id_banque']; ?>"><?php echo $row['libelle']; ?></option>
                <?php } ?>
            </optgroup>
        </select>
    </div>
    <div class="form-group">
        <label class="form-label" for="ref" required="">Référence</label>
        <input type="text" id="ref" class="form-control">
    </div>
    <div class="form-group">
        <label class="form-label" for="single-default">
            Atachement (scan reçu)
        </label>
        <input type="file" id="file" name="file" class="form-control-file"  accept=".pdf, .jpg, .jpeg, .png">
    </div>
    <div class="form-group">
        <label class="col-form-label form-label text-lg-right" for="date">Date Versement</label>
        <input type="text" class="form-control" id="date" readonly placeholder="Select date">
    </div>
    <div class="form-group">
        <label class="form-label" for="Montant" required="">Montant</label>
        <input type="text" id="Montant" class="form-control">
    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
    <button type="button" onclick="uploader_le_fichier()" class="btn btn-primary">Enregistrer</button>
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

