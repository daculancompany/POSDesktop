<ul class="nav navbar-nav">		
	<li><a href="index.php"><i class="icon-home"></i> &nbsp; Dashboard</a></li>
	<li><a href="products.php"><i class="icon-barcode2"></i> &nbsp; Products</a></li>
	<li class="dropdown">
		<a href="#" class="dropdown-toggle" data-toggle="dropdown">
			<i class="icon-users position-left"></i> People <span class="caret"></span>
		</a>
		<ul class="dropdown-menu dropdown-menu-right">
			<li><a href="cashier.php"><i class="icon-dots"></i> Employee</a></li>	
			<li><a href="customer.php"><i class="icon-dots"></i> Customer</a></li>		
			<li><a href="supplier.php"><i class="icon-dots"></i> Supplier</a></li>					
		</ul>
	</li>

	<li class="dropdown">
		<a href="#" class="dropdown-toggle" data-toggle="dropdown" >
			<i class="icon-cart position-left"></i> Transactions <span class="caret"></span>
		</a>
		<ul class="dropdown-menu dropdown-menu-right">
			<li><a href="pos.php"><i class="icon-dots"></i> POS </a></li>	
			<li><a href="receiving.php"><i class="icon-dots"></i> Receiving</a></li>
			<li><a href="expences.php"><i class="icon-dots"></i> Expenses</a></li>					
		</ul>
	</li>

	<li class="dropdown">
		<a href="#" class="dropdown-toggle" data-toggle="dropdown">
			<i class="icon-chart position-left"></i> Reports <span class="caret"></span>
		</a>
		<ul class="dropdown-menu dropdown-menu-right">
			<li><a href="daily_sales.php"><i class="icon-dots"></i> Daily Collection</a></li>
			<li><a href="sales-report.php"><i class="icon-dots"></i> Sales</a></li>
			<li><a href="receiving-report.php"><i class="icon-dots"></i> Receiving</a></li>
		    <li><a href="expences-report.php"><i class="icon-dots"></i> Expences</a></li>
			<li><a href="expiry-report.php"><i class="icon-dots"></i> Expiry / Near-Expiry</a></li>
			<li><a href="low-stock-report.php"><i class="icon-dots"></i> Low Stock / Reorder</a></li>
			<li><a href="rx-dispensing-report.php"><i class="icon-dots"></i> Rx Dispensing Log</a></li>
			<li class="dropdown-submenu">
				<a href="javacript:;"><i class="icon-dots"></i> Product</a>
				<ul class="dropdown-menu">
					<li><a href="product-available.php"><i class="icon-dots"></i> Product Available</a></li></li>
					<li><a href="damage-report.php"><i class="icon-dots"></i> Damage</a></li></li>
				</ul>
		    <li><a href="system-history.php"><i class="icon-dots"></i> System History</a></li>
			
			</li> 
	</ul>
	</li>
</ul>
<ul class="nav navbar-nav navbar-right">

	<?php  require('includes/user-link.php');?>
</ul>