<?php  require('includes/header.php');?>
<body class="layout-boxed navbar-top">
    <div class="navbar navbar-inverse bg-teal-400 navbar-fixed-top">
        <div class="navbar-header">
            <a class="navbar-brand" href="index.php"><img style="height: 40px!important" src="../images/logo2.png" alt=""></a>
            <ul class="nav navbar-nav visible-xs-block">
                <li><a data-toggle="collapse" data-target="#navbar-mobile"><i class="icon-tree5"></i></a></li>
            </ul>
        </div>
        <div class="navbar-collapse collapse" id="navbar-mobile">
            <?php  require('includes/sidebar.php');?>
        </div>
    </div>
    <div class="page-container">
        <div class="page-content">
            <div class="content-wrapper">
                <div class="page-header page-header-default">
                    <div class="page-header-content">
                        <div class="page-title">
                            <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">Dashboard</span></h4>
                        </div>
                    </div>
                    <div class="breadcrumb-line">
                            <ul class="breadcrumb">
                                <li><a href="index.php"><i class="icon-home2 position-left"></i> Dashboard</a></li>
                                <li><a href="javascript:;"><i class="icon-chart"></i> Reports</a></li>
                                <li class="active"><i class="icon-dots"></i> Daily Collection</li>
                            </ul>
                            <ul class="breadcrumb-elements">
                            <li><a href="javascript:;" data-toggle="modal" data-target="#modal-update"><i class="icon-pencil position-left text-teal-400"  ></i>Update Cash Beginning</a></li>
                               <li><a href="javascript:;" data-toggle="modal" data-target="#modal-add"><i class="icon-add position-left text-teal-400"  ></i>Add Deposit</a></li>
                           </ul>
                    </div>
                </div>
                <div class="content" >
				   <div class="panel panel-body ">
				        <form class="heading-form" id="form-reports" method="POST">
                            <input type="hidden" name="daile-sales-report" ></input>
                            <ul class="breadcrumb-elements" style="float:left" >
                                <li data-toggle="tooltip" title="Employee" style="padding-top: 2px;padding-right: 2px">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="icon-calendar"></i></span>
                                        <input name="date" type="text" class="form-control pickadate-selectors picker__input picker__input--active" value=" <?php if (isset($_SESSION['daily-report-input'])!="") {?>   <?= $_SESSION['daily-report-input'] ?> <?php }else{?> <?= date("m-d-Y")?> <?php } ?>" readonly="" id="P1916777366" aria-haspopup="true" aria-expanded="true" aria-readonly="false" aria-owns="P1916777366_root">
                                    </div>
                                </li>
                                <li data-toggle="tooltip" title="Search" style="padding-top: 2px;padding-right: 2px"><button type="submit" class="btn bg-teal-400 btn-labeled"><b><i class="icon-search4"></i></b> Search</button></li>
                                <li data-toggle="tooltip" title="Export Excel" style="padding-top: 2px;padding-right: 2px"><button type="button"  onClick="print_report()" class="btn btn-default"><b><i class="icon-printer"></i></b></button></li>
                            </ul>
                        </form>
				   </div>
                    <?php 
                        $deposit = 0;
                        $other_day = 0;
                        $beginning = 0;
                        $beginning = 0;
                        $today = date("Y-m-d"); 
						$start = strtotime('today GMT');
                        $date_add = date('Y-m-d', strtotime('+1 day', $start));
                        // $other_query = "SELECT * FROM tbl_deposits ORDER BY deposit_id DESC  limit 0,1 ";
                        // $result_otheR = $db->query($other_query);
                        // while ($row = $result_otheR->fetchArray())
						// { 
                        //     if($row['date'] != $today){
                        //         $other_day = $row['balance'];
                        //     }
                            
                        // }

                       
                        
						if (isset($_SESSION['daily-report']))
						{
							if ($today == $_SESSION['daily-report'])
							{
                                $query = "SELECT * FROM tbl_sales WHERE  sales_date BETWEEN  '$today' AND '$date_add' AND sales_status!=3 AND tbl_sales.sales_type=0 GROUP BY sales_no ";
                                $query2 = "SELECT * FROM tbl_sales WHERE  sales_date BETWEEN  '$today' AND '$date_add' AND sales_status!=3 AND tbl_sales.sales_type=1 GROUP BY sales_no ";
                                $deposit_query = "SELECT sum(amount) as total FROM tbl_deposits WHERE  date BETWEEN  '$today' AND '$date_add'  ";
                                $beginning_query = "SELECT * FROM tbl_beginning_cash WHERE date BETWEEN  '$today' AND '$date_add'  ";
							}
							else
							{
                                $query = "SELECT * FROM tbl_sales WHERE  date(sales_date)='" . $_SESSION['daily-report'] . "' AND sales_status!=3  AND tbl_sales.sales_type=0 GROUP BY sales_no ";
                                $query2 = "SELECT * FROM tbl_sales WHERE  date(sales_date)='" . $_SESSION['daily-report'] . "' AND sales_status!=3  AND tbl_sales.sales_type=1 GROUP BY sales_no ";
                                $deposit_query = "SELECT sum(amount) as total FROM tbl_deposits WHERE   date(date)='" . $_SESSION['daily-report'] . "' ";
                                $beginning_query = "SELECT * FROM tbl_beginning_cash WHERE date(date)='" . $_SESSION['daily-report'] . "'  ";
							}
						}
						else
						{
                            $query = "SELECT * FROM tbl_sales WHERE  sales_date BETWEEN  '$today' AND '$date_add' AND sales_status!=3  AND tbl_sales.sales_type=0 GROUP BY sales_no ";
                            $query2 = "SELECT * FROM tbl_sales WHERE  sales_date BETWEEN  '$today' AND '$date_add' AND sales_status!=3  AND tbl_sales.sales_type=1 GROUP BY sales_no ";
                            $deposit_query = "SELECT sum(amount) as total FROM tbl_deposits WHERE  date BETWEEN  '$today' AND '$date_add'  ";
                            $beginning_query = "SELECT * FROM tbl_beginning_cash WHERE  date BETWEEN  '$today' AND '$date_add'  ";
                        }

                        $result_beginning= $db->query($beginning_query);
                        
                        while ($row = $result_beginning->fetchArray())
                        {  
                            $beginning = $row['amount'];
                            
                        }
                        
                        $result = $db->query($query);
                        $result2 = $db->query($query2);
						$all_subtotal = 0;
						$all_discount = 0;
                        $all_total = 0;
                        $accountsReceivable = 0;
						while ($row = $result->fetchArray())
						{  
							$subtotal = $row['subtotal'];
							$discount = $row['discount'];
							$total_amount = $row['total_amount'];
							$all_subtotal += $subtotal;
							$all_discount += $discount;
							$all_total += $total_amount;
                        }
                        while ($row2 = $result2->fetchArray())
						{
                            $total_amount2 = $row2['total_amount'];
							$accountsReceivable += $total_amount2;
						}
						$vat_sales = $all_subtotal * .12;
						
						$expence_amount = 0;
						$today = date("Y-m-d");
						$start = strtotime('today GMT');
                        $date_add = date('Y-m-d', strtotime('+1 day', $start));
                        
                        $result_deposit = $db->query($deposit_query);
                        while ($row = $result_deposit->fetchArray())
						{ 
                            $deposit=$row['total'];
                        }


						if (isset($_SESSION['daily-report']))
						{
							if ($today == $_SESSION['daily-report'])
							{
								$query2 = "SELECT * FROM tbl_expences INNER JOIN tbl_users ON tbl_expences.user_id=tbl_users.user_id   WHERE date(date_expence) BETWEEN  '$today' AND '$date_add'  ";
							}
							else
							{
								$query2 = "SELECT * FROM tbl_expences INNER JOIN tbl_users ON tbl_expences.user_id=tbl_users.user_id   WHERE  date(date_expence)='" . $_SESSION['daily-report'] . "'  ";
							}
						}
						else
						{
							$query2 = "SELECT * FROM tbl_expences INNER JOIN tbl_users ON tbl_expences.user_id=tbl_users.user_id   WHERE  date_expence BETWEEN  '$today' AND '$date_add' ";
						}
						$result = $db->query($query2); 
						while ($row = $result->fetchArray())
						{
							$expence_amount += $row['expence_amount'];
						
						}

                    ?>
                    <div class="row"  >
                        <div class="col-sm-2">
                            <div class="panel panel-body bg-teal-300 has-bg-image">
                                <div class="media no-margin">
                                    <div class="media-left media-middle">
                                        <i class="icon-3x opacity-75">₱</i>
                                    </div>
                                    <div class="media-body text-right">
                                        <h3 class="no-margin"><?= number_format($all_subtotal,2) ?></h3>
                                        <span class="text-uppercase text-size-mini">Sub Total</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-sm-2">
                            <div class="panel panel-body bg-teal-400 has-bg-image">
                                <div class="media no-margin">
                                    <div class="media-left media-middle">
                                        <i class="icon-3x opacity-75">₱</i>
                                    </div>
                                    <div class="media-body text-right">
                                        <h3 class="no-margin"><?= number_format($all_discount,2) ?></h3>
                                        <span class="text-uppercase text-size-mini">Discount</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-sm-2">
                            <div class="panel panel-body bg-teal-600 has-bg-image">
                                <div class="media no-margin">
                                    <div class="media-left media-middle">
                                        <i class="icon-3x opacity-75">₱</i>
                                    </div>
                                    <div class="media-body text-right">
                                        <h3 class="no-margin"><?= number_format($deposit,2) ?></h3>
                                        <span class="text-uppercase text-size-mini">Deposit</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-sm-2">
                            <div class="panel panel-body bg-teal-700 has-bg-image">
                                <div class="media no-margin">
                                    <div class="media-left media-middle">
                                        <i class="icon-3x opacity-75">₱</i>
                                    </div>
                                    <div class="media-body text-right">
                                        <h3 class="no-margin"><?= number_format($expence_amount,2) ?></h3>
                                        <span class="text-uppercase text-size-mini">Expenses</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-sm-4">
                            <div class="panel panel-body bg-teal-800 has-bg-image">
                                <div class="media no-margin">
                                    <div class="media-left media-middle">
                                        <i class="icon-3x opacity-75">₱</i>
                                    </div>
                                    <div class="media-body text-right">
                                        <h3 class="no-margin"><?= number_format($all_total-$all_discount,2) ?></h3>
                                        <span class="text-uppercase text-size-mini">Total Amount</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    <div id="print-report" >
                        <style>
                            table, td, th {
                            border: 1px solid black;
                            }

                            table {
                            width: 100%;
                            border-collapse: collapse;
                            }
                        </style>
                        <div class="panel panel-white border-top-xlg border-top-teal-400">
                            <div class="panel-heading">
                                <h6 class="panel-title"><i class="icon-chart text-teal-400"></i> Sales<a class="heading-elements-toggle"><i class="icon-more"></i></a></h6>
                            </div>
                            <div class="panel-body product-div2" >
                                <table class="table datatable-button-html5-basic table-hover table-bordered  ">
                                    <thead>
                                        <tr style="border-bottom: 4px solid #ddd;background: #eee">
                                            <th>Bill No.</th>
                                            <th>Employee</th>
                                            <th>Customer</th>
                                            <th>Sub Total</th>
                                            <th>Discount</th>
                                            <th>Cash</th>
                                            <th >Amount Due</th>
                                        </tr>
                                    </thead>
                                    <tr>
                                        <?php 
                                            $i = 0;
                                            $today = date("Y-m-d");
                                            $start = strtotime('today GMT');
                                            $date_add = date('Y-m-d', strtotime('+1 day', $start));
                                            $total_sales = 0;
                                                if (isset($_SESSION['daily-report'])) {
                                                    if ($today==$_SESSION['daily-report'] ) {
                                                        $query = "SELECT * FROM tbl_sales INNER JOIN tbl_users ON tbl_sales.user_id=tbl_users.user_id  LEFT JOIN tbl_customer ON tbl_sales.cust_id=tbl_customer.cust_id  WHERE  sales_date BETWEEN  '$today' AND '$date_add'  AND sales_status!=3  AND  tbl_sales.sales_type=0 GROUP BY sales_no ";
                                                    }else{
                                                        $query = "SELECT * FROM tbl_sales INNER JOIN tbl_users ON tbl_sales.user_id=tbl_users.user_id  LEFT JOIN tbl_customer ON tbl_sales.cust_id=tbl_customer.cust_id  WHERE  date(sales_date)='".$_SESSION['daily-report']."' AND sales_status!=3   AND tbl_sales.sales_type=0 GROUP BY sales_no ";
                                                    }
                                                }else{
                                                    $query = "SELECT * FROM tbl_sales INNER JOIN tbl_users ON tbl_sales.user_id=tbl_users.user_id  LEFT JOIN tbl_customer ON tbl_sales.cust_id=tbl_customer.cust_id  WHERE  sales_date BETWEEN  '$today' AND '$date_add' AND sales_status!=3  AND tbl_sales.sales_type=0 GROUP BY sales_no ";
                                                } 
                                                $result = $db->query($query);
                                                while($row = $result->fetchArray()) {
                                                    $i++;
                                                $total_sales+=$row['total_amount'];
                                                $sales_id = '00000000'.$row['sales_id'];  ;
                                            
                                            ?>
                                        <td><a href="javascript:;"  onclick="view_details(this)" sales-id='<?= $sales_id?>' sales-no='<?= $row['sales_no']?>' > <?= $sales_id?></a></td>
                                        <td><?= $row['fullname']?></td>
                                        <td><?= $row['name']?></td>
                                        <td style="text-align: right;"><?= number_format($row['subtotal'],2) ?></td>
                                        <td style="text-align: right;"><?= number_format($row['discount'],2) ?></td>
                                        <td style="text-align: center;"><?= number_format($row['amount_paid'],2) ?></td>
                                        <td style="text-align: right;"><b><?= number_format($row['total_amount'],2) ?></b></td>
                                    </tr>
                                    <?php } ?>
                                    <?php if ($i==0) {?>
                                    <tr>
                                        <td colspan="9" align="center">
                                            <h2>No data found!</h2>
                                        </td>
                                    </tr>
                                    <?php }?>
                                    <tr>
                                        <td colspan="6" align="right">
                                            <h5>Total</h5>
                                        </td>
                                        <td colspan="2" align="right">
                                            <h5><?=  number_format($total_sales,2) ?></h5>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="panel panel-white border-top-xlg border-top-teal-400">
                            <div class="panel-heading">
                                <h6 class="panel-title"><i class="icon-chart text-teal-400"></i> Expenses<a class="heading-elements-toggle"><i class="icon-more"></i></a></h6>
                            </div>
                            <div class="panel-body product-div2">
                                <table class="table datatable-button-html5-basic table-hover table-bordered  ">
                                    <thead>
                                        <tr style="border-bottom: 4px solid #ddd;background: #eee">
                                            <th>Expenses ID</th>
                                            <th>Description</th>
                                            <th>Notes</th>
                                            <th>Amount</th>
                                        </tr>
                                    </thead>
                                    <tr>
                                        <?php 
                                            $ib = 0;
                                            $today = date("Y-m-d");
                                            $start = strtotime('today GMT');
                                            $date_add = date('Y-m-d', strtotime('+1 day', $start));
                                            $total_expences = 0;
                                                if (isset($_SESSION['daily-report'])) {
                                                    if ($today==$_SESSION['daily-report'] ) {
                                                        $query2 = "SELECT * FROM tbl_expences INNER JOIN tbl_users ON tbl_expences.user_id=tbl_users.user_id   WHERE date(date_expence) BETWEEN  '$today' AND '$date_add'  ";
                                                    }else{
                                                        $query2 = "SELECT * FROM tbl_expences INNER JOIN tbl_users ON tbl_expences.user_id=tbl_users.user_id   WHERE  date(date_expence)='".$_SESSION['daily-report']."'  ";
                                                    }
                                                }else{
                                                    $query2 = "SELECT * FROM tbl_expences INNER JOIN tbl_users ON tbl_expences.user_id=tbl_users.user_id   WHERE  date_expence BETWEEN  '$today' AND '$date_add' ";
                                                }
                                                $result = $db->query($query2);
                                                while($row = $result->fetchArray()) {
                                                    $ib++;
                                                    $total_expences+=$row['expence_amount'];
                                            ?>
                                        <td width="160px">06343<?= $row['expences_id'];?></td>
                                        <td><?= $row['description'];?></td>
                                        <td width="40%"><?= $row['notes'];?></td>
                                        <td align="right"><b><?= number_format($row['expence_amount'],2);?></b></td>
                                    </tr>
                                    <?php } ?>
                                    <?php if ($ib==0) {?>
                                    <tr>
                                        <td colspan="4" align="center">
                                            <h2>No data found!</h2>
                                        </td>
                                    </tr>
                                    <?php }?>
                                    <tr>
                                        <td colspan="3" align="right">
                                            <h5>Total</h5>
                                        </td>
                                        <td  align="right">
                                            <h5><?=  number_format($total_expences,2) ?></h5>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <?php  
                            $daily_collection = $all_total - $expence_amount;
                            $balance = $daily_collection - $deposit + $beginning;
                        ?>
                        <div class="panel panel-white">
                            <div align="right" style="padding-right: 60px">
                                <h4>Sales : <?= number_format($all_total,2) ?></h4>
                            </div>
                        </div>
                        <div class="panel panel-white">
                            <div align="right" style="padding-right: 60px">
                                <h4>Expenses : <?= number_format($expence_amount,2) ?></h4>
                            </div>
                        </div>
                        <div class="panel panel-white">
                            <div align="right" style="padding-right: 60px">
                                <h4>Cash Beginning : <?= number_format($beginning,2) ?></h4>
                            </div>
                        </div>
                        <div class="panel panel-white">
                            <div align="right" style="padding-right: 60px">
                                <h4>Deposit : <?= number_format($deposit,2) ?></h4>
                            </div>
                        </div>
                        <div class="panel panel-white">
                            <div align="right" style="padding-right: 60px">
                                <h4>Daily Collection : <?= number_format($balance,2) ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
                <?php  require('includes/footer-text.php');?>
            </div>
        </div>
    </div>
