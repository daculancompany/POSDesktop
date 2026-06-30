<?php  require('includes/header.php');?>
<body class="layout-boxed navbar-top">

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
							<h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">Dashboard</span> - Employee</h4>
						</div>
					</div>

					<div class="breadcrumb-line">
						<ul class="breadcrumb">
							<li><a href="index.php"><i class="icon-home2 position-left"></i> Dashboard</a></li>
							<li class="active"><i class="icon-users position-left"></i> Employee</li>
						</ul>

						<ul class="breadcrumb-elements">
							<li><a href="javascript:;" data-toggle="modal" data-target="#modal-new"><i class="icon-add position-left text-teal-400"  ></i>New Employee</a></li>
						</ul>
					</div>
				</div>
				<!-- /page header -->
            
				<!-- Content area -->
				<div class="content">
					<div class="panel  panel-white border-top-xlg border-top-teal-400">
						<div class="panel-heading">
							<h6 class="panel-title"><i class="icon-list text-teal-400 position-left"></i>  List of Employee</h6>
						</div>
						<!-- <input type="text" id="myInputTextField"> -->
						<div class="panel-body panel-theme">
							<table class="table datatable-button-html5-basic table-hover table-bordered" id="table-product">
								<thead>
									<tr style="border-bottom: 4px solid #ddd;background: #eee">
									    <th >Employee ID</th>
										<th >Name</th>
										<th >Username</th>
										<th >User Type</th>
										<th >Status</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
								<?php 
								    $query = "SELECT * FROM tbl_users WHERE user_id!='".$_SESSION['user_id']."'  ";
		                            $result = $db->query($query);
								    while($row = $result->fetchArray()) {
								?>
									<tr>
										<td>87989<?= $row['user_id'];?></td>
										<td><?= $row['fullname'];?></td>
										<td><?= $row['username'];?></td> 
										<td>
											<?php 
											    if($row['usertype'] == 1 ) {
											    	echo "Admin";
											    }else{
											    	echo "Cashier";
											    }
											?>
											
										</td> 
										<td style="text-align: center;">
											<?php 
											    if($row['field_status'] == 0 ) {
											    	echo '<span class="badge bg-blue">Active</span>';
											    }else{
											    	echo '<span class="badge bg-danger">Inactive</span>';
											    }
											?>
											
										</td>
										<td  style="width: 40px;text-align: center;">
											<button field_status="<?= $row['field_status'];?>"    user_id="<?= $row['user_id'];?>" full_name="<?= $row['fullname'];?>" username="<?= $row['username'];?>" " title="Edit"type="button" class="btn border-teal text-teal-400 btn-flat btn-icon btn-xs view-details"><i class="icon-pencil7"></i></button>
										</td>
									</tr>
									<?php } ?>
								</tbody>
							</table>
						</div>
					</div>

				</div>
				<!-- /content area -->
				<?php  require('includes/footer-text.php');?>

			</div>
			<!-- /main content -->

		</div>
		<!-- /page content -->

	</div>
	<!-- /page container -->
	<div id="modal-new" class="modal fade" data-backdrop="static" data-keyboard="false">
		<div class="modal-dialog ">
			<div class="modal-content">
				<div class="modal-header">
					 <button type="button" data-toggle="tooltip" title="Press Esc" class="close" data-dismiss="modal">&times;</button> 
					<h5 class="modal-title">New Employee Form</h5>
				</div>

				<div class="modal-bodys">
					<form action="#" id="form-new" class="form-horizontal" data-toggle="validator" role="form">
					    <input type="hidden" name="save-cashier" ></input>
				        <div class="form-body" style="padding-top: 20px">
				        	
                            <div class="form-group">
	                            <label for="exampleInputuname_4" class="col-sm-3 control-label"  >Employee Name</label>
	                            <div class="col-sm-9">
	                                <div class="input-group input-group-xlg">
	                                	<span class="input-group-addon" ><i class="icon-pencil7"></i></span>
	                                    <input  class="form-control currency" autocomplete="off"  name="name" id="discount" placeholder="Full Name" type="text"    data-error=" Employee Name is required." required >
	                                </div>
	                                <div class="help-block with-errors"></div>
	                            </div>
	                        </div>
	                        <div class="form-group">
	                            <label for="exampleInputuname_4" class="col-sm-3 control-label"  >Username</label>
	                            <div class="col-sm-9">
	                                <div class="input-group input-group-xlg">
	                                	<span class="input-group-addon" ><i class="icon-user"></i></span>
	                                    <input  class="form-control currency" autocomplete="off"  name="username" id="discount"  placeholder="Username" type="text"    data-error=" Username  is required." required >
	                                </div>
	                                <div class="help-block with-errors"></div>
	                            </div>
	                        </div>  
	                        <div class="form-group">
	                            <label for="exampleInputuname_4" class="col-sm-3 control-label"  >Password</label>
	                            <div class="col-sm-9">
	                                <div class="input-group input-group-xlg">
	                                	<span class="input-group-addon" ><i class="icon-lock"></i></span>
	                                    <input  class="form-control currency" autocomplete="off"  name="password" id="discount" placeholder="Password" type="password"    data-error=" Password  is required." required >
	                                </div>
	                                <div class="help-block with-errors"></div>
	                            </div>
	                        </div>  
	                        <div class="form-group">
	                            <label for="exampleInputuname_4" class="col-sm-3 control-label"  >User Type</label>
	                            <div class="col-sm-9">
	                                <div class="input-group input-group-xlg">
	                                	<span class="input-group-addon" ><i class="icon-pencil7"></i></span>
	                                   <select class="form-control" name="usertype">
	                                   	    <option value="2">Cashier</option>
	                                   	    <option value="1">Admin</option>
	                                   </select>
	                                </div>
	                                <div class="help-block with-errors"></div>
	                            </div>
	                        </div>  
	                        <div class="form-group">
	                            <label for="exampleInputuname_4" class="col-sm-3 control-label"  >Active</label>
	                            <div class="col-sm-9">
	                                <input   type="checkbox" value="0" name="field_status">
	                            </div>
	                        </div>  

                        </div>
                        
				</div>
				<div class="modal-footer">
							<button type="submit" class="btn bg-teal-400 btn-labeled"><b><i class="icon-add"></i></b> Save Employee</button>
						</div>
                   </form>
				
			</div>
		</div>
	</div>
	<div id="modal-edit" class="modal fade" data-backdrop="static" data-keyboard="false">
		<div class="modal-dialog ">
			<div class="modal-content">
				<div class="modal-header">
					 <button type="button" data-toggle="tooltip" title="Press Esc" class="close" data-dismiss="modal">&times;</button> 
					<h5 class="modal-title">Edit Employee Form</h5>
				</div>

				<div class="modal-bodys">
					<form action="#" id="form-edit" class="form-horizontal" data-toggle="validator" role="form">
					    <input type="hidden" name="update-cashier" ></input>
					    <input type="hidden" name="user_id" id="user_id" ></input>
				        <div class="form-body" style="padding-top: 20px">
				        	
                            <div class="form-group">
	                            <label for="exampleInputuname_4" class="col-sm-3 control-label"  >Employee Name</label>
	                            <div class="col-sm-9">
	                                <div class="input-group input-group-xlg">
	                                	<span class="input-group-addon" ><i class="icon-pencil7"></i></span>
	                                    <input  class="form-control currency" autocomplete="off"  name="name" id="fullname" placeholder="Full Name" type="text"    data-error=" Employee Name is required." required >
	                                </div>
	                                <div class="help-block with-errors"></div>
	                            </div>
	                        </div>
	                        <div class="form-group">
	                            <label for="exampleInputuname_4" class="col-sm-3 control-label"  >Username</label>
	                            <div class="col-sm-9">
	                                <div class="input-group input-group-xlg">
	                                	<span class="input-group-addon" ><i class="icon-user"></i></span>
	                                    <input  class="form-control currency" autocomplete="off"  name="username" id="username" disabled="" placeholder="Username" type="text"  >
	                                </div>
	                                <div class="help-block with-errors"></div>
	                            </div>
	                        </div>  
	                        <div class="form-group">
	                            <label for="exampleInputuname_4" class="col-sm-3 control-label"  >Password</label>
	                            <div class="col-sm-9">
	                                <div class="input-group input-group-xlg">
	                                	<span class="input-group-addon" ><i class="icon-lock"></i></span>
	                                    <input  class="form-control currency" autocomplete="off"  name="password" id="password" placeholder="Password" type="password"    >
	                                </div>
	                                <div class="help-block">Leave blank if you don't want to change it </div>
	                            </div>
	                        </div>  
	                        <div class="form-group">
	                            <label for="exampleInputuname_4" class="col-sm-3 control-label"  >Active</label>
	                            <div class="col-sm-9">
	                                <input   type="checkbox" value="0" name="field_status" id="field_status">
	                            </div>
	                        </div>  

                        </div>
                        
				</div>
				<div class="modal-footer">
							<button type="submit" class="btn bg-teal-400 btn-labeled"><b><i class="icon-pencil"></i></b> Save Changes</button>
						</div>
                   </form>
				
			</div>
		</div>
	</div>
 
