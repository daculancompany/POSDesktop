<?php session_start(); ?>
<?php

ini_set('max_execution_time', 0);
require('db_connect.php');
$type = 0;
if (isset($_GET['type'])) {
    $type = 1;
}

$other_amount = 0;
if (isset($_SESSION['other_amount'])) {
    $other_amount = $_SESSION['other_amount'];
}

// Payments are always CASH (charge / cheque disabled)
$payment_type = true;
$_SESSION['payment_type'] = true;

$check_session  = $_SESSION['is_login_yes'];
$settings = "SELECT * FROM tbl_settings";
$result_settings = $db->query($settings);
while ($row = $result_settings->fetchArray()) {
    $tax = $row['tax'];
}

$today = date("Y-m-d");
$start = strtotime('today GMT');
$date_add = date('Y-m-d', strtotime('+1 day', $start));
$query = "SELECT * FROM tbl_sales INNER JOIN tbl_users ON tbl_sales.user_id=tbl_users.user_id  LEFT JOIN tbl_customer ON tbl_sales.cust_id=tbl_customer.cust_id  WHERE  sales_date BETWEEN  '$today' AND '$date_add' AND tbl_sales.user_id='" . $_SESSION['user_id'] . "' AND sales_status!=3 GROUP BY tbl_sales.sales_no ";
$total = 0;
$total_panda = 0;
$counter = 0;
$result = $db->query($query);
while ($row = $result->fetchArray()) {
    $counter++;
    if ($row['sales_type'] == 0) {
        $total += $row['total_amount'];
    } else {
        $total_panda += $row['total_amount'];
    }
}


if (isset($_GET['update'])) {
    $sales_no = $_GET['sales_no'];
    echo "<script> var is_update = true; </script>";
    $salesSelect = "SELECT * FROM tbl_sales INNER JOIN tbl_users ON tbl_sales.user_id = tbl_users.user_id WHERE sales_no='" . $_GET['sales_no'] . "'  ";
    $result_sales = $db->query($salesSelect);
    while ($rowSales = $result_sales->fetchArray()) {
        $sales_date = $rowSales['sales_date'];
        $user = $rowSales['fullname'];
    }
} else {
    echo "<script> var is_update = false; </script>";
}

$beginning = 0;
$beginning_query = "SELECT * FROM tbl_beginning_cash  ";
$result_beginning = $db->query($beginning_query);
while ($row = $result_beginning->fetchArray()) {
    $beginning = $row['amount'];
}

?>
<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>POS</title>
    <link href="../assets/css/icons/icomoon/styles.css" rel="stylesheet" type="text/css">
    <link href="../assets/css/bootstrap.css" rel="stylesheet" type="text/css">
    <link href="../assets/css/core.css" rel="stylesheet" type="text/css">
    <link href="../assets/css/components.css" rel="stylesheet" type="text/css">
    <link href="../assets/css/colors.css" rel="stylesheet" type="text/css">
    <link href="../css/my_css.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="../css/pos.css">
    <!-- <link href="../css/my_css.css" rel="stylesheet" type="text/css" /> -->
</head>

