<?php
   include('lock.php');
   ?>

<!DOCTYPE html>
<html lang="zxx">
<head>
<?php
   include('titel.php');
   ?>
<!-- custom-theme -->
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<meta name="keywords" content="Esteem Responsive web template, Bootstrap Web Templates, Flat Web Templates, Android Compatible web template, 
Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyEricsson, Motorola web design" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false);
		function hideURLbar(){ window.scrollTo(0,1); } </script>
<!-- //custom-theme -->
<link href="css/bootstrap.css" rel="stylesheet" type="text/css" media="all" />
<link rel="stylesheet" type="text/css" href="css/table-style.css" />
<link rel="stylesheet" type="text/css" href="css/basictable.css" />
<link href="css/component.css" rel="stylesheet" type="text/css" media="all" />
<link href="css/style_grid.css" rel="stylesheet" type="text/css" media="all" />
<link href="css/style.css" rel="stylesheet" type="text/css" media="all" />
<!-- font-awesome-icons -->
<link href="css/font-awesome.css" rel="stylesheet"> 
<!-- //font-awesome-icons -->
<link href="//fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800" rel="stylesheet">
</head>
<body>
<!-- banner -->
<div class="wthree_agile_admin_info">
		  <!-- /w3_agileits_top_nav-->
		  <!-- /nav-->
		 <?php include ('menu.php'); ?>
		<div class="clearfix"></div>
		<!-- //w3_agileits_top_nav-->
		
		<!-- /inner_content-->
				<div class="inner_content">
				    <!-- /inner_content_w3_agile_info-->

					<!-- breadcrumbs -->
						<div class="w3l_agileits_breadcrumbs">
							<div class="w3l_agileits_breadcrumbs_inner">
								<ul>
									<li><a href="main-page.php">Home</a><span>«</span></li>
									
									<li>Category</li>
								</ul>
							</div>
						</div>
					<!-- //breadcrumbs -->

					<div class="inner_content_w3_agile_info two_in">
					  <h2 class="w3_inner_tittle">Category</h2>
									<!-- tables -->
									
									<div class="agile-tables">
										<div class="w3l-table-info agile_info_shadow">
										 <h3 class="w3_inner_tittle two">Category</h3>
											<table id="table">
                                           
											<thead>
											  <tr>
										<th>No.</th>
                                    	<th>Category</th>
                                    	
                                    	<th>Status</th>
											  </tr>
											</thead>
                                            
											<tbody>
                                             <?php
					include("dbconnect.php");
$sql="select * from cat";
$res=mysql_query($sql);
$cnt=mysql_num_rows($res);
while($row=mysql_fetch_array($res))
{
	$cid=$row["cid"];
	$cat=$row["cat"];
}
$i++;
?>
											  <tr>
                                        	<td><?php echo $i;?></td>
                                        	<td><?php echo $row["cat"];?></td>
                                        	
                                        	
                                        	<td><a href="?id=<?php echo $cid;?>" onclick="return confirm('Are you sure want to delete this Category ?');" title="Delete Image"><i class="fa fa-trash-o fa-2x"></i></a>&nbsp;&nbsp;&nbsp;&nbsp;


                                        </tr>
                                       
                                        
                                        
                                       
                                      
                                        
											</tbody>
										  </table>
									
									  
								</div>
								<div class="w3l-table-info agile_info_shadow">
									  <h3 class="w3_inner_tittle two">Add Category</h3>
									 
 <form  method="post"  enctype="multipart/form-data" onsubmit="return confirm('Are you sure want to save ?');">
                                    <div class="row">
                                        
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Category</label>
                                                <input type="text" name="cat" class="form-control" >
                                            </div>
                                        </div>
                                      
                                        
                                    </div>

                                   
                          <button type="submit" name="upload" class="btn btn-info btn-fill pull-right">Add</button>
                                    <div class="clearfix"></div>
                                </form>
								
									  </div>
									 
						</div>
							<!-- //tables -->
					
							<!-- /social_media-->
					
						<!-- //social_media-->
				    </div>
					<!-- //inner_content_w3_agile_info-->
				</div>
		<!-- //inner_content-->
