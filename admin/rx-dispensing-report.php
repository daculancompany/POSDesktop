<?php  require('includes/header.php');?>
<body class="layout-boxed navbar-top">
	<style>
		.exp-card { color:#fff; border-radius:4px; padding:16px; margin-bottom:20px; }
		.exp-card h2 { margin:0; font-weight:600; }
		.exp-card small { opacity:.85; }
		.rx-filter .form-control { display:inline-block; width:auto; }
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
							<h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">Dashboard</span> - Rx Dispensing Log</h4>
						</div>
					</div>
					<div class="breadcrumb-line">
						<ul class="breadcrumb">
							<li><a href="index.php"><i class="icon-home2 position-left"></i> Dashboard</a></li>
							<li><a href="javascript:;"><i class="icon-chart position-left"></i> Reports</a></li>
							<li class="active"><i class="icon-medical-cross position-left"></i> Rx Dispensing Log</li>
						</ul>
					</div>
				</div>

				<div class="content">
				<?php
					require('db_connect.php');
					$from = isset($_GET['from']) && $_GET['from'] != '' ? $_GET['from'] : date('Y-m-d', strtotime('-30 day'));
					$to   = isset($_GET['to'])   && $_GET['to']   != '' ? $_GET['to']   : date('Y-m-d');
					$from_esc = SQLite3::escapeString($from);
					$to_esc   = SQLite3::escapeString($to);

					$query = "SELECT s.sales_date, s.sales_no, s.quantity_order, s.rx_number, s.rx_doctor, s.rx_patient,
									p.product_name, p.generic_name, p.brand_name, p.dosage, p.drug_form, p.unit,
									u.fullname
							  FROM tbl_sales s
							  INNER JOIN tbl_products p ON s.product_id = p.product_id
							  LEFT JOIN tbl_users u ON s.user_id = u.user_id
							  WHERE TRIM(s.rx_number) != ''
							    AND date(s.sales_date) BETWEEN '$from_esc' AND '$to_esc'
							  ORDER BY s.sales_date DESC";
					$result = $db->query($query);
					$rows = array();
					$total_lines = 0;
					$rx_set = array();
					while($row = $result->fetchArray()) {
						$rows[] = $row;
						$total_lines++;
						$rx_set[$row['rx_number']] = true;
					}
					$unique_rx = count($rx_set);
				?>
					<!-- Filter -->
					<div class="panel panel-body">
						<form method="GET" class="rx-filter">
							<label style="margin-right:6px">From</label>
							<input type="date" name="from" class="form-control" value="<?= htmlspecialchars($from, ENT_QUOTES) ?>">
							<label style="margin:0 6px 0 12px">To</label>
							<input type="date" name="to" class="form-control" value="<?= htmlspecialchars($to, ENT_QUOTES) ?>">
							<button type="submit" class="btn bg-teal-400 btn-labeled" style="margin-left:10px"><b><i class="icon-search4"></i></b> Search</button>
						</form>
					</div>

					<!-- Summary -->
					<div class="row">
						<div class="col-md-6">
							<div class="exp-card bg-info-400">
								<h2><?= $unique_rx ?></h2>
								<small>Prescriptions dispensed (<?= date("M d, Y", strtotime($from)) ?> &ndash; <?= date("M d, Y", strtotime($to)) ?>)</small>
							</div>
						</div>
						<div class="col-md-6">
							<div class="exp-card bg-teal-400">
								<h2><?= $total_lines ?></h2>
								<small>Rx medicine lines dispensed</small>
							</div>
						</div>
					</div>

					<div class="panel panel-white border-top-xlg border-top-teal-400">
						<div class="panel-heading">
							<h6 class="panel-title"><i class="icon-medical-cross text-teal-400 position-left"></i> Prescription Dispensing Records</h6>
						</div>
						<div class="panel-body">
							<table class="table datatable-button-html5-basic table-hover table-bordered" id="table-rx">
								<thead>
									<tr class="tr-table">
										<th>Date</th>
										<th>Rx No.</th>
										<th>Patient</th>
										<th>Doctor</th>
										<th>Medicine</th>
										<th>Qty</th>
										<th>Cashier</th>
									</tr>
								</thead>
								<tbody>
								<?php foreach ($rows as $row) {
									$med = $row['product_name'];
									$detail = trim($row['dosage'].' '.$row['drug_form']);
									if ($detail != "") { $med .= ' <small class="text-muted">'.$detail.'</small>'; }
								?>
									<tr>
										<td data-order="<?= $row['sales_date'] ?>"><?= date("M d, Y h:i A", strtotime($row['sales_date'])) ?></td>
										<td><b><?= htmlspecialchars($row['rx_number']) ?></b></td>
										<td><?= htmlspecialchars($row['rx_patient']) != "" ? htmlspecialchars($row['rx_patient']) : '<span class="text-muted">&mdash;</span>' ?></td>
										<td><?= htmlspecialchars($row['rx_doctor']) != "" ? htmlspecialchars($row['rx_doctor']) : '<span class="text-muted">&mdash;</span>' ?></td>
										<td><?= $med ?></td>
										<td style="text-align:center"><b><?= $row['quantity_order'] ?></b> <?= $row['unit'] ?></td>
										<td><?= htmlspecialchars($row['fullname']) ?></td>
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
		$('#table-rx').DataTable({
			"order": [[ 0, "desc" ]],
			"aLengthMenu": [[20, 50, 100, 200, 500], [20, 50, 100, 200, 500]],
			"iDisplayLength": 20
		});
	});
</script>
</html>