<body>
    <div class="main-div">
        <div class="top-content">
            <div class="logo">
                <img src="../images/logo-final.png">
            </div>
            <div class="search-div">
                <div class="form-group has-feedback has-feedback-left input-text">
                    <?php if (isset($_GET['update'])) {  ?>
                        <input style="padding-right:32px" autocomplete="off" value="<?php if (!empty($_SESSION['pos-custid_update'])) {
                                                                                        echo $_SESSION['pos-customer_update'];
                                                                                    } else {
                                                                                        echo 'Walk-in Customer';
                                                                                    } ?>" class="form-control" placeholder="Customer" type="text" id="customer-input">
                    <?php } else { ?>
                        <input style="padding-right:32px" autocomplete="off" value="<?php if (!empty($_SESSION['pos-customer'])) {
                                                                                        echo $_SESSION['pos-name'];
                                                                                    } else {
                                                                                        echo 'Walk-in Customer';
                                                                                    } ?>" class="form-control" placeholder="Customer" type="text" id="customer-input">
                    <?php } ?>
                    <div class="form-control-feedback">
                        <i class="icon-search4 text-size-base"></i>
                    </div>
                    <span id="searchcustomer" class="glyphicon glyphicon-remove-circle"></span>
                    <div id="show-search-customer"></div>
                </div>
                <div class="form-group has-feedback has-feedback-left input-text product-input" style="width: 447px;">
                    <input autocomplete="off" class="form-control" placeholder="Product" type="text" id="product-input">
                    <div class="form-control-feedback">
                        <i class="icon-search4 text-size-base"></i>
                    </div>
                    <span id="searchproduct" class="glyphicon glyphicon-remove-circle"></span>
                    <div id="show-search"></div>
                </div>
                <div class="form-group has-feedback has-feedback-left input-text product-input">
                    <input class="form-control filterme" style="width: 100px" placeholder="QTY" value="1" type="text" id="quatity-input">
                    <div class="form-control-feedback">
                        <i class="icon-cart text-size-base"></i>
                    </div>
                </div>
                <div class="loader-content product-input" id="show-loader">
                </div>
            </div>
            <div class="left-action">
                <?php if ($_SESSION['session_type'] == "admin") { ?>
                    <a title="Home" class="top-row3-link" href="index.php"> <i class="icon-home2" style="color: #fff"></i></a>
                <?php } else { ?>
                    <a title="Logout" class="top-row3-link" href="../transaction.php?admin-logout=yes"> <i class="icon-switch2"></i></a>
                <?php } ?>
            </div>
        </div>
        <div class="main-content">
            <div class="main-right">
                <div class="cart-content">
                    <div class="cart-row">
                        <table class="table-head-cart">
                            <thead>
                                <tr>
                                    <th style="width: 50px;text-align: center;padding: 0px;">#</th>
                                    <th style="width:63%">Name/Description</th>
                                    <th style="width:120px;    padding-right: 12px;text-align:right;">Price</th>
                                    <th style="width:140px;text-align:center;">Quantity</th>
                                    <th style="width: 50px"></th>
                                    <th style="text-align:right;padding-right:40px;width: 150px">Total</th>
                                </tr>
                            </thead>
                        </table>
                        <div id="cart-divs">
                            <table class="table-body">
                                <tbody id="show-cart"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="cart-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="btn-action-group">
                                <div class="btn-action" onclick="view_products()">
                                    <span class="">F12</span>
                                    <div class="btn-action-text">Products</div>
                                </div>
                                <div class="btn-action" onclick="my_sale()">
                                    <span class="">F11</span>
                                    <div class="btn-action-text">My Sales</div>
                                </div>
                                <div class="btn-action" onclick="addCustomer()">
                                    <span class="">F6</span>
                                    <div class="btn-action-text">New <br> Customer</div>
                                </div>
                                <div class="btn-action" onclick="reloadLocation()">
                                    <span class="">F5</span>
                                    <div class="btn-action-text">Reload <br> Page</div>
                                </div>
                                <div class="btn-action" onclick="add_discount()">
                                    <span class="">F3</span>
                                    <div class="btn-action-text">Discount</div>
                                </div>
                                <div class="btn-action" onclick="cancel_sale_confirm()">
                                    <span class="">F2</span>
                                    <div class="btn-action-text">Cancel</div>
                                </div>
                                <?php
                                if (!$payment_type) {
                                ?>
                                   
                                <?php } ?>
                                <div class="btn-action" onclick="add_payment()">
                                    <span class="">F1</span>
                                    <div class="btn-action-text">Payment</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="main-left">
                <div class="summary-content">
                    <table class="table-summary">
                        <tr class="td-payable">
                            <td>&nbsp;</td>
                            <td></td>
                        </tr>
                        <tr class="td-payable">
                            <td>Sub Total</td>
                            <td id="show-subtotal" style="font-weight: bold;text-align: right;padding-right: 25px"></td>
                        </tr>
                        <tr class="td-payable">
                            <td>Discount(<span id="show-discount-percent"></span>%)</td>
                            <td style="font-weight: bold;text-align: right;padding-right: 25px" id="show-discount"></td>
                        </tr>
                        <tr class="td-payable">
                            <td>&nbsp;</td>
                            <td></td>
                        </tr>
                    </table>
                    <div class="amount-due-div">
                        <span style="font-size: 14px">Amount Due</span>
                        <div class="grand-total-div">
                            <span class="gt-peso">&#8369;</span><p id="grand-total"></p>
                        </div>
                    </div>
                </div>
                <div class="summary-action">
                    <div class="stock-inventory">
                        <table>
                            <tbody>
                                <tr>
                                    <td>Employee : <b><?= $_SESSION['fullname'] ?></b></td>
                                </tr>
                                <tr>
                                    <td>No. of sales : <b><?= $counter ?></b></td>
                                </tr>
                                <tr>
                                    <td>Sales Amount : <b><?= number_format($total, 2) ?></b></td>
                                </tr>
                                <tr>
                                    <td>Cash Beginning: <b><?= number_format($beginning, 2) ?></b></td>
                                </tr>
                            </tbody>
                        </table>
                        <div>
                        </div>
                        <div>
                            <div>
                                <style>
