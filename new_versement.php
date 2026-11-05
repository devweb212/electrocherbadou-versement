<?php
    require_once('templates/inc/partials/header.php');
    require_once('templates/inc/partials/main.php');

    $allidm_comptes = ajax_getallidm_comptes();
?>

                           
		                            <div class="col-xl-12">
		                           <div id="panel-1" class="panel">
                                    <div class="panel-hdr">
                                        <h2>
                                            Versement <span class="fw-300"><i>Nouveau</i></span>
                                        </h2>
                                        <div class="panel-toolbar">
                                            <button class="btn btn-panel" data-action="panel-collapse" data-toggle="tooltip" data-offset="0,10" data-original-title="Collapse"></button>
                                            <button class="btn btn-panel" data-action="panel-fullscreen" data-toggle="tooltip" data-offset="0,10" data-original-title="Fullscreen"></button>
                                            <button class="btn btn-panel" data-action="panel-close" data-toggle="tooltip" data-offset="0,10" data-original-title="Close"></button>
                                        </div>
                                    </div>
                                    <div class="panel-container show">
                                        <div class="panel-content">
                                            <!-- datatable start -->
                                             <form class="col-lg-6">
                                                <div class="form-group">
	                                                <label class="form-label" for="single-default">
	                                                    Atachement (scan reçu)
	                                                </label>
                                                	<input type="file" id="file" name="file" class="form-control-file"  accept=".pdf, .jpg, .jpeg, .png">
                                                </div>
                                                <div class="form-group">
                                                <label class="form-label" for="single-default">
                                                    Compte
                                                </label>
	                                                <select class="select2 form-control w-100" id="single-default">
	                                                        <option value="--">--</option>
	                                                        <?php  while($row=$allidm_comptes->fetch()) { ?>
	                                                        	<option value="<?php echo $row['id']; ?>"><?php echo $row['nom']." ".$row['prenom']; ?></option>
	                                                        <?php } ?>

	                                                </select>
	                                                <div class="help-block">Selectionner <code>Le Compte</code> Pour effectuer le versement.</div>
                                            	</div>
                                                <div class="form-group row">
                                                    <label class="col-form-label form-label text-lg-right"></label>
                                                        <button type="button" onclick="uploader_le_fichier()" class="btn btn-primary">Enregistrer</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
		                            </div>
                    
              <div class="modal fade" id="detail_modal" tabindex="-1" role="dialog" aria-hidden="true">
                                                <div class="modal-dialog modal-lg" role="document">
                                                    <div class="modal-content">
                                                        
                                                    </div>
                                                </div>
                                            </div>

     
<?php
    require_once('templates/inc/partials/footer.php');
?>


          
              
<?php
    require_once('templates/inc/partials/footer.php');
?>


<script type="text/javascript">
$('.select2').select2();
</script>