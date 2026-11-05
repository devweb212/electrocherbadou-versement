<?php
    require_once('templates/inc/partials/header.php');
    require_once('templates/inc/partials/main.php');
    $paiements = ajax_getall_dealer_current_user();
    $idm_comptes = $_SESSION['staplus_id_user_TrollRustPlayerNamedThreven'];
?>

                           
                                    <div class="col-xl-12">
								<div id="panel-1" class="panel">
                                    <div class="panel-hdr">
                                        <h2>
                                            Dealer <span class="fw-300"><i>Liste</i></span>
                                        </h2>
                                        <div class="panel-toolbar">
       
      <button class="btn btn-panel waves-effect waves-themed" data-action="panel-fullscreen" data-toggle="tooltip" data-offset="0,10" data-original-title="Fullscreen" style="padding: 5px;line-height: 5px;width: auto;height: auto;">
                           <i class="fa fa-arrows" aria-hidden="true"></i>
     </button>
                                           
                                        </div>
                                    </div>
                                    <div class="panel-container show">
                                        <div class="panel-content">

 <div class="float-end" style="text-align: right;margin-bottom: 20px;margin-right: 5px;">
        <button type="button" class="btn btn-success btn-pills" data-toggle="modal" data-target="#detail_modal" onclick="load_add_dealer_modal()">Nouveau Dealer  <i class="fa fa-plus-circle" aria-hidden="true"></i></button>
                                            </div>

                                            <table id="dt-basic-example" class="table table-bordered table-hover table-striped w-100">
                                                <thead class="bg-primary-600">
        <tr>
            <!-- Affichage manuel des noms des colonnes -->
            <th>ID Dealer</th>
              <th>Post User</th>
            <th>Operateur</th>
            <th>Numéro de téléphone</th>
            <th>Date Création</th>
            <th>Date Reçu</th>
            <th>Montant</th>
            <th>Status</th>
              <!--<th>Action</th>-->
        </tr>
    </thead>
    <tbody>
        <?php

  

		
         while ($row = $paiements->fetch()) { 
if($row['status_dealer']==0){
	$status ='<span class="text-danger">Rejetée</span>';
}else{
$status = $row['status_'];	
	
}

            ?>
        <tr>
            <!-- Affichage des valeurs pour chaque ligne de paiement -->
            <td><?php echo htmlspecialchars($row['id']); ?></td>
              <td><?php echo htmlspecialchars($row['post_user']); ?></td>
            <td><?php echo htmlspecialchars($row['nom_fr']); ?></td>
            <td><?php echo htmlspecialchars($row['numero_de_ligne_orange']).htmlspecialchars($row['numero_de_ligne_inwi']).htmlspecialchars($row['numero_de_telephone_mobile_iam']); ?></td>
           
            <td><?php echo htmlspecialchars($row['updated_at']); ?></td>
            <td><?php echo htmlspecialchars($row['date_paiement']); ?></td>
            <td><span class="text-success"><?php echo htmlspecialchars($row['montant']); ?> DHS</span></td>
           
            <td><?php echo $status; ?></td>
          

            
        </tr>
        <?php } ?>
    </tbody>
                                                <!-- <tfoot>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>nom</th>
                                                        <th>Date création</th>
                                                        <th>Date Reçu</th>
                                                        <th>Réf</th>
                                                        <th>Status</th>
                                                        <th>Banque</th>
                                                        <th>Montant</th>
                                                        <th></th>
                                                    </tr>
                                                </tfoot> -->
                                            </table>
                                            <br>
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
					<div class="modal fade" id="print_modal" tabindex="-1" role="dialog" aria-hidden="true">
                                                <div class="modal-dialog modal-lg" role="document">
                                                    <div class="modal-content">
                                                        
                                                    </div>
                                                </div>
                                            </div>							
											

     
<?php
    require_once('templates/inc/partials/footer.php');
?>


          

      <script type="text/javascript">
          $('#dt-basic-example').dataTable(
                {
                    responsive: true,
                    order: [[1, 'desc']]
                }
            );
      </script>