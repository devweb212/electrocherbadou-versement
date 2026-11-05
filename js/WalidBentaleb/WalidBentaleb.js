$(document).ready(function()
            {
                var $initScope = $('#js-lightgallery');
                if ($initScope.length)
                {
                    $initScope.justifiedGallery(
                    {
                        border: -1,
                        rowHeight: 150,
                        margins: 8,
                        waitThumbnailsLoad: true,
                        randomize: false,
                    }).on('jg.complete', function()
                    {
                        $initScope.lightGallery(
                        {
                            thumbnail: true,
                            animateThumb: true,
                            showThumbByDefault: true,
                        });
                    });
                };
                $initScope.on('onAfterOpen.lg', function(event)
                {
                    $('body').addClass("overflow-hidden");
                });
                $initScope.on('onCloseAfter.lg', function(event)
                {
                    $('body').removeClass("overflow-hidden");
                });
            });

            var controls = {
                leftArrow: '<i class="fal fa-angle-left" style="font-size: 1.25rem"></i>',
                rightArrow: '<i class="fal fa-angle-right" style="font-size: 1.25rem"></i>'
            }

            function clear_modal_content() {
                $(".modal-content").html("");
            }




            function load_add_versement_modal(act="") {
                act = "load_add_versement_modal";
                clear_modal_content();
                $.post( "load_content.php",{action:act}, function( data ) {
                    $(".modal-content").html(data);
                }); 
            }
            
             function load_add_beinsport_modal(act="") {
                act = "load_add_beinsport_modal";
                clear_modal_content();
                $.post( "load_content.php",{action:act}, function( data ) {
                    $(".modal-content").html(data);
                }); 
            }

            function load_add_paiement_modal(act="") {
                act = "load_add_paiement_modal";
                clear_modal_content();
                $.post( "load_content.php",{action:act}, function( data ) {
                    $(".modal-content").html(data);
                }); 
            }
			
			  function load_add_dealer_modal(act="") {
                act = "load_add_dealer_modal";
                clear_modal_content();
                $.post( "load_content.php",{action:act}, function( data ) {
                    $(".modal-content").html(data);
                }); 
            }
			

			function ajax_print_paiement(id_paiement) { 
			act = "ajax_print_paiement";  
			clear_modal_content();   
			$.post( "load_content.php",{action:act,id_paiement:id_paiement}, 
			function( data ) {
				$(".modal-content").html(data);   
				});             
				}			


			function ajax_print_bein(id_paiement) { 
						act = "ajax_print_bein";  
						clear_modal_content();   
						$.post( "load_content.php",{action:act,id_paiement:id_paiement}, 
						function( data ) {
							$(".modal-content").html(data);   
							});             
							}			

            function uploader_le_fichier() {
                var act = "view_personnel_to_appointement_avec_upload";

                var file_data = $('#file').prop('files')[0]; 

                var Montant = $('#Montant').val();
                var date = $('#date').val();
                var ref = $('#ref').val();
                var id_banque = $('#id_banque option:selected').val();
                var idm_comptes_id = $('#idm_comptes_id').val();

                var form_data = new FormData();                  
                form_data.append('file', file_data);
                form_data.append("Montant", Montant);
                form_data.append("date", date);
                form_data.append("ref", ref);
                form_data.append("id_banque", id_banque);
                form_data.append("idm_comptes_id", idm_comptes_id);
                
                $.ajax({
                    url: 'upload.php',
                    dataType: 'text',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: form_data,
                    data1: act,                    
                    type: 'post',
                    success: function(datax){
                        location.reload();
                    }
                 });

            }


  function uploader_le_fichier_bein() {
                var act = "view_personnel_to_appointement_avec_upload_bein";

                var file_data = $('#file').prop('files')[0]; 

                //var Montant = $('#Montant').val();
                var date = $('#date').val();
                var ref = $('#ref').val();
                var id_b = $('#id_b option:selected').val();
                var idm_comptes_id = $('#idm_comptes_id').val();
				var Montant = parseFloat($('#id_b option:selected').data('price')) || 0;
				var get_mon_solde = parseFloat($('#get_mon_solde').val()) || 0; 
                
			
			
								if (Montant > get_mon_solde) {

						Swal.fire({
							position: "top-end",
							icon: "error",
							title: "Oops ...",
							text: "Solde insuffisant !",
							customClass: {
								popup: 'swal-overlay-on-top'
							}
						});

						return false; 
					}
			
                var form_data = new FormData();                  
                form_data.append('file', file_data);
                form_data.append("Montant", Montant);
                form_data.append("date", date);
                form_data.append("ref", ref);
                form_data.append("id_b", id_b);
                form_data.append("idm_comptes_id", idm_comptes_id);
				
                $.ajax({
                    url: 'upload_bein.php',
                    dataType: 'text',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: form_data,
                    data1: act,                    
                    type: 'post',
                    success: function(datax){
                        location.reload();
                    }
                 });

            }
			
            
            function delete_fichier(id_fichier=0) {
                var act = "delete_fichier";
                bootbox.confirm(
                    {
                        message: "Vous voulez vraiment supprimer ce versement ?",
                        buttons:
                        {
                            confirm:
                            {
                                label: 'Oui',
                                className: 'btn-success'
                            },
                            cancel:
                            {
                                label: 'Non',
                                className: 'btn-danger'
                            }
                        },
                        callback: function(result)
                        {
                            if (result==true) {
                                $.post( "load_content.php",{action:act,id_fichier:id_fichier}, function( data ) {
                                    location.reload();
                                }); 
                            }
                        }
                    });
                
            }


		function delete_fichier_bin(id_fichier=0) {
                var act = "delete_fichier_bein";
                bootbox.confirm(
                    {
                        message: "Vous voulez vraiment supprimer ce demande ?",
                        buttons:
                        {
                            confirm:
                            {
                                label: 'Oui',
                                className: 'btn-success'
                            },
                            cancel:
                            {
                                label: 'Non',
                                className: 'btn-danger'
                            }
                        },
                        callback: function(result)
                        {
                            if (result==true) {
                                $.post( "load_content.php",{action:act,id_fichier:id_fichier}, function( data ) {
                                    location.reload();
                                }); 
                            }
                        }
                    });
                
            }
			
            function valider_fichier(id_fichier=0) {
                var act = "valider_fichier";
                bootbox.confirm(
                    {
                        message: "Vous voulez vraiment valider ce versement ?",
                        buttons:
                        {
                            confirm:
                            {
                                label: 'Oui',
                                className: 'btn-success'
                            },
                            cancel:
                            {
                                label: 'Non',
                                className: 'btn-danger'
                            }
                        },
                        callback: function(result)
                        {
                            if (result==true) {
                                $.post( "load_content.php",{action:act,id_fichier:id_fichier}, function( data ) {
                                   location.reload(); 
                                });
                            }
                        }
                    });
            }
            function refuser_fichier(id_fichier=0) {
                var act = "refuser_fichier";
                bootbox.confirm(
                    {
                        message: "Vous voulez vraiment refuser ce versement ?",
                        buttons:
                        {
                            confirm:
                            {
                                label: 'Oui',
                                className: 'btn-success'
                            },
                            cancel:
                            {
                                label: 'Non',
                                className: 'btn-danger'
                            }
                        },
                        callback: function(result)
                        {
                            if (result==true) {
                                $.post( "load_content.php",{action:act,id_fichier:id_fichier}, function( data ) {
                                   location.reload(); 
                                });
                            }
                        }
                    });
            }
            
            function load_add_banque_modal(act="") {
                act = "load_add_banque_modal";
                clear_modal_content();
                $.post( "load_content.php",{action:act}, function( data ) {
                    $(".modal-content").html(data);
                }); 
            }
			
			
			function load_add_bein_modal(act="") {
                act = "load_add_bein_modal";
                clear_modal_content();
                $.post( "load_content.php",{action:act}, function( data ) {
                    $(".modal-content").html(data);
                }); 
            }
			
			

            function load_edit_commision_modal(id,nom_fr,act="") {
                act = "load_edit_commision_modal";
                clear_modal_content();
                $.post( "load_content.php",{action:act,id:id,nom_fr:nom_fr}, function( data ) {
                    $(".modal-content").html(data);
                }); 
            }
			
			 function load_edit_commision_modal_deal(id,nom_fr,act="") {
                act = "load_edit_commision_modal_deal";
                clear_modal_content();
                $.post( "load_content.php",{action:act,id:id,nom_fr:nom_fr}, function( data ) {
                    $(".modal-content").html(data);
                }); 
            }
			
			
			 function load_edit_commision_modal_bein(id,nom_fr,act="") {
                act = "load_edit_commision_modal_bein";
                clear_modal_content();
                $.post( "load_content.php",{action:act,id:id,nom_fr:nom_fr}, function( data ) {
                    $(".modal-content").html(data);
                }); 
            }
			
			 function load_edit_bein_modal_bein(id,nom_fr,price,commision,act="") {
                act = "load_edit_bein_modal_bein";
                clear_modal_content();
                $.post( "load_content.php",{action:act,id:id,nom_fr:nom_fr,price:price,commision:commision}, function( data ) {
                    $(".modal-content").html(data);
                }); 
            }
			
			

            function edit_commision() {
                var act = "edit_commision";
                var id = $('#id').val();
                var commision = $('#commision').val();

                $.post( "load_content.php",{action:act,id:id,commision:commision}, function( data ) {
                   location.reload(); 
                });
            }
			
			 function edit_commision_deal() {
                var act = "edit_commision_deal";
                var id = $('#id').val();
                var commision = $('#commision').val();

                $.post( "load_content.php",{action:act,id:id,commision:commision}, function( data ) {
                   location.reload(); 
                });
            }
			
			 function edit_commision_bein() {
                var act = "edit_commision_bein";
                var id = $('#id').val();
                var commision = $('#commision').val();

                $.post( "load_content.php",{action:act,id:id,commision:commision}, function( data ) {
                   location.reload(); 
                });
            }
			
			
			 function edit_bein_bein() {
                var act = "edit_bein_bein";
                var id = $('#id').val();
                var commision = $('#commision').val();
                var price = $('#price').val();
                var libelle = $('#libelle').val();

                $.post( "load_content.php",{action:act,id:id,commision:commision,price:price,libelle:libelle}, function( data ) {
                   location.reload(); 
                });
            }
			
			

            function desactivee_banque(id_banque) {
                var act = "desactivee_banque";

                $.post( "load_content.php",{action:act,id_banque:id_banque}, function( data ) {
                   location.reload();
                });
            }
			
			
            function activee_banque(id_banque) {
                var act = "activee_banque";

                $.post( "load_content.php",{action:act,id_banque:id_banque}, function( data ) {
                   location.reload();
                });
            }
			
			
            function activee_oper(id) {
                var act = "activee_oper";

                $.post( "load_content.php",{action:act,id:id}, function( data ) {
                   location.reload();
                });
            }
			
			 function desactivee_oper(id) {
                var act = "desactivee_oper";

                $.post( "load_content.php",{action:act,id:id}, function( data ) {
                   location.reload();
                });
            }
			
			 function desactivee_operp(id) {
                var act = "desactivee_operp";

                $.post( "load_content.php",{action:act,id:id}, function( data ) {
                   location.reload();
                });
            }
			
			 function activee_operp(id) {
                var act = "activee_operp";

                $.post( "load_content.php",{action:act,id:id}, function( data ) {
                   location.reload();
                });
            }
			
			     function activee_bein(id) {
                var act = "activee_bein";

                $.post( "load_content.php",{action:act,id:id}, function( data ) {
                   location.reload();
                });
            }
			
			 function desactivee_bein(id) {
                var act = "desactivee_bein";

                $.post( "load_content.php",{action:act,id:id}, function( data ) {
                  location.reload();
                });
            }
			
			


            function ajouter_banque() {
                var act = "ajouter_banque";
                var libelle = $('#libelle').val();

                $.post( "load_content.php",{action:act,libelle:libelle}, function( data ) {
                   location.reload();
                });
            }


 function ajouter_beinp() {
                var act = "ajouter_beinp";
                var libelle = $('#libelle').val();
                var price = $('#price').val();
                var commision = $('#commision').val();

                $.post( "load_content.php",{action:act,libelle:libelle,price:price,commision:commision}, function( data ) {
                   location.reload();
                });
            }


            function load_validation_demande_modal(id,commission,ref) {
                var act = "load_validation_demande_modal";
                clear_modal_content();
                $.post( "load_content.php",{action:act,id:id,commission:commission,ref:ref}, function( data ) {
                    $(".modal-content").html(data);
                }); 
            }

            function ajax_validate_demande() {

                var act = "ajax_validate_demande";
                var id = $('#id').val();
                var Montant = $('#Montant').val();
                var commission1 = $('#commission').val();
                var commission = $('#calcul').val();

                $.post( "load_content.php",{action:act,id:id,Montant:Montant,commission:commission,commission1:commission1}, function( data ) {
				location.reload(); 
                });
            }
			

            function valider_commission(id_transaction) {
                var act = "valider_commission";
                bootbox.confirm(
                    {
                        message: "Vous voulez vraiment valider cette commision ?",
                        buttons:
                        {
                            confirm:
                            {
                                label: 'Oui',
                                className: 'btn-success'
                            },
                            cancel:
                            {
                                label: 'Non',
                                className: 'btn-danger'
                            }
                        },
                        callback: function(result)
                        {
                            if (result==true) {
                                $.post( "load_content.php",{action:act,id_transaction:id_transaction}, function( data ) {
                                   location.reload(); 
                                });
                            }
                        }
                    });
            }


