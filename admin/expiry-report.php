<?php  require('includes/header.php');?>
<body class="layout-boxed navbar-top">
	<style>
		tr.expired-row > td { background-color: #fdecea !important; }
		tr.near-expiry-row > td { background-color: #fcf3d4 !important; }
		.exp-card { color:#fff; border-radius:4px; padding:16px; margin-bottom:20px; }
		.exp-card h2 { margin:0; font-weight:600; }
		.exp-card small { opacity:.85; }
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

	<div class="page-container">
		<div class="page-content">
			<div class="content-wrapper">

				<div class="page-header page-header-default">
					<div class="page-header-content">
						<div class="page-title">
							<h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">Dashboard</span> - Expiry Report</h4>
						</div>
					</div>
					<div class="breadcrumb-line">
						<ul class="breadcrumb">
							<li><a href="index.php"><i class="icon-home2 position-left"></i> Dashboard</a></li>
							<li><a href="javascript:;"><i class="icon-chart position-left"></i> Reports</a></li>
							<li class="active"><i class="icon-calendar3 position-left"></i> Expiry / Near-Expiry</li>
						</ul>
					</div>
				</div>

				<div class="content">
				<?php
					require('db_connect.php');
					$today = date("Y-m-d");
					$soon_days = isset($_GET['days']) && is_numeric($_GET['days']) ? (int)$_GET['days'] : 90;

					$count_expired = 0;
					$count_soon = 0;
					$count_ok = 0;
					$rows = array();

					$query = "SELECT * FROM tbl_products WHERE expiry_date IS NOT NULL AND TRIM(expiry_date) != '' ORDER BY expiry_date ASC";
					$result = $db->query($query);
					while($row = $result->fetchArray()) {
						$expiry = trim($row['expiry_date']);
						$days = floor((strtotime($expiry) - strtotime($today)) / 86400);
						if ($days < 0) {
							$count_expired++;
						} elseif ($days <= $soon_days) {
							$count_soon++;
						} else {
							$count_ok++;
						}
						$row['_days'] = $days;
						$rows[] = $row;
					}
				?>
					<!-- Summary cards -->
					<div class="row">
						<div class="col-md-4">
							<div class="exp-card bg-danger-400">
								<h2><?= $count_expired ?></h2>
								<small>EXPIRED &mdash; remove from sellable stock</small>
							</div>
						</div>
						<div class="col-md-4">
							<div class="exp-card bg-warning-400">
								<h2><?= $count_soon ?></h2>
								<small>Expiring within <?= $soon_days ?> days</small>
							</div>
						</div>
						<div class="col-md-4">
							<div class="exp-card bg-teal-400">
								<h2><?= $count_ok ?></h2>
								<small>Valid (beyond <?= $soon_days ?> days)</small>
							</div>
						</div>
					</div>

					<div class="panel panel-white border-top-xlg border-top-teal-400">
						<div class="panel-heading">
							<h6 class="panel-title"><i class="icon-calendar3 text-teal-400 position-left"></i> Products by Expiry Date</h6>
							<div class="heading-elements">
								<form method="GET" class="heading-form" style="margin-top:6px">
									<label style="font-size:12px;margin-right:6px">"Soon" threshold:</label>
									<select name="days" class="form-control" style="display:inline-block;width:auto" onchange="this.form.submit()">
										<option value="30"  <?= $soon_days==30  ? 'selected' : '' ?>>30 days</option>
										<option value="60"  <?= $soon_days==60  ? 'selected' : '' ?>>60 days</option>
										<option value="90"  <?= $soon_days==90  ? 'selected' : '' ?>>90 days</option>
										<option value="180" <?= $soon_days==180 ? 'selected' : '' ?>>180 days</option>
									</select>
								</form>
							</div>
						</div>
						<div class="panel-body">
							<table class="table datatable-button-html5-basic table-hover table-bordered" id="table-expiry">
								<thead>
									<tr class="tr-table">
										<th>Product</th>
										<th>Generic / Brand</th>
										<th>Batch / Lot</th>
										<th>In Stock</th>
										<th>Expiry Date</th>
										<th>Status</th>
									</tr>
								</thead>
								<tbody>
								<?php foreach ($rows as $row) {
									$expiry = trim($row['expiry_date']);
									$days = $row['_days'];
									if ($days < 0) {
										$row_class = 'expired-row';
										$status = '<span class="label label-danger">EXPIRED ('.abs($days).'d ago)</span>';
									} elseif ($days <= $soon_days) {
										$row_class = 'near-expiry-row';
										$status = '<span class="label label-warning">in '.$days.' days</span>';
									} else {
										$row_class = '';
										$status = '<span class="label label-success">valid</span>';
									}
									$gb = trim($row['generic_name'].' '.( $row['brand_name']!="" ? '('.$row['brand_name'].')' : '' ));
								?>
									<tr class="<?= $row_class ?>" style="cursor:pointer" title="View Details" onclick="window.location='product-details.php?product_id=<?= $row['product_id'] ?>'">
										<td><b><?= $row['product_name'] ?></b><?= $row['is_prescription'] ? ' <span class="label label-info">Rx</span>' : '' ?></td>
										<td><?= $gb != "" ? $gb : '<span class="text-muted">&mdash;</span>' ?></td>
										<td><?= $row['batch_no'] != "" ? $row['batch_no'] : '<span class="text-muted">&mdash;</span>' ?></td>
										<td style="text-align:center"><b><?= $row['quantity'] ?></b> <?= $row['unit'] ?></td>
										<td data-order="<?= $expiry ?>"><?= date("M d, Y", strtotime($expiry)) ?></td>
										<td style="text-align:center"><?= $status ?></td>
									</tr>
								<?php } ?>
								</tbody>
							</table>
						</div>
					</div>

				</div>
				<?php  require('includes/footer-text.php');?>
			</div>
		</div>
	</div>
</body>
<?php  require('includes/footer.php');?>
<script type="text/javascript" src="../assets/js/plugins/tables/datatables/datatables.min.js"></script>
<script type="text/javascript">
	$(function() {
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
		$('#table-expiry').DataTable({
			"order": [[ 4, "asc" ]],
			"aLengthMenu": [[20, 50, 100, 200, 500], [20, 50, 100, 200, 500]],
			"iDisplayLength": 20
		});
	});
</script>
</html>
