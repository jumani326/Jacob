<?php 
include 'includes/check_session.php';
include 'includes/header.php'; 

// Si aucun numéro de facture n'est fourni, on en génère un nouveau
if (!isset($_GET['invoice'])) {
    header('Location: generate_invoice.php');
    exit();
}
?>
 <body class="">
    <div class="page">
    	<div class="page-main">
	<?php include 'includes/topbar.php'; ?>
		<div class="my-3 my-md-5">
          	<div class="container-fluid">
           		<div class="row">
           			<div class="col">
           				<div class="card">
           					<div class="example" style="padding: 5px; padding-bottom: 0;">
		                        <form method="POST" action="add_item.php">
			                        <div class="row">
			                        	<input type="text" name="invoice_number" hidden="" value="<?php echo isset($_GET['invoice']) ? $_GET['invoice'] : ''; ?>">
			                        	<div class="form-group col-4">
				                          <label class="form-label">Enter Quanity</label>
				                          	<div class="input-icon">
				                            <input type="number" class="form-control" placeholder="Quantity" id="quantity_item" name="quantity" value="1">
				                          </div>
				                        </div>
				                        <div class="form-group col-8">
				                          <label class="form-label">Scan / Enter Item Code</label>
				                          	<div class="input-icon">
				                            <span class="input-icon-addon">
				                              <i><img src="./demo/menu/barcode.png" class="menu-icon" style="padding: 1px; margin-top: 5px; padding-left: 5px; "></i>
				                            </span>
				                            <input type="text" class="form-control" placeholder="Scan / Enter Item Code" id="barcode" name="barcode" autofocus="">
				                          </div>
				                        </div>
				                        <div class="col">
				                        	<?php
				                        		if (isset($_SESSION['invalid_item'])) {
				                        			echo '<div class="alert alert-danger" role="alert"> Item not found! </div>';
				                        		}elseif(isset($_SESSION['less_qty'])){
				                        			echo '<div class="alert alert-danger" role="alert"> Invalid Quantity </div>';
				                        		}			                        		
				                        		session_unset();
											?>
				                        </div>
			                        </div>
			                        <button type="submit" name="add" style="display: none">Add</button>
			                    </form>
		                      </div>
           						<div style="padding: 5px;">
           							<form action="test.php" method="POST" id="frm1">
           							<table class="table table-striped table-dark table-sm">
									  <thead>
									    <tr id="thead">
									    	<th style="width: 2px;" class="text-capitalize">Item#</th>
									      	<th style="width: 40%;" class="text-capitalize">Item Name</th>
									      	<th style="width: 15%;" class="text-capitalize text-right">Unit Price</th>
									      	<th style="width: 10%;" class="text-capitalize text-right">Quantity</th>
									      	<th style="width: 15%;" class="text-capitalize text-right">Net Price</th>
									      	<th style="width: 10%;" class="text-capitalize text-right">Vat 12%</th>
									      	<th style="width: 15%;" class="text-capitalize text-right">Total</th>
									      	<th class="text-capitalize">Action</th>
									    </tr>
									  </thead>
									  <tbody id="list">
									  	<?php
                                        if(isset($_GET['invoice'])) {
                                            $pdo->load_items($_GET['invoice']);
                                        }
									  	 ?>
									  </tbody>
									</table>										
           						</form>
           								
           						</div>
           				</div>
           			</div>
           			<div class="col-lg-4 col">
           				<div class="card">
           					<div class="card-body bg-dark text-white">
           						Total Payment :
           						<div class="input-icon">
		                            <span class="input-icon-addon"> <i> <img src="./demo/peso_dark.png" width="20"></i></span>
		                            <input type="text" name="total_payment" id="total_payment" class="form-control form-control-lg text-right tst" value="<?php echo isset($_GET['invoice']) ? $pdo->get_total_payment($_GET['invoice']) : '0.00'; ?>" autocomplete="none" readonly> 
		                        </div>
		                        <button type="submit" class="btn btn-success float-right" style="margin-top: 5px; border-radius: 0;" data-toggle="modal" data-target="#cash_out" id="compute" name="compute">Ctrl+Enter</button>
           					</div>
           				</div>
           			</div>
          		</div>
        	</div>
      	</div>
      	<div class="modal bd-example-modal-sm" id="cash_out" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
		  <div class="modal-dialog">
		    <div class="modal-content">
		     	<div class="card">
		     		<form method="POST" action="cash_out.php" id="frm_cash_out">
					  <div class="card-header">
					    <h3 class="card-title">Cash Out</h3>
					    <div class="card-options">
					        <a href="#" class="btn btn-danger btn-sm">Cancel</a>
					        <a href="#" class="btn btn-primary btn-sm ml-2">Close</a>
					    </div>
					  </div>
					  <div class="card-body">
					  	<input type="text" name="invoice_number" hidden="" value="<?php echo isset($_GET['invoice']) ? $_GET['invoice'] : ''; ?>">
						  <div class="form-group">
						    <label class="form-label">Méthode de Paiement<span class="form-required">*</span></label>
						    <select class="form-control" id="payment_method" name="payment_method" required>
						      <option value="cash">Cash</option>
						      <option value="waafi">WAAFI</option>
						      <option value="dmoney">D-Money</option>
						      <option value="cacpay">CacPAY</option>
						    </select>
						  </div>
						  <div class="form-group">
						    <label class="form-label">Total Payment<span class="form-required">*</span></label>
						    <input type="text" readonly="" value="<?php echo isset($_GET['invoice']) ? $pdo->get_total_payment($_GET['invoice']) : '0.00'; ?>" class="form-control text-right tst" id="total_payment" name="total_payment" required="">
						  </div>
						  <div id="cash_fields">
						    <div class="form-group">
						      <label class="form-label">Cash Tendered<span class="form-required">*</span></label>
						      <input type="number" class="form-control text-right tst" id="cash_tendered" name="cash_tendered" required="" min="0">
						    </div>
						    <div class="form-group">
						      <label class="form-label">Change<span class="form-required">*</span></label>
						      <input type="text" class="form-control text-right tst" id="change" value="0.00" readonly="" name="change">
						    </div>
						  </div>

						  <div id="mobile_payment_details" style="display: none;">
						    <div class="form-group">
						      <label class="form-label">Nom du client<span class="form-required">*</span></label>
						      <input type="text" class="form-control" id="customer_name" name="customer_name">
						    </div>
						    <div class="form-group">
						      <label class="form-label">Numéro de téléphone<span class="form-required">*</span></label>
						      <input type="text" class="form-control" id="phone_number" name="phone_number" placeholder="Ex: 77123456">
						    </div>
						  </div>

						  <div class="form-group">
					  		<button type="submit" name="cash_out" hidden="" id="btn_cash_out">Submit</button>
						  </div>
					  </div>
					</form>
				</div>
		    </div>
		  </div>
		</div>
		<?php include 'includes/footer.php'; ?>
      </div>
	</div>
	<script src="./assets/js/vendors/jquery-3.2.1.min.js"></script>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
	<script>
		$(function(){
            // Configuration de l'autocomplétion
            $("#barcode").autocomplete({
                source: "search_items.php",
                minLength: 2,
                select: function(event, ui) {
                    event.preventDefault();
                    $("#barcode").val(ui.item.code);
                    
                    // Déclencher la touche Entrée après la sélection
                    var e = jQuery.Event("keydown");
                    e.keyCode = 13;
                    $("#barcode").trigger(e);
                }
            }).autocomplete("instance")._renderItem = function(ul, item) {
                var stock_status = '';
                if (item.quantity <= 0) {
                    stock_status = ' <span class="out-of-stock">(Rupture de stock)</span>';
                } else if (item.quantity <= 5) {
                    stock_status = ' <span class="quantity-warning">(Stock bas: ' + item.quantity + ')</span>';
                }
                
                return $("<li>")
                    .append("<div>" + item.label + stock_status + "<br>Prix: " + item.price + "</div>")
                    .appendTo(ul);
            };
            // Gestion de l'événement entrée sur le champ code-barres
            // Gestion de la saisie du code-barres
            // Créer un div pour les messages d'erreur/succès
            if ($('#message-box').length === 0) {
                $('.example').prepend('<div id="message-box" class="alert" style="display: none;"></div>');
            }

            function showMessage(message, type) {
                $('#message-box')
                    .removeClass()
                    .addClass('alert alert-' + type)
                    .html(message)
                    .fadeIn()
                    .delay(3000)
                    .fadeOut();
            }

            $('#barcode').on('keydown', function(event) {
                if (event.keyCode === 13) { // Touche Entrée
                    event.preventDefault();
                    var barcode = $(this).val().trim();
                    var quantity = parseInt($('#quantity_item').val());
                    var invoiceNumber = $('input[name="invoice_number"]').val();

                    // Validations
                    if (!barcode) {
                        showMessage('Veuillez scanner ou saisir un code produit', 'warning');
                        return;
                    }
                    if (!invoiceNumber) {
                        showMessage('Numéro de facture manquant', 'danger');
                        window.location.href = 'generate_invoice.php';
                        return;
                    }
                    if (quantity < 1) {
                        showMessage('La quantité doit être supérieure à 0', 'warning');
                        return;
                    }
                    
                    // Vérifier si la session est toujours active
                    if (!$('input[name="invoice_number"]').length) {
                        window.location.href = 'index.php';
                        return;
                    }

                    // Soumettre avec AJAX
                    $.ajax({
                        type: 'POST',
                        url: 'add_item.php',
                        data: {
                            barcode: barcode,
                            quantity: quantity,
                            invoice_number: invoiceNumber,
                            add: true
                        },
                        dataType: 'json',
                        success: function(response) {
                            if (response.success) {
                                showMessage(response.message, 'success');
                                $('#barcode').val('').focus();
                                
                                // Rafraîchir le tableau et le total
                                $('#list').load(window.location.href + ' #list > *', function() {
                                    updateTotalPayment();
                                });
                            } else {
                                if (response.message === 'Session expirée. Veuillez vous reconnecter.') {
                                    window.location.href = 'index.php?error=expired';
                                    return;
                                }
                                showMessage(response.message, 'danger');
                                $('#barcode').select(); // Sélectionner le texte pour faciliter la nouvelle saisie
                            }
                        },
                        error: function(xhr) {
                            if (xhr.status === 401) {
                                window.location.href = 'index.php?error=expired';
                                return;
                            }
                            showMessage('Erreur de communication avec le serveur', 'danger');
                        }
                    });
                }
            });

            // Fonction pour mettre à jour le total
            function updateTotalPayment() {
                var invoiceNumber = $('input[name="invoice_number"]').val();
                $.ajax({
                    type: 'POST',
                    url: 'get_total.php',
                    data: { invoice_number: invoiceNumber },
                    success: function(total) {
                        // Met à jour les deux champs total_payment (dans la calculatrice et dans le modal)
                        $('.tst#total_payment').val(total);
                        $('#cash_out #total_payment').val(total);
                    },
                    error: function(xhr, status, error) {
                        console.error('Erreur lors de la mise à jour du total:', error);
                        showMessage('Erreur lors de la mise à jour du total', 'danger');
                    }
                });
            }
			
			$('#payment_method').change(function() {
				var method = $(this).val();
				if (method === 'cash') {
					$('#mobile_payment_details').hide();
					$('#cash_fields').show();
					$('#cash_tendered').prop('required', true);
					$('#customer_name').prop('required', false);
					$('#phone_number').prop('required', false);
				} else {
					$('#mobile_payment_details').show();
					$('#cash_fields').hide();
					$('#cash_tendered').prop('required', false);
					$('#customer_name').prop('required', true);
					$('#phone_number').prop('required', true);
				}
			});
			
			$('#frm_cash_out').submit(function(e){
				var method = $('#payment_method').val();
				
				if (method === 'cash') {
					var cash = $('#cash_tendered').val();
					var total_payment = $('#total_payment').val();
					var change = cash - total_payment;

					cash = parseFloat(cash);
					total_payment = parseFloat(total_payment);
					
					if (cash < total_payment) {
						alert("Invalid Pay Amount");
						return false;
					}
				} else {
					// Validation pour les paiements mobiles
					var name = $('#customer_name').val();
					var phone = $('#phone_number').val();
					
					if (!name || !phone) {
						alert("Please fill in all required fields");
						return false;
					}
					
					// Validation simple du numéro de téléphone
					if (!/^\d{8,}$/.test(phone)) {
						alert("Please enter a valid phone number");
						return false;
					}
				}
				return true;
			});			
			$('body').keydown(function(event){
				if (event.ctrlKey && event.keyCode === 13) {
						$('#compute').trigger('click');
						$('#cash_out').on('shown.bs.modal', function (e) {
						$('#cash_tendered').focus();
						});
						$('#cash_out').on('hidden.bs.modal', function (e) {
						$('#barcode').focus();
						});
						
				}
			});

			// sum
			$('#cash_tendered').keyup(function(){
				var cash = $('#cash_tendered').val();
				var total_payment = $('#total_payment').val();
				var change = cash - total_payment;
				if (change < 0) {
					$('#change').val('0.00');

				}else{
					$('#change').val(change.toFixed(2));
				}

			});
			// sum

			$('#quantity_item').on('change', function(){
				var x = $(this).val();
				if (x < 1) {
					$(this).val(1);
				}
			})
		})

		$
	</script>
	<style type="text/css">
		.tst{
			font-family: calibri; 
			font-size: 30px; 
			text-indent: 10px; 
			color: red;
		}
		.tst:focus, .tst:read-only{
			font-family: calibri; 
			font-size: 30px; 
			text-indent: 10px; 
			color: red;
		}
        #message-box {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 250px;
            max-width: 350px;
            text-align: center;
        }
        .table-dark {
            border-radius: 5px;
        }
        .quantity-warning {
            color: #ffc107;
            font-weight: bold;
        }
        .out-of-stock {
            color: #dc3545;
            font-weight: bold;
        }
	</style>
  </body>
</html>