.modal-pay .modal-content{border:none;border-radius:8px;overflow:hidden}
.pay-head{background:#26a69a;color:#fff;font-size:18px;font-weight:600;padding:14px 18px;margin:-15px -15px 15px;}
.pay-cap{font-size:11px;letter-spacing:1px;text-transform:uppercase;color:#999;}
.pay-due-box{background:#f5f7f7;border-radius:6px;padding:12px 16px;text-align:right;}
.pay-due{font-size:34px;font-weight:700;color:#26a69a;line-height:1.1;}
.pay-input-wrap{position:relative;margin-top:4px;}
.pay-peso{position:absolute;left:14px;top:50%;transform:translateY(-50%);font-size:30px;color:#777;}
.pay-input{height:72px!important;font-size:34px!important;font-weight:700;text-align:right;padding-right:16px;padding-left:46px;}
.pay-quick{display:flex;gap:6px;margin-top:10px;}
.pay-quick .btn{flex:1;font-weight:600;}
.pay-change-box{display:flex;justify-content:space-between;align-items:center;background:#fff8e1;border:1px solid #ffe082;border-radius:6px;padding:10px 16px;margin-top:12px;}
.pay-change{font-size:26px;font-weight:700;color:#f57f17;}
.pay-actions{display:flex;justify-content:space-between;align-items:center;margin-top:16px;}
.pay-btn{font-size:16px;padding:12px 26px;}
/* main-left totals enhancement */
.main-left .summary-content{background:#2c2f33;}
.table-summary{background:transparent;font-size:14px;}
.table-summary .td-payable td{color:#cfd6db;font-size:14px;border-bottom:1px dotted rgba(38,166,154,.55);padding:11px 18px;height:auto;}
.table-summary .td-payable td:last-child{color:#fff;font-weight:700;}
.table-summary .td-payable:first-child td,.table-summary .td-payable:last-child td{border:none;padding:3px 18px;}
.amount-due-div{background:linear-gradient(135deg,#26a69a,#1e8a7f)!important;border:none!important;border-radius:8px;margin:10px 12px;padding:16px 18px!important;height:auto!important;min-height:0!important;box-shadow:0 4px 12px rgba(0,0,0,.25);}
.amount-due-div>span{font-size:12px!important;letter-spacing:2px;text-transform:uppercase;opacity:.9;}
.grand-total-div{padding:2px 0 0!important;text-align:right;line-height:1.1;}
.grand-total-div .gt-peso{font-size:26px;vertical-align:middle;margin-right:2px;}
.grand-total-div p{display:inline;margin:0;font-size:40px;font-weight:700;}
/* summary-action (cashier stats) enhancement */
.main-left .summary-action{height:auto!important;padding:6px 14px 16px!important;}
.main-left .summary-action table{width:100%;height:auto!important;}
.main-left .summary-action table td{color:#cfd6db;font-size:13px;padding:10px 2px;border-bottom:1px dotted rgba(38,166,154,.55);}
.main-left .summary-action table tr:last-child td{border-bottom:none;}
.main-left .summary-action table td b{color:#fff;float:right;font-weight:700;}
</style>
                                <div id="modal-payment" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-pay after-sales">
        <div class="modal-content">
            <div class="modal-body" id="show-payment">
                <form action="#" id="form-payment" class="form-horizontal" data-toggle="validator" role="form">
                    <input name="sales_type" type="hidden" value="<?= $type ?>" />
                    <input class="order-number" style="width: 250px;display:none" placeholder="Order Number" name="order-number" type="text" id="order-number">
                    <input type="hidden" name="rx_number" id="rx_number" value="">
                    <input type="hidden" name="rx_doctor" id="rx_doctor" value="">
                    <input type="hidden" name="rx_patient" id="rx_patient" value="">
                    <?php if (isset($_GET['update'])) { ?>
                        <input type="hidden" name="sales_no" value="<?= $sales_no ?>">
                        <input type="hidden" name="update-payment">
                        <input type="hidden" id="cust_id" value="<?php echo !empty($_SESSION['pos-custid_update']) ? $_SESSION['pos-custid_update'] : '1'; ?>">
                    <?php } else { ?>
                        <input type="hidden" name="save-payment">
                        <input type="hidden" id="cust_id" value="<?php echo !empty($_SESSION['pos-customer']) ? $_SESSION['pos-customer'] : '1'; ?>">
                    <?php } ?>
                    <div class="pay-head"><i class="icon-cash3 position-left"></i> Payment</div>
                    <div class="pay-due-box">
                        <span class="pay-cap">Amount Due</span>
                        <div class="pay-due">&#8369; <span id="amount-due">0.00</span></div>
                    </div>
                    <label class="pay-cap" style="margin-top:14px;display:block">Cash Tendered</label>
                    <div class="pay-input-wrap">
                        <span class="pay-peso">&#8369;</span>
                        <input class="form-control filterme pay-input" type="text" autocomplete="off" name="payment" id="payment" placeholder="0.00" onkeyup="calc_change()">
                    </div>
                    <div class="pay-quick">
                        <button type="button" class="btn btn-default" onclick="quick_cash('exact')">Exact</button>
                        <button type="button" class="btn btn-default" onclick="quick_cash(50)">+50</button>
                        <button type="button" class="btn btn-default" onclick="quick_cash(100)">+100</button>
                        <button type="button" class="btn btn-default" onclick="quick_cash(500)">+500</button>
                        <button type="button" class="btn btn-default" onclick="quick_cash(1000)">+1000</button>
                    </div>
                    <div class="pay-change-box">
                        <span class="pay-cap">Change</span>
                        <div class="pay-change" id="change-display">&#8369; 0.00</div>
                    </div>
                    <div class="pay-actions">
                        <button type="button" class="btn btn-link text-muted" onclick="$('#modal-payment').modal('hide')">Cancel (Esc)</button>
                        <button type="submit" class="btn bg-teal-400 pay-btn"><b><i class="icon-checkmark3"></i></b> Pay (Enter)</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
                                <div id="modal-rx" class="modal fade" data-backdrop="static" data-keyboard="false">
                                    <div class="modal-dialog modal-sm">
                                        <div class="modal-content">
                                            <div class="modal-header bg-info">
                                                <h5 class="modal-title"><i class="icon-medical-cross position-left"></i> Prescription (Rx) Details</h5>
                                            </div>
                                            <div class="modal-body">
                                                <form id="form-rx" data-toggle="validator" role="form">
                                                    <p class="text-muted" style="font-size:12px">This sale contains prescription medicine. Recording the prescription is <b>optional</b> &mdash; fill it in and Process, or Skip to continue.</p>
                                                    <div class="form-group">
                                                        <label>Rx / Prescription No. <small class="text-muted">(optional)</small></label>
                                                        <input type="text" class="form-control" id="rx_number_in" autocomplete="off" placeholder="Prescription number">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Prescribing Doctor <small class="text-muted">(optional)</small></label>
                                                        <input type="text" class="form-control" id="rx_doctor_in" autocomplete="off" placeholder="Doctor name">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Patient Name <small class="text-muted">(optional)</small></label>
                                                        <input type="text" class="form-control" id="rx_patient_in" autocomplete="off" placeholder="Patient name">
                                                    </div>
                                                    <div class="modal-footer" style="padding-right:0">
                                                        <button type="button" id="btn-rx-skip" class="btn btn-link text-muted">Skip</button>
                                                        <button type="submit" class="btn bg-teal-400 btn-labeled"><b><i class="icon-checkmark3"></i></b> Process</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="modal-rx-confirm" class="modal fade" data-backdrop="static" data-keyboard="false">
                                    <div class="modal-dialog modal-sm">
                                        <div class="modal-content">
                                            <div class="modal-header bg-warning-400">
                                                <h5 class="modal-title"><i class="icon-warning2 position-left"></i> Prescription Required</h5>
                                            </div>
                                            <div class="modal-body text-center">
                                                <i class="icon-medical-cross" style="font-size:46px;color:#f0ad4e"></i>
                                                <p style="margin-top:14px;font-size:15px"><b id="rx-confirm-name"></b> requires a valid prescription (Rx).</p>
                                                <p class="text-muted" style="font-size:13px">Confirm the customer has presented a valid prescription before dispensing.</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-link text-muted" data-dismiss="modal">Cancel</button>
                                                <button type="button" id="btn-rx-confirm" class="btn bg-warning-400 btn-labeled"><b><i class="icon-checkmark3"></i></b> Confirm &amp; Add</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="modal-discount" class="modal fade" data-backdrop="static" data-keyboard="false">
                                    <div class="modal-dialog modal-sm">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title"></h5>
                                            </div>
                                            <div class="modal-bodys" id="show-payment">
                                                <form action="#" id="form-discount" class="form-horizontal" data-toggle="validator" role="form">
                                                    <input type="hidden" name="save-discount"></input>
                                                    <div class="row ">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <div class="col-sm-12">
                                                                    <div class="form-group has-feedback-left input-text">
                                                                        <input class="form-control filterme" type="text" autocomplete="off" name="discount" id="discount" placeholder="Discount" type="text">
                                                                        <div class="form-control-feedback">
                                                                            <i class="icon-pencil7 text-size-base"></i>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div style="background: #eee;padding-left: 50px;padding-top: 30px;padding-bottom: 30px;margin-top: -20px">
                                                                <table style="width: 100%">
                                                                    <tr>
                                                                        <td><button type="button" class="btn btn-primary btn-keyboards" onclick="select_key2(1)">1</button></td>
                                                                        <td><button type="button" class="btn btn-primary btn-keyboards" onclick="select_key2(2)">2</button></td>
                                                                        <td><button type="button" class="btn btn-primary btn-keyboards" onclick="select_key2(3)">3</button></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td colspan="3">&nbsp;</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><button type="button" class="btn btn-primary btn-keyboards" onclick="select_key2(4)">4</button></td>
                                                                        <td><button type="button" class="btn btn-primary btn-keyboards" onclick="select_key2(5)">5</button></td>
                                                                        <td><button type="button" class="btn btn-primary btn-keyboards" onclick="select_key2(6)">6</button></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td colspan="3">&nbsp;</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><button type="button" class="btn btn-primary btn-keyboards" onclick="select_key2(7)">7</button></td>
                                                                        <td><button type="button" class="btn btn-primary btn-keyboards" onclick="select_key2(8)">8</button></td>
                                                                        <td><button type="button" class="btn btn-primary btn-keyboards" onclick="select_key2(9)">9</button></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td colspan="3">&nbsp;</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><button type="button" class="btn btn-warning btn-keyboards" onclick="clear_last2()">x</button></td>
                                                                        <td><button type="button" class="btn btn-danger btn-keyboards" onclick="select_key2('.')">.</button></td>
                                                                        <td><button type="button" class="btn btn-primary btn-keyboards" onclick="select_key2(0)">0</button></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td colspan="3">&nbsp;</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td colspan="3"><button type="button" class="btn btn-warning btn-clear" onclick="clear_all2()">Clear</button> <button type="submit" class="btn btn-success btn-clear">ENTER</button></td>
                                                                    </tr>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                            </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <div id="modal-all" class="modal fade" data-backdrop="static" data-keyboard="false">
                                    <div class="modal-dialog modal-full">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="title-all"></h5>
                                                <button type="button" class="close " onclick="refresh()" title="Click to close">&times;</button>
                                            </div>
                                            <div id="modal-body" class="modal-body">
                                                <div id="show-data-all"></div>
                                            </div>
                                            <div class="modal-footer" id="footer-sales">
                                                <div class="row pull-right">
                                                    <div class="col-md-6  no-padding ">
                                                        <div id="show-button"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="modal-new" class="modal fade">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title"> New Customer Form</h5>
                                            </div>
                                            <div class="modal-bodys" style="padding: 20px">
                                                <form action="#" id="form-customer" class="form-horizontal" data-toggle="validator" role="form">
                                                    <input type="hidden" name="save-customer-sales"></input>
                                                    <div class="form-body">
                                                        <div class="form-group">
                                                            <label for="exampleInputuname_4" class="col-sm-3 control-label">Name</label>
                                                            <div class="col-sm-9">
                                                                <div class="input-group input-group-xlg">
                                                                    <span class="input-group-addon"><i class="icon-pencil7 text-size-base"></i></span>
                                                                    <input class="form-control" name="name" placeholder="Name" type="text" data-error=" Name is required." required>
                                                                </div>
                                                                <div class="help-block with-errors"></div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="exampleInputuname_4" class="col-sm-3 control-label">Address</label>
                                                            <div class="col-sm-9">
                                                                <div class="input-group input-group-xlg">
                                                                    <span class="input-group-addon"><i class="icon-pencil7 text-size-base"></i></span>
                                                                    <input class="form-control" name="address" placeholder="Address" type="text" data-error=" Address is required.">
                                                                </div>
                                                                <div class="help-block with-errors"></div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="exampleInputuname_4" class="col-sm-3 control-label">Contact</label>
                                                            <div class="col-sm-9">
                                                                <div class="input-group input-group-xlg">
                                                                    <span class="input-group-addon"><i class="icon-pencil7 text-size-base"></i></span>
                                                                    <input class="form-control" name="contact" placeholder="Contact" type="text" data-error=" Contact is required.">
                                                                </div>
                                                                <div class="help-block with-errors"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                            </div>
                                            <hr>
                                            <div class="modal-footer">
                                                <button type="button" data-dismiss="modal" class="btn bg-danger-400 btn-labeled"><b>ESC</b> Close</button>
                                                <button type="submit" class="btn bg-teal-400 btn-labeled"><b><i class="icon-plus3"></i></b> Save Customer</button>
                                            </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="modal-cancel" class="modal fade">
                                <input type="hidden" id="cancel-input">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title"> Confirmation!!!</h5>
                                        </div>
                                        <div class="modal-bodys" align="center">
                                            <h3>Are you sure you wan't to cancel this sale?</h3>
                                        </div>
                                        <hr>
                                        <div class="modal-footer">
                                            <button type="button" data-dismiss="modal" class="btn bg-danger-400 btn-labeled"><b>N</i></b> NO</button>
                                            <button type="button" onclick="cancel_sale()" class="btn bg-teal-400 btn-labeled"><b>Y</b> YES</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                                                <input type="hidden" id="new-sales"></input>
                        <input type="hidden" id="discount-open">
                        <input type="hidden" id="payment-open">
                        <input type="hidden" id="sales_no">
                        <input type="hidden" id="current-form">
                        <input type="hidden" id="total_cart">
                        <script type="text/javascript" src="../assets/js/core/libraries/jquery.min.js"></script>
                        <script type="text/javascript" src="../assets/js/core/libraries/bootstrap.min.js"></script>
                        <script type="text/javascript" src="../js/pos.js"></script>
                        <script type="text/javascript" src="../js/jquery.key.js"></script>
                        <script type="text/javascript" src="../assets/js/plugins/notifications/jgrowl.min.js"></script>
                        <!-- <script type="text/javascript" src="../assets/js/plugins/forms/inputs/touchspin.min.js"></script> -->
                        <script src="../js/validator.min.js"></script>
                        <script type="text/javascript">
                            let typePos = 1;
                            let payment_type = "<?php echo $payment_type; ?>";
                            var tax = "<?= $tax ?>";


                            function addMoney(el, m) {
                                var payment = 0;
                                var payValue = el;
                                if (m === 'm1') {
                                    payValue = parseFloat($(".m0").text().replace(/,/g, ""));
                                }

                                if ($("#payment").val() === '') {
                                    payment = payValue;
                                } else {
                                    payment = parseFloat($("#payment").val()) + payValue;
                                }
                                $("#payment").val(payment.toFixed(2));
                                var currentVal = parseFloat($('.' + m).text()) + 1;
                                $('.' + m).text(currentVal);
                            }

                            function calc_change() {
                                var due = parseFloat(($("#amount-due").text() || '0').replace(/,/g, '')) || 0;
                                var pay = parseFloat(($("#payment").val() || '0').replace(/,/g, '')) || 0;
                                var change = pay - due;
                                if (change < 0) { change = 0; }
                                $("#change-display").html('&#8369; ' + change.toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, '$1,'));
                            }

                            function quick_cash(v) {
                                if (v === 'exact') {
                                    var due = parseFloat(($("#amount-due").text() || '0').replace(/,/g, '')) || 0;
                                    $("#payment").val(due.toFixed(2));
                                } else {
                                    var cur = parseFloat($("#payment").val()) || 0;
                                    $("#payment").val((cur + v).toFixed(2));
                                }
                                calc_change();
                                $("#payment").focus();
                            }

                            $(document).keypress(function(e) {
                                if (e.which == 13) {
                                    var form = $("#current-form").val();
                                    if (form == '1') {
                                        $("#form-payment").submit();
                                    }
                                    if (form == '2') {
                                        $("#form-discount").submit();
                                    }

                                }
                            });

                            function numbersonly(e) {
                                var unicode = e.charCode ? e.charCode : e.keyCode
                                if (unicode != 8) {
                                    if (unicode < 48 || unicode > 57)
                                        return false
                                }
                            }

                            $(window).load(function() {
                                var session = "<?= $check_session ?>";
                                if (session == "") {
                                    window.location = '../index.php';
                                }
                                $("#spinner_div").fadeOut(1000);

                            });

                            $(document).scannerDetection({
                                timeBeforeScanTest: 200,
                                startChar: [120],
                                endChar: [13],
                                avgTimeByChar: 40,
                                onComplete: function(barcode, qty) {
                                    $("#show-loader").html('<i class="icon-spinner2 spinner" style="z-index: 30;position: absolute;font-size: 50px;color: #fff"></i>');
                                    $.ajax({
                                        type: 'POST',
                                        url: '../transaction.php',
                                        dataType: 'JSON',
                                        data: {
                                            save_cartbarcode: "",
                                            barcode: barcode
                                        },
                                        success: function(msg) {
                                            console.log('msg', msg);
                                            if (msg['message'] == 'save' || msg['message'] == 'save2') {
                                                total();
                                                view_cart();
                                                $("#show-loader").html('');

                                            } else if (msg['message'] == 'expired') {
                                                beep_error();
                                                $.jGrowl('<b>' + msg['product_name'] + '</b> is EXPIRED (' + msg['expiry_date'] + ') and cannot be sold. Please remove it from sellable stock.', {
                                                    header: 'Expired Stock Blocked',
                                                    theme: 'alert-styled-right bg-danger',
                                                    sticky: true
                                                });
                                                $("#show-loader").html('');
                                            } else if (msg['message'] == 'unsave') {
                                                beep_error();
                                                $.jGrowl('Desired quantity <b>(' + msg['quantity_order'] + ')</b> is greather than quantity left <b>(' + msg['quantity_left'] + ')</b>.Please check your inventory.', {
                                                    header: 'Error Notification',
                                                    theme: 'alert-styled-right bg-danger'
                                                });
                                                $("#show-loader").html('');
                                            } else if (msg['message'] == 'unsave2') {
                                                beep_error();
                                                $.jGrowl("Product code does not exist!", {
                                                    header: 'Error Notification',
                                                    theme: 'alert-styled-right bg-danger'
                                                });
                                                $("#show-loader").html('');
                                            } else {
                                                $.jGrowl("Something went wrong!", {
                                                    header: 'Error Notification',
                                                    theme: 'alert-styled-right bg-danger'
                                                });
                                            }
                                        },
                                        error: function(msg) {
                                            $.jGrowl("Something went wrong!", {
                                                header: 'Error Notification',
                                                theme: 'alert-styled-right bg-danger'
                                            });
                                        }
                                    });
                                }
                            });



                            $.key('esc', function() {
                                $("#discount-open").val('');
                                $("#payment-open").val('');
                                $("#current-form").val("");
                                if ($("#new-sales").val() == "yes") {
                                    if (is_update == true) {
                                        window.location = 'close-open-register-report.php';
                                    } else {
                                        location.reload();
                                    }
                                } else {
                                    $('.modal').modal('hide');
                                }
                            });

                            $.key('f12', function() {
                                view_products();
                            });

                            $.key('f11', function() {
                                $('.modal').modal('hide');
                                my_sale();
                            });

                            $.key('f6', function() {
                                $('.modal').modal('hide');
                                $("#modal-new").modal('show');
                            });

                            $.key('f3', function() {
                                var amount = parseFloat($("#show-discount").text());
                                $("#payment-open").val('');
                                if ($("#discount-open").val() != 'yes') {
                                    $('.modal').modal('hide');
                                    $("#current-form").val('2');
                                    $("#modal-discount").modal('show');
                                    $("#discount").val(amount);
                                    setTimeout(function() {
                                        $("#discount").focus();
                                    }, 500);
                                    $("#discount-open").val('yes');
                                }

                            });

                            $.key('f2', function() {
                                <?php
                                if (isset($_GET['update'])) {
                                ?>
                                    cancel_void()
                                <?php } else { ?>
                                    cancel_sale_confirm()
                                <?php } ?>

                            });

                            $.key('f1', function() {
                                add_payment();
                            });


                            function add_payment() {


                                var grand_total = parseFloat($("#grand-total").text());
                                var payment_open = $("#payment-open").val();
                                var total_cart = $("#total_cart").val();
                                // if(typePos === 1){
                                // 	$("#payment").prop('readonly', true);
                                // 	$("#payment").val(grand_total);
                                // }

                                if (total_cart < 1) {
                                    $.jGrowl('No menu added. Please select menu before you can add payment.', {
                                        header: 'Error Notification',
                                        theme: 'alert-styled-right bg-danger'
                                    });
                                } else if (grand_total < 1) {
                                    $.jGrowl('Cannot proceed payment. Please check your discount.', {
                                        header: 'Error Notification',
                                        theme: 'alert-styled-right bg-danger'
                                    });
                                } else {
                                    $("#modal-discount").modal('hide');
                                    $("#current-form").val('1');
                                    $("#modal-payment").modal('show');
                                    setTimeout(function() {
                                        $("#payment").focus();
                                    }, 500);
                                    $("#payment-open").val('yes');
                                }
                                $("#amount-due").html($("#grand-total").text());
                                $(".m0").text($("#grand-total").text());
                                $("#payment").val('');
                                $("#change-display").html('&#8369; 0.00');

                                /*if ($("#payment-open").val()!='yes') {
                                    
                                    if ( grand_total < 1 ) {
                                        $.jGrowl('Unable to add payment', {
                                            header: 'Error Notification',
                                            theme: 'alert-styled-right bg-danger'
                                        });
                                    }else{
                                        $("#current-form").val('1');
                                        $("#modal-payment").modal('show');
                                        setTimeout(function(){ $("#payment").focus(); }, 500);
                                    }
                                    $("#payment-open").val('yes');
                                }*/
                            }

                            function addCustomer() {
                                $('.modal').modal('hide');
                                $("#modal-new").modal('show');
                            }

                            function reloadLocation() {
                                window.location.reload();
                            }


                            // $.key('f3', function() {
                            // 	$("#cancel-input").val('yes');
                            //     $('.modal').modal('hide');
                            //     $("#modal-cancel").modal('show');
                            // });

                            $.key('y', function() {
                                if ($("#cancel-input").val() == 'yes') {
                                    cancel_sale();
                                }
                            });

                            $.key('n', function() {
                                if ($("#cancel-input").val() == 'yes') {
                                    $("#cancel-input").val("");
                                    $('.modal').modal('hide');
                                }
                            });


                            $.key('ctrl+p', function() {
                                $("#product-input").focus();
                            });

                            $.key('ctrl+c', function() {
                                $("#customer-input").focus();
                            });


                            $.key('ctrl+q', function() {
                                alert();
                                $("#quatity-input").focus();
                            });

                            $('.filterme').keypress(function(eve) {
                                if ((eve.which != 46 || $(this).val().indexOf('.') != -1) && (eve.which < 48 || eve.which > 57) || (eve.which == 46 && $(this).caret().start == 0)) {
                                    eve.preventDefault();
                                }
                                $('.filterme').keyup(function(eve) {
                                    if ($(this).val().indexOf('.') == 0) {
                                        $(this).val($(this).val().substring(1));
                                    }
                                });
                            });

                            $('#payment').keyup(function(e) {
                                if (e.keyCode == 8)
                                    var str = $('#payment').val();
                                $('#payment').val(str.substring(0, str.length - 1));
                            });

                            $('#discount').keyup(function(e) {
                                if (e.keyCode == 8)
                                    var str = $('#discount').val();
                                $('#discount').val(str.substring(0, str.length - 1));
                            });

                            $('#form-customer').validator().on('submit', function(e) {
                                if (e.isDefaultPrevented()) {} else {
                                    $(':input[type="submit"]').prop('disabled', true);
                                    var data = $(this).serialize();
                                    $.ajax({
                                        type: 'POST',
                                        url: '../transaction.php',
                                        data: data,
                                        success: function(msg) {
                                            if (msg == '1') {

                                                $.jGrowl('New customer successfully added.', {
                                                    header: 'Success Notification',
                                                    theme: 'alert-styled-right bg-success'
                                                });
                                                setTimeout(function() {
                                                    location.reload();
                                                }, 1500);
                                            } else {
                                                alert('Something went wrong!');
                                            }
                                        },
                                        error: function(msg) {
                                            alert('Something went wrong!');
                                        }
                                    });
                                    return false;
                                }
                            });

                            $(".order-number").change(function() {
                                localStorage.setItem('orderNumber', $(this).val());
                                $(".order-number").val($(this).val());
                            });

                            if (localStorage.getItem("orderNumber") !== null) {
                                $(".order-number").val(localStorage.getItem("orderNumber"));
                            }


                            function set_po(el) {
                                let po_no = $(el).val();
                                $.ajax({
                                    type: 'POST',
                                    url: '../transaction.php',
                                    data: {
                                        set_po_data: "",
                                        po_no: po_no
                                    },
                                    success: function(msg) {
                                        console.log(msg);
                                    },
                                    error: function(msg) {
                                        alert('Something went wrong!');
                                    }
                                });
                            }

                            function set_check(el) {
                                let check_no = $(el).val();
                                $.ajax({
                                    type: 'POST',
                                    url: '../transaction.php',
                                    data: {
                                        set_check_data: "",
                                        check_no: check_no
                                    },
                                    success: function(msg) {
                                        console.log(msg);
                                    },
                                    error: function(msg) {
                                        alert('Something went wrong!');
                                    }
                                });
                            }
                        </script>
</body>

</html>