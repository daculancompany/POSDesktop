<?php
    
    function check_user($data){
    	require('db_connect.php');
   	    //var_dump($data['username']);
   	    $query = "SELECT  * FROM tbl_users WHERE username='".$data['username']."' AND password='".$data['password']."' AND field_status=0 ";
   	    $result = $db->query($query);
        $data = $result->fetchArray();
        if ($data==true) {
        	return $data;
        }else{
        	return false;
        }
    }

?>