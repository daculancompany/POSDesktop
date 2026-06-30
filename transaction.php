<?php
    ini_set('max_execution_time', 0);
    session_start();
    date_default_timezone_set('Asia/Manila');
    date_default_timezone_get(); 
    //error_reporting(0);
    require('action/home.php');
    require('action/admin.php');
    $base_url = "http://localhost:8080/api/public/api/";
    if (isset($_GET['admin-logout'])) {
        session_destroy();
        header('Location: index.php');
    }
    if (isset($_POST['check-login'])) {
         require('db_connect.php');  
        $data = array('username' => $_POST['username'], 'password' =>$_POST['password'] );
        $check = check_user($data);
        if ($check) {
             if ($check['usertype']==1) {
                $_SESSION['session_type'] = 'admin';
                 echo "1";
             }else{
                $_SESSION['session_type'] = 'cashier';
                echo "2";
             }
            $_SESSION['is_login_yes'] = 'yes';
            $_SESSION['user_id'] = $check['user_id'];
            $_SESSION['username'] = $check['username'];
            $_SESSION['fullname'] = $check['fullname'];
           
           $arrayData = array('user_id' => $check['user_id'] );
            $arrayGDetails = json_encode($arrayData);
            $today = date("Y-m-d h:i:s");
            $insert_history = "INSERT INTO tbl_history (date_history,details,history_type) VALUES ('$today','$arrayGDetails','26')";
            $db->exec($insert_history) ;
        }else{
            echo "3";
        }
    }
  
    
    if (isset($_POST['save-product'])) {
        $data = array(
            'product_code'    => $_POST['product_code'],
            'unit'            => $_POST['unit'],
            'product_name'    => SQLite3::escapeString($_POST['product_name']),
            'quantity'        => $_POST['quantity'],
            'critical_qty'    => $_POST['critical_qty'],
            'selling_price'   => $_POST['selling_price'],
            'supplier_price'  => $_POST['supplier_price'],
            'generic_name'    => SQLite3::escapeString($_POST['generic_name'] ?? ''),
            'brand_name'      => SQLite3::escapeString($_POST['brand_name'] ?? ''),
            'dosage'          => SQLite3::escapeString($_POST['dosage'] ?? ''),
            'drug_form'       => SQLite3::escapeString($_POST['drug_form'] ?? ''),
            'batch_no'        => SQLite3::escapeString($_POST['batch_no'] ?? ''),
            'expiry_date'     => $_POST['expiry_date'] ?? '',
            'is_prescription' => isset($_POST['is_prescription']) ? 1 : 0,
            'cat_id'          => $_POST['cat_id'] ?? 1
        );
        save_product($data);
    }

    if (isset($_POST['save-category'])) {
        $data = array('category_name' => $_POST['category_name']);
        save_category($data);
    }

    if (isset($_POST['save-menu'])) { 
        require('db_connect.php'); 
        $is_track = 0;
        if( isset($_POST['is_track']) ){
            $is_track = 1;
        }
       
        $temp = explode(".", $_FILES["fileToUpload"]["name"]);
        $newfilename = md5(rand()) . '.' . end($temp);   
        $quantity_product = 0;;
        $image_ext = end($temp);
        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], "./uploads/" . $newfilename)) {
            $query = "INSERT INTO tbl_menu (menu_name,price,image_link,quantity,product_code,unit,is_track,cat_id) VALUES ('".$_POST['product_name']."','".$_POST['selling_price']."','$newfilename','".$quantity_product."','".$_POST['product_code']."','".$_POST['unit']."','".$is_track."','".$_POST['cat_id']."')"; 
            if( $db->exec($query) ){
                $result_returns = "SELECT * FROM  tbl_menu  ORDER BY menu_id DESC   ";
                $result_data = $db->query($result_returns);
                $datas = $result_data->fetchArray();
                $arrayData = array('menu_id' => $_POST['product_code'], 'user_id' => $_SESSION['user_id'] );
                $arrayGDetails = json_encode($arrayData);
                $today = date("Y-m-d h:i:s");
                $insert_history = "INSERT INTO tbl_history (date_history,details,history_type) VALUES ('$today','$arrayGDetails','30')";
                $db->exec($insert_history) ;
                echo $datas[0];
            }
        }
        
    }

    if (isset($_POST['save-menu-inventory'])) {  
        require('db_connect.php'); 
        $menu_id = $_POST['menu_id'];
        $quantity = $_POST['quantity'];
        for ($i=0; $i < count($menu_id); $i++) {   
            $quantityData = $quantity[$i] !="" ? $quantity[$i] : 0 ;
            $menus = "SELECT * FROM  tbl_menu  WHERE menu_id='".$menu_id[$i]."' ";
            $result_menus = $db->query($menus);
            $row = $result_menus->fetchArray();
            $balance_quantity = $quantityData + $row['quantity']; 
            
            $query_update = "UPDATE tbl_menu set quantity='".$balance_quantity."' WHERE menu_id='".$menu_id[$i]."'";
            if( $db->exec($query_update) ){
                echo "1";
            }
        }
    }

    if (isset($_POST['save-menu-inventory-deduc'])) {
        require('db_connect.php'); 
        $menu_id = $_POST['menu_id'];
        $quantity = $_POST['quantity'];
        for ($i=0; $i < count($menu_id); $i++) { 
            $quantityData = $quantity[$i] !="" ? $quantity[$i] : 0 ;
            $menus = "SELECT * FROM  tbl_menu  WHERE menu_id='".$menu_id[$i]."' ";
            $result_menus = $db->query($menus);
            $row = $result_menus->fetchArray();
            $balance_quantity =   $row['quantity']  - $quantityData; 
            $query_update = "UPDATE tbl_menu set quantity='".$balance_quantity."' WHERE menu_id='".$menu_id[$i]."'";
            if( $db->exec($query_update) ){
                echo "1";
            }
        }
    }

    if (isset($_POST['update-menu'])) {
        require('db_connect.php'); 
        //,is_track='".$_POST['is_track']."'
        $is_track = 0;
        if( isset($_POST['is_track']) ){
            $is_track = 1;
        }
        $query = "UPDATE tbl_menu set product_code='".$_POST['product_code']."',unit='".$_POST['unit']."',menu_name='".$_POST['product_name']."',price='".$_POST['selling_price']."'  WHERE menu_id='".$_POST['menu_id']."'";
        if( $db->exec($query) ){
            echo '1';
        }
    }

    if (isset($_POST['update_menu_single'])) {
        require('db_connect.php'); 
        $query = "UPDATE tbl_menu set available='".$_POST['available']."',quantity='".$_POST['quantity']."' WHERE menu_id='".$_POST['menu_id']."'";
        if( $db->exec($query) ){
            echo '1';
        }
    }

    if (isset($_POST['save-cashier'])) {
        $field_status = 1;
        if( isset($_POST['field_status']) ){
            $field_status = 0;
        }
        $data = array('field_status' => $field_status ,'name' => $_POST['name'] ,'username' => $_POST['username'] ,'password' => $_POST['password'],'usertype' => $_POST['usertype']  );
        save_cashier($data);
    }

    if (isset($_POST['update-cashier'])) {
        $field_status = 1;
        if( isset($_POST['field_status']) ){
            $field_status = 0;
        }
        $data = array( 'field_status' => $field_status , 'user_id' => $_POST['user_id'] ,'name' => $_POST['name'] ,'password' => $_POST['password']  );
        update_cashier($data);
    }

     if (isset($_POST['update-cash'])) {
        require('db_connect.php'); 
        $data = array('amount' => $_POST['amount']);
        update_cash($data);
    }



    if (isset($_POST['save-customer'])) {
        $data = array('name' => $_POST['name'] ,'address' => $_POST['address'] ,'contact' => $_POST['contact']  );
        save_customer($data);
    }

    if (isset($_POST['update-customer'])) { 
        $data = array('cust_id' => $_POST['cust_id'] ,'name' => $_POST['name'] ,'address' => $_POST['address'] ,'contact' => $_POST['contact']  );
        update_customer($data);
    }

    if (isset($_POST['save-supplier'])) {
        if (isset($_POST['receiving-input'])) {
            $receiving_data = 'yes';
        }else{
            $receiving_data = 'no';
        }
        $data = array('name' => $_POST['supplier_name'] ,'address' => $_POST['supplier_address'] ,'contact' => $_POST['supplier_contact'] ,'receiving_data' => $receiving_data );
        save_supplier($data);
    }

    if (isset($_POST['update-supplier'])) {
        if (isset($_POST['receiving-input'])) {
            $receiving_data = 'yes';
        }else{
            $receiving_data = 'no';
        }
        $data = array('supplier_id' => $_POST['supplier_id'] ,'name' => $_POST['supplier_name'] ,'address' => $_POST['supplier_address'] ,'contact' => $_POST['supplier_contact'] ,'receiving_data' => $receiving_data );
        update_supplier($data);
    }

    if (isset($_POST['save-customer-sales'])) {
        $data = array('name' => $_POST['name'] ,'address' => $_POST['address'] ,'contact' => $_POST['contact']  );
        save_customer_sales($data);
    }

    if (isset($_POST['save_cart'])) {
        $is_update = trim($_POST['is_update']) ;
        $data = array('type' => $_POST['type'] , 'product_id' => $_POST['product_id'] ,'quantity' => $_POST['quantity'] ,'user_id' => $_SESSION['user_id'] , 'rx_ok' => $_POST['rx_ok'] ?? '' );
        if ( $is_update == 'true') { 
            save_cartupdate($data);
        }else{  
            save_cart($data);
        } 
    }

    if (isset($_POST['save_cart2'])) {
        $data = array('product_id' => $_POST['product_id'] ,'quantity' => $_POST['quantity'] ,'user_id' => $_SESSION['user_id'] );
        save_cart2($data);
    }

     if (isset($_POST['save_cartbarcode'])) {
        require('db_connect.php');
        $i = 0;
        $products = "SELECT * FROM tbl_products WHERE product_code='".$_POST['barcode']."' ";
        $result_products = $db->query($products);
        while($row = $result_products->fetchArray()) {
            $product_id = $row['product_id'];
            $i++;
        } 
        if ($i>0) {
            $data = array('product_id' => $product_id ,'quantity' => 1 ,'user_id' => $_SESSION['user_id'] , 'rx_ok' => '1' );
            save_cart($data);
        }else{
            $json_data = array('message' => 'unsave2');
            echo json_encode($json_data);
        }
        
    }
    

    if (isset($_POST['save-cart2'])) {
        $data = array('product_id' => $_POST['product_id'] ,'quantity' => $_POST['quantity'] ,'user_id' => $_SESSION['user_id'] );
        save_cart2($data);
    }

    if (isset($_GET['view_cart'])) {
        $data = array('user_id' => $_SESSION['user_id'] );
        view_cart($data);
    }

    if (isset($_GET['view_cart_panda'])) {
        $data = array('user_id' => $_SESSION['user_id'] );
        view_cart_panda($data);
    }
    
    if (isset($_GET['view_cart_update'])) {
        $data = array('user_id' => $_SESSION['user_id'] );
        view_cart_update($data);
    }

    if (isset($_GET['view_cart2'])) {
        $data = array('user_id' => $_SESSION['user_id'] );
        view_cart2($data);
    }

    if (isset($_GET['delete_cart'])) {
        $data = array('cart_id' => $_GET['cart_id']);
        delete_cart($data);
    }

    if (isset($_GET['delete_cart_update'])) {
        $data = array('cart_id' => $_GET['cart_id']);
        delete_cart_udate($data);
    }

    if (isset($_GET['delete_cart2'])) {
        $data = array('cart_id' => $_GET['cart_id']);
        delete_cart2($data);
    }

    if (isset($_GET['cancel_receiving'])) {
        require('db_connect.php');
        $query = "DELETE FROM tbl_cart2 WHERE user_id='".$_SESSION['user_id']."'";
        $db->exec($query);
    }

    if (isset($_GET['cancel_sale'])) {
        require('db_connect.php');
        $query = "DELETE FROM tbl_cart WHERE user_id='".$_SESSION['user_id']."'";
        $db->exec($query);
    }


    if (isset($_GET['update_cart'])) {
        $data = array('cart_id' => $_GET['cart_id'],'quantity_order' => $_GET['new_quantity_order']);
        update_cart($data);
    }

    if (isset($_GET['update_cart3'])) {
        $data = array('cart_id' => $_GET['cart_id'],'quantity_order' => $_GET['new_quantity_order']);
        update_cart3($data);
    }



    if (isset($_GET['update_price'])) {
        $data = array('cart_id' => $_GET['cart_id'],'price' => $_GET['price']);
        update_price($data);
    }

    if (isset($_GET['update_price_panda'])) {
        $data = array('cart_id' => $_GET['cart_id'],'price' => $_GET['price']);
        update_price_panda($data);
    }
    
    
    if (isset($_GET['update_cart2'])) {
        $data = array('cart_id' => $_GET['cart_id'],'quantity_order' => $_GET['new_quantity_order']);
        update_cart2($data);
    }

    if (isset($_GET['other_amount'])) {
        $_SESSION['other_amount'] = $_GET['amount'] ;
    }

    if (isset($_GET['payment_type'])) { 
        if($_GET['type'] == 1){
            $_SESSION['payment_type'] = false ;
           
        }else{
            $_SESSION['payment_type'] = true ;
            $_SESSION['other_amount'] = 0;
        }
    }
    

    if (isset($_POST['save-payment'])) {
        require('db_connect.php');
        // Pharmacy: capture optional Rx details (number/doctor/patient) per transaction
        $rx_number  = SQLite3::escapeString(trim($_POST['rx_number'] ?? ''));
        $rx_doctor  = SQLite3::escapeString(trim($_POST['rx_doctor'] ?? ''));
        $rx_patient = SQLite3::escapeString(trim($_POST['rx_patient'] ?? ''));
        $po_no = isset($_SESSION['po_no']) ? $_SESSION['po_no'] : '';
        $check_no = isset($_SESSION['check_no']) ? $_SESSION['check_no'] : '';
        $amount_paid  = $_POST['payment'] ? $_POST['payment'] : 0 ; 
        $query_tax= "SELECT * FROM  tbl_settings ";
        $result_query_tax = $db->query($query_tax);
        $datas_tax = $result_query_tax->fetchArray();
        $tax_percent = $datas_tax['tax'];
       /* $max_data = "SELECT max(sales_no) AS max_no  FROM tbl_sales ";
        $result_max = $db->query($max_data);
        while($rowmax = $result_max->fetchArray()) {
            $sales_no = $rowmax['max_no']+1; 
        }*/ 

        $other_amount = 0;
        if(isset($_SESSION['other_amount'])){
            $other_amount = $_SESSION['other_amount'];
        }

        $sales_no = '0000'.round(microtime(true) * 100).$_SESSION['user_id'];
        $data_success = "";   
        $products = "SELECT * FROM tbl_cart INNER JOIN tbl_products ON tbl_cart.product_id=tbl_products.product_id WHERE  tbl_cart.user_id='".$_SESSION['user_id']."' ";
        $result_products = $db->query($products);
        $subtotal_amount = 0;
        $discount = 0;
        $discount_amount = 0;
         if (!empty($_SESSION['pos-customer'])) {
             $cust_id = $_SESSION['pos-customer'];
         }else{
             $cust_id = 1;
         }
        while($row = $result_products->fetchArray()) {
            $quantity_order2 = $row['quantity_order'];
            $price2 = $row['selling_price'];
            $discount = $row['discount'];
            $subtotal = $price2 * $quantity_order2;
            $subtotal_amount += $subtotal; 
            $discount_amount = ($subtotal_amount * $row['discount'] / 100);
        }
        $sub_total = $subtotal_amount;
        $total_amount = $sub_total - $discount_amount + $other_amount;
        $sales_date = date("Y-m-d h:i:s");
        $payment_type_value =  isset($_SESSION['payment_type']) ? $_SESSION['payment_type'] : 0;
        $payment_type = 1;
        $balance = 0;
        $balance = $total_amount - $amount_paid ;
        if(!isset($_SESSION['payment_type'])){
            $payment_type = 0;
            $balance = $total_amount - $amount_paid ;
            if($balance < 0){
                $balance = 0;
            }
            
        }else{
            if(!$_SESSION['payment_type']){
                $payment_type = 0;
                $balance = $total_amount - $amount_paid ;
                if($balance < 0){
                    $balance = 0;
                }
            }
        }

        while($row = $result_products->fetchArray()) {
            $product_id= $row['product_id'];
            $quantity = $row['quantity'];
            $quantity_order = $row['quantity_order'];
            $price = $row['selling_price'];
            $balance_quantity = $quantity - $quantity_order;
            $today = date("Y-m-d h:i:s");
            $query_history = "INSERT INTO tbl_product_history (hist_date,details,details_type,product_id,qty,balance,type) VALUES ('$today','$sales_no','1','$product_id','$quantity_order','$balance_quantity','1')";
            $db->exec($query_history) ;
            $query_update = "UPDATE tbl_products set quantity='".$balance_quantity."' WHERE product_id='".$product_id."'";
            $db->exec($query_update);
            $query = "INSERT INTO tbl_sales (user_id,product_id,quantity_order,subtotal,total_amount,discount_percent,discount,cust_id,sales_no,tax_percent,amount_paid,order_price,sales_date,other_amount,balance,sales_type,po_no,check_no,rx_number,rx_doctor,rx_patient) VALUES ('".$_SESSION['user_id']."','$product_id','$quantity_order','$sub_total','$total_amount','$discount','$discount_amount','$cust_id','$sales_no','$tax_percent','$amount_paid','$price','$sales_date','$other_amount','$balance','$payment_type','$po_no','$check_no','$rx_number','$rx_doctor','$rx_patient')";
            if( $db->exec($query) ){
                $data_success = 1;
                unset($_SESSION['pos-customer']);
                unset($_SESSION['pos-name']);
                unset($_SESSION['po_no']);
                unset($_SESSION['check_no']);
            }
        }
        $result_returns = "SELECT * FROM  tbl_sales  ORDER BY sales_id DESC   ";
        $result_data = $db->query($result_returns);
        $datas = $result_data->fetchArray();
        $arrayData = array('sales_no' => $datas[0], 'user_id' => $_SESSION['user_id'] );
        $arrayGDetails = json_encode($arrayData);
        $today = date("Y-m-d h:i:s");
        $insert_history = "INSERT INTO tbl_history (date_history,details,history_type) VALUES ('$today','$arrayGDetails','1')";
        $db->exec($insert_history) ;
        $quer2 = "DELETE FROM tbl_cart WHERE user_id='".$_SESSION['user_id']."'";
        $db->exec($quer2);
        echo json_encode( array( 'success' => $data_success, 'sales_no' => $sales_no ) );
    }

    
    if (isset($_POST['update-payment'])) {
        require('db_connect.php');
        // Pharmacy: capture optional Rx details (number/doctor/patient) per transaction
        $rx_number  = SQLite3::escapeString(trim($_POST['rx_number'] ?? ''));
        $rx_doctor  = SQLite3::escapeString(trim($_POST['rx_doctor'] ?? ''));
        $rx_patient = SQLite3::escapeString(trim($_POST['rx_patient'] ?? ''));
        $sales_select = "SELECT * FROM tbl_sales INNER JOIN tbl_products ON tbl_sales.product_id=tbl_products.product_id WHERE sales_no = '".$_POST['sales_no']."' ";
        $result_sales_select = $db->query($sales_select);
        while($rowsales = $result_sales_select->fetchArray()) {
            $product_id= $rowsales['product_id'];
            $quantity = $rowsales['quantity'];
            $quantity_order = $rowsales['quantity_order'];
            $price = $rowsales['selling_price'];
            $balance_quantity = $quantity + $quantity_order;
            $query_history = "INSERT INTO tbl_product_history (product_id,qty,balance,type) VALUES ('$product_id','$quantity_order','$balance_quantity','2')";
            $db->exec($query_history) ;
            $query_update = "UPDATE tbl_products set quantity='".$balance_quantity."' WHERE product_id='".$product_id."'";
            $db->exec($query_update);
        }
        $quer3 = "DELETE FROM tbl_sales WHERE sales_no = '".$_POST['sales_no']."'  ";
        $db->exec($quer3);
        $amount_paid  = $_POST['payment']; 
        $query_tax= "SELECT * FROM  tbl_settings ";
        $result_query_tax = $db->query($query_tax);
        $datas_tax = $result_query_tax->fetchArray();
        $tax_percent = $datas_tax['tax'];
        $sales_no = $_POST['sales_no'];
        $data_success = "";   
        $products = "SELECT * FROM tbl_cart3 INNER JOIN tbl_products ON tbl_cart3.product_id=tbl_products.product_id WHERE  tbl_cart3.user_id='".$_SESSION['user_id']."' ";
        $result_products = $db->query($products);
        $subtotal_amount = 0;
        $discount = 0;
         if (!empty($_SESSION['pos-customer'])) {
             $cust_id = $_SESSION['pos-customer'];
         }else{
             $cust_id = 1;
         }
        while($row = $result_products->fetchArray()) {
            $quantity_order2 = $row['quantity_order'];
            $price2 = $row['selling_price'];
            $discount = $row['discount'];
            $subtotal = $price2 * $quantity_order2;
            $subtotal_amount += $subtotal; 
        }
        $sub_total = $subtotal_amount;
        $total_amount = $sub_total - $discount;
        $sales_date = date("Y-m-d h:i:s");
        while($row = $result_products->fetchArray()) {
            $product_id= $row['product_id'];
            $quantity = $row['quantity'];
            $quantity_order = $row['quantity_order'];
            $price = $row['selling_price'];
            $balance_quantity = $quantity - $quantity_order;
            $query_history = "INSERT INTO tbl_product_history (product_id,qty,balance,type) VALUES ('$product_id','$quantity_order','$balance_quantity','1')";
            $db->exec($query_history) ;
            $query_update = "UPDATE tbl_products set quantity='".$balance_quantity."' WHERE product_id='".$product_id."'";
            $db->exec($query_update);
            $query = "INSERT INTO tbl_sales (user_id,product_id,quantity_order,subtotal,total_amount,discount,cust_id,sales_no,tax_percent,amount_paid,order_price,sales_date,rx_number,rx_doctor,rx_patient) VALUES ('".$_SESSION['user_id']."','$product_id','$quantity_order','$sub_total','$total_amount','$discount','$cust_id','$sales_no','$tax_percent','$amount_paid','$price','$sales_date','$rx_number','$rx_doctor','$rx_patient')";
            if( $db->exec($query) ){
                $data_success = 1;
                unset($_SESSION['pos-custid_update']);
                unset($_SESSION['pos-customer_update']);
            }
        }
        $arrayData = array('sales_no' => $sales_no, 'user_id' => $_SESSION['user_id'] );
        $arrayGDetails = json_encode($arrayData);
        $today = date("Y-m-d h:i:s");
        $insert_history = "INSERT INTO tbl_history (date_history,details,history_type) VALUES ('$today','$arrayGDetails','4')";
        $db->exec($insert_history) ;
        $quer2 = "DELETE FROM tbl_cart3 WHERE user_id='".$_SESSION['user_id']."'";
        $db->exec($quer2);
        echo json_encode( array( 'success' => $data_success, 'sales_no' => $sales_no ) );
    }

    
    if (isset($_GET['save_receiving'])) {
        $data = array('user_id' => $_SESSION['user_id'] );
        save_receiving($data);
    }
    
    if (isset($_GET['view_total'])) {
        $data = array('user_id' => $_SESSION['user_id'] );
        view_total($data);
    }

    if (isset($_GET['view_total_panda'])) {
        $data = array('user_id' => $_SESSION['user_id'] );
        view_total_panda($data);
    }

    if (isset($_GET['view_total_update'])) {
        $data = array('user_id' => $_SESSION['user_id'] );
        view_total_update($data);
    }

    if (isset($_GET['view_total2'])) {
        $data = array('user_id' => $_SESSION['user_id'] );
        view_total2($data);
    }

    if (isset($_POST['save-discount'])) {
        $data = array('user_id' => $_SESSION['user_id'],'discount' =>  $_POST['discount']);
        save_discount($data);
    }

    if (isset($_POST['save-discount2'])) {
        $data = array('user_id' => $_SESSION['user_id'],'discount' =>  $_POST['discount']);
        save_discount2($data);
    }

    if (isset($_POST['keywords_search'])) {
        $data = array('keywords_search' => $_POST['keywords_search']) ;
        searh_product($data);
    }

    if (isset($_GET['search_customer'])) {
        $data = array('keywords_search' => $_GET['keywords_search']) ;
        searh_customer($data);
    }

    if (isset($_GET['search_user'])) {
        $data = array('keywords_search' => $_GET['keywords']) ;
        searh_user($data);
    }

    if (isset($_GET['search_supplier'])) {
        $data = array('keywords_search' => $_GET['keywords']) ;
        searh_supplier($data);
    }

    if (isset($_GET['session_customer'])) {
        if ( $_GET['is_update'] == 'true' ) {
            $_SESSION['pos-customer_update'] =  $_GET['name'];
            $_SESSION['pos-custid_update'] = $_GET['cust_id'] ;
        }else{
           $_SESSION['pos-customer'] = $_GET['cust_id'] ;
           $_SESSION['pos-name'] = $_GET['name'] ; 
        }
        
    }

     if (isset($_GET['session_supplier'])) {
        $_SESSION['pos-supplier'] = $_GET['supplier_id'] ;
        $_SESSION['pos-supplier-name'] = $_GET['name'] ;
    }

    if (isset($_POST['submit-sales'])) {

        $daterange = $_POST['date'];
        $datef = explode(" -",$daterange);
        $date_from = trim($datef[0]);
        $date_to = trim($datef[1]);
        $myDateFROM = date("Y-m-d", strtotime($date_from));
        $myDateTO = date("Y-m-d", strtotime($date_to));
        $_SESSION['sale-report'] = $daterange;
        $_SESSION['sale-report-from'] = $myDateFROM;
        $_SESSION['sale-report-to'] = $myDateTO;

        if ($_POST['date-required']!=NULL) {
            $_SESSION['sales-date-required'] = "yes";
        }else{
             unset($_SESSION['sales-date-required']);
        }

        if ($_POST['custname']!="") {
            $_SESSION['sale-report-customer'] = $_POST['cust_id'];
        }else{
            unset($_SESSION['sale-report-customer']);
        }
        if ($_POST['username']!="") {
            $_SESSION['sale-report-user'] = $_POST['user_id'];
        }else{
            unset($_SESSION['sale-report-user']);
        }

        if ($_POST['status']!="") {
            $_SESSION['sale-report-status'] = $_POST['status'];
        }else{
            unset($_SESSION['sale-report-status']);
        }

        if ($_POST['register']!="") {
            $_SESSION['sale-report-register'] = $_POST['register'];
        }else{
            unset($_SESSION['sale-report-register']);
        }

        if ($_POST['sales-type']!="") {
            $_SESSION['sale-report-type'] = $_POST['sales-type'];
        }else{
            unset($_SESSION['sale-report-type']);
        }
    }
    
    if (isset($_POST['clear_filter_sales'])) {
        unset($_SESSION['sale-report']);
        unset($_SESSION['sale-report-from']);
        unset($_SESSION['sale-report-to']);
        unset($_SESSION['sale-report-customer']);
        unset($_SESSION['sale-report-user']);
        unset($_SESSION['sale-report-status']);
        unset($_SESSION['sale-report-register']);
        unset($_SESSION['sales-date-required']);
        unset($_SESSION['sale-report-type']);
        
    }
    
    if (isset($_POST['history-report'])) {
        $daterange = $_POST['date'];
        $datef = explode(" -",$daterange);
        $date_from = trim($datef[0]);
        $date_to = trim($datef[1]);
        $myDateFROM = date("Y-m-d", strtotime($date_from));
        $myDateTO = date("Y-m-d", strtotime($date_to));
        $_SESSION['history-report'] = $daterange;
        $_SESSION['history-report-from'] = $myDateFROM;
        $_SESSION['history-report-to'] = $myDateTO;
        if ($_POST['type']!="") {
            $_SESSION['sale-report-type'] = $_POST['type'];
        }else{
            unset($_SESSION['sale-report-type']);
        }
       
       
    }
    if (isset($_POST['clear_filter_history'])) {
        unset($_SESSION['history-report']);
        unset($_SESSION['history-report-from']);
        unset($_SESSION['history-report-to']);
        unset($_SESSION['sale-report-type']);
    }

     if (isset($_POST['employee-report'])) {
        $daterange = $_POST['date'];
        $datef = explode(" -",$daterange);
        $date_from = trim($datef[0]);
        $date_to = trim($datef[1]);
        $myDateFROM = date("Y-m-d", strtotime($date_from));
        $myDateTO = date("Y-m-d", strtotime($date_to));
        $_SESSION['employee-report'] = $daterange;
        $_SESSION['employee-report-from'] = $myDateFROM;
        $_SESSION['employee-report-to'] = $myDateTO;
        $_SESSION['employee-report-user'] = $_POST['user_id'];

    }

    

    if (isset($_POST['daile-sales-report'])) {
        $daterange = $_POST['date'];
        $myDateFROM = date("Y-m-d", strtotime($daterange)); 
        $_SESSION['daily-report-input'] = $_POST['date'];
        $_SESSION['daily-report'] = $myDateFROM;
    }

    if (isset($_POST['daile-sales-report2'])) {
        $daterange = $_POST['date'];
        $myDateFROM = date("Y-m-d", strtotime($daterange)); 
        $_SESSION['daily-report-input2'] = $_POST['date'];
        $_SESSION['daily-report2'] = $myDateFROM;
    }

    if (isset($_POST['submit-receiving'])) {
        $daterange = $_POST['date'];
        $datef = explode(" -",$daterange);
        $date_from = trim($datef[0]);
        $date_to = trim($datef[1]);
        $myDateFROM = date("Y-m-d", strtotime($date_from));
        $myDateTO = date("Y-m-d", strtotime($date_to));
        $_SESSION['receiving-report'] = $daterange;
        $_SESSION['receiving-report-from'] = $myDateFROM;
        $_SESSION['receiving-report-to'] = $myDateTO;
        if ($_POST['custname']!="") {
            $_SESSION['receiving-report-customer'] = $_POST['cust_id'];
        }else{
            unset($_SESSION['receiving-report-customer']);
        }
        if ($_POST['username']!="") {
            $_SESSION['receiving-report-user'] = $_POST['user_id'];
        }else{
            unset($_SESSION['receiving-report-user']);
        }

        if ($_POST['date-required']!=NULL) {
            $_SESSION['receiving-date-required'] = "yes";
        }else{
             unset($_SESSION['receiving-date-required']);
        }

    }

    if (isset($_POST['submit-delivery'])) {
        $daterange = $_POST['date'];
        $datef = explode(" -",$daterange);
        $date_from = trim($datef[0]);
        $date_to = trim($datef[1]);
        $myDateFROM = date("Y-m-d", strtotime($date_from));
        $myDateTO = date("Y-m-d", strtotime($date_to));
        $_SESSION['delivery-report'] = $daterange;
        $_SESSION['delivery-report-from'] = $myDateFROM;
        $_SESSION['delivery-report-to'] = $myDateTO;
        if ($_POST['product_name']!="") {
            $_SESSION['delivered-report-product'] = $_POST['product_id'];
        }else{
            unset($_SESSION['delivered-report-product']);
        }

        if ($_POST['supllier']!="") {
            $_SESSION['delivered-report-supplier'] = $_POST['supplier_id'];
        }else{
            unset($_SESSION['delivered-report-supplier']);
        }
        var_dump($_POST);
    }


    if (isset($_POST['clear_filter_receiving'])) {
        unset($_SESSION['receiving-report-customer']);
        unset($_SESSION['receiving-report-user']);
        unset($_SESSION['receiving-report']);
        unset($_SESSION['receiving-report-from']);
        unset($_SESSION['receiving-report-to']);
        unset($_SESSION['receiving-date-required']);
    }


    if (isset($_POST['submit-expences'])) {
        $daterange = $_POST['date'];
        $datef = explode(" -",$daterange);
        $date_from = trim($datef[0]);
        $date_to = trim($datef[1]);
        $myDateFROM = date("Y-m-d", strtotime($date_from));
        $myDateTO = date("Y-m-d", strtotime($date_to));
        $_SESSION['expences-report'] = $daterange;
        $_SESSION['expences-report-from'] = $myDateFROM;
        $_SESSION['expences-report-to'] = $myDateTO;
        if ($_POST['username']!="") {
            $_SESSION['expences-report-user'] = $_POST['user_id'];
        }else{
            unset($_SESSION['expences-report-user']);
        }

        if ($_POST['date-required']!=NULL) {
            $_SESSION['expences-date-required'] = "yes";
        }else{
             unset($_SESSION['expences-date-required']);
        }

    }

    

    if (isset($_POST['submit-damage-report'])) {
        $daterange = $_POST['date'];
        $datef = explode(" -",$daterange);
        $date_from = trim($datef[0]);
        $date_to = trim($datef[1]);
        $myDateFROM = date("Y-m-d", strtotime($date_from));
        $myDateTO = date("Y-m-d", strtotime($date_to));
        $_SESSION['damage-report'] = $daterange;
        $_SESSION['damage-report-from'] = $myDateFROM;
        $_SESSION['damage-report-to'] = $myDateTO;
        if ($_POST['product_name']!="") {
            $_SESSION['damage-report-product'] = $_POST['product_id'];
        }else{
            unset($_SESSION['damage-report-product']);
        }

    }

    if (isset($_POST['clear_filter_damage'])) {
        unset($_SESSION['damage-report']);
        unset($_SESSION['damage-report-from']);
        unset($_SESSION['damage-report-to']);
        unset($_SESSION['damage-report-product']);
     }

    if (isset($_POST['submit-inventory-report'])) {
        $daterange = $_POST['date'];
        $datef = explode(" -",$daterange);
        $date_from = trim($datef[0]);
        $date_to = trim($datef[1]);
        $myDateFROM = date("Y-m-d", strtotime($date_from));
        $myDateTO = date("Y-m-d", strtotime($date_to));
        $_SESSION['inv-report'] = $daterange;
        $_SESSION['inv-report-from'] = $myDateFROM;
        $_SESSION['inv-report-to'] = $myDateTO;
        if ($_POST['product_name']!="") {
            $_SESSION['inv-report-product'] = $_POST['product_id'];
        }else{
            unset($_SESSION['inv-report-product']);
        }

    }


    if (isset($_POST['clear_filter_expences'])) {
        unset($_SESSION['expences-report-user']);
        unset($_SESSION['expences-report']);
        unset($_SESSION['expences-report-from']);
        unset($_SESSION['expences-report-to']);
        unset($_SESSION['expences-date-required']);
    }

    if (isset($_POST['submit-invetory'])) {
        if ($_POST['username']!="") {
            $_SESSION['inventory-report-product'] = $_POST['user_id'];
        }else{
            unset($_SESSION['inventory-report-product']);
        }

    }


    if (isset($_POST['clear_filter_inventory'])) {
       unset($_SESSION['inventory-report-product']);
    }

   

    if (isset($_POST['submit-sold'])) {
        $daterange = $_POST['date'];
        $datef = explode(" -",$daterange);
        $date_from = trim($datef[0]);
        $date_to = trim($datef[1]);
        $myDateFROM = date("Y-m-d", strtotime($date_from));
        $myDateTO = date("Y-m-d", strtotime($date_to));
        $_SESSION['sold-report'] = $daterange;
        $_SESSION['sold-report-from'] = $myDateFROM;
        $_SESSION['sold-report-to'] = $myDateTO;
        if ($_POST['username']!="") {
            $_SESSION['sold-report-product'] = $_POST['user_id'];
        }else{
            unset($_SESSION['sold-report-product']);
        }

        if ($_POST['date-required']!=NULL) {
            $_SESSION['sold-date-required'] = "yes";
        }else{
             unset($_SESSION['sold-date-required']);
        }

    }

    if (isset($_POST['clear_filter_sold'])) {
        unset($_SESSION['sold-report']);
        unset($_SESSION['sold-report-from']);
        unset($_SESSION['sold-report-to']);
        unset($_SESSION['sold-report-product']);
        unset($_SESSION['sold-date-required']);
    }


    if (isset($_GET['search_products'])) {
         $data = array('keywords' => $_GET['keywords']) ;
        searh_product($data);
    }

    if (isset($_GET['searh_menu'])) {
        $data = array('keywords' => $_GET['keywords']) ;
        searh_menu($data);
   }
    
    if (isset($_POST['generate-barcode'])) {
       $barcode = $_POST['generate-barcode'];
       $quantity = $_POST['quantity'];
        require ('admin/generate_barcode.php');
    }

    if (isset($_POST['save_damage'])) {
        $data = array('product_id' => $_POST['product_id'], 'quantity' => $_POST['quantity'],'notes' => $_POST['notes'],'user_id' => $_SESSION['user_id']) ;
        save_damage($data);
    }

    if (isset($_POST['save_deduc'])) {
        $data = array('product_id' => $_POST['product_id'], 'quantity' => $_POST['quantity'],'user_id' => $_SESSION['user_id']) ;
        save_deduc($data);
    }

    if (isset($_POST['save_deduc_menu'])) {
        $data = array('menu_id' => $_POST['menu_id'], 'quantity' => $_POST['quantity'],'user_id' => $_SESSION['user_id']) ;
        save_deduc_menu($data);
    }

    if (isset($_GET['auto_generate'])) {
        $random = randomNumber(8);
        require('db_connect.php');    
        $query = "SELECT  * FROM tbl_products WHERE product_code='".$random."'  ";
        $result = $db->query($query);
        $data = $result->fetchArray();
        if ($data==true) {
            $random = randomNumber(8);
        }
        echo $random;
    }

    if (isset($_GET['auto_generate_menu'])) {
        $random = randomNumber(8);
        require('db_connect.php');    
        $query = "SELECT  * FROM tbl_menu WHERE product_code='".$random."'  ";
        $result = $db->query($query);
        $data = $result->fetchArray();
        if ($data==true) {
            $random = randomNumber(8);
        }
        echo $random;
    }

    function randomNumber($length) {
        $result = '';

        for($i = 0; $i < $length; $i++) {
            $result .= mt_rand(0, 9);
        }

        return $result;
    }


    if (isset($_POST['update-product'])) {
        $data = array(
            'product_id'      => $_POST['product_id'],
            'product_code'    => $_POST['product_code'],
            'unit'            => $_POST['unit'],
            'product_name'    => SQLite3::escapeString($_POST['product_name']),
            'critical_qty'    => $_POST['critical_qty'],
            'selling_price'   => $_POST['selling_price'],
            'supplier_price'  => $_POST['supplier_price'],
            'generic_name'    => SQLite3::escapeString($_POST['generic_name'] ?? ''),
            'brand_name'      => SQLite3::escapeString($_POST['brand_name'] ?? ''),
            'dosage'          => SQLite3::escapeString($_POST['dosage'] ?? ''),
            'drug_form'       => SQLite3::escapeString($_POST['drug_form'] ?? ''),
            'batch_no'        => SQLite3::escapeString($_POST['batch_no'] ?? ''),
            'expiry_date'     => $_POST['expiry_date'] ?? '',
            'is_prescription' => isset($_POST['is_prescription']) ? 1 : 0,
            'cat_id'          => $_POST['cat_id'] ?? 1
        );
        update_product($data);
    }

   if (isset($_POST['user_sales_details'])) {
        $user_id = $_POST['user_id'];
        require('admin/user-sales-details.php');
    }

    if (isset($_POST['sales_report_details'])) {
        $sales_no = $_POST['sales_no'];
        require('admin/sales_details.php');
    }

    if (isset($_POST['receiving_report_details'])) {
        $receiving_no = $_POST['receiving_no'];
        require('admin/receiving-details.php');
    }

    if (isset($_POST['save_image'])) {
        require('db_connect.php');  
        $product_id = $_POST['product_id']; var_dump($product_id);
        $temp = explode(".", $_FILES["fileToUpload"]["name"]);
        $newfilename = md5($product_id) . '.' . end($temp); 
    }

    if (isset($_POST['save_image_menu'])) {
        require('db_connect.php');  
        $menu_id = $_POST['menu_id']; 
        $temp = explode(".", $_FILES["fileToUpload"]["name"]);
        $newfilename = md5($menu_id) . '.' . end($temp); 
    }

    if (isset($_POST['update_sales'])) {
        require('db_connect.php'); 
        $query = "DELETE FROM tbl_cart3 WHERE user_id='".$_SESSION['user_id']."'";
        $db->exec($query) ;
        $data = array('sales_no' => $_POST['sales_no'], 'user_id' => $_SESSION['user_id']);
        update_sales($data);
    }

    if (isset($_GET['delete_sales'])) { 
        require('db_connect.php');  
        // $query_sales = "SELECT * FROM tbl_sales INNER JOIN tbl_menu ON tbl_sales.menu_id = tbl_menu.menu_id   WHERE tbl_sales.sales_no='".$_GET['sales_id']."'  ";
        // $result = $db->query($query_sales);
        // while($row = $result->fetchArray()) { 
        //     $menu_id = $row['menu_id'];
           
        //     $quantity = $row['quantity'];
        //     $quantity_order = $row['quantity_order'];
        //     $new_quantity = $quantity - $quantity_order;
        //     $query_history = "INSERT INTO tbl_product_history (product_id,qty,balance,type) VALUES ('$product_id','$quantity_order','$new_quantity','1')";
        //     $db->exec($query_history) ;
        //     $query_update = "UPDATE tbl_products set quantity='".$new_quantity."' WHERE product_id='".$product_id."'";
        //     $db->exec($query_update);
            
        // }
        $query_update2 = "UPDATE tbl_sales SET field_status=0,sales_status=3 WHERE sales_no='".$_GET['sales_id']."'";
            $db->exec($query_update2);
        $arrayData = array('sales_no' => $_GET['sales_id'], 'user_id' => $_SESSION['user_id'] );
            $arrayGDetails = json_encode($arrayData);
            $today = date("Y-m-d h:i:s");
            $insert_history = "INSERT INTO tbl_history (date_history,details,history_type) VALUES ('$today','$arrayGDetails','2')";
            $db->exec($insert_history) ;

    }

    if (isset($_GET['active_sales'])) {
        require('db_connect.php');  

        // $query_sales = "SELECT * FROM tbl_sales INNER JOIN tbl_products ON tbl_sales.product_id = tbl_products.product_id   WHERE tbl_sales.sales_no='".$_GET['sales_id']."'  ";
        // $result = $db->query($query_sales);
        // while($row = $result->fetchArray()) { 
        //     $product_id = $row['product_id'];
        //     $product_id= $row['product_id'];
        //     $quantity = $row['quantity'];
        //     $quantity_order = $row['quantity_order'];
        //     $new_quantity = $quantity + $quantity_order;
        //     $query_history = "INSERT INTO tbl_product_history (product_id,qty,balance,type) VALUES ('$product_id','$quantity_order','$new_quantity','2')";
        //     $db->exec($query_history) ;
        //     $query_update = "UPDATE tbl_products set quantity='".$new_quantity."' WHERE product_id='".$product_id."'";
        //     $db->exec($query_update);
        // }

        $query_update2 = "UPDATE tbl_sales SET field_status=0,sales_status=1 WHERE sales_no='".$_GET['sales_id']."'";
            $db->exec($query_update2);
            $arrayData = array('sales_no' => $_GET['sales_id'], 'user_id' => $_SESSION['user_id'] );
            $arrayGDetails = json_encode($arrayData);
            $today = date("Y-m-d h:i:s");
            $insert_history = "INSERT INTO tbl_history (date_history,details,history_type) VALUES ('$today','$arrayGDetails','3')";
            $db->exec($insert_history) ;

    }

    if (isset($_POST['save-expences'])) { 
        $data = array('date' => $_POST['date'] ,'description' => $_POST['description'] , 'expence_amount' => $_POST['expence_amount'] , 'notes' => $_POST['notes'] ,'user_id' => $_SESSION['user_id'],'aprove_by' => $_POST['aprove_by']);
        save_expences($data);
    }

    if (isset($_POST['set-close'])) {
        require('db_connect.php');
        $sales_id = $_POST['sales_id'];
        for ($i=0; $i < count($sales_id) ; $i++) {
            $sales_data = $_POST['sales_id'][$i]; 
            $query_update = "UPDATE tbl_sales SET register=1 WHERE sales_id='".$sales_data."'";
            $db->exec($query_update);
        }
    }

    if (isset($_POST['update_databasess'])) {

        $qry_str = "?x=10&y=20";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'http://localhost:8080/api/public/api/test_data' . $qry_str); 

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 3);
        $content = trim(curl_exec($ch));
        curl_close($ch);
        print $content;
    }    

    if (isset($_POST['update_database'])) {
        require('db_connect.php');
        echo "saves";
        die();
        $query_customer = "SELECT * FROM tbl_customer WHERE field_status=0 ";
        $result_customer = $db->query($query_customer);
        $customer_count = 0;
        $customer =  array();
        while($row_customer = $result_customer->fetchArray()) {
            $customer[] = $row_customer;
            $customer_count++;
        } 

        $query_supplier = "SELECT * FROM tbl_supplier WHERE field_status=0 ";
        $result_supplier = $db->query($query_supplier);
        $supplier_count = 0;
        $supplier =  array();
        while($row_supplier = $result_supplier->fetchArray()) {
            $supplier[] = $row_supplier;
            $supplier_count++;
        } 

        $query_user = "SELECT * FROM tbl_users WHERE field_status=0 ";
        $result_user = $db->query($query_user);
        $user_count = 0;
        $user =  array();
        while($row_user = $result_user->fetchArray()) {
            $user[] = $row_user;
            $user_count++;
        } 

        $query_products = "SELECT * FROM tbl_products WHERE field_status=0 ";
        $result_products = $db->query($query_products);
        $products_count = 0;
        $products =  array();
        while($row_products = $result_products->fetchArray()) {
            $products[] = $row_products;
            $products_count++;
        } 

        $query_damage = "SELECT * FROM tbl_damage WHERE field_status=0 ";
        $result_damage = $db->query($query_damage);
        $damage_count = 0;
        $damage =  array();
        while($row_damage = $result_damage->fetchArray()) {
            $damage[] = $row_damage;
            $damage_count++;
        } 

        $query_expences = "SELECT * FROM tbl_expences WHERE field_status=0 ";
        $result_expences = $db->query($query_expences);
        $expences_count = 0;
        $expences =  array();
        while($row_expences = $result_expences->fetchArray()) {
            $expences[] = $row_expences;
            $expences_count++;
        } 

        $query_product_history = "SELECT * FROM tbl_product_history WHERE field_status=0 ";
        $result_product_history = $db->query($query_product_history);
        $product_history_count = 0;
        $product_history =  array();
        while($row_product_history = $result_product_history->fetchArray()) {
            $product_history[] = $row_product_history;
            $product_history_count++;
        } 

        $query_history = "SELECT * FROM tbl_history WHERE field_status=0 ";
        $result_history = $db->query($query_history);
        $history_count = 0;
        $product_history =  array();
        while($row_history = $result_history->fetchArray()) {
            $history[] = $row_history;
            $history_count++;
        } 

        $query_receivings = "SELECT * FROM tbl_receivings WHERE field_status=0 ";
        $result_receivings = $db->query($query_receivings);
        $receivings_count = 0;
        $receivings =  array();
        while($row_receivings = $result_receivings->fetchArray()) {
            $receivings[] = $row_receivings;
            $receivings_count++;
        } 

        $query_sales = "SELECT * FROM tbl_sales WHERE field_status=0  ";
        $result_sales = $db->query($query_sales);
        $sales_count = 0;
        $sales =  array();
        while($row_sales = $result_sales->fetchArray()) {
            $sales[] = $row_sales;
            $sales_count++;
        } 

        $all_count = $customer_count + $supplier_count + $user_count + $products_count + $damage_count + $expences_count + $product_history_count + $receivings_count + $sales_count;
         //var_dump($sales_count);
        //$arrayData = array('sales_no' => 4, 'user_id' => $_SESSION['user_id'] );
       // $arrayGDetails = json_encode($arrayData);
        $fields = array(
            'sales'             => json_encode($sales),
            /*'customer'          => json_encode($customer),
            'supplier'          => json_encode($supplier),
            'user'              => json_encode($user),
            'products'          => json_encode($products),
            'damage'            => json_encode($damage),
            'expences'          => json_encode($expences),
            'receivings'         => json_encode($receivings),
            'product_history'   => json_encode($product_history),
            'history'   => json_encode($history)*/
        );
        $url = $base_url.'updateDatabase';
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS,http_build_query($fields));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $server_output = curl_exec($ch);  
        $data_return = json_decode($server_output); 
        if ($data_return->success==true) {
            echo "saves";
           //if ($data_return->count==$all_count) {
        }else{
           echo "Server not found";
        }
        curl_close ($ch);
    }

    if (isset($_POST['update_daily_sales'])) {
        require('db_connect.php');
        $sales =  array();
        $expences =  array();
        $today = date("Y-m-d");
        $start = strtotime('today GMT');
        $date_add = date('Y-m-d', strtotime('+1 day', $start));
        $total_sales = 0;
        if (isset($_SESSION['daily-report2'])) {
            if ($today==$_SESSION['daily-report2'] ) {
                 $query = "SELECT * FROM tbl_sales INNER JOIN tbl_users ON tbl_sales.user_id=tbl_users.user_id  LEFT JOIN tbl_customer ON tbl_sales.cust_id=tbl_customer.cust_id  WHERE  sales_date BETWEEN  '$today' AND '$date_add'  AND sales_status!=3 GROUP BY sales_no ";
            }else{
                $query = "SELECT * FROM tbl_sales INNER JOIN tbl_users ON tbl_sales.user_id=tbl_users.user_id  LEFT JOIN tbl_customer ON tbl_sales.cust_id=tbl_customer.cust_id  WHERE  date(sales_date)='".$_SESSION['daily-report2']."' AND sales_status!=3 GROUP BY sales_no ";
             }
        }else{
            $query = "SELECT * FROM tbl_sales INNER JOIN tbl_users ON tbl_sales.user_id=tbl_users.user_id  LEFT JOIN tbl_customer ON tbl_sales.cust_id=tbl_customer.cust_id  WHERE  sales_date BETWEEN  '$today' AND '$date_add' AND sales_status!=3 GROUP BY sales_no ";
        } 
        $result = $db->query($query);
        while($row_sales = $result->fetchArray()) {
            $sales[] = $row_sales;
        }

        /*expences*/
        if (isset($_SESSION['daily-report2'])) {
            if ($today==$_SESSION['daily-report2'] ) {
                 $query2 = "SELECT * FROM tbl_expences INNER JOIN tbl_users ON tbl_expences.user_id=tbl_users.user_id   WHERE date(date_expence) BETWEEN  '$today' AND '$date_add'  ";
            }else{
                $query2 = "SELECT * FROM tbl_expences INNER JOIN tbl_users ON tbl_expences.user_id=tbl_users.user_id   WHERE  date(date_expence)='".$_SESSION['daily-report2']."'  ";
             }
        }else{
            $query2 = "SELECT * FROM tbl_expences INNER JOIN tbl_users ON tbl_expences.user_id=tbl_users.user_id   WHERE  date_expence BETWEEN  '$today' AND '$date_add' ";
        }
        $result = $db->query($query2);
        while($row_expences = $result->fetchArray()) {
            $expences[] = $row_expences;
        }

        $query_tax= "SELECT * FROM  tbl_settings ";
        $result_query_tax = $db->query($query_tax);
        $datas_tax = $result_query_tax->fetchArray();
        $store_id = $datas_tax['store_id'];
        $today = date("Y-m-d");
        $query_sales = "SELECT * FROM tbl_sales WHERE strftime('%Y-%m-%d', date) = '$today'  ";
        $result_sales = $db->query($query_sales);
        $sales_count = 0;
        $sales =  array();
        while($row_sales = $result_sales->fetchArray()) {
            $sales[] = $row_sales;
        } 
         $fields = array(
            'sales'              => json_encode($sales),
            'expences'           => json_encode($expences),
            'store_id'           => $store_id
        );

        $url = $base_url.'updateSales';
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS,http_build_query($fields));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $server_output = curl_exec($ch); 
        $data_return = json_decode($server_output);  
        if ($data_return->success==true) {
            echo "saves";
        }else{
           echo "error";
        }
        curl_close ($ch);
    }  

    if (isset($_POST['update_database_spicific'])) {
        require('db_connect.php');
        $data =  array();
        $type = $_POST['stype'];
        #user
        if ( $_POST['stype'] == 1 ) {
            $query_user = "SELECT * FROM tbl_users ";
            $result_user = $db->query($query_user);
            while($row_user = $result_user->fetchArray()) {
                $data[] = $row_user;
            } 
        #customer
        }elseif ( $_POST['stype'] == 2 ) {  
            $query_user = "SELECT * FROM tbl_customer ";
            $result_user = $db->query($query_user);
            while($row_user = $result_user->fetchArray()) {
                $data[] = $row_user;
            } 
        }
        #products
        elseif ( $_POST['stype'] == 3 ) {  
            $query_user = "SELECT * FROM tbl_products ";
            $result_user = $db->query($query_user);
            while($row_user = $result_user->fetchArray()) {
                $data[] = $row_user;
            } 
        } 
        #products history
        elseif ( $_POST['stype'] == 4 ) {  
            $query_user = "SELECT * FROM tbl_product_history ";
            $result_user = $db->query($query_user);
            while($row_user = $result_user->fetchArray()) {
                $data[] = $row_user;
            } 
        } 
        #products damage
        elseif ( $_POST['stype'] == 5 ) {  
            $query_user = "SELECT * FROM tbl_damage ";
            $result_user = $db->query($query_user);
            while($row_user = $result_user->fetchArray()) {
                $data[] = $row_user;
            } 
        } 
        #products history
        elseif ( $_POST['stype'] == 6 ) {  
            $query_user = "SELECT * FROM tbl_supplier ";
            $result_user = $db->query($query_user);
            while($row_user = $result_user->fetchArray()) {
                $data[] = $row_user;
            } 
        } 

        #receiving
        elseif ( $_POST['stype'] == 7 ) {  
            $query_user = "SELECT * FROM tbl_receivings ";
            $result_user = $db->query($query_user);
            while($row_user = $result_user->fetchArray()) {
                $data[] = $row_user;
            } 
        } 

        #system history
        elseif ( $_POST['stype'] == 8 ) {  
            $query_user = "SELECT * FROM tbl_history ";
            $result_user = $db->query($query_user);
            while($row_user = $result_user->fetchArray()) {
                $data[] = $row_user;
            } 
        }

        $query_tax= "SELECT * FROM  tbl_settings ";
        $result_query_tax = $db->query($query_tax);
        $datas_tax = $result_query_tax->fetchArray();
        $store_id = $datas_tax['store_id'];
        $fields = array(
            'data'               => json_encode($data),
            'store_id'           => $store_id,
            'type'               => $type
        );
  
        $url = $base_url.'updateDatabaseSpicific';
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS,http_build_query($fields));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $server_output = curl_exec($ch); // var_dump($server_output) or die();
        $data_return = json_decode($server_output);  
        if ($data_return->success==true) {
            echo "saves";
        }else{
           echo "error";
        }
        curl_close ($ch);
    }  

    if (isset($_GET['inventory-report2'])) {
        require('db_connect.php');
        $startDate = strtotime('today GMT');
        $today = date("Y-m-d");
        $date_add = date('Y-m-d', strtotime('+1 day', $startDate));
        if( isset($_SESSION['inv-report']) !="" ){
            $from = $_SESSION['inv-report-from'];
            $to = $_SESSION['inv-report-to'];
        }else{
            $from = $today;
            $to = $today;
        }
        $data_query = 
        "   SELECT * FROM tbl_product_history   
            WHERE  hist_date BETWEEN  '$today' AND '$date_add'
            ORDER BY tph_id ASC
            
        ";
        $queryTotal = 
        "   SELECT * FROM tbl_product_history
                WHERE  hist_date BETWEEN  '$today' AND '$date_add'
        ";

        $records = $db->query($data_query);  
        while($row = $records->fetchArray()) {
            $details = $row['details'];
            $quantity = ''; 
            if($row['details_type'] == 1){
                $queryDetails = "SELECT * FROM tbl_sales WHERE  sales_no='$details' ";
                $result = $db->query($queryDetails);
                $receiving_no = '';
                $receiving_quantity = '';
                while($row = $result->fetchArray()) { 
                    $quantity = $row['quantity_order'];
                }
                
            }elseif( $row['details_type'] == 2 ){
                $queryDetails = "SELECT * FROM tbl_receivings WHERE  receiving_no=$details ";
                $result = $db->query($queryDetails);
                while($row = $result->fetchArray()) { 
                    $receiving_no = $row['receiving_no']; 
                    $quantity = $row['receiving_quantity'];
                }
            }
            
        }
    }

    if (isset($_GET['inventory-report'])) {
        require('db_connect.php');
        $data = array();
        $search = $_POST['search'];
        $draw = $_POST['draw'];
        $length = $_POST['length'];
        $start = $_POST['start'];
        $startDate = strtotime('today GMT');
        $today = date("Y-m-d");
        $date_add = date('Y-m-d', strtotime('+1 day', $startDate));
        if( isset($_SESSION['inv-report']) !="" ){
            $from = $_SESSION['inv-report-from'];
            $to = $_SESSION['inv-report-to'];
        }else{
            $from = $today;
            $to = $today;
        }
        
         
        if ($today==$from || $today==$to) {
            $data_query = 
            "   SELECT * FROM tbl_product_history   
                WHERE  hist_date BETWEEN  '$today' AND '$date_add'
                ORDER BY tph_id ASC
                LIMIT $length  OFFSET  $start
                
            ";
            $queryTotal = 
            "   SELECT * FROM tbl_product_history
                    WHERE  hist_date BETWEEN  '$today' AND '$date_add'
            ";
        }else{
            $data_query = 
            "   SELECT * FROM tbl_product_history   
                WHERE  hist_date BETWEEN  '$from' AND '$to'
                ORDER BY tph_id ASC
                LIMIT $length  OFFSET  $start
                
            ";
            $queryTotal = 
            "   SELECT * FROM tbl_product_history
                    WHERE  hist_date BETWEEN  '$from' AND '$to'
            ";
        }

        // total 
        $result = $db->query($queryTotal);
        $recordsTotal = 0;
        while($row = $result->fetchArray()) {
            $recordsTotal++;
        } 
        // query
        $records = $db->query($data_query);  
        while($row = $records->fetchArray()) {
            $details = $row['details'];
            $date = $row['hist_date'];
            $quantity = ''; 
            $product_name = '';
            $unit = '';
            $employee = '';
            $customer = '';
            $all_details = '';
            if($row['details_type'] == 1){
                $queryDetails = 
                    "   SELECT * FROM tbl_sales 
                        INNER JOIN tbl_products ON tbl_sales.product_id = tbl_products.product_id
                        INNER JOIN tbl_users ON tbl_sales.user_id = tbl_users.user_id
                        INNER JOIN tbl_customer ON tbl_sales.cust_id = tbl_customer.cust_id
                        WHERE  sales_no='$details'
                    ";
                $result = $db->query($queryDetails);
                $receiving_no = '';
                $receiving_quantity = '';
                while($row = $result->fetchArray()) { 
                    $product_name = $row['product_name'];
                    $quantity = '-'.$row['quantity_order'];
                    $unit = $row['unit'];
                    $employee = $row['fullname'];
                    $customer = $row['name'];
                    $all_details = 'Bill No. <a href="javascript:;"  onclick="view_details(this)" sales-no="'. $row['sales_no'] .'" >'. $row['sales_no'] .'</a>';
                }
                
            }elseif( $row['details_type'] == 2 ){
                $queryDetails = 
                    "   SELECT * FROM tbl_receivings 
                        INNER JOIN tbl_products ON tbl_receivings.product_id = tbl_products.product_id
                        INNER JOIN tbl_users ON tbl_receivings.user_id = tbl_users.user_id
                       WHERE  receiving_no=$details 
                    ";
                $result = $db->query($queryDetails);
                while($row = $result->fetchArray()) { 
                    $receiving_no = $row['receiving_no']; 
                    $product_name = $row['product_name'];
                    $quantity = $row['receiving_quantity'];
                    $unit = $row['unit'];
                    $employee = $row['fullname'];
                    $all_details = 'Receiving  No. <a href="javascript:;"  onclick="view_details_recieving(this)" reciving-no="'. $row['receiving_no'] .'" >'. $row['receiving_no'] .'</a>';
                }
            }elseif( $row['details_type'] == 3 ){
                $queryDetails = 
                    "   SELECT * FROM tbl_damage 
                        INNER JOIN tbl_products ON tbl_damage.product_id = tbl_products.product_id
                        INNER JOIN tbl_users ON tbl_damage.user_id = tbl_users.user_id
                        WHERE  damage_id=$details 
                        
                    ";
                $result = $db->query($queryDetails);
                while($row = $result->fetchArray()) {  
                    $product_name = $row['product_name'];
                    $quantity = '-'.$row['quantity_damage'];
                    $unit = $row['unit'];
                    $employee = $row['fullname'];
                    $all_details = 'Damage ID : '. $row['damage_id'] .' ';
                }
            }
            $data[] = array(
                date('F d, Y h:i A', strtotime($date)),
                $product_name,
                $employee,
                $customer,
                $unit,
                $quantity,
                $all_details,
            );
        }
        
        echo json_encode(array(
            'draw' => $draw, 
            'recordsTotal', $recordsTotal, 
            'recordsFiltered' => $recordsTotal,
            'data' => $data,
        ));
    }

    if (isset($_GET['search-report'])) {
        require('db_connect.php');
        $data = array();
        $search = $_POST['search'];
        $draw = $_POST['draw'];
        $length = $_POST['length'];
        $start = $_POST['start'];
        $query_status = "";
        $query_register  = "";
        $query_status  = "";
        $query_type = "";
        if (isset($_SESSION['sale-report-status'])) {
            $query_status = "AND tbl_sales.sales_status=".$_SESSION['sale-report-status']." ";
        }

        if (isset($_SESSION['sale-report-register'])) {
            $query_register = "AND tbl_sales.register='".$_SESSION['sale-report-register']."' ";
        }

        if (isset($_SESSION['sale-report-type'])) {
            $query_type = "AND tbl_sales.sales_type='".$_SESSION['sale-report-type']."' ";
        }


        if (isset($_SESSION['sale-report'])) {
            if (isset($_SESSION['sales-date-required'])) {
                $from = $_SESSION['sale-report-from'];
                $to = $_SESSION['sale-report-to'];
                $today = date("Y-m-d");
                $start_date = strtotime('today GMT');
                $date_add = date('Y-m-d', strtotime('+1 day', $start_date)); 
                if (isset($_SESSION['sale-report-user'])) {
                    $user_query = "AND tbl_sales.user_id='".$_SESSION['sale-report-user']."' ";
                }else{
                    $user_query = "";
                }
                if (isset($_SESSION['sale-report-customer'])) {
                    $customer_query = "AND tbl_sales.cust_id='".$_SESSION['sale-report-customer']."' ";
                }else{
                    $customer_query = "";
                }

                if ($today==$from || $today==$to) {
                    $query_sales = "SELECT * FROM tbl_sales INNER JOIN tbl_users ON tbl_sales.user_id=tbl_users.user_id  LEFT JOIN tbl_customer ON tbl_sales.cust_id=tbl_customer.cust_id  WHERE  sales_date BETWEEN  '$today' AND '$date_add' $user_query  $customer_query $query_status $query_register $query_type GROUP BY tbl_sales.sales_no ORDER BY sales_id DESC  LIMIT $length  OFFSET  $start ";
                    $query = "SELECT count(sales_id)  as rows FROM tbl_sales INNER JOIN tbl_users ON tbl_sales.user_id=tbl_users.user_id  LEFT JOIN tbl_customer ON tbl_sales.cust_id=tbl_customer.cust_id  WHERE  sales_date BETWEEN  '$today' AND '$date_add' $user_query  $customer_query $query_status $query_register $query_type GROUP BY tbl_sales.sales_no ";
                    $queryTotal = "SELECT * FROM tbl_sales INNER JOIN tbl_users ON tbl_sales.user_id=tbl_users.user_id  LEFT JOIN tbl_customer ON tbl_sales.cust_id=tbl_customer.cust_id  WHERE  sales_date BETWEEN  '$today' AND '$date_add' $user_query  $customer_query $query_status $query_register GROUP BY tbl_sales.sales_no ";
                }else{
                    $query_sales = "SELECT * FROM tbl_sales INNER JOIN tbl_users ON tbl_sales.user_id=tbl_users.user_id  LEFT JOIN tbl_customer ON tbl_sales.cust_id=tbl_customer.cust_id  WHERE  sales_date BETWEEN  '$from' AND '$to' $user_query  $customer_query $query_status $query_register $query_type GROUP BY tbl_sales.sales_no  ORDER BY sales_id DESC LIMIT $length  OFFSET  $start ";
                    $query = "SELECT count(sales_id)  as rows FROM tbl_sales INNER JOIN tbl_users ON tbl_sales.user_id=tbl_users.user_id  LEFT JOIN tbl_customer ON tbl_sales.cust_id=tbl_customer.cust_id  WHERE  sales_date BETWEEN  '$from' AND '$to' $user_query  $customer_query $query_status $query_register $query_type GROUP BY tbl_sales.sales_no";
                    $queryTotal = "SELECT * FROM tbl_sales INNER JOIN tbl_users ON tbl_sales.user_id=tbl_users.user_id  LEFT JOIN tbl_customer ON tbl_sales.cust_id=tbl_customer.cust_id  WHERE  sales_date BETWEEN  '$from' AND '$to' $user_query  $customer_query $query_status $query_register $query_type GROUP BY tbl_sales.sales_no";
                }

            }else{
                if (isset($_SESSION['sale-report-user'])) {
                    $user_query = "AND tbl_sales.user_id='".$_SESSION['sale-report-user']."' ";
                }else{
                    $user_query = "";
                }
                if (isset($_SESSION['sale-report-customer'])) {
                    $customer_query = "AND tbl_sales.cust_id='".$_SESSION['sale-report-customer']."' ";
                }else{
                    $customer_query = "";
                }

                $query_sales = "SELECT * FROM tbl_sales INNER JOIN tbl_users ON tbl_sales.user_id=tbl_users.user_id  LEFT JOIN tbl_customer ON tbl_sales.cust_id=tbl_customer.cust_id  WHERE  sales_status!='test_sales' $user_query  $customer_query $query_status $query_register $query_type GROUP BY tbl_sales.sales_no  ORDER BY sales_id DESC LIMIT $length  OFFSET  $start";
                $query = "SELECT count(sales_id)  as rows FROM tbl_sales INNER JOIN tbl_users ON tbl_sales.user_id=tbl_users.user_id  LEFT JOIN tbl_customer ON tbl_sales.cust_id=tbl_customer.cust_id  WHERE  sales_status!='test_sales' $user_query  $customer_query $query_status $query_register  $query_type GROUP BY sales_no  "; 
                $queryTotal = "SELECT * FROM tbl_sales INNER JOIN tbl_users ON tbl_sales.user_id=tbl_users.user_id  LEFT JOIN tbl_customer ON tbl_sales.cust_id=tbl_customer.cust_id  WHERE  sales_status!='test_sales' $user_query  $customer_query $query_status $query_register $query_type GROUP BY sales_no  "; 
               
            }
            
        }else{
            $query_sales = "SELECT * FROM tbl_sales INNER JOIN tbl_users ON tbl_sales.user_id=tbl_users.user_id  LEFT JOIN tbl_customer ON tbl_sales.cust_id=tbl_customer.cust_id    GROUP BY tbl_sales.sales_no ORDER BY sales_id DESC LIMIT $length  OFFSET  $start";
            $query = "SELECT count(sales_id)  as rows FROM tbl_sales GROUP BY sales_no  "; 
            $queryTotal = "SELECT count(sales_id)  as rows FROM tbl_sales GROUP BY sales_no  "; 
        } 
        
        
        $result = $db->query($query);
        $recordsTotal = 0;
        while($row = $result->fetchArray()) {
            $recordsTotal++;
        } 
        $records = $db->query($query_sales); 

        $resultTotal = $db->query($queryTotal);
        $dataTotal = array();
        while($rowTotal = $resultTotal->fetchArray()) {
            $dataTotal[] = $rowTotal;
        } 


        if($length != "-1"){
            $records = $db->query($query_sales); 
          
        }else{
            $data_query = "SELECT * FROM tbl_sales INNER JOIN tbl_users ON tbl_sales.user_id=tbl_users.user_id  LEFT JOIN tbl_customer ON tbl_sales.cust_id=tbl_customer.cust_id   GROUP BY tbl_sales.sales_no ORDER BY sales_id DESC ";
            $records = $db->query($data_query); 
        }
        
          while($row = $records->fetchArray()) {
            $sales_id = '00000000'.$row['sales_id'];  
            if ($row['sales_status']==2){
                $sales_status = '<label class="label label-primary">Updated</label>';
            }elseif ($row['sales_status']==1){
                $sales_status = '<label class="label label-primary">Active</label>';
            }elseif ($row['sales_status']==3){
                $sales_status = '<label class="label label-danger">Cancelled</label>';
            }

            if ($row['register']==0) {
                $register = '<label class="label label-primary">Open</label>';
            }else{
                $register = '<label class="label label-success">Closed</label>';
            }

            if ($row['sales_type']==0) {
                $typeSales = '<label class="label label-danger">Charge</label>';
            }else{
                $typeSales = '<label class="label label-success">Cash</label>';
            }
            $button_payment = '';
            if($row['balance'] > 0){
                $button_payment = '<a  href="javascript:;" data-toggle="tooltip" title="Add Payment"  sales_id="'. $sales_id .'"  sales_no="'. $row['sales_no'] .'"  balance="'. $row['balance'] .'" onclick="add_payment(this)"  ><i class="icon-diff-added position-left text-primary"></i> </a>';
            }
            
            $actionButton = ''.$button_payment.'<a href="javascript:;" data-toggle="tooltip" title="Change Status"  sales_no="'. $row['sales_no'] .'" onclick="set_active(this)" ><i class="icon-pencil7 position-left text-info"></i> </a>';
            if ($row['sales_status']!=3) {
                $actionButton = ''.$button_payment.'<a  title="Cancel Sales"  sales_no="'. $row['sales_no'] .'" onclick="delete_sales(this)" href="javascript:;" data-toggle="tooltip" data-original-title="Cancel" href="javascript:;" ><i class="icon-trash position-left text-danger"></i> </a>';
            }
            $balance = $row['balance'] < 0 ? 0 : $row['balance'];
            
            $data[] = array(date('F d, Y h:i A', strtotime($row['sales_date'])),'<a href="javascript:;"  onclick="view_details(this)"  sales-id="'. $sales_id.'"  sales-no="'. $row['sales_no'] .'" >'. $sales_id.'</a>',$row['fullname'],$row['name'],number_format($row['total_amount'],2),number_format($row['other_amount'],2),number_format($balance,2) ,$sales_status,$typeSales,$actionButton);
        }

        echo json_encode(array('draw' => $draw, 'recordsTotal', $recordsTotal, 'recordsFiltered' => $recordsTotal, 'data' => $data,'search2'=>$search,'length2'=>$length,'draw2'=>$draw,'start2'=>$start , 'queryTotal' => $dataTotal ));
    }

    if (isset($_GET['expences-report'])) {
        require('db_connect.php');
        $data = array();
        $search = $_POST['search'];
        $draw = $_POST['draw'];
        $length = $_POST['length'];
        $start = $_POST['start'];
        $startDate = strtotime('today GMT');
        $today = date("Y-m-d");
        $date_add = date('Y-m-d', strtotime('+1 day', $startDate));
        if (isset($_SESSION['expences-report-user'])) {
            $user_query = "AND tbl_expences.user_id='".$_SESSION['expences-report-user']."' ";
        }else{
            $user_query = "";
        }
        if( isset($_SESSION['expences-report']) !="" ){
            $from = $_SESSION['expences-report-from'];
            $to = $_SESSION['expences-report-to'];
        }else{
            $from = $today;
            $to = $today;
        }

        if (isset($_SESSION['expences-report-user'])) {
            $user_query = "AND tbl_expences.user_id='".$_SESSION['expences-report-user']."' ";
        }else{
            $user_query = "";
        }
        
         
        if ($today==$from || $today==$to) {
            $data_query = 
            "   SELECT * FROM tbl_expences 
                INNER JOIN tbl_users ON tbl_expences.user_id=tbl_users.user_id
                WHERE  date_expence BETWEEN  '$today' AND '$date_add' $user_query 
                ORDER BY date_expence ASC
                LIMIT $length  OFFSET  $start
                
            ";
            $queryTotal = 
            "SELECT * FROM tbl_expences INNER JOIN tbl_users ON tbl_expences.user_id=tbl_users.user_id WHERE   date_expence BETWEEN '$today' AND '$date_add' $user_query 
            ";
        }else{
            $data_query = 
            "   SELECT * FROM tbl_expences 
                INNER JOIN tbl_users ON tbl_expences.user_id=tbl_users.user_id
                WHERE  date_expence  BETWEEN '$from' AND '$to'
                ORDER BY date_expence ASC
                LIMIT $length  OFFSET  $start
                
            ";
            $queryTotal = 
            "   SELECT * FROM tbl_expences
                    WHERE  date_expence BETWEEN  '$from' AND '$to'
            ";
        }

        // total 
        $result = $db->query($queryTotal);
        $recordsTotal = 0;
        while($row = $result->fetchArray()) {
            $recordsTotal++;
        } 
        // query
        $records = $db->query($data_query);  
        while($row = $records->fetchArray()) {
            $data[] = array(
                $row['expences_id'],
                date('F d, Y', strtotime($row['date_expence'])),
                $row['fullname'],
                $row['description'],
                $row['aprove_by'],
                $row['notes'],
                number_format($row['expence_amount'],2),
            );
        }
        
        echo json_encode(array(
            'draw' => $draw, 
            'recordsTotal', $recordsTotal, 
            'recordsFiltered' => $recordsTotal,
            'data' => $data,
        ));
    }

    if (isset($_GET['damage-report'])) {
        require('db_connect.php'); 
        $data = array();
        $search = $_POST['search'];
        $draw = $_POST['draw'];
        $length = $_POST['length'];
        $start = $_POST['start'];
        $startDate = strtotime('today GMT');
        $today = date("Y-m-d");
        $date_add = date('Y-m-d', strtotime('+1 day', $startDate));
        if (isset($_SESSION['damage-report-product'])) {
									    				   					     	            	
            $product_query = "AND tbl_damage.product_id='".$_SESSION['damage-report-product']."'";
           
        }else{
            $product_query = "";
        }

        if( isset($_SESSION['damage-report']) !="" ){
            $from = $_SESSION['damage-report-from'];
            $to = $_SESSION['damage-report-to'];
        }else{
            $from = $today;
            $to = $today;
        }

  
         
        if ($today==$from || $today==$to) {
            $data_query = 
            "  SELECT * FROM tbl_damage
               INNER JOIN tbl_products ON tbl_damage.product_id = tbl_products.product_id
                WHERE  date_damage BETWEEN  '$today' AND '$date_add' $product_query 
                ORDER BY date_damage ASC
                LIMIT $length  OFFSET  $start
                
            ";
            $queryTotal = 
            "SELECT * FROM tbl_damage INNER JOIN tbl_products ON tbl_damage.product_id = tbl_products.product_id
             WHERE   date_damage BETWEEN '$today' AND '$date_add' $product_query 
            ";
        }else{
            $data_query = 
            "   SELECT * FROM tbl_damage
                INNER JOIN tbl_products ON tbl_damage.product_id = tbl_products.product_id
                 WHERE  date_damage  BETWEEN '$from' AND '$to' $product_query 
                ORDER BY date_damage ASC
                LIMIT $length  OFFSET  $start
                
            ";
            $queryTotal = 
            "   SELECT * FROM tbl_damage
                    WHERE  date_damage BETWEEN  '$from' AND '$to' $product_query 
            ";
        }

        // total 
        $result = $db->query($queryTotal);
        $recordsTotal = 0;
        while($row = $result->fetchArray()) {
            $recordsTotal++;
        } 
        // query
        $records = $db->query($data_query);  
        while($row = $records->fetchArray()) {
            $data[] = array(
                $row['damage_id'],
                date('F d, Y h:i A', strtotime($row['date_damage'])),
                $row['product_name'],
                $row['notes'],
                $row['quantity_damage'],
            );
        }
        
        echo json_encode(array(
            'draw' => $draw, 
            'recordsTotal', $recordsTotal, 
            'recordsFiltered' => $recordsTotal,
            'data' => $data,
        ));
    }

    
    if (isset($_GET['checkproductExist'])) {
        require('db_connect.php');  
        $product_name = $_GET['product_name']; 
        $query = "SELECT  * FROM tbl_products WHERE product_name='".$product_name."'  ";
        $result = $db->query($query); 
        $data = $result->fetchArray(); 
        if ($data==true) {
            echo json_decode(true);
        }else{
           echo json_decode(false);
        }
    }    

    if (isset($_GET['cancelUpdate'])) {
        require('db_connect.php');  
        $query = "DELETE FROM tbl_cart3 WHERE user_id='".$_SESSION['user_id']."'";
        $db->exec($query) ;
    } 

    if (isset($_GET['delete_ingredients'])) {
        require('db_connect.php');  
        $query = "DELETE FROM tbl_menu_ingredents WHERE ingrdents_id='".$_GET['ingrdents_id']."'";
        $db->exec($query) ;
    }

    if (isset($_POST['save_menu_ingredients'])) {
        require('db_connect.php'); 
        $product_id = $_POST['product_id'];
        $menu_id = $_POST['menu_id'];
        $quantity = $_POST['quantity'];
        for ($i=0; $i < count($product_id); $i++) {  var_dump($product_id[$i]);
            $quantityData = $quantity[$i] !="" ? $quantity[$i] : 0 ;
            $query = "INSERT INTO tbl_menu_ingredents (menu_id,product_id,quantity_menu) VALUES ('".$menu_id."','".$product_id[$i]."','".$quantityData."')"; 
            $db->exec($query);
        }
    }

    if (isset($_POST['save-deposit'])) {
        require('db_connect.php'); 
        $data = array('balance' => $_POST['balance'] , 'amount' => $_POST['amount']);
        save_deposit($data);
    }

    if (isset($_POST['save-panda-payment'])) {
        require('db_connect.php'); 
        $data = array('amount' => $_POST['amount']);
        save_panda_payment($data);
    }

    if (isset($_POST['submit-deposit'])) {
        $daterange = $_POST['date'];
        $datef = explode(" -",$daterange);
        $date_from = trim($datef[0]);
        $date_to = trim($datef[1]);
        $myDateFROM = date("Y-m-d", strtotime($date_from));
        $myDateTO = date("Y-m-d", strtotime($date_to));
        $_SESSION['deposit-report'] = $daterange;
        $_SESSION['deposit-report-from'] = $myDateFROM;
        $_SESSION['deposit-report-to'] = $myDateTO;
        if ($_POST['username']!="") {
            $_SESSION['deposit-report-user'] = $_POST['user_id'];
        }else{
            unset($_SESSION['deposit-report-user']);
        }

        if ($_POST['date-required']!=NULL) {
            $_SESSION['deposit-date-required'] = "yes";
        }else{
             unset($_SESSION['deposit-date-required']);
        }

    }

    if (isset($_GET['deposit-report'])) {
        require('db_connect.php'); 
        $data = array();
        $search = $_POST['search'];
        $draw = $_POST['draw'];
        $length = $_POST['length'];
        $start = $_POST['start'];
        $startDate = strtotime('today GMT');
        $today = date("Y-m-d");
        $date_add = date('Y-m-d', strtotime('+1 day', $startDate));
        if (isset($_SESSION['deposit-report-user'])) {
            $user_query = "AND tbl_deposits.user_id='".$_SESSION['deposit-report-user']."' ";
        }else{
            $user_query = "";
        }
        if( isset($_SESSION['deposit-report']) !="" ){
            $from = $_SESSION['deposit-report-from'];
            $to = $_SESSION['deposit-report-to'];
        }else{
            $from = $today;
            $to = $today;
        }



        if ($today==$from || $today==$to) {
            $data_query = 
            "   SELECT * FROM tbl_deposits 
                INNER JOIN tbl_users ON tbl_deposits.user_id=tbl_users.user_id
                WHERE  date_added BETWEEN  '$today' AND '$date_add' $user_query 
                ORDER BY date_added ASC
                LIMIT $length  OFFSET  $start
                
            ";
            $queryTotal = 
            "SELECT * FROM tbl_deposits INNER JOIN tbl_users ON tbl_deposits.user_id=tbl_users.user_id WHERE   date_added BETWEEN '$today' AND '$date_add' $user_query 
            ";
        }else{
            $data_query = 
            "   SELECT * FROM tbl_deposits 
                INNER JOIN tbl_users ON tbl_deposits.user_id=tbl_users.user_id
                WHERE  date_added  BETWEEN '$from' AND '$to'
                ORDER BY date_added ASC
                LIMIT $length  OFFSET  $start
                
            ";
            $queryTotal = 
            "   SELECT * FROM tbl_deposits
                    WHERE  date_added BETWEEN  '$from' AND '$to'
            ";
        }
        // total 
        $result = $db->query($queryTotal);
        $recordsTotal = 0;
        while($row = $result->fetchArray()) {
            $recordsTotal++;
        } 

        $records = $db->query($data_query);  
        while($row = $records->fetchArray()) {
            $data[] = array(
                $row['deposit_id'],
                date('F d, Y h:i:s', strtotime($row['date_added'])),
                $row['fullname'],
                number_format($row['amount'],2),
            );
        }

        echo json_encode(array(
            'draw' => $draw, 
            'recordsTotal', $recordsTotal, 
            'recordsFiltered' => $recordsTotal,
            'data' => $data,
        ));

        
    }

    if (isset($_POST['clear_filter_deposits'])) {
        unset($_SESSION['deposit-report-user']);
        unset($_SESSION['deposit-report']);
        unset($_SESSION['deposit-report-from']);
        unset($_SESSION['deposit-report-to']);
        unset($_SESSION['deposit-date-required']);
    }

    if (isset($_POST['save-payment-charge'])) {
        require('db_connect.php'); 
        $payment = $_POST['amount'];
        $cr_no = $_POST['cr_no'];
        $query = "SELECT  * FROM tbl_sales WHERE sales_no='".$_POST['sales_no']."'  ";
        $result = $db->query($query);
        $balance = 0;
        while($row = $result->fetchArray()) { 
            $balance = $row["balance"];
        }
        if($payment > $balance){
            echo 2;
        }else{
            $new_balance = $balance - $payment; 
            $date = date("Y-m-d h:i:s");
            $query = "INSERT INTO tbl_payments (date_payment,added_by,amount_paid,sales_no,cr_no) VALUES ('".$date."', '".$_SESSION['user_id']."', '".$payment."', '".$_POST['sales_no']."',  '".$cr_no."')";
            if( $db->exec($query) ){
                $query_update = "UPDATE tbl_sales set balance='".$new_balance."' WHERE sales_no='".$_POST['sales_no']."'";
                if( $db->exec($query_update) ){
                   echo "1";
                }
            }
        }
       
    }

    if (isset($_POST['submit-soa-generate'])) {
        
        if(!isset($_POST['sales_no_checkbox'])){
            echo 2;
        }else{
            $sales_no = $_POST['sales_no_checkbox'];
            require_once('./admin/soa-form.php');
        }
        
    }

    if (isset($_POST['set_po_data'])) {
        $_SESSION["po_no"] = $_POST["po_no"];
    }
    if (isset($_POST['set_check_data'])) {
        $_SESSION["check_no"] = $_POST["check_no"];
    }

    if (isset($_POST['update_delivery_address'])) {
        require('db_connect.php'); 
        $sales_no = $_POST['sales_no'];
        $delivery_address = $_POST['delivery_address'];
        $query_update = "UPDATE tbl_sales set delivery_address='".$delivery_address."' WHERE sales_no='".$sales_no."'";
        if( $db->exec($query_update) ){
            echo "1";
        }
    }

    if (isset($_POST['update_salesman'])) {
        require('db_connect.php'); 
        $sales_no = $_POST['sales_no'];
        $salesman = $_POST['salesman'];
        $query_update = "UPDATE tbl_sales set salesman='".$salesman."' WHERE sales_no='".$sales_no."'";
        if( $db->exec($query_update) ){
            echo "1";
        }
       
    }

    if (isset($_POST['submit-soa'])) {
        $_SESSION['soa-customer'] = $_POST['cust_id'];
    }

    if (isset($_POST['submit-seller'])) {
        $daterange = $_POST['date']; 
        $datef = explode(" -",$daterange);
        $date_from = trim($datef[0]);
        $date_to = trim($datef[1]);
        $myDateFROM = date("Y-m-d", strtotime($date_from));
        $myDateTO = date("Y-m-d", strtotime($date_to));
        $_SESSION['seller-report'] = $daterange;
        $_SESSION['seller-report-from'] = $myDateFROM;
        $_SESSION['seller-report-to'] = $myDateTO;

    }


    

    

?>