<!--copy rights start here-->
<?php include ('footer.php'); ?>
<!--copy rights end here-->
<!-- js -->

          <script type="text/javascript" src="js/jquery-2.1.4.min.js"></script>
		  <script src="js/modernizr.custom.js"></script>
		
		   <script src="js/classie.js"></script>
		  <script src="js/gnmenu.js"></script>
		  <script>
			new gnMenu( document.getElementById( 'gn-menu' ) );
		 </script>
<!-- tables -->

<script type="text/javascript" src="js/jquery.basictable.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
      $('#table').basictable();

      $('#table-breakpoint').basictable({
        breakpoint: 768
      });

      $('#table-swap-axis').basictable({
        swapAxis: true
      });

      $('#table-force-off').basictable({
        forceResponsive: false
      });

      $('#table-no-resize').basictable({
        noResize: true
      });

      $('#table-two-axis').basictable();

      $('#table-max-height').basictable({
        tableWrapper: true
      });
    });
</script>
<!-- //js -->
<script src="js/screenfull.js"></script>
		<script>
		$(function () {
			$('#supported').text('Supported/allowed: ' + !!screenfull.enabled);

			if (!screenfull.enabled) {
				return false;
			}

			

			$('#toggle').click(function () {
				screenfull.toggle($('#container')[0]);
			});	
		});
		</script>
<script src="js/jquery.nicescroll.js"></script>
<script src="js/scripts.js"></script>

<script type="text/javascript" src="js/bootstrap-3.1.1.min.js"></script>


</body>
</html>

<?php
include('dbconnect.php');


$id="";
if(isset($_POST['upload']))
 {
 


	 
	 $cat=$_POST['cat'];
	
	 
	 
	
	 $query = "insert into cat(cat)
	 values ('$cat')";
	 mysql_query($query);
	 
	 
	 ?>
	 
	 
	 
		 <link rel="stylesheet" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
  <script src="//code.jquery.com/jquery-1.10.2.js"></script>
  <script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
  <link rel="stylesheet" href="/resources/demos/style.css">
  
<script>
  $(function() {
 $( "#dialog-confirm12" ).dialog({
	autoOpen:true, 
	modal:true,
	height:220,
	  width:440,
	  buttons: {
        "Ok": function() {
			
          $( this ).dialog( "close" );
		  window.location.href="cat.php";
        },
        
      }
 });
  });
</script>

<div id="dialog-confirm12" title="Add New Banner">
  <p><i class="fa fa-info-circle" style="float:left; font-size:2.2em;color:green; margin:0 7px 20px 0;"></i>&nbsp;Category has been saved successfully !</p>
</div>
	<?php
	
 }
 ?>
 
 <?php

if(isset($_GET["id"]))
{


$ctid=$_GET["id"];

include('dbconnect.php');   
      $sql="SELECT * FROM cat WHERE cid='$ctid'";
$result=mysql_query($sql);

while($row=(mysql_fetch_array($result)))
{



   
$result = mysql_query("delete from cat where cid='$ctid'");


?>



		 <link rel="stylesheet" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
  <script src="//code.jquery.com/jquery-1.10.2.js"></script>
  <script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
  <link rel="stylesheet" href="/resources/demos/style.css">
  
<script>
  $(function() {
 $( "#dialog-confirm12" ).dialog({
	autoOpen:true, 
	modal:true,
	height:220,
	  width:440,
	  buttons: {
        "Ok": function() {
			
          $( this ).dialog( "close" );
		  window.location.href="cat.php";
        },
        
      }
 });
  });
</script>

<div id="dialog-confirm12" title="Delete Banner Image">
  <p><i class="fa fa-info-circle" style="float:left; font-size:2.2em;color:green; margin:0 7px 20px 0;"></i>&nbsp;Category has been deleted successfully !</p>
</div>


<?php
}}


?>