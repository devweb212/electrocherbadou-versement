<?php

$banques = ajax_getall_beinsport();

?>
<div class="modal-header">
    <h5 class="modal-title">Nouveau Bein sport</h5>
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
    <div class="form-group">    <input type="hidden" name="get_mon_solde" id="get_mon_solde" value="<?php echo get_mon_solde(); ?>">
        <select class="select2 form-control w-100" id="id_b">
            <optgroup label="Bein sport">
                <?php  while($row=$banques->fetch()) { ?><?php  if($row['statut']==1) { ?>
                    <option value="<?php echo $row['id_b']; ?>" data-price="<?php echo $row['price']; ?>"><?php echo $row['libelle']; ?> - <?php echo $row['price']; ?></option>
                <?php } ?>                <?php } ?>
            </optgroup>
        </select>
    </div>
    <div class="form-group">
        <label class="form-label" for="ref" required="">Référence</label>
        <input type="text" id="ref" class="form-control">
    </div>
    <div class="form-group">
        <label class="form-label" for="single-default">
            Atachement (scane)
        </label>
        <input type="file" id="file" name="file" class="form-control-file"  accept=".pdf, .jpg, .jpeg, .png">
    </div>
    <div class="form-group">
        <label class="col-form-label form-label text-lg-right" for="date">Date </label>
        <input type="text" class="form-control" id="date" readonly placeholder="Select date">
    </div>
   
        
<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
    <button type="button" onclick="uploader_le_fichier_bein()" class="btn btn-primary">Enregistrer</button>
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

