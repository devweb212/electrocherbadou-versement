(function ($) {
    'use strict';

    function showMessage(message, type) {
        if (window.Swal) {
            Swal.fire({
                icon: type || 'info',
                text: message
            });
        } else {
            window.alert(message);
        }
    }

    function confirmAction(message, callback) {
        if (window.bootbox) {
            window.bootbox.confirm({
                message: message,
                buttons: {
                    confirm: { label: 'Oui', className: 'btn-success' },
                    cancel: { label: 'Non', className: 'btn-danger' }
                },
                callback: function (confirmed) {
                    if (confirmed) {
                        callback();
                    }
                }
            });
            return;
        }

        if (window.confirm(message)) {
            callback();
        }
    }

    function csrfToken() {
        return $('[name="csrf_token"]').first().val()
            || $('#livraison-validation-csrf').val()
            || '';
    }

    function send(action, values, callback) {
        values = values || {};
        values.action = action;
        values.csrf_token = csrfToken();

        return $.ajax({
            url: 'livraison_ajax.php',
            method: 'POST',
            data: values,
            dataType: 'json'
        }).done(function (response) {
            if (!response.success) {
                showMessage(response.message, 'error');
                return;
            }
            if (callback) {
                callback(response);
            }
        }).fail(function (xhr) {
            var message = 'La requête a échoué.';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            }
            showMessage(message, 'error');
        });
    }

    window.livraisonOpenForm = function (button) {
        var form = $('#livraison-form')[0];
        form.reset();
        $('#id_livraison').val('');
        $('#pays_destination').val('').trigger('change');
        $('#mode').val('Livraison à domicile');
        $('#livraison-current-attachment').text('');
        $('#livraison-form-modal .modal-title').text('RAK EURO LOGISTICS - Nouveau colis');

        if (button) {
            var shipment = JSON.parse($(button).attr('data-shipment'));
            $('#id_livraison').val(shipment.id_livraison);
            $('#pays_destination').val(shipment.pays_destination).trigger('change');
            $('#mode').val(shipment.mode);
            $('#nom_prenom').val(shipment.nom_prenom);
            $('#telephone').val(shipment.telephone);
            $('#adresse').val(shipment.adresse);
            $('#ville').val(shipment.ville);
            $('#code_postal').val(shipment.code_postal || '');
            $('#date_livraison').val(shipment.date_livraison);
            $('#montant_livraison').val(shipment.montant_livraison);
            if (shipment.attachment_path) {
                $('#livraison-current-attachment').text('Pièce jointe existante conservée si aucun nouveau fichier n’est choisi.');
            }
            $('#livraison-form-modal .modal-title').text('RAK EURO LOGISTICS - Modifier le colis');
        } else {
            $('#date_livraison').val(new Date().toISOString().slice(0, 10));
        }

        $('#livraison-form-modal').modal('show');
    };

    window.livraisonOpenValidationModal = function (button) {
        var shipment = JSON.parse($(button).attr('data-shipment'));
        var details = [
            ['Référence colis', shipment.reference_colis],
            ['Destinataire', shipment.nom_prenom],
            ['Téléphone', shipment.telephone],
            ['Adresse', shipment.adresse],
            ['Ville / code postal', shipment.ville + (shipment.code_postal ? ' ' + shipment.code_postal : '')],
            ['Pays de destination', shipment.pays_destination || 'Non renseigné'],
            ['Mode', shipment.mode],
            ['Montant de livraison', shipment.montant_livraison + ' DH']
        ];
        var list = $('#livraison-validation-details').empty();
        details.forEach(function (item) {
            $('<dt class="col-sm-4">').text(item[0]).appendTo(list);
            $('<dd class="col-sm-8">').text(item[1] || '').appendTo(list);
        });
        $('#livraison-validation-id').val(shipment.id_livraison);
        $('#livraison-validation-commission').val('');
        $('#livraison-validation-modal').modal('show');
    };

    window.livraisonInitializeTable = function () {
        if (!$.fn.DataTable) {
            return;
        }

        var table = $('#livraison-table, #livraison-validation-table, #livraison-commission-table').DataTable({
            responsive: true,
            order: [[0, 'desc']]
        });
        $('#livraison-status-filter').on('change', function () {
            var statusColumn = $('#livraison-table thead th.livraison-status-column').index();
            if (statusColumn >= 0) {
                table.column(statusColumn).search(this.value).draw();
            }
        });
    };

    $(function () {
        if ($.fn.select2) {
            $('#pays_destination').select2({
                dropdownParent: $('#livraison-form-modal'),
                width: '100%'
            });
        }

        $('#livraison-form').on('submit', function (event) {
            event.preventDefault();
            var submitButton = $(this).find('[type="submit"]');
            if (submitButton.prop('disabled')) {
                return;
            }
            submitButton.prop('disabled', true);
            var formData = new FormData(this);
            formData.append('action', 'save_shipment');
            $.ajax({
                url: 'livraison_ajax.php',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json'
            }).done(function (response) {
                if (!response.success) {
                    submitButton.prop('disabled', false);
                    showMessage(response.message, 'error');
                    return;
                }
                window.location.reload();
            }).fail(function (xhr) {
                submitButton.prop('disabled', false);
                showMessage(xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'La requête a échoué.', 'error');
            });
        });

        $('#livraison-validation-form').on('submit', function (event) {
            event.preventDefault();
            var form = this;
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }
            var submitButton = $(form).find('[type="submit"]');
            if (submitButton.prop('disabled')) {
                return;
            }
            submitButton.prop('disabled', true);
            send('validate_shipment', {
                id_livraison: $('#livraison-validation-id').val(),
                commission_amount: $('#livraison-validation-commission').val()
            }, function () {
                $('#livraison-validation-modal').modal('hide');
                window.location.reload();
            }).always(function () {
                submitButton.prop('disabled', false);
            });
        });
    });

    window.livraisonRejectShipment = function (id) {
        confirmAction('Refuser ce colis ?', function () {
            send('reject_shipment', { id_livraison: id }, function () {
                window.location.reload();
            });
        });
    };

    window.livraisonValidateCommission = function (id) {
        confirmAction('Valider et créditer cette commission au compte du Commercial ?', function () {
            send('validate_commission', { id_livraison: id }, function () {
                window.location.reload();
            });
        });
    };
}(jQuery));