</body>
<?php  require('includes/footer.php');?>
<script type="text/javascript" src="../assets/js/plugins/tables/datatables/datatables.min.js"></script>
<script type="text/javascript" src="../assets/js/plugins/notifications/jgrowl.min.js"></script> 
<script src="../js/validator.min.js"></script>
<script type="text/javascript">
	$(function() {

	    // Table setup
	    // ------------------------------
	    // Setting datatable defaults
	    $.extend( $.fn.dataTable.defaults, {
	        autoWidth: false,
	        dom: '<"datatable-header"fBl><"datatable-scroll-wrap"t><"datatable-footer"ip>',
	        language: {
	            search: '<span>Filter:</span> _INPUT_',
	            searchPlaceholder: 'Type to filter...',
	            lengthMenu: '<span>Show:</span> _MENU_',
	            paginate: { 'first': 'First', 'last': 'Last', 'next': '&rarr;', 'previous': '&larr;' }
	        }
	    });

	    // Basic initialization
	    $('.datatable-button-html5-basic').DataTable({
	    	"order": [[ 0, "desc" ]]
	    });
	});

	$('#form-new').validator().on('submit', function (e) 
    {
        if (e.isDefaultPrevented()) 
        {
        }else { 
            $(':input[type="submit"]').prop('disabled', true);
            var data = $("#form-new").serialize();
            $.ajax({
                   type      :      'POST',
                   url       :      '../transaction.php',
                   data      :       data,
                    success  :       function(msg)     
                    {   console.log(msg);
                       if (msg=='1'){
                         	$.jGrowl('New employee successfully added.', {
				                    header: 'Success Notification',
				                    theme: 'alert-styled-right bg-success'
				                });
					        setTimeout(function(){  location.reload();  }, 1500);
                        }else{
                         	alert('Something went wrong!');
                        }
                    },
                    error  :       function(msg)     
                    { 
                        alert('Something went wrong!');
                    }
            });
            return false;
        } 
    });

    $('#form-edit').validator().on('submit', function (e) 
    {
        if (e.isDefaultPrevented()) 
        {
        }else { 
            $(':input[type="submit"]').prop('disabled', true);
            var data = $("#form-edit").serialize();
            $.ajax({
                   type      :      'POST',
                   url       :      '../transaction.php',
                   data      :       data,
                    success  :       function(msg)     
                    {    console.log(msg);
                       if (msg=='1'){
                         	$.jGrowl('Employee successfully updated.', {
				                    header: 'Success Notification',
				                    theme: 'alert-styled-right bg-success'
				                });
					        setTimeout(function(){  location.reload();  }, 1500);
                        }else{
                         	alert('Something went wrong!');
                        }
                    },
                    error  :       function(msg)     
                    { 
                        alert('Something went wrong!');
                    }
            });
            return false;
        } 
    });

    // function edit_details(el)
    // {     
    // 	let field_status = $(el).attr('field_status');
    // 	if(field_status === '0'){
    // 		jQuery("#field_status").prop("checked", true);
    // 	}else{
    // 		$( "#field_status" ).prop( "checked", false );
    // 	}

    // 	$("#modal-edit").modal('show');
    // 	$("#fullname").val($(el).attr('full_name'));
    // 	$("#username").val($(el).attr('username'));
    // 	$("#user_id").val($(el).attr('user_id'));
    	
	// }
	
	
	$(".view-details").click(function(){
		var field_status = $(this).attr('field_status');
		if(field_status === '0'){
			$("#field_status").prop("checked", true);
    	}else{
			$( "#field_status" ).prop( "checked", false );
		}
		$("#modal-edit").modal('show');
    	$("#fullname").val($(this).attr('full_name'));
    	$("#username").val($(this).attr('username'));
    	$("#user_id").val($(this).attr('user_id')); 
    	
	});




</script>

</html>
