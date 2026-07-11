<?php
  include 'includes/session.php';

  $id = $_POST['id'];
  $conn = $pdo->open();

  $output = array(
        'list'=>'', 'name'=>'', 'email'=>'', 'phone'=>'', 
        'address'=>'', 'transaction'=>'', 'total'=>'', 'status'=>'', 
        'contact_link'=>'', 'whatsapp_link'=>'', 'map_link'=>''
    );

  try {
    $stmt = $conn->prepare("SELECT *, details.quantity AS qty, sales.id AS salesid FROM details 
                LEFT JOIN products ON products.id=details.product_id 
                LEFT JOIN sales ON sales.id=details.sales_id 
                LEFT JOIN users ON users.id=sales.user_id 
                WHERE details.sales_id=:id");
    $stmt->execute(['id'=>$id]);

    $total = 0;
    foreach($stmt as $row){
      $output['name'] = $row['firstname'].' '.$row['lastname'];
      $output['email'] = $row['email'];
      
      // --- Contact & WhatsApp Logic ---
      $phone = (!empty($row['contact_info'])) ? $row['contact_info'] : '';
      $output['phone'] = $phone;
            
            if(!empty($phone)){
                $output['contact_link'] = "tel:".$phone;
                // Format for WhatsApp (Kenya 254)
                $clean_phone = preg_replace('/[^0-9]/', '', $phone);
                if(substr($clean_phone, 0, 1) == '0'){
                    $clean_phone = '254' . substr($clean_phone, 1);
                }
                $output['whatsapp_link'] = "https://wa.me/".$clean_phone;
            }

      // --- Address & Google Maps Logic ---
      $address = (!empty($row['address'])) ? $row['address'] : 'No Address Stored';
      $output['address'] = $address;
            $output['map_link'] = "https://www.google.com/maps/search/?api=1&query=".urlencode($address);

      $output['transaction'] = $row['pay_id'];
      $output['status'] = $row['status'] ?? 'Pending';

      $subtotal = $row['price'] * $row['qty'];
      $total += $subtotal;
      $output['list'] .= "
        <tr>
          <td>".$row['name']."</td>
          <td>KSh ".number_format($row['price'], 2)."</td>
          <td>".$row['qty']."</td>
          <td>KSh ".number_format($subtotal, 2)."</td>
        </tr>
      ";
    }
    $output['total'] = 'KSh '.number_format($total, 2);
  }
  catch(PDOException $e) {
    $output['list'] = "Error: " . $e->getMessage();
  }

  $pdo->close();
  echo json_encode($output);
?>