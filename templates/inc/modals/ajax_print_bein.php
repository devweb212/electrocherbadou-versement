<?php


// Récupérer l'ID du paiement
$id_paiement = $_POST['id_paiement'];
$paiements = ajax_print_bein($id_paiement);

$row = $paiements->fetch();
$post_user = htmlspecialchars($row['post']);
$beinsport = htmlspecialchars($row['beinsport']);
$id_paiement= htmlspecialchars($row['id_fichier']);
$date_paiement= htmlspecialchars($row['created_at']);
$date = new DateTime($row['created_at']);
$montant= htmlspecialchars($row['Montant']);
$status_= $row['status_'];
$ref= htmlspecialchars($row['ref']);
$statut_imprimer= htmlspecialchars($row['statut_imprimer']);
$datee= htmlspecialchars($row['datee']);


$typen='';
$logo='';
$droitimber='';
$montantTva='';
$logo2='https://electrocherbadou.com/cherbadou.png';
$adresse='';


?>


<div id="sectionToPrint">
<div class="modal-header" style="    background: #42416c;
    color: #fff;
    display: block;
    text-align: center;">
<?php if($statut_imprimer==0){?>
    <h5>REÇU DE BEIN SPORT</h5>
<?php }else{?>	
 <h5>DUPLICATA REÇU DE BEIN SPORT: <?= $beinsport ?></h5>
 <?php }?>	

    <button type="button" class="close" data-dismiss="modal" aria-label="Close">

        <span aria-hidden="true"><i class="fal fa-times"></i></span>

    </button>

</div>
  
 <div class="modal-body" > 

    <div class="info">
        <p>Date de paiement : <?= $date->format('Y-m-d') ?></p>
        <p>Mois de Facture : <?= $date->format('m') ?></p>
        <p>Code agence :  <?= $post_user ?></p>
        <p>N° transaction : <?= $id_paiement ?></p>
    </div>

    <table class="table">
        <tr>
            <th style="border: 1px solid black !important; padding: 10px; text-align: center;" >Référence</th>
            <th style="border: 1px solid black !important; padding: 10px; text-align: center;">Description</th>
            <th style="border: 1px solid black !important; padding: 10px; text-align: center;">Montant (DH TTC)</th>
        </tr>
        <tr>
            <td style="border: 1px solid black !important; padding: 10px; text-align: center;"><?php echo $ref ?></td>
            <td style="border: 1px solid black !important; padding: 10px; text-align: center;"> <?= $beinsport ?></td>
            <td style="border: 1px solid black !important; padding: 10px; text-align: center;"><?= $montant ?></td>
        </tr>
		<input type="hidden" name="id_paiement" id="id_paiement"  value="<?= $id_paiement ?>">
		
		  <tr>
		  <td colspan="3" style="text-align:center">
		  Réclamation, contacter le Centre de Relation Client 05255288000 en mentionnant le numéro de référence
	
		  </td>
    </table>
	

    <!-- Bouton d'impression -->
    <div class="btn-container">
	
	
	<button class="btn btn-success btn-pills waves-effect waves-themed" 
    onclick="printDivb('sectionToPrint', document.getElementById('id_paiement').value)" 
    style="margin-top: 20px; float: right; margin-bottom: 20px;">
    Imprimer
</button>


    </div>
    </div>
<div class="modal-footer">

</div>
</div>

