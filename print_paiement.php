
<?php
    require_once('templates/inc/partials/header.php');
    require_once('templates/inc/partials/main.php');
?>



<div class="container printSaid">
                            <div data-size="A4" style="display: block;margin: 0 auto;  margin-bottom: 0px;margin-bottom: 0.5cm;-webkit-box-shadow: 0 0 0.5cm rgba(0, 0, 0, 0.5);box-shadow: 0 0 0.5cm rgba(0, 0, 0, 0.5);background: url(http://staport.dyndns.org:8083/ok2/img/svg/pattern-1.svg) no-repeat center bottom;  background-size: auto;background-size: cover;padding: 4rem;position: relative;">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="d-flex align-items-center mb-5">
                                            <h2 class="keep-print-font fw-500 mb-0 text-primary flex-1 position-relative">
                                                
                                                <small class="text-muted mb-0 fs-xs">
                                                    
                                                </small>
                                            </h2>
                                        </div>
                                        <h3 class="fw-300 display-4 fw-500 color-primary-600 keep-print-font pt-4 l-h-n m-0">
                                            Paiement
                                        </h3>
                                        <div class="text-dark fw-700 h1 mb-g keep-print-font">
                                            N° XXXXXX
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4 d-flex">
                                        <div class="table-responsive">
                                            <table class="table table-clean table-sm align-self-end">
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            Date paiement :
                                                        </td>
                                                        <td>
                                                            22/12/2024
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <strong>Espace service :</strong>
                                                        </td>
                                                        <td>
                                                            Pos0007
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            Operateur :
                                                        </td>
                                                        <td>
                                                            Orange
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="table-responsive">
                                            <table class="table mt-5">
                                                <thead>
                                                    <tr>
                                                        <th class="border-top-0 table-scale-border-bottom fw-700">Type paiement</th>
                                                        <th class="border-top-0 table-scale-border-bottom fw-700">Desc</th>
                                                        <th class="text-right border-top-0 table-scale-border-bottom fw-700">Total</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td class="text-left strong">Orange Particuliers</td>
                                                        <td class="text-left">+2126 00 00 00 00</td>
                                                        <td class="text-right">255 DHS</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4 ml-sm-auto">
                                        <table class="table table-clean">
                                            <tbody>
                                                <tr class="table-scale-border-top border-left-0 border-right-0 border-bottom-0">
                                                    <td class="text-left keep-print-font">
                                                        <h4 class="m-0 fw-700 h2 keep-print-font color-primary-700">Total</h4>
                                                    </td>
                                                    <td class="text-right keep-print-font">
                                                        <h4 class="m-0 fw-700 h2 keep-print-font">255 DHS</h4>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12">
                                        <h4 class="py-5 text-primary">
                                            BENALY Youssef  , Merci beaucoup. Nous apprécions vraiment votre Service.
                                        </h4>
                                        <p class="mt-2 text-muted mb-0">
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <a id="basic" href="#nada" class="btn btn-lg btn-primary waves-effect waves-themed">
                                                    <span class="fal fa-print mr-1"></span>
                                                    Imprimer
                                                </a>
                        </div>

              
<?php
    require_once('templates/inc/partials/footer.php');
?>

<script type="text/javascript">


            $( document ).ready(function() {
                    
               $('#basic').on("click", function () {
                  $('.printSaid').printThis({
                    base: "print_paiement.php",
                    importCSS: true,
                  });
                });

            });


</script>