// Function to validate before submission
function validateForm() {
    let valid = false;
    let message = "";

    // Validate "Montant" field
    const montant = $("#Montant").val().trim();
    if (montant === "" || isNaN(montant) || parseFloat(montant) <= 0) {
        Swal.fire(
            {
                position: "top-end",
                icon: "error",
                title: "Oops ...",
                text: "Le champ 'Montant' est obligatoire, doit être numérique et supérieur à 0."
            }
        );
        return false;
    }

    // Validate "Date Paiement" field
    const datePaiement = $("#date").val().trim();
    const today = new Date().toISOString().split("T")[0]; // Get today's date in YYYY-MM-DD format
    if (datePaiement === "" || datePaiement > today) {
        Swal.fire(
            {
                position: "top-end",
                icon: "error",
                title: "Oops ...",
                text: "Le champ 'Date Paiement' est obligatoire et doit être inférieur ou égal à la date d'aujourd'hui."
            }
        );
        return false;
    }

    // Ensure only one section is visible and valid
    if ($(".Orange.visible").length) {
        valid = validateOrange();
        message = "Veuillez compléter les informations pour l'opérateur Orange.";
    } else if ($(".INWI.visible").length) {
        valid = validateInwi();
        message = "Veuillez compléter les informations pour l'opérateur INWI.";
    } else if ($(".IAM.visible").length) {
        valid = validateIam();
        message = "Veuillez compléter les informations pour l'opérateur IAM.";
    } else {
        message = "Veuillez sélectionner un opérateur valide.";
    }

    if (!valid) {
        Swal.fire(
            {
                position: "top-end",
                icon: "error",
                title: "Oops ...",
                text: message
            }
        );
    }
    return valid;
}

