<?php

	class get_item{
		
		private $db;
	
		function __construct($con)
		{
				$this->db = $con;
		}
		public function get_invoice_number($get_invoice){
			try {
				$stmt = $this->db->prepare($get_invoice);
				$stmt->execute();
				if ($stmt->rowCount()>0) {
					while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
						$invoice_number = $row['invoice_number'];
						$invoice_number ++;
						$number = sprintf('%010d', $invoice_number);
						header('Location: sales.php?invoice='.$number);
					}
				}else{
					header('Location: sales.php?invoice=0000000001');
				}
			} catch (PDOException $e) {
				echo $e->getMessage();
			}
		}
		public function get_product($barcode){
			try
			{
				$stmt = $this->db->prepare("SELECT * FROM `tbl_items` WHERE item_code = :barcode");
				$stmt->execute(array(":barcode"=>$barcode));				
				$row=$stmt->fetch(PDO::FETCH_ASSOC);
				if ($row > 0) {
					return $row;
				}else{
					return false;
					exit();
				}

			} catch (PDOException $e) {
				echo $e->getMessage();
			}
		}

		public function insert_invoice_detail($invoice_number, $item_id, $item_quantity, $item_unit_price, $item_amount, $vat, $total_price){
			try
			{
				// D'abord, obtenir le transaction_id à partir du invoice_number
				$stmt = $this->db->prepare("SELECT transaction_id FROM invoice WHERE invoice_number = :invoice_number");
				$stmt->bindParam(":invoice_number", $invoice_number);
				$stmt->execute();
				$row = $stmt->fetch(PDO::FETCH_ASSOC);
				
				if (!$row) {
					// Vérifier que le Cas_id est disponible
					if (!isset($_SESSION['Cas_id'])) {
						throw new Exception("Session expirée. Veuillez vous reconnecter.");
					}
					
					// Si pas de transaction, en créer une nouvelle
					$stmt = $this->db->prepare("INSERT INTO invoice (invoice_number, customer_name, total_amount_p, amount_paid, cash_change, clerk_id, Cas_id, date_transaction) 
						VALUES (:invoice_number, '', 0, 0, 0, :clerk_id, :Cas_id, NOW())");
					$stmt->bindParam(":invoice_number", $invoice_number);
					$stmt->bindParam(":clerk_id", $_SESSION['Cas_id']);
					$stmt->bindParam(":Cas_id", $_SESSION['Cas_id']);
					$stmt->execute();
					$transaction_id = $this->db->lastInsertId();
				} else {
					$transaction_id = $row['transaction_id'];
				}
				
				// Ensuite, insérer le détail
				$stmt = $this->db->prepare("INSERT INTO `invoice_details` (
					`transaction_id`,
					`item_id`, 
					`item_quantity`, 
					`item_unit_price`, 
					`item_amount`, 
					`vat`, 
					`total_price`
				) VALUES (
					:transaction_id,
					:item_id, 
					:item_quantity, 
					:item_unit_price, 
					:item_amount, 
					:vat, 
					:total_price
				)");
				$stmt->bindParam(":transaction_id", $transaction_id);
				$stmt->bindParam(":item_id", $item_id);
				$stmt->bindParam(":item_quantity", $item_quantity);
				$stmt->bindParam(":item_unit_price", $item_unit_price);
				$stmt->bindParam(":item_amount", $item_amount);
				$stmt->bindParam(":vat", $vat);
				$stmt->bindParam(":total_price", $total_price);
				$stmt->execute();
				return true;
				
			}
			catch(PDOException $e)
			{
				echo $e->getMessage();	
				return false;
			}
		}

		public function load_items($invoice){
			try {
				$pre_load = $this->db->prepare("SELECT 
					id.id,
					id.item_id,
					id.item_quantity,
					id.item_unit_price,
					id.item_amount,
					id.vat,
					id.total_price,
					i.item_name,
					inv.invoice_number
				FROM `invoice_details` id
				LEFT JOIN `tbl_items` i ON id.`item_id` = i.`item_id`
				LEFT JOIN `invoice` inv ON id.`transaction_id` = inv.`transaction_id`
				WHERE inv.`invoice_number` = :invoice");
                $pre_load->bindParam(':invoice', $invoice, PDO::PARAM_STR);
				$pre_load->execute();
				if ($pre_load->rowCount()>0) {
					$x = 1;
					while ($items = $pre_load->fetch(PDO::FETCH_ASSOC)) {
						?>
					        <tr data-id="<?php echo $items['id']; ?>">
					        	<td class="text-center"><?php echo $x++; ?></td>
								<td class=""><?php echo $items['item_name']; ?></td>
								<td class="text-right"><?php echo number_format($items["item_unit_price"], 2); ?></td>
								<td class="text-right"><?php echo $items["item_quantity"]; ?></td>
								<td class="text-right"><?php echo number_format($items["item_amount"], 2); ?></td>
								<td class="text-right"><?php echo number_format($items["vat"], 2); ?></td>
								<td class="text-right"><?php echo number_format($items["total_price"], 2); ?></td>
								<td>
									<button class="btn btn-danger btn-sm delete-item" data-id="<?php echo $items['id']; ?>">
										<i class="fa fa-trash"></i>
									</button>
								</td>
							</tr>
										name="item_quantity[]" 
										min="1"
										data-id="<?php echo $items['id']; ?>"
										<?php echo $items['invoice_statut'] === 'completed' ? 'readonly' : ''; ?>>
								</td>
								<td class="text-right"><?php echo number_format($items['item_amount'], 2); ?></td>
		                        <td class="text-right"><?php echo number_format($items["vat"], 2); ?></td>
		                        <td class="text-right"><?php echo number_format($items["total_price"], 2); ?></td>
								</td>
								<!-- <td><i><img src="./demo/peso.png" width="12"></i><a class="total_price_per_item" disabled><?php echo $items["item_price"]?></div></td> -->
								<td><a href="./remove_item.php?id=<?php echo $items['id']."&invoice=".$invoice."&item_id=".$items['item_id']; ?>" data-index="" id="" class="btn btn-icon btn-primary btn-danger btn-sm"><i class="fe fe-trash"></i></a></td>
							</tr>	
							<!-- <script>
								$(document).ready(function(){
									$('.quantity_<?php echo $items['id']; ?>').on('change',function(){								
										var quantity = $(this).val();
										var item_price = <?php echo $items['item_price']; ?>;
										var total_price_per_item = item_price * quantity;
										if (quantity < 1) {
											$(this).val(1);
											return false;
										}else{
											 $('#total_price_per_item_<?php echo $items['item_id']; ?>').val(total_price_per_item.toFixed(2));
											 $('#barcode').focus();
										}
									})
								});
								$(document).ready(function(){
								    $(".<?php echo 'remove_'.$items["id"];?>").click(function(){
								    	var value = $(this).data('index');
								        $("tr").remove("#<?php echo 'remove_'.$items["id"];?>");
								    });
								}); 
							</script> -->
						<?php
					}
				}
			} catch (PDOException $e) {
				echo $e->getMessage();	
				return false;
			}
		}
		public function update_stock_out_item_quantity($item_id, $quantity){
				$stmt = $this->db->prepare("UPDATE `tbl_items` SET `item_quantity`= `item_quantity` - :quantity WHERE `item_id` = :item_id");
				$stmt->bindParam(":quantity", $quantity);
				$stmt->bindParam(":item_id", $item_id);
				$stmt->execute();
				return true;
		}
		public function update_stock_in_item_quantity(){

		}

		public function update_invoice_status($invoice_number, $status){
			try {
				$stmt = $this->db->prepare("UPDATE invoice_details SET invoice_statut = :status WHERE invoice_number = :invoice_number");
				$stmt->bindParam(":status", $status);
				$stmt->bindParam(":invoice_number", $invoice_number);
				return $stmt->execute();
			} catch(PDOException $e) {
				echo $e->getMessage();
				return false;
			}
		}

		public function get_total_payment($invoice){
			try
			{
				$stmt = $this->db->prepare("SELECT COALESCE(ROUND(SUM(id.total_price), 2), 0.00) as total_payment 
					FROM invoice_details id
					INNER JOIN invoice i ON i.transaction_id = id.transaction_id
					WHERE i.invoice_number = :invoice");
				$stmt->bindParam(':invoice', $invoice, PDO::PARAM_STR);
				$stmt->execute();
				$row = $stmt->fetch(PDO::FETCH_ASSOC);
				return number_format($row['total_payment'], 2);
			} catch (PDOException $e) {
				error_log($e->getMessage());
				return '0.00';
			}
		}

		public function invoice_success($invoice_number, $total_amount_p, $amount_paid, $cash_change, $Cas_id, $methode = 'cash'){
			try {
				$stmt = $this->db->prepare("INSERT INTO `invoices`(
					`invoice_number`,
					`total_amount_p`,
					`amount_paid`,
					`cash_change`,
					`date_transaction`,
					`clerk_id`,
					`Cas_id`,
					`methode`
				) VALUES (
					:invoice_number,
					:total_amount_p,
					:amount_paid,
					:cash_change,
					NOW(),
					:clerk_id,
					:Cas_id,
					:methode
				)");
				
				$clerk_id = $Cas_id; // Utilisation du même ID pour clerk_id et Cas_id
				
				$stmt->bindParam(":invoice_number", $invoice_number);
				$stmt->bindParam(":total_amount_p", $total_amount_p);
				$stmt->bindParam(":amount_paid", $amount_paid);
				$stmt->bindParam(":cash_change", $cash_change);
				$stmt->bindParam(":clerk_id", $clerk_id);
				$stmt->bindParam(":Cas_id", $Cas_id);
				$stmt->bindParam(":methode", $methode);
				$stmt->execute();
				return true;
			} catch (PDOException $e) {
				echo $e->getMessage();
			}

		}

		public function get_invoice_details($id){
			try
			{
				$stmt = $this->db->prepare("SELECT * FROM `invoice_details` WHERE id = :id");
				$stmt->execute(array(":id"=>$id));				
				$row=$stmt->fetch(PDO::FETCH_ASSOC);
				if ($row > 0) {
					return $row;
				}else{
					return false;
					exit();
				}

			} catch (PDOException $e) {
				echo $e->getMessage();
			}
		}

		public function remove_item($id){
			try {

				$stmt = $this->db->prepare("DELETE FROM `invoice_details` WHERE id = :id");
				$stmt->execute(array(":id"=>$id));
				if ($stmt) {
					return true;
				}else{
					return false;
				}

			} catch (PDOException $e) {
				echo $e->getMessage();
			}
		}

		public function return_stock_quantity($item_id, $item_quantity){
			try {
				$stmt = $this->db->prepare("UPDATE `tbl_items` SET `item_quantity`= `item_quantity` + :item_quantity WHERE `item_id` = $item_id");
				$stmt->bindParam(":item_id", $item_id);
				$stmt->bindParam(":item_quantity", $item_quantity);
				if ($stmt) {
					return true;
				}else{
					return false;
				}
			} catch (PDOException $e) {
				echo $e->getMessage();
			}
		}

	}
?>