</body>
<div id="modal-all" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="title-all"></h5>
                <button type="button" class="close" title="Click to close (Esc)" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body"   >
                <div id="show-data-all"></div>
            </div>
        </div>
    </div>
</div>
<div id="modal-add" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog ">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" data-toggle="tooltip" title="Press Esc" class="close" data-dismiss="modal">&times;</button> 
                <h5 class="modal-title">New Deposit Form</h5>
            </div>
            <div class="modal-bodys"> 
                <form action="#" id="form-new" class="form-horizontal" data-toggle="validator" role="form">
                    <input type="hidden" name="save-deposit" ></input>
                    <input type="hidden" value="<?=  $balance ?>" name="balance"  >
                    <div class="form-body" style="padding-top: 20px">
                        <div id="display-msg"></div>
                        <div class="form-group">
                            <label for="exampleInputuname_4" class="col-sm-3 control-label" >Amount</label>
                            <div class="col-sm-9">
                                <div class="input-group input-group-xlg">
                                    <span class="input-group-addon" ><i class="icon-pencil7 text-size-base"></i></span>
                                    <input  class="form-control filterme"  autocomplete="off"  name="amount" id="amount" placeholder="Enter amount" type="text"   data-error=" Please enter valid amount." required >
                                </div>
                                <div class="help-block with-errors"></div>
                            </div>
                        </div>
                    </div>
            </div>
            <div class="modal-footer">
            <button id="btn-submit" type="submit" class="btn bg-teal-400 btn-labeled"><b><i class="icon-add"></i></b> Save Deposit</button>
            </div>
            </form>
        </div>
    </div>
