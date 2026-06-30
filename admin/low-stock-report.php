<?php  require('includes/header.php');?>
<body class="layout-boxed navbar-top">
	<style>
		tr.out-row > td { background-color: #f0f0f0 !important; }
		tr.low-row > td { background-color: #fdf3e6 !important; }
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
							<h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">Dashboard</span> - Low Stock / Reorder</h4>
						</div>
					</div>
					<div class="breadcrumb-line">
						<ul class="breadcrumb">
							<li><a href="index.php"><i class="icon-home2 position-left"></i> Dashboard</a></li>
							<li><a href="javascript:;"><i class="icon-chart position-left"></i> Reports</a></li>
							<li class="active"><i class="icon-stack-down position-left"></i> Low Stock / Reorder</li>
						</ul>
					</div>
				</div>

				<div class="content">
				<?php
					require('db_connect.php');
					$count_out = 0;
					$count_low = 0;
					$rows = array();
					$query = "SELECT * FROM tbl_products WHERE quantity <= 0 OR (critical_qty > 0 AND quantity <= critical_qty) ORDER BY quantity ASC";
					$result = $db->query($query);
					while($row = $result->fetchArray()) {
						if ($row['quantity'] <= 0) { $count_out++; } else { $count_low++; }
						$rows[] = $row;
					}
				?>
					<!-- Summary cards -->
					<div class="row">
						<div class="col-md-6">
							<div class="exp-card bg-orange-400">
								<h2><?= $count_low ?></h2>
								<small>Low stock &mdash; at or below reorder level</small>
							</div>
						</div>
						<div class="col-md-6">
							<div class="exp-card bg-grey-600">
								<h2><?= $count_out ?></h2>
								<small>Out of stock</small>
							</div>
						</div>
					</div>

					<div class="panel panel-white border-top-xlg border-top-teal-400">
						<div class="panel-heading">
							<h6 class="panel-title"><i class="icon-stack-down text-teal-400 position-left"></i> Products to Reorder</h6>
						</div>
						<div class="panel-body">
							<table class="table datatable-button-html5-basic table-hover table-bordered" id="table-lowstock">
								<thead>
									<tr class="tr-table">
										<th>Product</th>
										<th>Generic / Brand</th>
										<th>In Stock</th>
										<th>Reorder Level</th>
										<th>Shortfall</th>
										<th>Status</th>
									</tr>
								</thead>
								<tbody>
								<?php foreach ($rows as $row) {
									if ($row['quantity'] <= 0) {
										$row_class = 'out-row';
										$status = '<span class="label label-default">OUT OF STOCK</span>';
									} else {
										$row_class = 'low-row';
										$status = '<span class="label label-warning">LOW</span>';
									}
									$shortfall = $row['critical_qty'] - $row['quantity'];
									if ($shortfall < 0) { $shortfall = 0; }
									$gb = trim($row['generic_name'].' '.( $row['brand_name']!="" ? '('.$row['brand_name'].')' : '' ));
								?>
									<tr class="<?= $row_class ?>" style="cursor:pointer" title="View Details" onclick="window.location='product-details.php?product_id=<?= $row['product_id'] ?>'">
										<td><b><?= $row['product_name'] ?></b><?= $row['is_prescription'] ? ' <span class="label label-info">Rx</span>' : '' ?></td>
										<td><?= $gb != "" ? $gb : '<span class="text-muted">&mdash;</span>' ?></td>
										<td style="text-align:center"><b><?= $row['quantity'] ?></b> <?= $row['unit'] ?></td>
										<td style="text-align:center"><?= $row['critical_qty'] ?></td>
										<td style="text-align:center"><b><?= $shortfall ?></b></td>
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
		$('#table-lowstock').DataTable({
			"order": [[ 2, "asc" ]],
			"aLengthMenu": [[20, 50, 100, 200, 500], [20, 50, 100, 200, 500]],
			"iDisplayLength": 20
		});
	});
</script>
</html>
