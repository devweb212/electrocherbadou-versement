<?php

    $personnel = ajax_getpersonnels($chantier);
?>
<div class="panel collapse show">
    
<div class="panel-hdr">
            
    <h2>
        Pointage chantier <span class="fw-300"><i><?php echo $chantiertext; ?></i></span>
    </h2>
    <div class="panel-toolbar">
        <button class="btn btn-panel" data-action="panel-collapse" data-toggle="tooltip" data-offset="0,10" data-original-title="Collapse"></button>
        <button class="btn btn-panel" data-action="panel-fullscreen" data-toggle="tooltip" data-offset="0,10" data-original-title="Fullscreen"></button>
        <button class="btn btn-panel" data-action="panel-close" data-toggle="tooltip" data-offset="0,10" data-original-title="Close"></button>
    </div>
</div>
<div class="panel-container show">
    <div class="panel-content">

        <form method="GET" action="enregistreur_de_pointage.php">
                                            <table id="dt-basic-example" class="table table-bordered table-hover table-striped w-100">
                                                <thead class="bg-primary-600">
                                                   <tr>
                                                        <th>Id</th>
                                                        <th>Nom</th>
                                                        <th>Prenom</th>
                                                        <th>CIN</th>
                                                        <th>CNSS</th>
                                                        <th>Date Naiss</th>
                                                        <th>Salaire</th>
                                                        <th>Type Salaire</th>
                                                        <th>Adresse</th>
                                                        <th>Nombre de Jours</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php  while($row=$personnel->fetch()) { ?>
                                                    <tr>
                                                        <td><?php echo $row['id']; ?></td>
                                                        <td><?php echo $row['Nom']; ?></td>
                                                        <td><?php echo $row['Prenom']; ?></td>
                                                        <td><?php echo $row['CIN']; ?></td>
                                                        <td><?php echo $row['CNSS']; ?></td>
                                                        <td><?php echo $row['date_naissance']; ?></td>
                                                        <td><?php echo $row['SalaireJours']; ?></td>
                                                        <td><?php echo $row['TYPE']; ?></td>
                                                        <td><?php echo $row['Adresse']; ?></td>

                                                        <td>
                                                            <input required="" type="text" id="<?php echo 'pers_'.$row['id']; ?>" name="<?php echo 'pers_'.$row['id']; ?>" class="form-control">
                                                        </td>
                                                    </tr>
                                                    <?php } ?>
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <th>Id</th>
                                                        <th>Nom</th>
                                                        <th>Prenom</th>
                                                        <th>CIN</th>
                                                        <th>CNSS</th>
                                                        <th>Date Naiss</th>
                                                        <th>Salaire</th>
                                                        <th>Type Salaire</th>
                                                        <th>Adresse</th>
                                                        <td>
                                                            <button class="btn btn-warning btn-pills" type="submit">
                                                            Enregistrer le pointage
                                                            </button>
                                                        </td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                            <input type="hidden" name="idchantier" value="<?php echo $chantier; ?>">
                                            <input type="hidden" name="datedebut" value="<?php echo $datedebut; ?>">
                                            <input type="hidden" name="datefin" value="<?php echo $datefin; ?>">

                                           
            
        </form>
    </div>
</div>
</div>