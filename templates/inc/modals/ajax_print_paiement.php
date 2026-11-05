<?php

// Récupérer l'ID du paiement
$id_paiement = $_POST['id_paiement'];
$paiements = ajax_print_paiement($id_paiement);

$row = $paiements->fetch();
$post_user = htmlspecialchars($row['post_user']);
$type_paiement = htmlspecialchars($row['type_paiement']);
$id_paiement= htmlspecialchars($row['id_paiement']);
$post_user= htmlspecialchars($row['post_user']);
$nom_fr= htmlspecialchars($row['nom_fr']);
$numero_de_ligne_orange= htmlspecialchars($row['numero_de_ligne_orange']);
$rc_orange= htmlspecialchars($row['rc_orange']);
$numero_cin_orange= htmlspecialchars($row['numero_cin_orange']);
$numero_carte_sejour_orange= htmlspecialchars($row['numero_carte_sejour_orange']);
$numero_passeport_orange= htmlspecialchars($row['numero_passeport_orange']);
$numero_de_ligne_inwi= htmlspecialchars($row['numero_de_ligne_inwi']);
$numero_de_telephone_fix_iam= htmlspecialchars($row['numero_de_telephone_fix_iam']);
$numero_de_telephone_mobile_iam= htmlspecialchars($row['numero_de_telephone_mobile_iam']);
$identifiant_de_paiement_iam= htmlspecialchars($row['identifiant_de_paiement_iam']);
$updated_at= htmlspecialchars($row['updated_at']);
$date_paiement= htmlspecialchars($row['date_paiement']);
$montant= htmlspecialchars($row['montant']);
$status_= $row['status_'];
$id_operateur= htmlspecialchars($row['id_operateur']);
$statut_imprimer= htmlspecialchars($row['statut_imprimer']);
$datee= htmlspecialchars($row['datee']);


$typen='';
$logo='';
$droitimber='';
$montantTva='';
$logo2='https://electrocherbadou.com/cherbadou.png';
$adresse='';
if($nom_fr=='ORANGE'){
        $logo='https://freelogopng.com/images/all_img/1683000849orange-telecom-logo.png';

                    if($type_paiement=='Orange Particuliers'){
                    $typen='Numero de ligne';
                    }elseif($type_paiement=='Orange Entreprise'){
                    $typen='RC';
                    }elseif($type_paiement=='Paiement Particuliers par CIN ou autre'){
                     $typen='Type de Piece';   
                    }
                    $droitimber='0.00';
                    $montantTva=$montant+$droitimber;
}
if($nom_fr=='INWI'){
                        $typen='Numero de ligne'; 


$logo='https://upload.wikimedia.org/wikipedia/commons/thumb/e/ef/Logo_inwi.svg/2560px-Logo_inwi.svg.png';

$adresse='<div class="footer">Pour vos réclamations, veuillez appeler le Centre de relation clientèle inwi au 05 29 00 02 20
    </div>';
$droitimber=(0.25*$montant)/100;
$montantTva=$montant+$droitimber;
}
if($nom_fr=='IAM'){
   

$logo='https://www.iam.ma/ImagesMarocTelecom/Phototh%C3%A8que/Images-originales/maroc-telecom-logo-3267-4-originale.jpg';  

if($type_paiement=='IAM Fixe'){
                        $typen='Numéro de téléphone fixe'; 
}elseif($type_paiement=='IAM Mobile'){
                            $typen='Numéro de téléphone mobile';        
}elseif($type_paiement=='IAM Internet'){
                              $typen='Identifiant de paiement';      
}
$droitimber=(0.25*$montant)/100;
$montantTva=$montant+$droitimber;
}

?>


<div id="sectionToPrint">
<div class="modal-header" style="    background: #42416c;
    color: #fff;
    display: block;
    text-align: center;">
<?php if($statut_imprimer==0){?>
    <h5>REÇU DE PAIEMENT: <?= $updated_at ?><?php echo $ref; ?></h5>
<?php }else{?>	
 <h5>DUPLICATA REÇU DE PAIEMENT: <?= $updated_at ?><?php echo $ref; ?></h5>
 <?php }?>	
  <div><?= $nom_fr ?> FACTURE</div>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">

        <span aria-hidden="true"><i class="fal fa-times"></i></span>

    </button>

</div>
  
 <div class="modal-body" > 

    <div class="info">
        <p>Date de paiement : <?= $date_paiement ?></p>
        <p>Mois de Facture : <?= $datee ?></p>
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
            <td style="border: 1px solid black !important; padding: 10px; text-align: center;"><?php echo $numero_de_ligne_orange.$rc_orange.$numero_cin_orange.$numero_carte_sejour_orange.$numero_passeport_orange.$numero_de_ligne_inwi.$numero_de_telephone_fix_iam.$numero_de_telephone_mobile_iam.$identifiant_de_paiement_iam; ?></td>
            <td style="border: 1px solid black !important; padding: 10px; text-align: center;"> <?= $type_paiement ?></td>
            <td style="border: 1px solid black !important; padding: 10px; text-align: center;"><?= $montant ?></td>
        </tr>
		<input type="hidden" name="id_paiement" id="id_paiement"  value="<?= $id_paiement ?>">
		
         <tr>
            <td colspan="2" style="border: 1px solid black !important; padding: 10px; text-align: center;"> Frais de gestion</td>
            <td style="border: 1px solid black !important; padding: 10px; text-align: center;">0.00</td>
        </tr>
        <tr>
            <td colspan="2" style="border: 1px solid black !important; padding: 10px; text-align: center;"> Droits de timbre</td>
            <td style="border: 1px solid black !important; padding: 10px; text-align: center;"><?php echo number_format($droitimber, 2, '.', ''); ?></td>
           
        </tr>
         <tr>
            <td colspan="2"  style="border: 1px solid black !important; padding: 10px; text-align: center;"> Total (DH TTC)*
<span style="display:block;font-size:12px">*Y compris TVA</span> </td>
            <td style="border: 1px solid black !important; padding: 10px; text-align: center;"><?php echo  number_format($montantTva, 2, '.', ''); ?></td>
           
        </tr>
		  <tr>
		  <td colspan="3" style="text-align:center">
		  Réclamation, contacter le Centre de Relation Client 0525800804 en mentionnant le numéro de référence
	
		  </td>
    </table>
	

    <!-- Bouton d'impression -->
    <div class="btn-container">
	
	
	<button class="btn btn-success btn-pills waves-effect waves-themed" 
    onclick="printDiv('sectionToPrint', document.getElementById('id_paiement').value)" 
    style="margin-top: 20px; float: right; margin-bottom: 20px;">
    Imprimer
</button>


    </div>
    </div>
<div class="modal-footer">

</div>
</div>