</div>
<div id="modal-update" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog ">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" data-toggle="tooltip" title="Press Esc" class="close" data-dismiss="modal">&times;</button> 
                <h5 class="modal-title">Update Beginning Cash  Form</h5>
            </div>
            <div class="modal-bodys"> 
                <form action="#" id="form-update" class="form-horizontal" data-toggle="validator" role="form">
                    <input type="hidden" name="update-cash" ></input>
                    <input type="hidden" value="<?=  $balance ?>" name="balance"  >
                    <div class="form-body" style="padding-top: 20px">
                        <div id="display-msg"></div>
                        <div class="form-group">
                            <label for="exampleInputuname_4" class="col-sm-3 control-label" >Amount</label>
                            <div class="col-sm-9">
                                <div class="input-group input-group-xlg">
                                    <span class="input-group-addon" ><i class="icon-pencil7 text-size-base"></i></span>
                                    <input  class="form-control filterme"  autocomplete="off"  name="amount" id="amount" placeholder="Enter amount" type="text"   data-error=" Please enter valid amount." required >
                                </div>
                                <div class="help-block with-errors"></div>
                            </div>
                        </div>
                    </div>
            </div>
            <div class="modal-footer">
            <button id="btn-submit" type="submit" class="btn bg-teal-400 btn-labeled"><b><i class="icon-add"></i></b> Save Amount</button>
            </div>
            </form>
        </div>
    </div>