// Validate Orange Section
function validateOrange() {
    if ($(".1051.visible").length) {
        return $("#numero_de_ligne_orange").val().trim() !== "";
    } else if ($(".2051.visible").length) {
        return $("#rc_orange").val().trim() !== "";
    } else if ($(".3051.visible").length) {
        if ($(".1003051.visible").length) {
            return $("#numero_cin_orange").val().trim() !== "";
        } else if ($(".2003051.visible").length) {
            return $("#numero_carte_sejour_orange").val().trim() !== "";
        } else if ($(".3003051.visible").length) {
            return $("#numero_passeport_orange").val().trim() !== "";
        }
    }
    return false;
}

// Validate INWI Section
function validateInwi() {
    return $("#numero_de_ligne_inwi").val().trim() !== "";
}

// Validate IAM Section
function validateIam() {
    let valid = false;

    if ($(".5551.visible").length) {
        valid = $("#numero_de_telephone_fix_iam").val().trim() !== "";
    } else if ($(".5552.visible").length) {
        valid = $("#numero_de_telephone_mobile_iam").val().trim() !== "";
    } else if ($(".5553.visible").length) {
        valid = $("#identifiant_de_paiement_iam").val().trim() !== "";
    }

    // Additional check for Code Fidelio
    if ($(".555fidelio.visible").length) {
        let fidelioDependentValid =
            $("#numero_de_telephone_fix_iam").val().trim() !== "" ||
            $("#numero_de_telephone_mobile_iam").val().trim() !== "";
        if (!fidelioDependentValid) {
            Swal.fire(
                {
                    position: "top-end",
                    icon: "error",
                    title: "Oops ...",
                    text: "Le 'Code Fidelio' nécessite que l'un des deux champs suivants soit rempli : Numéro de téléphone fix ou Numéro de téléphone mobile."
                }
            );
            return false;
        }
    }

    return valid;
}


			function validateDealer() {
				// Validate "Montant" field
				const montant = $("#Montant").val().trim();
				if (montant === "" || isNaN(montant) || parseFloat(montant) <= 0) {
					Swal.fire({
						position: "top-end",
						icon: "error",
						title: "Oops ...",
						text: "Le champ 'Montant' est obligatoire, doit être numérique et supérieur à 0."
					});
					return false;
				}

				// Validate "Date Paiement" field
				const datePaiement = $("#date").val().trim();
				const today = new Date().toISOString().split("T")[0]; // Get today's date in YYYY-MM-DD format
				if (datePaiement === "" || datePaiement > today) {
					Swal.fire({
						position: "top-end",
						icon: "error",
						title: "Oops ...",
						text: "Le champ 'Date Paiement' est obligatoire et doit être inférieur ou égal à la date d'aujourd'hui."
					});
					return false;
				}

				// Validate operator-related fields
				const numero_de_ligne_orange = $("#numero_de_ligne_orange").val().trim();
				const numero_de_ligne_inwi = $("#numero_de_ligne_inwi").val().trim();
				const numero_de_telephone_iam = $("#numero_de_telephone_iam").val().trim();
				const operateur = $("#operateur").val().trim();

				if (operateur === "1" && numero_de_ligne_orange === "") {
					Swal.fire({
						position: "top-end",
						icon: "error",
						title: "Oops ...",
						text: "Numéro de téléphone Orange obligatoire"
					});
					return false;
				}
				if (operateur === "2" && numero_de_ligne_inwi === "") {
					Swal.fire({
						position: "top-end",
						icon: "error",
						title: "Oops ...",
						text: "Numéro de téléphone Inwi obligatoire"
					});
					return false;
				}
				if (operateur === "3" && numero_de_telephone_iam === "") {
					Swal.fire({
						position: "top-end",
						icon: "error",
						title: "Oops ...",
						text: "Numéro de téléphone IAM obligatoire"
					});
					return false;
				}


				return true;
			}



            function enregistrer_paiement(type_paiement="",id_operateur=0,radiosOrange=0,numero_de_ligne_orange="",rc_orange="",numero_cin_orange="",numero_carte_sejour_orange="",numero_passeport_orange="",numero_de_ligne_inwi="",numero_de_telephone_fix_iam="",numero_de_telephone_mobile_iam="",identifiant_de_paiement_iam="",code_fidelio_iam="",get_mon_solde="") {
                
				var Montant = parseFloat($('#Montant').val()) || 0; 
				var get_mon_solde = parseFloat($('#get_mon_solde').val()) || 0; 
				
				 if (Montant > get_mon_solde) {
						Swal.fire({
							position: "top-end",
							icon: "error",
							title: "Oops ...",
							text: "Solde insuffisant !",
							 customClass: {
								popup: 'swal-overlay-on-top'
							}
						});
						    Abort();
						return;
					}
	
                if (!validateForm()) {
                    Abort();
                } else {
                    var act = "enregistrer_paiement";
                    id_operateur = $("#operateur").val();
                    if (id_operateur!=1 && id_operateur!=2 && id_operateur!=3) {
                       // Abort();
                        Swal.fire(
                            {   
                                position: "top-end",
                                type: "Erreur",
                                title: "Oops ...",
                                text: "Merci de Choisire l'operateur!"
                            });
                            Abort();
                    }

                    if (id_operateur==1) {
                        //orange
                        var selected = $(".radiosOrange:checked");
                        if (selected.length > 0) {
                            radiosOrange = selected.val();
                        }

                        if (radiosOrange!=1051 && radiosOrange!=2051 && radiosOrange!=3051) {
                            Swal.fire(
                            {   
                                position: "top-end",
                                type: "Erreur",
                                title: "Oops ...",
                                text: "Merci de remplire toutes les champs!"
                            });
                            Abort();
                        }

                        if (radiosOrange==1051) {
                            //Orange Particuliers
                            //Numero de ligne
                            numero_de_ligne_orange = $('#numero_de_ligne_orange').val();
                            type_paiement = "Orange Particuliers";
                        }
                        if (radiosOrange==2051) {
                            //Orange Entreprise
                            //RC
                            rc_orange = $('#rc_orange').val();
                            type_paiement = "Orange Entreprise";
                        }
                        if (radiosOrange==3051) {
                            var type_de_piece_orange = $("#type_de_piece_orange").val();
                            type_paiement = "Paiement Particuliers par "+$("#type_de_piece_orange option:selected").text();
                            if (type_de_piece_orange==1003051) {
                                numero_cin_orange = $("#numero_cin_orange").val();
                            }
                            if (type_de_piece_orange==2003051) {
                                numero_carte_sejour_orange = $("#numero_carte_sejour_orange").val();
                            }
                            if (type_de_piece_orange==3003051) {
                                numero_passeport_orange = $("#numero_passeport_orange").val();
                            }
                        }


                    }


                    if (id_operateur==2) {
                        //INWI
                        numero_de_ligne_inwi = $("#numero_de_ligne_inwi").val();
                        type_paiement = "Numero de ligne";
                    }

                    if (id_operateur==3) {
                        //IAM
                        //radiosIAM
                        var radiosIAM = $(".radiosIAM:checked");
                        if (radiosIAM.length > 0) {
                            radiosIAM = radiosIAM.val();
                        }
                        if (radiosIAM!=5551 && radiosIAM!=5552 && radiosIAM!=5553) {
                            Swal.fire(
                            {   
                                position: "top-end",
                                type: "Erreur",
                                title: "Oops ...",
                                text: "Merci de remplire toutes les champs!"
                            });
                            Abort();
                        }

                        if (radiosIAM==5551) {
                            //IAM Fixe
                            //Numéro de téléphone fix
                            //Code fidelio
                            numero_de_telephone_fix_iam = $('#numero_de_telephone_fix_iam').val();
                            code_fidelio_iam = $('#code_fidelio_iam').val();
                            type_paiement = "Numéro de téléphone fix";
                        }
                        if (radiosIAM==5552) {
                            //IAM Mobile
                            //Numéro de téléphone mobile²
                            //Code fidelio
                            numero_de_telephone_mobile_iam = $('#numero_de_telephone_mobile_iam').val();
                            code_fidelio_iam = $('#code_fidelio_iam').val();
                            type_paiement = "Numéro de téléphone mobile";
                        }
                        if (radiosIAM==5553) {
                            //IAM Internet
                            //Identifiant de paiement
                            identifiant_de_paiement_iam = $('#identifiant_de_paiement_iam').val();
                            type_paiement = "Identifiant de paiement";
                        }
                        
                    }

                    var date = $('#date').val();
                    var datee = $('#datee').val();
                   
                    

                    bootbox.confirm(
                        {
                            message: "Vous voulez vraiment Ajouter ce paiement ?",
                            buttons:
                            {
                                confirm:
                                {
                                    label: 'Oui',
                                    className: 'btn-success'
                                },
                                cancel:
                                {
                                    label: 'Non',
                                    className: 'btn-danger'
                                }
                            },
                            callback: function(result)
                            {
                                if (result==true) {
                                    $.post( "load_content.php",{action:act,type_paiement:type_paiement,id_operateur:id_operateur,numero_de_ligne_orange:numero_de_ligne_orange,rc_orange:rc_orange,numero_cin_orange:numero_cin_orange,numero_carte_sejour_orange:numero_carte_sejour_orange,numero_passeport_orange:numero_passeport_orange,numero_de_ligne_inwi:numero_de_ligne_inwi,numero_de_telephone_fix_iam:numero_de_telephone_fix_iam,numero_de_telephone_mobile_iam:numero_de_telephone_mobile_iam,identifiant_de_paiement_iam:identifiant_de_paiement_iam,code_fidelio_iam:code_fidelio_iam,date:date,Montant:Montant,datee:datee}, function( data ) {
                                     location.reload(); 
									   
                                    });
                                }
                            }
                        });
                    

                 }               
            }



  function enregistrer_dealer(type_paiement="",id_operateur=0,numero_de_ligne_orange="",numero_de_ligne_inwi="",numero_de_telephone_iam="",get_mon_solde="") {
                
				var Montant = parseFloat($('#Montant').val()) || 0; 
				var get_mon_solde = parseFloat($('#get_mon_solde').val()) || 0; 
				numero_de_ligne_inwi = $("#numero_de_ligne_inwi").val();
				numero_de_ligne_orange = $('#numero_de_ligne_orange').val();
				numero_de_telephone_iam = $('#numero_de_telephone_iam').val();
				 if (Montant > get_mon_solde) {
						Swal.fire({
							position: "top-end",
							icon: "error",
							title: "Oops ...",
							text: "Solde insuffisant !",
							 customClass: {
								popup: 'swal-overlay-on-top'
							}
						});
						    Abort();
						return;
					}
						 if (Montant < 300) {
						Swal.fire({
							position: "top-end",
							icon: "error",
							title: "Oops ...",
							text: "300 DH est le montant minimum de paiement.",
							 customClass: {
								popup: 'swal-overlay-on-top'
							}
						});
						    Abort();
						return;
					}
					
	
                if (!validateDealer()) {
                    Abort();
                } else {
                    var act = "enregistrer_dealer";
                    id_operateur = $("#operateur").val();
                    if (id_operateur!=1 && id_operateur!=2 && id_operateur!=3) {
                       // Abort();
                        Swal.fire(
                            {   
                                position: "top-end",
                                type: "Erreur",
                                title: "Oops ...",
                                text: "Merci de Choisire l'operateur!"
                            });
                            Abort();
                    }
                    var date = $('#date').val();
                   
                    

                    bootbox.confirm(
                        {
                            message: "Vous voulez vraiment Ajouter ce Dealer ?",
                            buttons:
                            {
                                confirm:
                                {
                                    label: 'Oui',
                                    className: 'btn-success'
                                },
                                cancel:
                                {
                                    label: 'Non',
                                    className: 'btn-danger'
                                }
                            },
                            callback: function(result)
                            {
                                if (result==true) {
                                    $.post( "load_content.php",{action:act,id_operateur:id_operateur,numero_de_ligne_orange:numero_de_ligne_orange,numero_de_ligne_inwi:numero_de_ligne_inwi,numero_de_telephone_iam:numero_de_telephone_iam,date:date,Montant:Montant}, function( data ) {
                                       location.reload(); 
                                    });
                                }
                            }
                        });
                    

                 }               
            }


 function showModalValidationBein(row) {
                // Populate the modal with payment details
                var id_fichier = row.id_fichier
                var montant = row.Montant
                var beinsport = row.beinsport
                var post_user = row.post_user
                var commission = row.commision;
                // Show the modal
                var act = "load_showModalValidationBein";
                clear_modal_content();
                $.post( "load_content.php",{action:act,id_fichier,montant,beinsport,commission,post_user:post_user}, function( data ) {
                    $(".modal-content").html(data);
                }); 
            }



            function showModalValidationPaiement(row) {
                // Populate the modal with payment details
                var id_paiement = row.id_paiement
                var operateur = row.nom_fr
                var type_paiement = row.type_paiement
                var montant = row.montant
                var post_user = row.post_user
                var commission = 0;
                // Show the modal
                var act = "load_showModalValidationPaiement";
                clear_modal_content();
                $.post( "load_content.php",{action:act,id_paiement,operateur,type_paiement,montant,commission,post_user:post_user}, function( data ) {
                    $(".modal-content").html(data);
                }); 
            }


     function showModalValidationDealr(row) {
                // Populate the modal with payment details
                var id_paiement = row.id
                var operateur = row.nom_fr
                var type_paiement = row.type_paiement
                var montant = row.montant
                var post_user = row.post_user
                var commission = 0;
                // Show the modal
                var act = "load_showModalValidationDealer";
                clear_modal_content();
                $.post( "load_content.php",{action:act,id_paiement,operateur,type_paiement,montant,commission,post_user:post_user}, function( data ) {
                    $(".modal-content").html(data);
                }); 
            }
			

            function ajax_validate_paiement() {

                var act = "ajax_validate_paiement";
                var id_paiement = $('#id_paiement').val();
                var commission = $('#commission').val();

                $.post( "load_content.php",{action:act,id_paiement:id_paiement,commission:commission}, function( data ) {
                  //alert(data);
                  //console.log(data);
                       location.reload(); 
                });
            }
			
			 function ajax_validate_bein() {

                var act = "ajax_validate_bein";
                var id_paiement = $('#id_paiement').val();
                var commission = $('#commission').val();

                $.post( "load_content.php",{action:act,id_paiement:id_paiement,commission:commission}, function( data ) {
                  //alert(data);
                  //console.log(data);
                       location.reload(); 
                });
            }
			
			
			 function ajax_validate_dealer() {

                var act = "ajax_validate_dealer";
                var id_paiement = $('#id_paiement').val();
                var commission = $('#commission').val();

                $.post( "load_content.php",{action:act,id_paiement:id_paiement,commission:commission}, function( data ) {
                  //alert(data);
                  //console.log(data);
                       location.reload(); 
                });
            }
			
			
			
			   function refuser_paiement(id_paiement) {
                var act = "refuser_paiement";
                bootbox.confirm(
                    {
                        message: "Voulez-vous vraiment refuser ce paiement?",
                        buttons:
                        {
                            confirm:
                            {
                                label: 'Oui',
                                className: 'btn-success'
                            },
                            cancel:
                            {
                                label: 'Non',
                                className: 'btn-danger'
                            }
                        },
                        callback: function(result)
                        {
                            if (result==true) {
                                $.post( "load_content.php",{action:act,id_paiement:id_paiement}, function( data ) {
                                   location.reload(); 
                                });
                            }
                        }
                    });
            }
			
			
			 function refuser_paiement_deal(id_paiement) {
                var act = "refuser_paiement_deal";
                bootbox.confirm(
                    {
                        message: "Voulez-vous vraiment refuser ce Dealer?",
                        buttons:
                        {
                            confirm:
                            {
                                label: 'Oui',
                                className: 'btn-success'
                            },
                            cancel:
                            {
                                label: 'Non',
                                className: 'btn-danger'
                            }
                        },
                        callback: function(result)
                        {
                            if (result==true) {
                                $.post( "load_content.php",{action:act,id_paiement:id_paiement}, function( data ) {
                                   location.reload(); 
                                });
                            }
                        }
                    });
            }
			
			
			
			function refuser_bein(id_paiement) {
                var act = "refuser_bein";
                bootbox.confirm(
                    {
                        message: "Voulez-vous vraiment refuser ce demande?",
                        buttons:
                        {
                            confirm:
                            {
                                label: 'Oui',
                                className: 'btn-success'
                            },
                            cancel:
                            {
                                label: 'Non',
                                className: 'btn-danger'
                            }
                        },
                        callback: function(result)
                        {
                            if (result==true) {
                                $.post( "load_content.php",{action:act,id_paiement:id_paiement}, function( data ) {
                                   location.reload(); 
                                });
                            }
                        }
                    });
            }
			
			
			
			
			

				 function printDiv(divId,id_paiement) {
							var content = document.getElementById(divId).innerHTML;
							var originalContent = document.body.innerHTML;
							var act='printDiv';
							document.body.innerHTML = content; // Remplace le body par le contenu ciblé
							window.print(); // Lance l'impression
							document.body.innerHTML = originalContent; // Restaure le contenu initial après impression
							
							 $.post( "load_content.php",{action:act,id_paiement ,id_paiement}, function( data ) {
									location.reload();
							}); 
				
				}
						
						
						 function printDivb(divId,id_paiement) {
							var content = document.getElementById(divId).innerHTML;
							var originalContent = document.body.innerHTML;
							var act='printDivb';
							document.body.innerHTML = content; // Remplace le body par le contenu ciblé
							window.print(); // Lance l'impression
							document.body.innerHTML = originalContent; // Restaure le contenu initial après impression
						 $.post( "load_content.php",{action:act,id_paiement ,id_paiement}, function( data ) {
									location.reload();
							}); 
				
				}
		
