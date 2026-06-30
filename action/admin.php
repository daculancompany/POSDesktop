<?php
    // paided
    /*   
       1 = New sales
       2 = Cancel sale
       4 = void sales
       3 = Active sale
       11 = add products
       12 = update  products info
       13  = product damage
       14  = upload image
       15 = add customer
       16 = edit customer
       17  = add supplier
       18  = edit supplier
       19 = save cashier
       20 = update cashier
       22 = save receiving
       25 = add expences
       26 = system login
       27 = inventory deduction
       28  = upload image menu
       29 = menu deduc quantity
       30 = new menu 
       31 = new category 
       32 = add deposit
       33 = panda payment
       
    */
    function logout()
    {
        session_destroy();
    }
    
    function save_product($data){
        require('db_connect.php');
        $query = "INSERT INTO tbl_products (product_code,unit,product_name,quantity,critical_qty,selling_price,supplier_price,generic_name,brand_name,dosage,drug_form,batch_no,expiry_date,is_prescription,cat_id) VALUES ('".$data['product_code']."','".$data['unit']."','".$data['product_name']."','".$data['quantity']."','".$data['critical_qty']."','".$data['selling_price']."','".$data['supplier_price']."','".$data['generic_name']."','".$data['brand_name']."','".$data['dosage']."','".$data['drug_form']."','".$data['batch_no']."','".$data['expiry_date']."','".$data['is_prescription']."','".$data['cat_id']."')";
        if( $db->exec($query) ){
            $result_returns = "SELECT * FROM  tbl_products  ORDER BY product_id DESC   ";
            $result_data = $db->query($result_returns);
            $datas = $result_data->fetchArray();
            $arrayData = array('product_id' => $datas[0], 'user_id' => $_SESSION['user_id'] );
            $arrayGDetails = json_encode($arrayData);
            $today = date("Y-m-d h:i:s");
            $insert_history = "INSERT INTO tbl_history (date_history,details,history_type) VALUES ('$today','$arrayGDetails','11')";
            $db->exec($insert_history) ;
            $quantity = $data['quantity'];
            $query_history = "INSERT INTO tbl_product_history (hist_date,details,details_type,product_id,qty,balance,type) VALUES ('$today','','2','$datas[0]','$quantity','$quantity','2')"; 
            $db->exec($query_history) ;
            echo $datas[0];
        }
    }

    function save_category($data){
        require('db_connect.php');    
        $query = "INSERT INTO tbl_category (category_name) VALUES ('".$data['category_name']."')";
        if( $db->exec($query) ){
            $result_returns = "SELECT * FROM  tbl_category  ORDER BY cat_id DESC   ";
            $result_data = $db->query($result_returns);
            $datas = $result_data->fetchArray();
            $arrayData = array('cat_id' => $datas[0], 'user_id' => $_SESSION['user_id'] );
            $arrayGDetails = json_encode($arrayData);
            $today = date("Y-m-d h:i:s");
            $insert_history = "INSERT INTO tbl_history (date_history,details,history_type) VALUES ('$today','$arrayGDetails','31')";
            $db->exec($insert_history) ;
            echo $datas[0];
        }
    }

    function save_customer($data){
        require('db_connect.php');    
        $query = "INSERT INTO tbl_customer (name,address,contact) VALUES ('".$data['name']."','".$data['address']."','".$data['contact']."')";
        if( $db->exec($query) ){
            echo "1";
            $result_returns = "SELECT * FROM  tbl_customer  ORDER BY cust_id DESC   ";
            $result_data = $db->query($result_returns);
            $datas = $result_data->fetchArray();
            $arrayData = array('cust_id' => $datas[0], 'user_id' => $_SESSION['user_id'] );
            $arrayGDetails = json_encode($arrayData);
            $today = date("Y-m-d h:i:s");
            $insert_history = "INSERT INTO tbl_history (date_history,details,history_type) VALUES ('$today','$arrayGDetails','15')";
            $db->exec($insert_history) ;
        }
    }

    function update_customer($data){
        require('db_connect.php');    

        $query = "UPDATE tbl_customer set name='".$data['name']."',address='".$data['address']."',contact='".$data['contact']."' WHERE cust_id='".$data['cust_id']."'";
        if( $db->exec($query) ){
            echo "1";
            $arrayData = array('cust_id' => $data['cust_id'], 'user_id' => $_SESSION['user_id'] );
            $arrayGDetails = json_encode($arrayData);
            $today = date("Y-m-d h:i:s");
            $insert_history = "INSERT INTO tbl_history (date_history,details,history_type) VALUES ('$today','$arrayGDetails','16')";
            $db->exec($insert_history) ;
        }
    }

    function save_supplier($data){
        require('db_connect.php');    
        $query = "INSERT INTO tbl_supplier (supplier_name,supplier_address,supplier_contact) VALUES ('".$data['name']."','".$data['address']."','".$data['contact']."')";
        if( $db->exec($query) ){
            echo "1";
            $result_returns = "SELECT * FROM  tbl_supplier  ORDER BY supplier_id DESC   ";
            $result_data = $db->query($result_returns);
            $datas = $result_data->fetchArray();
            if ($data['receiving_data']=='yes') {
                $_SESSION['pos-supplier'] = $datas[0];
                $_SESSION['pos-supplier-name'] = $data['name'] ;
            }

            $result_returns = "SELECT * FROM  tbl_supplier  ORDER BY supplier_id DESC   ";
            $result_data = $db->query($result_returns);
            $datas = $result_data->fetchArray();
            $arrayData = array('supplier_id' => $datas[0], 'user_id' => $_SESSION['user_id'] );
            $arrayGDetails = json_encode($arrayData);
            $today = date("Y-m-d h:i:s");
            $insert_history = "INSERT INTO tbl_history (date_history,details,history_type) VALUES ('$today','$arrayGDetails','17')";
            $db->exec($insert_history) ;
        }
        
    }

    function update_supplier($data){
        require('db_connect.php');    
        $query = "UPDATE tbl_supplier set supplier_name='".$data['name']."',supplier_address='".$data['address']."',supplier_contact='".$data['contact']."' WHERE supplier_id='".$data['supplier_id']."'";
        if( $db->exec($query) ){
            echo "1";
            $arrayData = array('supplier_id' => $data['supplier_id'], 'user_id' => $_SESSION['user_id'] );
            $arrayGDetails = json_encode($arrayData);
            $today = date("Y-m-d h:i:s");
            $insert_history = "INSERT INTO tbl_history (date_history,details,history_type) VALUES ('$today','$arrayGDetails','18')";
            $db->exec($insert_history) ;
        }
    }

    function save_customer_sales($data){
        require('db_connect.php');    
        $query = "INSERT INTO tbl_customer (name,address,contact) VALUES ('".$data['name']."','".$data['address']."','".$data['contact']."')";
        if( $db->exec($query) ){
            echo "1";
            $query_products = "SELECT * FROM  tbl_customer  ORDER BY cust_id DESC   ";
            $result_product = $db->query($query_products);
            $datas_products = $result_product->fetchArray();
            $_SESSION['pos-customer'] = $datas_products['cust_id'] ;
            $_SESSION['pos-name'] = $data['name'] ;
        }
    }

    function save_cashier($data){
        require('db_connect.php');    
        $query = "INSERT INTO tbl_users (field_status,fullname,username,password,usertype,field_status) VALUES ('".$data['field_status']."','".$data['name']."','".$data['username']."','".$data['password']."','".$data['usertype']."','".$data['field_status']."')"; 
        if( $db->exec($query) ){
            echo "1";
            $result_returns = "SELECT * FROM  tbl_users  ORDER BY user_id DESC   ";
            $result_data = $db->query($result_returns);
            $datas = $result_data->fetchArray();
            $arrayData = array('cashier_id' => $datas[0], 'user_id' => $_SESSION['user_id'] );
            $arrayGDetails = json_encode($arrayData);
            $today = date("Y-m-d h:i:s");
            $insert_history = "INSERT INTO tbl_history (date_history,details,history_type) VALUES ('$today','$arrayGDetails','19')";
            $db->exec($insert_history) ;
        }
    }

    function update_cashier($data){
        require('db_connect.php');    
        if($data['password'] !== ''){
            $query = "UPDATE tbl_users set field_status='".$data['field_status']."',fullname='".$data['name']."',password='".$data['password']."' WHERE user_id='".$data['user_id']."'";
        }else{
            $query = "UPDATE tbl_users set field_status='".$data['field_status']."',fullname='".$data['name']."' WHERE user_id='".$data['user_id']."'";
        }
        
        if( $db->exec($query) ){
            echo "1";
            $arrayData = array('cashier_id' => $data['user_id'], 'user_id' => $_SESSION['user_id'] );
            $arrayGDetails = json_encode($arrayData);
            $today = date("Y-m-d h:i:s");
            $insert_history = "INSERT INTO tbl_history (date_history,details,history_type) VALUES ('$today','$arrayGDetails','20')";
            $db->exec($insert_history) ;
        } 
    }


    function save_cart($data){
        require('db_connect.php');
        $query_products = "SELECT * FROM     tbl_products   WHERE product_id='".$data['product_id']."' ";
        $result_product = $db->query($query_products);
        $datas_products = $result_product->fetchArray();

        // Pharmacy: block selling expired stock
        $expiry = trim($datas_products['expiry_date']);
        if ($expiry != "" && strtotime($expiry) < strtotime(date("Y-m-d"))) {
            $json_data = array('message' => 'expired','product_name' => $datas_products['product_name'],'expiry_date' => $expiry);
            echo json_encode($json_data);
            return;
        }

        // Pharmacy: require confirmation for prescription (Rx) items
        if ($datas_products['is_prescription'] == 1 && (!isset($data['rx_ok']) || $data['rx_ok'] != '1')) {
            $json_data = array('message' => 'rx_confirm','product_id' => $data['product_id'],'product_name' => $datas_products['product_name']);
            echo json_encode($json_data);
            return;
        }

        $qtyValue = $data['quantity'];
        $query2 = "SELECT * FROM     tbl_cart WHERE product_id='".$data['product_id']."' AND user_id='".$data['user_id']."' ";
        $result2 = $db->query($query2);
        $datas2 = $result2->fetchArray();
        if($datas2==true){
            $qtyValue +=$datas2['quantity_order'];
        }

        if ($qtyValue<=$datas_products['quantity']) {
            $query = "SELECT * FROM     tbl_cart WHERE product_id='".$data['product_id']."' AND user_id='".$data['user_id']."' ";
            $result = $db->query($query);
            $datas = $result->fetchArray();
            if ($datas==true) { 
                $quantity_order = $data['quantity'] + $datas['quantity_order'] ;
                $query = "UPDATE tbl_cart set quantity_order='".$quantity_order."' WHERE cart_id='".$datas['cart_id']."'";
                if( $db->exec($query) ){
                    $json_data = array('message' => 'save2');
                    echo json_encode($json_data);
                }
            }else{
                $query = "INSERT INTO tbl_cart (product_id,quantity_order,user_id) VALUES ('".$data['product_id']."','".$data['quantity']."','".$data['user_id']."')";
                if( $db->exec($query) ){
                    $json_data = array('message' => 'save');
                    echo json_encode($json_data);
                }
            }
        }else{
            $json_data = array('message' => 'unsave','product_name' => $datas_products['product_name'] ,'quantity_left' => $datas_products['quantity'] , 'quantity_order' => $qtyValue , 'unit' => $datas_products['unit']);
            echo json_encode($json_data);
        }

    }

    function save_cartupdate($data){
        require('db_connect.php');
        $query_products = "SELECT * FROM     tbl_products   WHERE product_id='".$data['product_id']."' ";
        $result_product = $db->query($query_products);
        $datas_products = $result_product->fetchArray();

        // Pharmacy: block selling expired stock
        $expiry = trim($datas_products['expiry_date']);
        if ($expiry != "" && strtotime($expiry) < strtotime(date("Y-m-d"))) {
            $json_data = array('message' => 'expired','product_name' => $datas_products['product_name'],'expiry_date' => $expiry);
            echo json_encode($json_data);
            return;
        }

        // Pharmacy: require confirmation for prescription (Rx) items
        if ($datas_products['is_prescription'] == 1 && (!isset($data['rx_ok']) || $data['rx_ok'] != '1')) {
            $json_data = array('message' => 'rx_confirm','product_id' => $data['product_id'],'product_name' => $datas_products['product_name']);
            echo json_encode($json_data);
            return;
        }

        if ($data['quantity']<$datas_products['quantity']) {
            $query = "SELECT * FROM     tbl_cart3 WHERE product_id='".$data['product_id']."' AND user_id='".$data['user_id']."' ";
            $result = $db->query($query);
            $datas = $result->fetchArray();
            if ($datas==true) { 
                $quantity_order = $data['quantity'] + $datas['quantity_order'] ;
                $query = "UPDATE tbl_cart3 set quantity_order='".$quantity_order."' WHERE cart_id='".$datas['cart_id']."'";
                if( $db->exec($query) ){
                    $json_data = array('message' => 'save2');
                    echo json_encode($json_data);
                }
            }else{
                $query = "INSERT INTO tbl_cart3 (product_id,quantity_order,user_id) VALUES ('".$data['product_id']."','".$data['quantity']."','".$data['user_id']."')";
                if( $db->exec($query) ){
                    $json_data = array('message' => 'save');
                    echo json_encode($json_data);
                }
            }
        }else{
            $json_data = array('message' => 'unsave','product_name' => $datas_products['product_name'] ,'quantity_left' => $datas_products['quantity'] , 'quantity_order' => $data['quantity'] , 'unit' => $datas_products['unit']);
            echo json_encode($json_data);
        }

    }

    function save_cart2($data){
        require('db_connect.php');   
        $query_products = "SELECT * FROM     tbl_products  WHERE product_id='".$data['product_id']."' ";
        $result_product = $db->query($query_products);
        $datas_products = $result_product->fetchArray();
        $supplier_price = $datas_products['supplier_price'];
        $query2 = "SELECT * FROM     tbl_cart2 WHERE product_id='".$data['product_id']."' AND user_id='".$data['user_id']."' ";
        $result = $db->query($query2);
        $datas = $result->fetchArray();
        if ($datas==true) { 
           $quantity_order = $data['quantity'] + $datas['quantity_order'] ;
           $query = "UPDATE tbl_cart2 set quantity_order='".$quantity_order."' WHERE cart_id='".$datas['cart_id']."'";
        }else{
            $query = "INSERT INTO tbl_cart2 (product_id,quantity_order,user_id,price) VALUES ('".$data['product_id']."','".$data['quantity']."','".$data['user_id']."','".$supplier_price."')"; 
        }
        if( $db->exec($query) ){
            $json_data = array('message' => 'save');
            echo json_encode($json_data);
        }

    }
    //onchange='update_cart(this)' 
    function view_cart($data){
        require('db_connect.php');    
        $products = "SELECT * FROM tbl_cart INNER JOIN tbl_products ON tbl_cart.product_id=tbl_products.product_id WHERE  tbl_cart.user_id='".$data['user_id']."' ORDER BY cart_id ASC ";
        $result_products = $db->query($products);
        $i=0;
        $has_rx=0;
        while($row = $result_products->fetchArray()) {
            if ($row['is_prescription']==1) { $has_rx=1; }
            $image = $row['image'];
            if ($image!="") {
                $image_file = '../uploads/'.$image;
            }else{
                $image_file = '../images/no-image.png';
            }
            $product_name = (strlen($row['product_name']) > 37) ? substr($row['product_name'],0,37).'...' : $row['product_name'];
        $i++;
            echo"
                <tr order_no='d".$i."'>
                    <td  order_no='d".$i."' style='width: 50px;text-align: center;padding: 0px;'>".$i."</td>
                    <td  style='background:#26a69a;color:#fff;font-weight:bold;border-bottom:1px dotted #ddd;width: 63%;'><i title='Delete' onclick='delete_cart(this)' cart_id='".$row['cart_id']."' style='cursor:pointer;color:red ' class='icon-trash '/>&nbsp;&nbsp;".'<img alt="<?=$image_file?>"  style="width: 30px;height: 30px;border: 2px solid #eee;background:#fff" src="'.$image_file.'" /><span style="" > '.$product_name."</span></td>
                    <td style='text-align: right;width: 120px'>".number_format($row['selling_price'],2)."</td>
                    <td style='width:140px;padding-left:10px'>
                    <div class='input-group' style='width: 100px;'>
                        <span class='input-group-btn'>
                            <button class='btn btn-default btn-counter' type='button' type_data='minus'  cart_id='".$row['cart_id']."'  ><i class='icon-minus3'></i></button>
                        </span>
                        <input  type='number' min='0.00'  step='0.01' onkeydown='update_cart(this)'  cart_id='".$row['cart_id']."' quantity_order='".$row['quantity_order']."'  value='".$row['quantity_order']."'  style='width: 70px;text-align:center' type='text' class='form-control quantity' placeholder='Quantity'>
                        <span class='input-group-btn'>
                            <button class='btn btn-default btn-counter'  type_data='add'  cart_id='".$row['cart_id']."'  type='button'><i class='icon-plus3'></i></button>
                        </span>
                    </div>
                    </td>
                    <td style='width: 50px; padding-left: 5px; '>(".$row['unit'].")</td>
                    <td style='text-align: right; width: 150px; font-weight: bold; padding-right: 43px; }'>".number_format($row['selling_price']*$row['quantity_order'],2)."</td>
                <tr>
            ";
        }
        if ($i==0) {
           echo '<div class="no-cart">No Product Added [POS]
                </div>

                ';
        }
        echo "<input type='hidden' id='cart-has-rx' value='".$has_rx."'>";

    }

    function view_cart_panda($data){
        require('db_connect.php');    
        $products = "SELECT * FROM tbl_cart INNER JOIN tbl_menu ON tbl_cart.product_id=tbl_menu.menu_id WHERE  tbl_cart.user_id='".$data['user_id']."'  AND type=1 ORDER BY cart_id ASC ";
        $result_products = $db->query($products);
        $i=0;
        while($row = $result_products->fetchArray()) {
            $image = $row['image_link'];
            if ($image!="") {
                $image_file = '../uploads/'.$image;
            }else{
                $image_file = '../images/no-image.png';
            }
            $product_name = (strlen($row['menu_name']) > 37) ? substr($row['menu_name'],0,37).'...' : $row['menu_name'];
        $i++;
            echo"
                <tr order_no='d".$i."'>
                    <td  order_no='d".$i."' style='width:50px;text-align:'>".$i."</td>
                    <td  style='width:340px;background:#26a69a;color:#fff;font-weight:bold;border-bottom:1px dotted #ddd'><i title='Delete' onclick='delete_cart(this)' cart_id='".$row['cart_id']."' style='cursor:pointer;color:#c00505' class='icon-trash '/>&nbsp;&nbsp;".'<img alt="<?=$image_file?>"  style="width: 30px;height: 30px;border: 2px solid #eee;background:#fff" src="'.$image_file.'" /><span style="" > '.$product_name."</span></td>
                    <td style='text-align: center;width: 130px'><input style='width:130px;border: 1px solid #e1dfdf; height: 35px' onchange='update_price(this)' cart_id='".$row['cart_id']."'  value='".$row['sprice']."'   type='number' min='0.00' max='10000.00' step='0.01' ></td>
                    <td style='text-align:right;width:120px;padding-left:20px;max-width:120px;'>
                        <div class='input-group' style='margin-left: 40px;'>
                            <span class='input-group-btn'>
                                <button class='btn btn-default btn-counter' type='button' type_data='minus'  cart_id='".$row['cart_id']."'  ><i class='icon-minus3'></i></button>
                            </span>
                            <input  onkeypress='return numbersonly(event)' onkeydown='update_cart(this)'  cart_id='".$row['cart_id']."' quantity_order='".$row['quantity_order']."'  value='".$row['quantity_order']."'  style='width: 70px;text-align:center' type='text' class='form-control quantity' placeholder='Quantity'>
                            <span class='input-group-btn'>
                                <button class='btn btn-default btn-counter'  type_data='add'  cart_id='".$row['cart_id']."'  type='button'><i class='icon-plus3'></i></button>
                            </span>
                        </div>
                   </td>
                    <td style='text-align: center;width: 150px;font-weight:bold'>".number_format($row['sprice']*$row['quantity_order'],2)."</td>
                <tr>
            ";
        }
        if ($i==0) {
           echo '<div class="no-cart">No Product Added [POS]
                </div>
               
                ';
        }

    }

     // <div>
     //                <table>
     //                    <tr>
     //                        <td>Customer Search <span>[ctrl+p]</span> </td>
     //                    </tr>
     //                </table>
     //            </div>

    function view_cart_update($data){
        require('db_connect.php');    
        $products = "SELECT * FROM tbl_cart3 INNER JOIN tbl_products ON tbl_cart3.product_id=tbl_products.product_id WHERE  tbl_cart3.user_id='".$data['user_id']."' ORDER BY cart_id ASC ";
        $result_products = $db->query($products);
        $i=0;
        $has_rx=0;
        while($row = $result_products->fetchArray()) {
            if ($row['is_prescription']==1) { $has_rx=1; }
            $image = $row['image'];
            if ($image!="") {
                $image_file = '../uploads/'.$image;
            }else{
                $image_file = '../images/no-image.png';
            }
            $product_name = (strlen($row['product_name']) > 37) ? substr($row['product_name'],0,37).'...' : $row['product_name'];
        $i++;//<i title='Delete' onclick='delete_cart_update(this)' cart_id='".$row['cart_id']."' style='cursor:pointer' class='icon-trash '/>&nbsp;&nbsp;
            echo"
                <tr order_no='d".$i."'>
                    <td  order_no='d".$i."' style='width:50px;text-align:'>".$i."</td>
                    <td  style='width:340px;background:#26a69a;color:#fff;font-weight:bold;border-bottom:1px dotted #ddd'>".'<img alt="<?=$image_file?>"  style="width: 30px;height: 30px;border: 2px solid #eee" src="'.$image_file.'" /><div style="position:absolute;margin-top:-20px;margin-left:65px" > '.$product_name."</div></td>
                    <td style='text-align: center;width: 100px'>".$row['unit']."</td>
                    <td style='text-align: right;width: 120px'>".number_format($row['price'],2)."</td>
                    <td style='text-align:right;width:120px;padding-left:20px'><input onkeypress='return numbersonly(event)' onchange='update_cart3(this)' cart_id='".$row['cart_id']."' quantity_order='".$row['quantity_order']."' style='width:40px;color:;text-align:center' value='".$row['quantity_order']."' ></td>
                    <td style='text-align: center;width: 150px;font-weight:bold'>".number_format($row['selling_price']*$row['quantity_order'],2)."</td>
                <tr>
            ";
        }
        if ($i==0) {
           echo '<div style="width:100%;text-align:center;padding-top:250px;padding-bottom:112px;font-size:30px;font-weight:bold;color:#26a69a">No Product Added [POS]<div>';
        }
        echo "<input type='hidden' id='cart-has-rx' value='".$has_rx."'>";

    }

    function view_cart2($data){
        require('db_connect.php');    
        $products = "SELECT * FROM tbl_cart2 INNER JOIN tbl_products ON tbl_cart2.product_id=tbl_products.product_id WHERE  tbl_cart2.user_id='".$data['user_id']."' ORDER BY cart_id DESC ";
        $result_products = $db->query($products);
        $i=0;
        while($row = $result_products->fetchArray()) {
        $i++;
            echo"
                 <tr order_no='d".$i."'>
                    <td  order_no='d".$i."' style='width:50px;text-align:'>".$i."</td>
                    <td  style='width:260px;background:#26a69a;color:#fff;font-weight:bold;border-bottom:1px dotted #ddd'><i title='Delete' onclick='delete_cart(this)' cart_id='".$row['cart_id']."' style='cursor:pointer;color:#c00505 !important' class='icon-trash '/>&nbsp;&nbsp;".$row['product_name']."</td>
                    <td style='text-align: center;width: 100px'>".$row['unit']."</td>
                    <td style='text-align: center;width: 130px'><input style='width:130px;border: 1px solid #787878;'  onkeydown='update_price(this)'   cart_id='".$row['cart_id']."'  value='".$row['price']."' type='number' min='0.00'  step='0.01' ></td>
                    <td style='text-align:center;width:70px;padding-left:20px'><input style='border: 1px solid #787878;width: 40px' type='number' min='0.00' max='10000.00' step='0.01' onkeydown='update_cart(this)' cart_id='".$row['cart_id']."' quantity_order='".$row['quantity_order']."' style='width:40px;color:;text-align:center' value='".$row['quantity_order']."' ></td>
                    <td style='text-align: right;width: 150px;font-weight:bold;padding-right:20px'>".number_format($row['price']*$row['quantity_order'],2)."</td>
                <tr>
            ";
        }
        if ($i==0) {
           echo '<div style="width:100%;text-align:center;padding-top:250px;padding-bottom:112px;font-size:30px;font-weight:bold;color:#26a69a">No Product Added [RECEIVING]<div>';
        }

    }

    function delete_cart($data)
    {
        require('db_connect.php');    
        $query = "DELETE FROM tbl_cart WHERE cart_id='".$data['cart_id']."'";
        if( $db->exec($query) ){
            echo "1";
        }
    }

    function delete_cart_udate($data)
    {
        require('db_connect.php');    
        $query = "DELETE FROM tbl_cart3 WHERE cart_id='".$data['cart_id']."'";
        if( $db->exec($query) ){
            echo "1";
        }
    }

    function delete_cart2($data)
    {
        require('db_connect.php');    
        $query = "DELETE FROM tbl_cart2 WHERE cart_id='".$data['cart_id']."'";
        if( $db->exec($query) ){
            echo "1";
        }
    }

    function update_cart($data)
    {
        require('db_connect.php');  
        $query_select = "SELECT * FROM  tbl_cart  INNER JOIN tbl_products ON tbl_cart.product_id=tbl_products.product_id  WHERE tbl_cart.cart_id='".$data['cart_id']."'";  
        $result_product = $db->query($query_select);
        $datas_products = $result_product->fetchArray();
        if($data['quantity_order'] <= $datas_products['quantity'])
        {
           $query = "UPDATE tbl_cart set quantity_order='".$data['quantity_order']."' WHERE cart_id='".$data['cart_id']."'";
            if( $db->exec($query) ){
                $json_data =  array('message' => 'ok', 'quantity_order' => $data['quantity_order']  );
                echo json_encode($json_data);
            } 
        }else{
            $json_data = array('message' => 'not_ok','product_name' => $datas_products['product_name'] ,'quantity_left' => $datas_products['quantity'] , 'quantity_order' => $data['quantity_order'] );
            echo json_encode($json_data);
        }

    }

    function update_cart3($data)
    {
        require('db_connect.php');  
        $query_select = "SELECT * FROM  tbl_cart3  INNER JOIN tbl_products ON tbl_cart3.product_id=tbl_products.product_id  WHERE tbl_cart3.cart_id='".$data['cart_id']."'";  
        $result_product = $db->query($query_select);
        $datas_products = $result_product->fetchArray();
        if($data['quantity_order'] < $datas_products['quantity'])
        {
           $query = "UPDATE tbl_cart3 set quantity_order='".$data['quantity_order']."' WHERE cart_id='".$data['cart_id']."'";
            if( $db->exec($query) ){
                $json_data =  array('message' => 'ok' );
                echo json_encode($json_data);
            } 
        }else{
             $query = "UPDATE tbl_cart3 set quantity_order='".$data['quantity_order']."' WHERE cart_id='".$data['cart_id']."'";
            if( $db->exec($query) ){
                $json_data =  array('message' => 'ok' );
                $json_data = array('message' => 'not_ok','product_name' => $datas_products['product_name'] ,'quantity_left' => $datas_products['quantity'] , 'quantity_order' => $data['quantity_order'] );
                echo json_encode($json_data);
            } 
            
        }

    }

    function update_price($data)
    {
       require('db_connect.php');  
       $query = "UPDATE tbl_cart2 set price='".$data['price']."' WHERE cart_id='".$data['cart_id']."'";
        if( $db->exec($query) ){
            $json_data =  array('message' => 'ok' );
            echo json_encode($json_data);
        } 
        
    }

    function update_price_panda($data)
    {
       require('db_connect.php');  
       $query = "UPDATE tbl_cart set sprice='".$data['price']."' WHERE cart_id='".$data['cart_id']."'";
        if( $db->exec($query) ){
            $json_data =  array('message' => 'ok' );
            echo json_encode($json_data);
        } 
        
    }

    function update_cart2($data)
    {
        require('db_connect.php');  
        $query = "UPDATE tbl_cart2 set quantity_order='".$data['quantity_order']."' WHERE cart_id='".$data['cart_id']."'";
        if( $db->exec($query) ){
            $json_data =  array('message' => 'ok' );
            echo json_encode($json_data);
        }  
    }

    function view_total($data)
    {
        require('db_connect.php');   
        $other_amount = 0;
        if(isset($_SESSION['other_amount'])){
            $other_amount = $_SESSION['other_amount'];
        }

        $query_tax= "SELECT * FROM  tbl_settings ";
        $result_query_tax = $db->query($query_tax);
        $datas_tax = $result_query_tax->fetchArray();
        $tax_percent = $datas_tax['tax'];

        $products = "SELECT * FROM tbl_cart INNER JOIN tbl_products ON tbl_cart.product_id=tbl_products.product_id  WHERE  tbl_cart.user_id='".$data['user_id']."' ";
        $result_products = $db->query($products);
        $i=0;
        $subtotal_amount = 0;
        $all_total = 0;
        $discount = 0;
        $discount_amount = 0;
        while($row = $result_products->fetchArray()) {
             $i++;
            $quantity_order2 = $row['quantity_order'];
            $price2 = $row['selling_price'];
            $total = $price2 * $quantity_order2;
            $all_total += $total; 
            $discount = $row['discount'];
            $discount_amount = ($all_total * $row['discount'] / 100);
        }
       

        $subtotal_amount =  $all_total;
        $total_amount = $all_total-$discount_amount+$other_amount;
        $vat_sales = $total_amount-($tax_percent/100);
        $vat_amount = $subtotal_amount*($tax_percent/100);
        if ($i==0) {
           $vat_sales = number_format(0);
        }else{
            $vat_sales = $total_amount  -  $vat_amount;
        }
        
        $arrayName = array('total_amount' => number_format($total_amount,2) ,'subtotal_amount' => number_format($subtotal_amount,2) , 'discount_percent' => $discount, 'discount' => number_format($discount_amount,2),'vat_sales' => number_format($vat_sales,2),'vat_amount' => number_format($vat_amount,2), 'total_cart' => $i  );
        echo json_encode($arrayName);
    }

    function view_total_panda($data)
    {
        require('db_connect.php');   
        
        $other_amount = 0;
        if(isset($_SESSION['other_amount'])){
            $other_amount = $_SESSION['other_amount'];
        }

        $query_tax= "SELECT * FROM  tbl_settings ";
        $result_query_tax = $db->query($query_tax);
        $datas_tax = $result_query_tax->fetchArray();
        $tax_percent = $datas_tax['tax'];

        $products = "SELECT * FROM tbl_cart INNER JOIN tbl_menu ON tbl_cart.product_id=tbl_menu.menu_id  WHERE  tbl_cart.user_id='".$data['user_id']."' ";
        $result_products = $db->query($products);
        $i=0;
        $subtotal_amount = 0;
        $all_total = 0;
        $discount = 0;
        while($row = $result_products->fetchArray()) {
             $i++;
            $quantity_order2 = $row['quantity_order'];
            $price2 = $row['sprice'];
            $total = $price2 * $quantity_order2;
            $all_total += $total; 
            $discount = $row['discount'];
        }
       

        $subtotal_amount =  $all_total;
        $total_amount = $all_total-$discount+$other_amount;
        $vat_sales = $total_amount-($tax_percent/100);
        $vat_amount = $subtotal_amount*($tax_percent/100);
        if ($i==0) {
           $vat_sales = number_format(0);
        }else{
            $vat_sales = $total_amount  -  $vat_amount;
        }
        
        $arrayName = array('total_amount' => number_format($total_amount,2) ,'subtotal_amount' => number_format($subtotal_amount,2) , 'discount' => number_format($discount,2),'vat_sales' => number_format($vat_sales,2),'vat_amount' => number_format($vat_amount,2), 'total_cart' => $i  );
        echo json_encode($arrayName);
    }
    
    function view_total_update($data)
    {
        require('db_connect.php');   

        $query_tax= "SELECT * FROM  tbl_settings ";
        $result_query_tax = $db->query($query_tax);
        $datas_tax = $result_query_tax->fetchArray();
        $tax_percent = $datas_tax['tax'];

        $products = "SELECT * FROM tbl_cart3 INNER JOIN tbl_products ON tbl_cart3.product_id=tbl_products.product_id  WHERE  tbl_cart3.user_id='".$data['user_id']."' ";
        $result_products = $db->query($products);
        $i=0;
        $subtotal_amount = 0;
        $all_total = 0;
        $discount = 0;
        while($row = $result_products->fetchArray()) {
             $i++;
            $quantity_order2 = $row['quantity_order'];
            $price2 = $row['selling_price'];
            $total = $price2 * $quantity_order2;
            $all_total += $total; 
            $discount = $row['discount'];
            $sales_no = $row['sales_no'];
        }
         

        $subtotal_amount =  $all_total;
        $total_amount = $all_total-$discount; 
        $vat_sales = $total_amount-($tax_percent/100);
        if ($i==0) {
           $vat_sales = number_format(0);
        }else{
            $vat_sales = $total_amount-($tax_percent/100);
        }
        $vat_amount = $subtotal_amount*($tax_percent/100);
        $arrayName = array('total_amount' => number_format($total_amount,2) ,'subtotal_amount' => number_format($subtotal_amount,2) , 'discount' => number_format($discount,2),'vat_sales' => number_format($vat_sales,2),'vat_amount' => number_format($vat_amount,2) ,'sales_no' => $sales_no , 'total_cart' => $i  );
        echo json_encode($arrayName);
    }

    function view_total2($data)
    {
        require('db_connect.php');    
        $products = "SELECT * FROM tbl_cart2 INNER JOIN tbl_products ON tbl_cart2.product_id=tbl_products.product_id WHERE  tbl_cart2.user_id='".$data['user_id']."' ";
        $result_products = $db->query($products);
        $i=0;
        $subtotal_amount = 0;
        $all_total = 0;
        $discount = 0;
        while($row = $result_products->fetchArray()) {
            $quantity_order2 = $row['quantity_order'];
            $price2 = $row['price'];
            $total = $price2 * $quantity_order2;
            $all_total += $total; 
            $discount = $row['discount'];
        }
        $total_amount = number_format($all_total-$discount,2 );
        $subtotal_amount =  number_format($all_total,2);
        $arrayName = array('total_amount' => $total_amount ,'subtotal_amount' => $subtotal_amount, 'discount' => number_format($discount,2) );
        echo json_encode($arrayName);
    }

    function save_discount($data)
    {
        require('db_connect.php');    
        $query = "UPDATE tbl_cart set discount='".$data['discount']."' WHERE user_id='".$data['user_id']."'";
        if( $db->exec($query) ){
            echo "1";
        }
    }

    function save_discount2($data)
    {
        require('db_connect.php');    
        $query = "UPDATE tbl_cart2 set discount='".$data['discount']."' WHERE user_id='".$data['user_id']."'";
        if( $db->exec($query) ){
            echo "1";
        }
    }

    function searh_product($data)
    { 
        require('db_connect.php');  
        if ($data['keywords']!="") {
            $products = "SELECT tbl_products.*, tbl_category.category_name FROM tbl_products LEFT JOIN tbl_category ON tbl_products.cat_id = tbl_category.cat_id WHERE product_name LIKE '%".$data['keywords']."%' OR product_code LIKE '%".$data['keywords']."%' ORDER BY product_name ASC ";
            $products = $db->query($products);
            $i=0;
            
            echo "<ul class='ul-search' >";
            while($row = $products->fetchArray()) {
                $i++;
                $image = $row['image'];
                if ($image!="") {
                    $image_file = '../uploads/'.$image;
                }else{
                    $image_file = '../images/no-image.png';
                }
                if (strlen($row['product_name']) > 25)
                 {
                    $product_name = substr($row['product_name'], 0, 25) . '...';
                }else{
                   $product_name = $row['product_name'];
                }
               $sub_parts = array(); if(trim($row['generic_name'])!='') $sub_parts[]=$row['generic_name']; if(trim($row['dosage'])!='') $sub_parts[]=$row['dosage']; if(!empty($row['category_name'])) $sub_parts[]=$row['category_name']; $sub = implode(' &middot; ', $sub_parts); $rx = $row['is_prescription'] ? " <span style='background:#2196F3;color:#fff;border-radius:3px;padding:0 5px;font-size:10px'>Rx</span>" : '';
               echo "<li title='".$row['product_name']."' product_id='".$row['product_id']."' product_name='".$row['product_name']."'  onclick='select_product(this)' ><div class='name-span'><img alt='".$image_file."'  style='width:42px;height:42px;border:2px solid #eee;border-radius:4px' src='".$image_file."' /><div style='display:flex;flex-direction:column;justify-content:center;margin-left:10px'><span style='font-size:16px;line-height:1.2'>".ucwords($product_name).$rx."</span>".($sub!='' ? "<small style='color:#7a8a88;font-size:12px;font-weight:normal'>".$sub."</small>" : '')."</div></div></li>";
            }
            echo "</ul>";
            if ($i==0) {
               echo "<div class='no-found' ><h3>No product found!<h3></div>";
            }
        }else{
            $products = "SELECT tbl_products.*, tbl_category.category_name FROM tbl_products LEFT JOIN tbl_category ON tbl_products.cat_id = tbl_category.cat_id ORDER BY product_name ASC LIMIT 0,10 ";
            $products = $db->query($products);
            $i=0;
            echo "<ul class='ul-search' >";
            while($row = $products->fetchArray()) {
                $i++;
                $image = $row['image'];
                if ($image!="") {
                    $image_file = '../uploads/'.$image;
                }else{
                    $image_file = '../images/no-image.png';
                }
                if (strlen($row['product_name']) > 25)
                 {
                    $product_name = substr($row['product_name'], 0, 25) . '...';
                }else{
                   $product_name = $row['product_name'];
                }
                $sub_parts = array(); if(trim($row['generic_name'])!='') $sub_parts[]=$row['generic_name']; if(trim($row['dosage'])!='') $sub_parts[]=$row['dosage']; if(!empty($row['category_name'])) $sub_parts[]=$row['category_name']; $sub = implode(' &middot; ', $sub_parts); $rx = $row['is_prescription'] ? " <span style='background:#2196F3;color:#fff;border-radius:3px;padding:0 5px;font-size:10px'>Rx</span>" : '';
                echo "<li title='".$row['product_name']."' product_id='".$row['product_id']."' product_name='".$row['product_name']."'  onclick='select_product(this)' ><div class='name-span'><img alt='".$image_file."'  style='width:42px;height:42px;border:2px solid #eee;background:#fff;border-radius:4px' src='".$image_file."' /><div style='display:flex;flex-direction:column;justify-content:center;margin-left:10px'><span style='font-size:16px;line-height:1.2'>".ucwords($product_name).$rx."</span>".($sub!='' ? "<small style='color:#7a8a88;font-size:12px;font-weight:normal'>".$sub."</small>" : '')."</div></div></li>";
                
            }
            echo "<li align='center' style='cursor:default;color:' >Enter keywords to view more data  <i class='icon-arrow-up16'></i></li>";
            echo "</ul>";
        }  
        

    }

    function searh_menu($data)
    { 
        require('db_connect.php');  
        if ($data['keywords']!="") {
            $products = "SELECT * FROM  tbl_menu where available=1 AND  menu_name LIKE '%".$data['keywords']."%'  ORDER BY menu_name ASC ";
            $products = $db->query($products);
            $i=0;
            
            echo "<ul class='ul-search' >";
            while($row = $products->fetchArray()) {
                $i++;
                $image = $row['image_link'];
                if ($image!="") {
                    $image_file = '../uploads/'.$image;
                }else{
                    $image_file = '../images/no-image.png';
                }
                if (strlen($row['menu_name']) > 25)
                 {
                    $product_name = substr($row['menu_name'], 0, 25) . '...';
                }else{
                   $product_name = $row['menu_name'];
                }
               echo "<li title='".$row['menu_name']."' menu_id='".$row['menu_id']."' menu_name='".$row['menu_name']."'  onclick='select_product(this)' ><div class='name-span'><img alt='".$image_file."'  style='width: 30px;height: 30px;border: 2px solid #eee' src='".$image_file."' /> &nbsp; ".ucwords($product_name)."</li></div>";
            }
            echo "</ul>";
            if ($i==0) {
               echo "<div class='no-found' ><h3>No menu found!<h3></div>";
            }
        }else{
            $products = "SELECT * FROM  tbl_menu WHERE  available=1 ORDER BY menu_name ASC LIMIT 0,10 ";
            $products = $db->query($products);
            $i=0;
            echo "<ul class='ul-search' >";
            while($row = $products->fetchArray()) {
                $i++;
                $image = $row['image_link'];
                if ($image!="") {
                    $image_file = '../uploads/'.$image;
                }else{
                    $image_file = '../images/no-image.png';
                }
                if (strlen($row['menu_name']) > 25)
                 {
                    $product_name = substr($row['menu_name'], 0, 25) . '...';
                }else{
                   $product_name = $row['menu_name'];
                }
                echo "<li title='".$row['menu_name']."' menu_id='".$row['menu_id']."' menu_name='".$row['menu_name']."'  onclick='select_product(this)' ><div class='name-span'><img alt='".$image_file."'  style='width: 25px;height: 25px;border: 2px solid #eee;background: #fff' src='".$image_file."' /> &nbsp; ".ucwords($product_name)."</li></div>";
                
            }
            echo "<li align='center' style='cursor:default;color:' >Enter keywords to view more data  <i class='icon-arrow-up16'></i></li>";
            echo "</ul>";
        }  
        

    }

    function searh_customer($data)
    { 
        require('db_connect.php');    
        if ($data['keywords_search']!="") {
            $products = "SELECT * FROM  tbl_customer where name LIKE '%".$data['keywords_search']."%' ORDER  BY name ASC  ";
            $products = $db->query($products);
            $i=0;
            echo "<ul class='ul-search' >";
            while($row = $products->fetchArray()) {
                $i++;
                echo "<li title='".$row['name']."'  cust_id='".$row['cust_id']."'name='".$row['name']."'  onclick='select_customer(this)' ><span class='name-span'>".$row['name']."</span></li>";
            }
            echo "</ul>";
            if ($i==0) {
               echo "<div class='no-found' ><h3>No customer found!<h3></div>";
            }
        }else{
            $products = "SELECT * FROM  tbl_customer  ORDER  BY name ASC  ";
            $products = $db->query($products);
            $i=0;
            echo "<ul class='ul-search' >";
            while($row = $products->fetchArray()) {
                $i++;
                echo "<li title='".$row['name']."'  cust_id='".$row['cust_id']."'name='".$row['name']."'  onclick='select_customer(this)' ><span class='name-span'>".$row['name']."</span></li>";
            }
            echo "<li align='center' style='cursor:default;:' >Enter keywords to view more data  <i class='icon-arrow-up16'></i></li>";
            echo "</ul>";
        }
        

    }

    function searh_user($data)
    {   
        require('db_connect.php');    
        $products = "SELECT * FROM  tbl_users where fullname LIKE '%".$data['keywords_search']."%' ORDER BY fullname ASC ";
        $products = $db->query($products);
        $i=0;
        echo "<ul class='ul-search' >";
        while($row = $products->fetchArray()) {
            $i++;
            echo "<li title='".$row['fullname']."'  user_id='".$row['user_id']."'name='".$row['fullname']."'  onclick='select_user(this)' ><span class='name-span'>".$row['fullname']."</span>";
        }
        echo "</ul>";
        if ($i==0) {
           echo "<div class='no-found' ><h3>No employee found!<h3></div>";
        }

    }

    function searh_supplier($data)
    { 
        require('db_connect.php');    
        $products = "SELECT * FROM  tbl_supplier where supplier_name LIKE '%".$data['keywords_search']."%' ORDER BY supplier_name ASC ";
        $products = $db->query($products);
        $i=0;
        echo "<ul class='ul-search' >";
        while($row = $products->fetchArray()) {
            $i++;
            echo "<li cust_id='".$row['supplier_id']."'name='".$row['supplier_name']."'  onclick='select_customer(this)' ><span class='name-span'>".$row['supplier_name']."<b></span>";
        }
        echo "</ul>";
        if ($i==0) {
           echo "<div class='no-found' ><h3>No supplier found!<h3></div>";
        }

    }

    function save_receiving($data)
    {
        require('db_connect.php'); 
        $products = "SELECT * FROM tbl_cart2 INNER JOIN tbl_products ON tbl_cart2.product_id=tbl_products.product_id WHERE  tbl_cart2.user_id='".$_SESSION['user_id']."' ";
        $result_products = $db->query($products);
        $subtotal_amount = 0;
        $data_success = "";  
        $supplier_id = $_SESSION['pos-supplier']; 
        /*$max_data = "SELECT max(receiving_no) AS max_no  FROM tbl_receivings ";
        $result_max = $db->query($max_data);
        while($rowmax = $result_max->fetchArray()) {
            $receiving_no = $rowmax['max_no']+1;
        }*/
        $receiving_no = '120'.round(microtime(true) * 10).$_SESSION['user_id'];

        while($row = $result_products->fetchArray()) {
            $quantity_order2 = $row['quantity_order'];
            $price2 = $row['price'];
            $discount = $row['discount'];
            $subtotal = $price2 * $quantity_order2;
            $subtotal_amount += $subtotal; 
        }
        $sub_total = $subtotal_amount;
        $total_amount = $sub_total - $discount;

        while($row = $result_products->fetchArray()) {
            $product_id= $row['product_id'];
            $quantity = $row['quantity'];
            $quantity_order = $row['quantity_order'];
            $price = $row['price'];
            $discount = $row['discount'];
            $balance_quantity = $quantity + $quantity_order; 
            $today = date("Y-m-d h:i:s");
            $query_history = "INSERT INTO tbl_product_history (hist_date,details,details_type,product_id,qty,balance,type) VALUES ('$today','$receiving_no','2','$product_id','$quantity_order','$balance_quantity','2')";
            $db->exec($query_history) ;
            $query_update = "UPDATE tbl_products set quantity='".$balance_quantity."' WHERE product_id='".$product_id."'";
            $db->exec($query_update);
            $query = "INSERT INTO tbl_receivings (date_received,user_id,product_id,receiving_quantity,supplier_id,receiving_price,receiving_no,discount,sub_total,total_amount) VALUES ('$today','".$_SESSION['user_id']."','$product_id','$quantity_order','$supplier_id','$price','$receiving_no','$discount','$sub_total','$total_amount')";
            if( $db->exec($query) ){
                $data_success = 1;
                $_SESSION['pos-supplier'] = " " ;
                $_SESSION['pos-supplier-name'] = "" ;
                $result_returns = "SELECT * FROM  tbl_receivings  ORDER BY receiving_id DESC   ";
                $result_data = $db->query($result_returns);
                $datas = $result_data->fetchArray();
                $arrayData = array('receiving_id' => $datas[0], 'user_id' => $_SESSION['user_id'] );
                $arrayGDetails = json_encode($arrayData);
                $today = date("Y-m-d h:i:s");
                $insert_history = "INSERT INTO tbl_history (date_history,details,history_type) VALUES ('$today','$arrayGDetails','22')";
                $db->exec($insert_history) ;
            }

        }
        $quer2 = "DELETE FROM tbl_cart2 WHERE user_id='".$_SESSION['user_id']."'";
        $db->exec($quer2);
        echo $data_success;
    }

    function save_damage($data){
        require('db_connect.php');    
        $today = date("Y-m-d h:i:s");
        $products = "SELECT * FROM  tbl_products  WHERE product_id='".$data['product_id']."' ";
        $result_products = $db->query($products);
        while($row = $result_products->fetchArray()) {
            $product_id= $row['product_id'];
            $quantity = $row['quantity'];
            $quantity_damage = $_POST['quantity'];
            if ($quantity_damage>$quantity) {
               echo "2";
            }else{
                $balance_quantity = $quantity - $quantity_damage; 
                $query_update = "UPDATE tbl_products set quantity='".$balance_quantity."' WHERE product_id='".$product_id."'";
                $db->exec($query_update);
                $query = "INSERT INTO tbl_damage (product_id,quantity_damage,notes,user_id,date_damage) VALUES ('".$data['product_id']."','".$data['quantity']."','".$data['notes']."','".$data['user_id']."' ,'$today')";
                if( $db->exec($query) ){
                    echo "1";
                    $result_returns = "SELECT * FROM  tbl_damage  ORDER BY damage_id DESC   ";
                   $result_data = $db->query($result_returns);
                   $datas = $result_data->fetchArray();
                    $arrayData = array('damage_id' => $datas[0], 'product_id' => $data['product_id'], 'user_id' => $_SESSION['user_id'] );
                    $arrayGDetails = json_encode($arrayData);
                    $today = date("Y-m-d h:i:s");
                   $insert_history = "INSERT INTO tbl_history (date_history,details,history_type) VALUES ('$today','$arrayGDetails','13')";
                    $db->exec($insert_history) ;
                    $today = date("Y-m-d h:i:s");
                    $damage_id = $datas[0];
                    $query_history = "INSERT INTO tbl_product_history (hist_date,details,details_type,product_id,qty,balance,type) VALUES ('$today','$damage_id','3','$product_id','$quantity_damage','$balance_quantity','1')"; 
                    $db->exec($query_history) ;
                }
            }
       
        }
        
    }

    function save_deduc($data){
        require('db_connect.php');    
        $today = date("Y-m-d h:i:s");
        $products = "SELECT * FROM  tbl_products  WHERE product_id='".$data['product_id']."' ";
        $result_products = $db->query($products);
        while($row = $result_products->fetchArray()) {
            $product_id= $row['product_id'];
            $quantity = $row['quantity'];
            $quantity_damage = $_POST['quantity'];
            if ($quantity_damage>$quantity) {
               echo "2";
            }else{
                $balance_quantity = $quantity - $quantity_damage; 
                $query_update = "UPDATE tbl_products set quantity='".$balance_quantity."' WHERE product_id='".$product_id."'";
                $db->exec($query_update);
                    echo "1";
                    $today = date("Y-m-d h:i:s");
                    $arrayData = array('product_id' => $data['product_id'], 'user_id' => $_SESSION['user_id'] );
                    $arrayGDetails = json_encode($arrayData);
                    $insert_history = "INSERT INTO tbl_history (date_history,details,history_type) VALUES ('$today','$arrayGDetails','27')";
                    $db->exec($insert_history) ;
                    $today = date("Y-m-d h:i:s");
                    $query_history = "INSERT INTO tbl_product_history (hist_date,details,details_type,product_id,qty,balance,type) VALUES ('$today','','2','$product_id','$quantity_damage','$balance_quantity','1')"; 
                    $db->exec($query_history) ;
                
            }
       
        }
        
    }

    function save_deduc_menu($data){
        require('db_connect.php');    
        $today = date("Y-m-d h:i:s");
        $products = "SELECT * FROM  tbl_menu  WHERE menu_id='".$data['menu_id']."' ";
        $result_products = $db->query($products);
        while($row = $result_products->fetchArray()) {
            $product_id= $row['menu_id'];
            $quantity = $row['quantity'];
            $quantity_damage = $_POST['quantity'];
            if ($quantity_damage>$quantity) {
               echo "2";
            }else{
                $balance_quantity = $quantity - $quantity_damage; 
                $query_update = "UPDATE tbl_menu set quantity='".$balance_quantity."' WHERE menu_id='".$menu_id."'";
                $db->exec($query_update);
                    echo "1";
                    $today = date("Y-m-d h:i:s");
                    $arrayData = array('menu_id' => $data['menu_id'], 'user_id' => $_SESSION['user_id'] );
                    $arrayGDetails = json_encode($arrayData);
                    $insert_history = "INSERT INTO tbl_history (date_history,details,history_type) VALUES ('$today','$arrayGDetails','29')";
                    $db->exec($insert_history) ;  
            }
       
        }
        
    }

    function update_product($data)
    {   require('db_connect.php');    
        $query = "UPDATE tbl_products set field_status=0,product_code='".$data['product_code']."',unit='".$data['unit']."',product_name='".$data['product_name']."',critical_qty='".$data['critical_qty']."',selling_price='".$data['selling_price']."',supplier_price='".$data['supplier_price']."',generic_name='".$data['generic_name']."',brand_name='".$data['brand_name']."',dosage='".$data['dosage']."',drug_form='".$data['drug_form']."',batch_no='".$data['batch_no']."',expiry_date='".$data['expiry_date']."',is_prescription='".$data['is_prescription']."',cat_id='".$data['cat_id']."'  WHERE product_id='".$data['product_id']."'";
        if( $db->exec($query) ){
            echo "1";
            $arrayData = array('product_id' => $data['product_id'], 'user_id' => $_SESSION['user_id'] );
            $arrayGDetails = json_encode($arrayData);
            $today = date("Y-m-d h:i:s");
            $insert_history = "INSERT INTO tbl_history (date_history,details,history_type) VALUES ('$today','$arrayGDetails','12')";
            $db->exec($insert_history) ;
        }
    }

    function update_sales($data)
    {
        require('db_connect.php');
        $query = "SELECT * FROM tbl_sales  INNER JOIN tbl_products ON tbl_sales.product_id=tbl_products.product_id INNER JOIN tbl_users ON tbl_sales.user_id=tbl_users.user_id  LEFT JOIN tbl_customer  ON tbl_sales.cust_id=tbl_customer.cust_id WHERE tbl_sales.sales_no='".$data['sales_no']."'  ";
        $result = $db->query($query);
        while($row = $result->fetchArray()) { 
            $_SESSION['pos-customer_update'] = $row['name'];
            $_SESSION['pos-custid_update'] = $row['cust_id'];
            $query = "INSERT INTO tbl_cart3 (product_id,quantity_order,price,user_id,sales_id,sales_no,discount) VALUES ('".$row['product_id']."','".$row['quantity_order']."','".$row['order_price']."','".$data['user_id']."','".$row['sales_id']."','".$row['sales_no']."','".$row['discount']."')";
            $db->exec($query) ;
        }

    }

    function save_expences($data){
        require('db_connect.php');    
        $date = date("Y-m-d h:i:s");
        $query = "INSERT INTO tbl_expences (date_expence,description,expence_amount,notes,user_id,aprove_by) VALUES ('".$data['date']."','".$data['description']."','".$data['expence_amount']."','".$data['notes']."','".$data['user_id']."','".$data['aprove_by']."')";
        if( $db->exec($query) ){
            echo "1";
            $result_returns = "SELECT * FROM  tbl_expences  ORDER BY expences_id DESC   ";
            $result_data = $db->query($result_returns);
            $datas = $result_data->fetchArray();
            $arrayData = array('expences_id' => $datas[0], 'user_id' => $_SESSION['user_id'] );
            $arrayGDetails = json_encode($arrayData);
            $today = date("Y-m-d h:i:s");
            $insert_history = "INSERT INTO tbl_history (date_history,details,history_type) VALUES ('$today','$arrayGDetails','25')";
            $db->exec($insert_history) ;
        }
    }

    function save_deposit($data){
        require('db_connect.php');    
        $today = date("Y-m-d");
        $balance = $data['balance'];
        $amount = $data['amount'];
        $new_balance =  $balance - $amount;
        $date = date("Y-m-d h:i:s");
        $query = "INSERT INTO tbl_deposits (user_id,date_added,date,amount,balance) VALUES ('".$_SESSION['user_id']."','".$date."','".$today."','".$data['amount']."','".$new_balance."')";
        if( $db->exec($query) ){
            echo "1";
            $result_returns = "SELECT * FROM  tbl_deposits  ORDER BY deposit_id DESC   ";
            $result_data = $db->query($result_returns);
            $datas = $result_data->fetchArray();
            $arrayData = array('deposit_id' => $datas[0], 'user_id' => $_SESSION['user_id'] );
            $arrayGDetails = json_encode($arrayData);
            $today = date("Y-m-d h:i:s");
            $insert_history = "INSERT INTO tbl_history (date_history,details,history_type) VALUES ('$today','$arrayGDetails','32')";
            $db->exec($insert_history) ;
        }
    }

    

    function save_panda_payment($data){
        require('db_connect.php');    
        $today = date("Y-m-d");
        $amount = $data['amount'];
        $query = "INSERT INTO tbl_panda_payment (user_id,amount) VALUES ('".$_SESSION['user_id']."','".$data['amount']."')";
        if( $db->exec($query) ){
            echo "1";
            $result_returns = "SELECT * FROM  tbl_panda_payment  ORDER BY payment_id DESC   ";
            $result_data = $db->query($result_returns);
            $datas = $result_data->fetchArray();
            $arrayData = array('payment_id' => $datas[0], 'user_id' => $_SESSION['user_id'] );
            $arrayGDetails = json_encode($arrayData);
            $today = date("Y-m-d h:i:s");
            $insert_history = "INSERT INTO tbl_history (date_history,details,history_type) VALUES ('$today','$arrayGDetails','33')";
            $db->exec($insert_history) ;
        }
    }

    function update_cash($data){
        require('db_connect.php');    
        $today = date("Y-m-d");
        if (isset($_SESSION['daily-report'])){
            $today = $_SESSION['daily-report'];
        }
        
        $query2 = "SELECT * FROM     tbl_beginning_cash WHERE  date(date)='$today' ";
        $result2 = $db->query($query2);
        $datas2 = $result2->fetchArray();
        if($datas2==true){
            $query = "UPDATE tbl_beginning_cash set amount='".$data['amount']."' WHERE id='".$datas2['id']."' ";
            if( $db->exec($query) ){
                echo "1";
            }
        }else{
            $query = "INSERT INTO tbl_beginning_cash (date,amount) VALUES ('".$today."','".$data['amount']."')"; 
            if( $db->exec($query) ){
                echo "1";
            }
        }
    }






?>