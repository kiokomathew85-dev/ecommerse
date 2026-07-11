<?php include 'includes/session.php'; ?>
<?php include 'includes/header.php'; ?>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php include 'includes/navbar.php'; ?>
  <?php include 'includes/menubar.php'; ?>

  <div class="content-wrapper">
    <section class="content-header">
      <h1>Sales History</h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Sales</li>
      </ol>
    </section>

    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header with-border">
              <div class="pull-right">
                <form method="POST" class="form-inline" action="sales_print.php">
                  <div class="input-group">
                    <div class="input-group-addon">
                      <i class="fa fa-calendar"></i>
                    </div>
                    <input type="text" class="form-control pull-right col-sm-8" id="reservation" name="date_range">
                  </div>
                  <button type="submit" class="btn btn-success btn-sm btn-flat" name="print"><span class="glyphicon glyphicon-print"></span> Print Report</button>
                </form>
              </div>
            </div>
            <div class="box-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                  <th class="hidden"></th>
                  <th>Date</th>
                  <th>Buyer Name</th>
                  <th>Transaction ID</th>
                  <th>Amount (KSh)</th>
                  <th>Status</th>
                  <th>Action</th>
                </thead>
                <tbody>
                  <?php
                    $conn = $pdo->open();

                    try{
                      // Optimized Query: We use an alias 'sales_status' to ensure we get the order status, not user status
                      $stmt = $conn->prepare("SELECT *, sales.id AS salesid, sales.status AS sales_status FROM sales LEFT JOIN users ON users.id=sales.user_id ORDER BY sales_date DESC");
                      $stmt->execute();
                      
                      foreach($stmt as $row){
                        // Calculate Total Price for the Order
                        $stmt_details = $conn->prepare("SELECT * FROM details LEFT JOIN products ON products.id=details.product_id WHERE details.sales_id=:id");
                        $stmt_details->execute(['id'=>$row['salesid']]);
                        $total = 0;
                        foreach($stmt_details as $details){
                          $subtotal = $details['price'] * $details['quantity'];
                          $total += $subtotal;
                        }

                        // STATUS LABEL LOGIC
                        $status_val = (int)$row['sales_status']; 
                        switch($status_val){
                            case 1:
                                $status_label = "<span class='label label-info'><i class='fa fa-ship'></i> SHIPPED</span>";
                                break;
                            case 2:
                                $status_label = "<span class='label label-success'><i class='fa fa-check-circle'></i> DELIVERED</span>";
                                break;
                            case 3:
                                $status_label = "<span class='label label-danger'><i class='fa fa-times-circle'></i> CANCELLED</span>";
                                break;
                            default:
                                $status_label = "<span class='label label-warning'><i class='fa fa-clock-o'></i> PENDING</span>";
                                break;
                        }

                        echo "
                          <tr>
                            <td class='hidden'></td>
                            <td>".date('M d, Y', strtotime($row['sales_date']))."</td>
                            <td>".$row['firstname'].' '.$row['lastname']."</td>
                            <td>".$row['pay_id']."</td>
                            <td style='font-weight:bold;'>KSh ".number_format($total, 2)."</td>
                            <td>".$status_label."</td>
                            <td>
                              <button type='button' class='btn btn-info btn-xs btn-flat transact' data-id='".$row['salesid']."' title='View Items'><i class='fa fa-search'></i> View</button>
                              <button type='button' class='btn btn-primary btn-xs btn-flat edit_status' data-id='".$row['salesid']."' data-status='".$status_val."' title='Update Status'><i class='fa fa-edit'></i> Status</button>
                            </td>
                          </tr>
                        ";
                      }
                    }
                    catch(PDOException $e){
                      echo "Error: " . $e->getMessage();
                    }

                    $pdo->close();
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <div class="modal fade" id="modal_status">
      <div class="modal-dialog">
          <div class="modal-content">
              <form method="POST" action="sales_status.php">
                <input type="hidden" class="sales_id" name="id">
                <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal">&times;</button>
                  <h4 class="modal-title"><b>Manage Order Status</b></h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Transaction ID:</label>
                        <input type="text" class="form-control" id="display_id" readonly style="background:#f9f9f9;">
                    </div>
                    <div class="form-group">
                        <label>Select Current Progress:</label>
                        <select class="form-control" name="status" id="status_select">
                            <option value="0">Pending (Awaiting fulfillment)</option>
                            <option value="1">Shipped (In transit)</option>
                            <option value="2">Delivered (Completed)</option>
                            <option value="3">Cancelled (Voided)</option>
                        </select>
                    </div>
                    <p class="text-muted"><small>Note: Setting status to 'Delivered' allows the user to rate the products.</small></p>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-default btn-flat pull-left" data-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-primary btn-flat" name="update_status"><i class="fa fa-save"></i> Save Changes</button>
                </div>
              </form>
          </div>
      </div>
  </div>

  <?php include 'includes/footer.php'; ?>
  <?php include 'includes/sales_modal.php'; ?> 
</div>

<?php include 'includes/scripts.php'; ?>

<script>
$(function(){
  // Initialize DateRange Picker
  $('#reservation').daterangepicker();

  // Load Order Items Detail
  $(document).on('click', '.transact', function(e){
    e.preventDefault();
    $('#transaction').modal('show');
    var id = $(this).data('id');
    $.ajax({
      type: 'POST',
      url: 'transact.php',
      data: {id:id},
      dataType: 'json',
      success:function(response){
        $('#date').html(response.date);
        $('#transid').html(response.transaction);
        $('#detail').prepend(response.list);
        $('#total').html(response.total);
      }
    });
  });

  // Open Update Status Modal
  $(document).on('click', '.edit_status', function(e){
    e.preventDefault();
    var id = $(this).data('id');
    var status = $(this).data('status');
    $('.sales_id').val(id);
    $('#display_id').val(id);
    $('#status_select').val(status);
    $('#modal_status').modal('show');
  });

  // Clean modal data on close
  $("#transaction").on("hidden.bs.modal", function () {
      $('.prepend_items').remove();
  });
});
</script>
</body>
</html>