</div>
<?php  require('includes/footer.php');?>
<script src="../js/validator.min.js"></script>
<script type="text/javascript" src="../assets/js/plugins/notifications/jgrowl.min.js"></script>
<script type="text/javascript" src="../assets/js/plugins/ui/moment/moment.min.js"></script>
<script type="text/javascript" src="../assets/js/plugins/pickers/daterangepicker.js"></script>
<script type="text/javascript" src="../assets/js/plugins/pickers/anytime.min.js"></script>
<script type="text/javascript" src="../assets/js/plugins/pickers/pickadate/picker.js"></script>
<script type="text/javascript" src="../assets/js/plugins/pickers/pickadate/picker.date.js"></script>
<script type="text/javascript" src="../assets/js/plugins/pickers/pickadate/picker.time.js"></script>
<script type="text/javascript" src="../assets/js/plugins/pickers/pickadate/legacy.js"></script>
<script type="text/javascript">
    $(function() {
	    $('.pickadate-selectors').pickadate({
	        format: 'mm/dd/yyyy',
	        hiddenPrefix: 'prefix__',
	        hiddenSuffix: '__suffix',
	        clear: ''
	    });
    });

	$('#form-reports').on('submit', function (e) 
    {
        $(':input[type="submit"]').prop('disabled', true);
        var data = $("#form-reports").serialize();
        $.ajax({
               type      :      'POST',
               url       :      '../transaction.php',
               data      :       data,
                success  :       function(msg)     
                { 
                    location.reload();
                },
                error  :       function(msg)     
                { 
                    alert('Something went wrong!');
                }
        });
        return false;
    });

    function closer()
    {
    	window.location='products.php';
    }

    function view_user_sales(el)
    {  
    	var fullname = $(el).attr('fullname');
    	var user_id  = $(el).attr('user-id');
    	$("#show-data-all").html('<div style="width:100%;height:100%;position:absolute;left:50%;right:50%;top:40%;"><img src="../images/LoaderIcon.gif"  ></div>');
	    $.ajax({
               type      :      'POST',
               url       :      '../transaction.php',
               data      :       {user_sales_details:"",user_id:user_id},
                success  :       function(msg)     
                { 
                	$("#modal-all").modal('show');
				    $("#show-button").html('');
				    $("#title-all").html('<b>'+fullname+'</b> Sales Details');
				    $("#show-data-all").html(msg);
                },
                error  :       function(msg)     
                { 
                    alert('Something went wrong!');
                }
        });
        return false;
    }

    function  view_details(el)
    {
        var sales_no = $(el).attr('sales-no');
        var sales_id = $(el).attr('sales-id');
    	$("#show-data-all").html('<div style="width:100%;height:100%;position:absolute;left:50%;right:50%;top:40%;"><img src="../images/LoaderIcon.gif"  ></div>');
	    $.ajax({
               type      :      'POST',
               url       :      '../transaction.php',
               data      :       {sales_report_details:"",sales_no:sales_no},
                success  :       function(msg)     
                {  
                	$("#modal-all").modal('show');
				    $("#show-button").html('');
				    $("#title-all").html('Bill No. : <b class="text-danger">'+sales_id+'</b>');
				    $("#show-data-all").html(msg);
                },
                error  :       function(msg)     
                { 
                    alert('Something went wrong!');
                }
        });
        return false;
    }

    function print_report()
    {
        var contents = $("#print-report").html();
        var frame1 = $('<iframe />');
        frame1[0].name = "frame1";
        frame1.css({ "position": "absolute", "top": "-1000000px" });
        $("body").append(frame1);
        var frameDoc = frame1[0].contentWindow ? frame1[0].contentWindow : frame1[0].contentDocument.document ? frame1[0].contentDocument.document : frame1[0].contentDocument;
        frameDoc.document.open();
        frameDoc.document.write('<html><head><title></title>');
        frameDoc.document.write('</head><body>');
        frameDoc.document.write(contents);
        frameDoc.document.write('</body></html>');
        frameDoc.document.close();
        setTimeout(function () {
                window.frames["frame1"].focus();
                window.frames["frame1"].print();
                frame1.remove();
        }, 500);
    }

    function print_receipt()
    {
        var contents = $("#print-receipt").html();
        var frame1 = $('<iframe />');
        frame1[0].name = "frame1";
        frame1.css({ "position": "absolute", "top": "-1000000px" });
        $("body").append(frame1);
        var frameDoc = frame1[0].contentWindow ? frame1[0].contentWindow : frame1[0].contentDocument.document ? frame1[0].contentDocument.document : frame1[0].contentDocument;
        frameDoc.document.open();
        frameDoc.document.write('<html><head><title></title>');
        frameDoc.document.write('</head><body>');
        frameDoc.document.write(contents);
        frameDoc.document.write('</body></html>');
        frameDoc.document.close();
        setTimeout(function () {
                window.frames["frame1"].focus();
                window.frames["frame1"].print();
                frame1.remove();
        }, 500);
    }

    $('#form-new').validator().on('submit', function (e) 
        {
        if (e.isDefaultPrevented()) 
        {
        }else { 
            var amount = parseFloat($("#amount").val()); 
            var balance = parseFloat(<?= $balance ?>);  
            if(amount > balance){
                $.jGrowl('Amount not allowed.', {
                    header: 'Error Notification',
                    theme: 'alert-styled-right bg-danger'
                });
                return false;
            }
            $(':input[type="submit"]').prop('disabled', true);
            var data = $("#form-new").serialize();
            $.ajax({
                    type      :      'POST',
                    url       :      '../transaction.php',
                    data      :       new FormData(this),
                    contentType: false,  
                    cache: false,  
                    processData:false,  
                    success  :       function(msg)     
                    {  console.log(msg);
                        $.jGrowl('Deposit successfully saved.', {
                            header: 'Success Notification',
                            theme: 'alert-styled-right bg-success'
                        });
                         setTimeout(function(){  location.reload();   }, 1000);
                    },
                    error  :       function(msg)     
                    { 
                        alert('Something went wrong!');
                    }
            });
            return false;
        } 
    });

    $('#form-update').validator().on('submit', function (e) 
        {
        if (e.isDefaultPrevented()) 
        {
        }else { 
            $(':input[type="submit"]').prop('disabled', true);
            var data = $("#form-update").serialize();
            $.ajax({
                    type      :      'POST',
                    url       :      '../transaction.php',
                    data      :       new FormData(this),
                    contentType: false,  
                    cache: false,  
                    processData:false,  
                    success  :       function(msg)     
                    {  console.log(msg);
                        $.jGrowl('Cash Beginning successfully updated.', {
                            header: 'Success Notification',
                            theme: 'alert-styled-right bg-success'
                        });
                         setTimeout(function(){  location.reload();   }, 1000);
                    },
                    error  :       function(msg)     
                    { 
                        alert('Something went wrong!');
                    }
            });
            return false;
        } 
    });

      
</script>

</html>
