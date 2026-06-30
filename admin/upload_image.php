<?php
    session_start();
    require('db_connect.php');
        $product_id = $_POST['product_id'];
        if (empty($product_id) || empty($_FILES["fileToUpload"]["name"])) {
            echo "0";
            return;
        }
        $result_returns = "SELECT * FROM  tbl_products  WHERE product_id='$product_id'  ";
        $result_data = $db->query($result_returns);
        $datas = $result_data->fetchArray();
        // remove the previous image file if present
        if (!empty($datas['image']) && file_exists('../uploads/'.$datas['image'])) {
            unlink('../uploads/'.$datas['image']);
        }
        $temp = explode(".", $_FILES["fileToUpload"]["name"]);
        $ext = strtolower(end($temp));
        // unique filename so the browser never serves a cached old image
        $newfilename = md5($product_id . uniqid('', true)) . '.' . $ext;
        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], "../uploads/" . $newfilename))
        {
            $query = "UPDATE tbl_products set image='".$newfilename."' WHERE product_id='".$product_id."'";
            $db->exec($query);
            $arrayData = array('product_id' => $product_id, 'user_id' => $_SESSION['user_id'] );
            $arrayGDetails = json_encode($arrayData);
            $insert_history = "INSERT INTO tbl_history (details,history_type) VALUES ('$arrayGDetails','14')";
            $db->exec($insert_history) ;
            echo "1";
        } else {
            echo "0";
        }
?>
