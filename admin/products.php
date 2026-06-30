<?php  require('includes/header.php');?>
<?php
	$unit = "SELECT * FROM tbl_units ORDER BY unit ASC";
	$result_unit = $db->query($unit);
	$cat_options = '';
	$cat_q = $db->query("SELECT cat_id, category_name FROM tbl_category ORDER BY category_name ASC");
	while ($crow = $cat_q->fetchArray()) {
		$cat_options .= '<option value="'.$crow['cat_id'].'">'.htmlspecialchars($crow['category_name']).'</option>';
	}
?>
<body class="layout-boxed navbar-top">
	<style>
		tr.expired-row > td { background-color: #fdecea !important; }
		tr.near-expiry-row > td { background-color: #fcf3d4 !important; }
		.pharma-legend { font-size: 12px; margin: 6px 0 0; }
		.pharma-legend .label { margin-right: 4px; }
	</style>

	<!-- Main navbar -->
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
	<!-- /main navbar -->

	<!-- Page container -->
	<div class="page-container">

		<!-- Page content -->
		<div class="page-content">

			<!-- Main content -->
			<div class="content-wrapper">

				<!-- Page header -->
				<div class="page-header page-header-default">
					<div class="page-header-content">
						<div class="page-title">
							<h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">Dashboard</span> - Products</h4>
						</div>
					</div>

					<div class="breadcrumb-line">
						<ul class="breadcrumb">
							<li><a href="index.php"><i class="icon-home2 position-left"></i> Dashboard</a></li>
							<li class="active"><i class="icon-barcode2 position-left"></i>Products</li>
						</ul>

						<ul class="breadcrumb-elements">
							<li><a href="javascript:;" data-toggle="modal" data-target="#modal-new"><i class="icon-add position-left text-teal-400"  ></i> New Products</a></li>
						</ul>
					</div>
				</div>
				<!-- /page header -->
            
				<!-- Content area -->
				<div class="content">
					<div class="panel  panel-white border-top-xlg border-top-teal-400">
						<div class="panel-heading">
							<h6 class="panel-title"><i class="icon-list text-teal-400 position-left"></i>  List of Products</h6>
							<p class="pharma-legend">
								<span class="label label-danger">EXPIRED</span> past expiry
								<span class="label label-warning" style="margin-left:8px">YELLOW</span> expiring within 90 days
								<span class="label label-info" style="margin-left:8px">Rx</span> prescription required
							</p>
							<!-- <div class="heading-elements">
								<div class="btn-group">
									<button type="button" class="btn bg-teal-400  btn-rounded"> <span id="span-status">Entries per page</span></button>
			                    	<button type="button" class="btn bg-teal-400  btn-rounded dropdown-toggle" data-toggle="dropdown"><span class="caret"></span></button>
			                    	<ul class="dropdown-menu dropdown-menu-right">
							            <li onclick="changePage(this)" val="10"   ><a href="#"><i class="icon-book text-default-400"></i> 10 </a></li>
							            <li onclick="changePage(this)" val="50"   ><a href="#"><i class="icon-book text-default-400"></i> 50 </a></li>
							             <li onclick="changePage(this)" val="100"   ><a href="#"><i class="icon-book text-default-400"></i> 100 </a></li>
							              <li onclick="changePage(this)" val="500"   ><a href="#"><i class="icon-book text-default-400"></i> 500 </a></li>
									</ul>
								</div>
							</div> -->
						</div>
						<input type="hidden" name='length_change' id='length_change' value="">
						<div class="panel-body panel-theme">
							<table class="table datatable-button-html5-basic table-hover table-bordered" id="table-product">
								<thead>
									<tr class="tr-table">
										    <th>Image</th>
											<th>Product ID</th>
											<th>Product Name</th>
											<th>Dosage / Form</th>
											<th>Category</th>
											<th>In Stock</th>
											<th>Expiry</th>
											<th>Rx</th>
											<th>Selling Price</th>
										</tr>
								</thead>
								<tbody>
								<?php 
									    $query = "SELECT tbl_products.*, tbl_category.category_name FROM tbl_products LEFT JOIN tbl_category ON tbl_products.cat_id = tbl_category.cat_id ORDER BY tbl_products.product_name COLLATE NOCASE ASC";
		                            $result = $db->query($query);
									    $today = date("Y-m-d");
									    while($row = $result->fetchArray()) {
									    	$image = $row['image'];
									    	if ($image!="") {
									    		$image_file = '../uploads/'.$image;
									    	}else{
									    		$image_file = '../images/no-image.png';
									    	}
									    	$expiry = trim($row['expiry_date']);
									    	$exp_label = '<span class="text-muted">&mdash;</span>';
									    	$row_class = '';
									    	$exp_sort = '9999-12-31';
									    	if ($expiry != "") {
									    		$exp_sort = $expiry;
									    		$days = (strtotime($expiry) - strtotime($today)) / 86400;
									    		if ($days < 0) {
									    			$exp_label = '<span class="label label-danger">EXPIRED '.date("M d, Y", strtotime($expiry)).'</span>';
									    			$row_class = 'expired-row';
									    		} elseif ($days <= 90) {
									    			$exp_label = '<span class="label label-warning">'.date("M d, Y", strtotime($expiry)).'</span>';
									    			$row_class = 'near-expiry-row';
									    		} else {
									    			$exp_label = '<span class="text-grey">'.date("M d, Y", strtotime($expiry)).'</span>';
									    		}
									    	}
									    	$gb = trim($row['generic_name'].' '.( $row['brand_name']!="" ? '('.$row['brand_name'].')' : '' ));
									    	$dform = trim($row['dosage'].' '.$row['drug_form']);
									?>
										<tr class="<?= $row_class ?>" style="cursor: pointer;" title="View Details" onclick="view_details(<?= $row['product_id'];?>)" product_id="<?= $row['product_id'];?>" >
										    <td> <img alt="<?=$image_file?>"  style="width: 90px;height: 90px;border: 2px solid #eee" src="<?=$image_file?>" /> </td>
											<td style="width: 120px">21324<?= $row['product_id'];?></td>
											<td><b><?= $row['product_name'];?></b><?php if($gb!=""){ ?><br><small class="text-muted"><?= $gb ?></small><?php } ?></td>
											<td><?= $dform != "" ? $dform : '<span class="text-muted">&mdash;</span>' ?></td>
											<td><?= $row['category_name'] != "" ? htmlspecialchars($row['category_name']) : '<span class="text-muted">&mdash;</span>' ?></td>
											<td style="text-align: center;width: 120px"><b><?= $row['quantity'];?></b> <?= $row['unit'];?></td>
											<td data-order="<?= $exp_sort ?>" style="text-align:center"><?= $exp_label ?></td>
											<td style="text-align:center"><?= $row['is_prescription'] ? '<span class="label label-info">Rx</span>' : '' ?></td>
											<td style="text-align: right;width: 130px"><?= number_format($row['selling_price'],2);?> </td>
										</tr>
										<?php } ?>
								</tbody>
							</table>
						</div>
					</div>


				</div>
				<?php  require('includes/footer-text.php');?>
				<!-- /content area -->

			</div>
			<!-- /main content -->

		</div>
		<!-- /page content -->

	</div>
	<!-- /page container -->
	
</body>
<div id="modal-new" class="modal fade" data-backdrop="static" data-keyboard="false">
		<div class="modal-dialog ">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" data-toggle="tooltip" title="Press Esc" class="close" data-dismiss="modal">&times;</button> 
					<h5 class="modal-title">New Product Form</h5>
				</div>

				<div class="modal-body">
					<form action="#" id="form-new" class="form-horizontal" data-toggle="validator" role="form">
					    <input type="hidden" name="save-product" ></input>
				        <div class="form-body" style="padding-top: 20px">
				        	<div id="display-msg"></div>
                            <div class="form-group">
	                            <label for="exampleInputuname_4" class="col-sm-3 control-label"  >Product Name</label>
	                            <div class="col-sm-9">
	                                <div class="input-group input-group-xlg">
	                                	<span class="input-group-addon" ><i class="icon-pencil7 text-size-base"></i></span>
	                                    <input onblur="checkProductDuplicate()"  class="form-control currency" autocomplete="off"  name="product_name" id="product_name" placeholder="Enter Product Name" type="text"    data-error=" Product Name is required." required >
	                                </div>

	                                <div class="help-block with-errors"></div>
	                            </div>
	                        </div> 

	                        <div class="form-group">
	                            <label class="col-sm-3 control-label" >Category</label>
	                            <div class="col-sm-9">
	                                <div class="input-group input-group-xlg">
	                                	<span class="input-group-addon" ><i class="icon-grid text-size-base"></i></span>
	                                    <select class="form-control" name="cat_id"><?= $cat_options ?></select>
	                                </div>
	                            </div>
	                        </div>

	                        <div class="form-group">
	                            <label class="col-sm-3 control-label" >Generic Name</label>
	                                <div class="col-sm-9">
	                                    <div class="input-group input-group-xlg">
	                                    	<span class="input-group-addon" ><i class="icon-medical-cross text-size-base"></i></span>
	                                        <input class="form-control" autocomplete="off" name="generic_name" placeholder="e.g. Paracetamol" type="text" >
	                                    </div>
	                                </div>
	                        </div>

	                        <div class="form-group">
	                            <label class="col-sm-3 control-label" >Brand Name</label>
	                                <div class="col-sm-9">
	                                    <div class="input-group input-group-xlg">
	                                    	<span class="input-group-addon" ><i class="icon-price-tags2 text-size-base"></i></span>
	                                        <input class="form-control" autocomplete="off" name="brand_name" placeholder="e.g. Biogesic" type="text" >
	                                    </div>
	                                </div>
	                        </div>

	                        <div class="form-group">
	                            <label class="col-sm-3 control-label" >Dosage / Strength</label>
	                                <div class="col-sm-9">
	                                    <div class="input-group input-group-xlg">
	                                    	<span class="input-group-addon" ><i class="icon-flask text-size-base"></i></span>
	                                        <input class="form-control" autocomplete="off" name="dosage" placeholder="e.g. 500mg, 250mg/5ml" type="text" >
	                                    </div>
	                                </div>
	                        </div>

	                        <div class="form-group">
	                            <label class="col-sm-3 control-label" >Drug Form</label>
	                                <div class="col-sm-9">
	                                    <div class="input-group input-group-xlg">
	                                    	<span class="input-group-addon" ><i class="icon-grid3 text-size-base"></i></span>
	                                        <select class="form-control" name="drug_form"><option value="">-- Select form --</option><option value="Tablet">Tablet</option><option value="Capsule">Capsule</option><option value="Syrup">Syrup</option><option value="Suspension">Suspension</option><option value="Injection">Injection</option><option value="Ointment">Ointment / Cream</option><option value="Drops">Drops</option><option value="Inhaler">Inhaler</option><option value="Suppository">Suppository</option><option value="Other">Other</option></select>
	                                    </div>
	                                </div>
	                        </div>

	                        <div class="form-group">
	                            <label class="col-sm-3 control-label" >Batch / Lot No.</label>
	                                <div class="col-sm-9">
	                                    <div class="input-group input-group-xlg">
	                                    	<span class="input-group-addon" ><i class="icon-barcode2 text-size-base"></i></span>
	                                        <input class="form-control" autocomplete="off" name="batch_no" placeholder="Enter batch / lot number" type="text" >
	                                    </div>
	                                </div>
	                        </div>

	                        <div class="form-group">
	                            <label class="col-sm-3 control-label" >Expiry Date</label>
	                                <div class="col-sm-9">
	                                    <div class="input-group input-group-xlg">
	                                    	<span class="input-group-addon" ><i class="icon-calendar3 text-size-base"></i></span>
	                                        <input class="form-control" autocomplete="off" name="expiry_date" type="date" >
	                                    </div>
	                                </div>
	                        </div>

	                        <div class="form-group">
	                            <label class="col-sm-3 control-label" >Prescription (Rx)</label>
	                                <div class="col-sm-9" style="padding-top:12px">
	                                    <label class="checkbox-inline"><input type="checkbox" name="is_prescription" value="1"> Requires prescription</label>
	                                </div>
	                        </div>

	                        <div class="form-group">
	                            <label for="exampleInputuname_4" class="col-sm-3 control-label" >Product Code</label>
	                            <div class="col-sm-9">
	                                <div class="input-group input-group-xlg">
	                                	<span class="input-group-addon" ><i class="icon-pencil7 text-size-base"></i></span>
	                                    <input  class="form-control currency" autocomplete="off"  name="product_code"  id="product-code" placeholder="Enter product code" type="text"   minlength="8"  data-error=" Product Code is required& minimuim of 8 numbers." required >
	                                    <span class="input-group-addon text-teal" style="cursor: pointer;" onclick="auto_generate()" data-toggle="tooltip" title="Auto Generate" ><i class=" icon-database-refresh text-size-base te"></i></span>
	                                </div>

	                                <div class="help-block with-errors"></div>
	                            </div>
	                        </div> 
  
	                        <div class="form-group">
	                            <label for="exampleInputuname_4" class="col-sm-3 control-label" >Selling Price</label>
	                            <div class="col-sm-9">
	                                <div class="input-group input-group-xlg">
	                                	<span class="input-group-addon" ><i class="icon-pencil7 text-size-base"></i></span>
	                                    <input  class="form-control filterme"  autocomplete="off"  name="selling_price" id="discount" placeholder="Enter selling price" type="text"   data-error=" Please enter valid amount." required >
	                                </div>

	                                <div class="help-block with-errors"></div>
	                            </div>
	                        </div> 

	                        <div class="form-group">
	                            <label for="exampleInputuname_4" class="col-sm-3 control-label" >Supplier Price</label>
	                            <div class="col-sm-9">
	                                <div class="input-group input-group-xlg">
	                                	<span class="input-group-addon" ><i class="icon-pencil7 text-size-base"></i></span>
	                                    <input  class="form-control filterme"  autocomplete="off"  name="supplier_price" placeholder="Enter suppplier price" type="text"   data-error=" Please enter valid amount." required >
	                                </div>

	                                <div class="help-block with-errors"></div>
	                            </div>
	                        </div> 

	                        <div class="form-group">
	                            <label for="exampleInputuname_4" class="col-sm-3 control-label" >Beginning Quantity</label>
	                            <div class="col-sm-9">
	                                <div class="input-group input-group-xlg">
	                                	<span class="input-group-addon" ><i class="icon-pencil7 text-size-base"></i></span>
	                                    <input  class="form-control currency" autocomplete="off"  name="quantity" onkeypress='return numbersonly(event)' id="discount" placeholder="Enter quantity" type="text"    data-error=" Please enter valid quantity." required >
	                                </div>

	                                <div class="help-block with-errors"></div>
	                            </div>
	                        </div> 

	                        <div class="form-group">
	                            <label for="exampleInputuname_4" class="col-sm-3 control-label" >Reorder Level</label>
	                            <div class="col-sm-9">
	                                <div class="input-group input-group-xlg">
	                                	<span class="input-group-addon" ><i class="icon-pencil7 text-size-base"></i></span>
	                                    <input onkeypress='return numbersonly(event)'  class="form-control currency" autocomplete="off"  name="critical_qty" id="discount" placeholder="Enter quantity" type="text"   data-error=" Please enter valid quantity." required >
	                                </div>

	                                <div class="help-block with-errors"></div>
	                            </div>
	                        </div> 

	                        <div class="form-group">
	                            <label for="exampleInputuname_4" class="col-sm-3 control-label" >Unit</label>
	                            <div class="col-sm-9">
	                                <div class="input-group input-group-xlg">
	                                	<span class="input-group-addon" ><i class="icon-pencil7 text-size-base"></i></span>
	                                    <input type="text"  class="form-control"  placeholder="pcs,kg,ml,pack,box,etc." name="unit"  data-error=" Please enter unit." required>
	                                </div>
	                                <div class="help-block with-errors"></div>
	                            </div>
	                        </div> 
                        </div>
                        <div class="modal-footer">
							<button id="btn-submit" type="submit" class="btn bg-teal-400 btn-labeled"><b><i class="icon-add"></i></b> Save Products</button>
						</div>
                   </form>
				</div>
				
			</div>
		</div>
	</div>
<?php  require('includes/footer.php');?>
<script type="text/javascript" src="../assets/js/plugins/tables/datatables/datatables.min.js"></script>
<script src="../js/validator.min.js"></script>
<script type="text/javascript" src="../assets/js/plugins/notifications/jgrowl.min.js"></script> 
<script type="text/javascript">
	$(function() {

	    $.extend( $.fn.dataTable.defaults, {
	        autoWidth: false,
	        iDisplayLength: 20,
	        dom: '<"datatable-header"fBl><"datatable-scroll-wrap"t><"datatable-footer"ip>',
	        language: {
	            search: '<span>Filter:</span> _INPUT_',
	            searchPlaceholder: 'Type to filter...',
	            lengthMenu: '<span>Show:</span> _MENU_',
	            paginate: { 'first': 'First', 'last': 'Last', 'next': '&rarr;', 'previous': '&larr;' }
	        }
	    });

	    // Basic initialization

	    var oTable = $('.datatable-button-html5-basic').DataTable({
	    	"order": [[ 2, "asc" ]],
			"aLengthMenu": [[20, 50, 100, 200, 500], [20, 50, 100, 200, 500]],

	    });
	    // $('#length_change').val(oTable.page.len());
	    // $('#length_change').change( function() { 
		//      oTable.page.len( $(this).val() ).draw();
		// });
	    /*$('.datatable-button-html5-basic').DataTable({
	    	"order": [[ 3, "desc" ]]
	    });*/
	    //$("#table-product_length").html('');
	});



	$('#form-new').validator().on('submit', function (e) 
        {
        if (e.isDefaultPrevented()) 
        {
        }else { 
            $(':input[type="submit"]').prop('disabled', true);
            //$(':input[type="submit"]').append('<span id="loader">&nbsp;&nbsp; <i class="icon-spinner2 spinner"></i></span>');
            var data = $("#form-new").serialize();
            $.ajax({
                   type      :      'POST',
                   url       :      '../transaction.php',
                   data      :       data,
                    success  :       function(msg)     
                    {
                       window.location='product-details.php?product_id='+msg;                      
                    },
                    error  :       function(msg)     
                    { 
                        alert('Something went wrong!');
                    }
            });
            return false;
        } 
    });

    function closer()
    {
    	window.location='products.php';
    }

    function view_details(el)
    {  
    	var product_id = el;
    	window.location='product-details.php?product_id='+product_id;
    }

    function auto_generate()
    {
    	$.ajax({
               type      :      'GET',
               url       :      '../transaction.php',
               data      :       {auto_generate:""},
                success  :       function(msg)     
                { 
                    $("#product-code").val(msg);
                },
                error  :       function(msg)     
                { 
                    alert('Something went wrong!');
                }
        });
        return false;
    }

    function changePage(el)
    {
    	$("#length_change").val($(el).attr('val'));
    	$("#length_change").trigger('change');
    }

    function checkProductDuplicate(){
    	let product_name = $("#product_name").val();
    	$.ajax({
                type      :      'GET',
                //dataType  : 'JSON',
                url       :      '../transaction.php',
                data      :       {checkproductExist:"", product_name : product_name},
                success  :       function(msg)     
                {     console.log(msg);
                    if(msg === '1'){
                    	$("#btn-submit").prop('disabled', true);
                    	$("#display-msg").html(`
                    		<div class="alert alert-danger  alert-dismissible">
								<button type="button" class="close" data-dismiss="alert" aria-label="Close" style="padding-right: 20px">
							    <span aria-hidden="true">&times;</span>
							  </button>
								<span class="font-weight-semibold"><b>Oh snap!</b></span> Product Name is already added.
						    </div>
                    	`)
                    }else{
                    	$("#btn-submit").prop('disabled', false);
                    	$("#display-msg").html('');
                    }
                },
                error  :       function(msg)     
                { 
                    alert('Something went wrong!');
                }
        });
    }
</script>

</html>
