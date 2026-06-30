      
	<!-- Core JS files -->
	<script type="text/javascript" src="../assets/js/plugins/loaders/pace.min.js"></script>
	<script type="text/javascript" src="../assets/js/core/libraries/jquery.min.js"></script>
	<script type="text/javascript" src="../assets/js/core/libraries/bootstrap.min.js"></script>
	<script type="text/javascript" src="../assets/js/plugins/loaders/blockui.min.js"></script>
	<!-- /core JS files -->

	<!-- /theme JS files -->
    <script type="text/javascript">
         $(window).load(function() { 
	        $("#spinner_div").fadeOut("slow"); 
	    });
		$(function() {  
			
		    var session = "<?=$check_session ?>"; 
        	if (session=="") {
        		window.location = '../index.php';
        	}
		});
		function numbersonly(e){
		    var unicode=e.charCode? e.charCode : e.keyCode
		    if (unicode!=8){ //if the key isn't the backspace key (which we should allow)
		        if (unicode<48||unicode>57) //if not a number
		            return false //disable key press
		    }
		}

		$('.filterme').keypress(function(eve) {
		   if ((eve.which != 46 || $(this).val().indexOf('.') != -1) && (eve.which < 48 || eve.which > 57) || (eve.which == 46 && $(this).caret().start == 0) ) {
		   eve.preventDefault();
		}
		$('.filterme').keyup(function(eve) {
		   if($(this).val().indexOf('.') == 0) {    $(this).val($(this).val().substring(1));
		   }
		   });
		});
    </script>

