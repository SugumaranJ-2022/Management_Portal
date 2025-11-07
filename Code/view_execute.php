<?php
session_start();
include("dbconnect.php");
extract($_REQUEST);
$msg="";

?>
<html>
   <head>
      <!-- basic -->
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <!-- mobile metas -->
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="viewport" content="initial-scale=1, maximum-scale=1">
      <!-- site metas -->
      <title>Virtual Lab</title>
      <meta name="keywords" content="">
      <meta name="description" content="">
      <meta name="author" content="">
      <!-- site icon -->
      <link rel="icon" href="images/fevicon.png" type="image/png" />
      <!-- bootstrap css -->
      <link rel="stylesheet" href="css/bootstrap.min.css" />
      <!-- site css -->
      <link rel="stylesheet" href="style.css" />
      <!-- responsive css -->
      <link rel="stylesheet" href="css/responsive.css" />
      <!-- color css -->
      <link rel="stylesheet" href="css/colors.css" />
      <!-- select bootstrap -->
      <link rel="stylesheet" href="css/bootstrap-select.css" />
      <!-- scrollbar css -->
      <link rel="stylesheet" href="css/perfect-scrollbar.css" />
      <!-- custom css -->
      <link rel="stylesheet" href="css/custom.css" />
	  <style>
.txtarea {
resize: none;
outline:none;
width:500px;
height:500px;
border: 3px solid #cccccc;
padding: 5px;
font-family:Arial, Helvetica, sans-serif;
background-position:bottom right;
background-repeat:no-repeat;
font-size:14px;
color:#000000;

}
</style>
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
      <![endif]-->
<script language="javascript">
function del()
{
	if(!confirm("Are you sure want to Delete?"))
	{
	return false;
	}
	return true;
}

            function validate()
            {
			  
                if (document.form1.name.value == "")
                {
                    alert("Enter the Name");
                    document.form1.name.focus();
                    return false;
                }
				var name=document.form1.name;
			    var letters = /^[A-Za-z. ]+$/;  
				if(name.value.match(letters))  
				{  
				//return true;  
				}  
				else  
				{  
				alert('Username must have alphabet characters only');  
				document.form1.name.select();  
				return false;  
				}
				if (document.form1.regno.value == "")
                {
                    alert("Enter the Register No.");
                    document.form1.regno.focus();
                    return false;
                }
				if (document.form1.mobile.value == "")
                {
                    alert("Enter the Mobile No.");
                    document.form1.mobile.focus();
                    return false;
                }
				if (isNaN(document.form1.mobile.value))
                {
                    alert("Invalid Mobile No.");
                    document.form1.mobile.select();
                    return false;
                }
				if (document.form1.mobile.value.length != 10)
                {
                    alert("10 digists only allowed!!");
                    document.form1.mobile.select();
                    return false;
                }
                if (document.form1.email.value == "")
                {
                    alert("Enter the E-mail");
                    document.form1.email.focus();
                    return false;
                }
				if (/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/.test(document.form1.email.value))  
				  {  
					//return (true)  
				  }  
				  else
				  {
					alert("You have entered an invalid email address!");
					document.form1.email.select();
					return false; 
				  }
               if (document.form1.dept.selectedIndex == 0)
                {
                    alert("Select the Department");
                    document.form1.dept.focus();
                    return false;
                }
				
				return true;
				}
				</script>
				
   </head>
   <body class="dashboard dashboard_1">
      <div class="full_container">
         <div class="inner_container">
            <!-- Sidebar  -->
            <nav id="sidebar">
               <div class="sidebar_blog_1">
                  <div class="sidebar-header">
                     <div class="logo_section">
                        <a href=""><img class="logo_icon img-responsive" src="images/logo/logo_icon.png" alt="#" /></a>
                     </div>
                  </div>
                  <div class="sidebar_user_info">
                     <div class="icon_setting"></div>
                     <div class="user_profle_side">
                        <div class="user_img"><img class="img-responsive" src="images/logo/logo_icon.png" alt="#" /></div>
                        <div class="user_info">
                           <h6>Lab IN-Charge</h6>
                           <p><span class="online_animation"></span> Online</p>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="sidebar_blog_2">
                  <h4>General</h4>
                  <ul class="list-unstyled components">
				  	<li><a href="lab_home.php"><i class="fa fa-dashboard yellow_color"></i> <span>Dashboard</span></a></li>
                    
					 <li><a href="view_program.php"><i class="fa fa-diamond purple_color"></i> <span>Load Programs</span></a></li>
					 
					 <li><a href="assign_pgm.php"><i class="fa fa-diamond purple_color"></i> <span>Assign Programs</span></a></li>
                    
					<li><a href="view_execute.php"><i class="fa fa-diamond purple_color"></i> <span>View Executed Programs</span></a></li>
                     
                     <li><a href="logout.php"><i class="fa fa-briefcase blue1_color"></i> <span>Logout</span></a></li>
                     <!--<li>
                        <a href="contact.html">
                        <i class="fa fa-paper-plane red_color"></i> <span>Contact</span></a>
                     </li>-->
                     <!--<li class="active">
                        <a href="#additional_page" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-clone yellow_color"></i> <span>Additional Pages</span></a>
                        <ul class="collapse list-unstyled" id="additional_page">
                           <li>
                              <a href="profile.html">> <span>Profile</span></a>
                           </li>
                           <li>
                              <a href="project.html">> <span>Projects</span></a>
                           </li>
                           <li>
                              <a href="login.html">> <span>Login</span></a>
                           </li>
                           <li>
                              <a href="404_error.html">> <span>404 Error</span></a>
                           </li>
                        </ul>
                     </li>
                     <li><a href="map.html"><i class="fa fa-map purple_color2"></i> <span>Map</span></a></li>
                     <li><a href="charts.html"><i class="fa fa-bar-chart-o green_color"></i> <span>Charts</span></a></li>
                     <li><a href="settings.html"><i class="fa fa-cog yellow_color"></i> <span>Settings</span></a></li>-->
                  </ul>
               </div>
            </nav>
            <!-- end sidebar -->
            <!-- right content -->
            <div id="content">
               <!-- topbar -->
               <div class="topbar">
                  <nav class="navbar navbar-expand-lg navbar-light">
                     <div class="full">
                        <button type="button" id="sidebarCollapse" class="sidebar_toggle"><i class="fa fa-bars"></i></button>
                        <div class="logo_section">
                           <a href="index.html"><img class="img-responsive" src="images/logo/logo.png" alt="#" /></a>
                        </div>
                        <div class="right_topbar">
                           <div class="icon_info">
                              
                              <ul class="user_profile_dd">
                                 <li>
                                    <a class="dropdown-toggle" data-toggle="dropdown"><img class="img-responsive rounded-circle" src="images/logo/logo_icon.png" alt="#" /><span class="name_user">Lab IN-Charge</span></a>
                                    <div class="dropdown-menu">
                                       
                                       <a class="dropdown-item" href="logout.php"><span>Log Out</span> <i class="fa fa-sign-out"></i></a>
                                    </div>
                                 </li>
                              </ul>
                           </div>
                        </div>
                     </div>
                  </nav>
               </div>
               <!-- end topbar -->
               <!-- dashboard inner -->
               <div class="midde_cont">
                  <div class="container-fluid">
                     <div class="row column_title">
                        <div class="col-md-12">
                           <div class="page_title">
                              <h2>Lab Program</h2>
                           </div>
                        </div>
                     </div>
                     <div class="row column1">
                        
                     </div>
                     <div class="row column1 social_media_section">
                        
                        
                     </div>
                     <!-- graph -->
                    
                     <!-- end graph -->
                     <div class="row column3">
                        <!-- testimonial -->
                        
                        <!-- end testimonial -->
                        <!-- progress bar -->
                        
                        <!-- end progress bar -->
                     </div>
                     <div class="row column4 graph">
                        <div class="col-md-6 margin_bottom_30">
                           <div class="dash_blog">
                              <div class="dash_blog_inner">
                                 <div class="dash_head">
                                    <h3><span><i class="fa fa-calendar"></i> Lab</span><span class="plus_green_bt"><a href="#">+</a></span></h3>
                                 </div>
                                 <div class="list_cont">
                                    
                                 </div>
                                 <div class="task_list_main">
                                   
									<div class="row">
									<div class="col-md-1">
									</div>
									<div class="col-md-10">
										 <form name="form1" class="contact-form" method="post">
									
									<div class="row">
												
												<div class="col-md-3">
												<div class="form-item">
													<select class="form-control" name="dept" onChange="this.form.submit()">
													<option value="">-Department-</option>
													<?php
													$cq=mysqli_query($connect,"select * from vir_department");
													while($cr=mysqli_fetch_array($cq))
													{
													?>
													<option <?php if($cr['department']==$dept) echo "selected"; ?>><?php echo $cr['department']; ?></option>
													<?php
													}
													?>
													</select>
												</div></div><!-- End / form-item -->
												<div class="col-md-3">
							
												
												<!-- form-item -->
												<div class="form-item">
													<select class="form-control" name="regno">
													<option value="">-Student-</option>
													<?php
													$cq1=mysqli_query($connect,"select * from vir_student where department='$dept'");
													while($cr1=mysqli_fetch_array($cq1))
													{
													?>
													<option value="<?php echo $cr1['regno']; ?>" <?php if($cr1['regno']==$regno) echo "selected"; ?>><?php echo $cr1['regno']; ?></option>
													<?php
													}
													?>
													</select>
												</div>
												</div>
												
												<div class="col-md-3">
												<div class="form-item">
													<select class="form-control" name="language">
													<option value="">-Language-</option>
													<option <?php if($language=="C Program") echo "selected"; ?>>C Program</option>
													<option <?php if($language=="CPP") echo "selected"; ?>>CPP</option>
													<option <?php if($language=="Java") echo "selected"; ?>>Java</option>
													<option <?php if($language=="PHP") echo "selected"; ?>>PHP</option>
													</select>
												</div></div>
												<div class="col-md-3">
												<button class="main_bt read_bt" type="submit" name="btn">Go</button>
												</div>
											</div>
											</div>
											
											
											
											<?php
											if($regno!="" || $regno1!="")
											{

											 $qq1=mysqli_query($connect,"select * from vir_assign where language='$language'");
											 $nn1=mysqli_num_rows($qq1);
											 if($nn1>0)
											 {
										$j=0;
									  while($rr1=mysqli_fetch_array($qq1))
									  {
									  $j++;
									$qq2=mysqli_query($connect,"select * from vir_question where id='".$rr1['qid']."'");
									$rr2=mysqli_fetch_array($qq2);
									
									$qq3=mysqli_query($connect,"select * from vir_program where lab_id='".$rr1['id']."' && regno='$regno'");
									$rr3=mysqli_fetch_array($qq3);
									
										?>
										<div class="full price_table padding_infor_info">
										
										
												
		<div class="col-lg-12 col-md-6 col-sm-6 col-xs-12 profile_details margin_bottom_30">
                                       <div class="contact_blog">
                                          <h4 class="brief">Program <?php echo $i; ?>:</h4>
										  <p><?php echo $rr2['question']; ?></p>
                                          <div class="contact_inner">
                                             <div class="left">
                                              
                                             </div>
                                             <!--<div class="right">
                                                <div class="profile_contacts">
                                                   <img class="img-responsive" src="images/layout_img/msg2.png" alt="#" />
                                                </div>
                                             </div>-->
                                             <div class="bottom_list">
                                                <!--<div class="left_rating">
                                                   <p class="ratings">
                                                      <a href="#"><span class="fa fa-star"></span></a>
                                                      <a href="#"><span class="fa fa-star"></span></a>
                                                      <a href="#"><span class="fa fa-star"></span></a>
                                                      <a href="#"><span class="fa fa-star"></span></a>
                                                      <a href="#"><span class="fa fa-star-o"></span></a>
                                                   </p>
                                                </div>-->
												<?php
												if($rr3['verify_st']=="1")
												{
												?><span style="color:#009900">Verified</span><?php
												}
												else
												{
												
												}
												?>
                                                <div class="right_button">
                                                   <!--<button type="button" class="btn btn-success btn-xs"> <i class="fa fa-user">
                                                   </i> <i class="fa fa-comments-o"></i> 
                                                   </button>-->
                                                   <a href="view_execute.php?aid=<?php echo $rr1['id']; ?>&language=<?php echo $language; ?>&dept=<?php echo $dept; ?>&qid1=<?php echo $rr1['qid']; ?>&regno1=<?php echo $rr3['regno']; ?>&fname=<?php echo $rr3['filename']; ?>&regno=<?php echo $regno; ?>&pid=<?php echo $rr3['id']; ?>" class="btn btn-primary btn-xs">
                                                   <i class="fa fa-user"> </i> View Code
                                                   </a>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
	</div></div><?php
}
									  //////////////////
									  ?>
									  <br>
									  <hr>
									  <?php
							
								}
								}
								?>
											</form>
											
									</div>
                                 </div>
                                
                              </div>
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="dash_blog">
                              <div class="dash_blog_inner">
                                 <div class="dash_head">
                                    <h3><span><i class="fa fa-comments-o"></i> Program</span></h3>
                                 </div>
                                 <div class="list_cont">
                                    <p>
									
									<?php
									if($aid!="" && $fname!="")
									{
									echo "".$regno1.": ";
									$q52=mysqli_query($connect,"select * from vir_question where id=$qid1");
									$r52=mysqli_fetch_array($q52);
									echo "<br>".$r52['language']." - ".$r52['question'];
									}
									else
									{
									echo "Code";
									}
									?>
									</p>
                                 </div>
                                 <div class="msg_list_main">
                                    <ul class="msg_list">
									
									<form name="form1" class="contact-form" method="post">
								<?php
								if($aid!="" && $fname!="")
								{
								$fn="program/$regno1/$fname";
								$xn=file("$fn");
									foreach($xn as $xnn)
									{
									$cc.=$xnn;
									}
									
									$code=$cc;	
									?><textarea name="ccode2" placeholder="See Result" class="txtarea"><?php  echo $code; ?></textarea>
									
									<br>
									<a href="view_execute.php?act=verify&pid=<?php echo $pid; ?>&dept=<?php echo $dept; ?>&regno=<?php echo $regno; ?>&language=<?php echo $language; ?>">Verify</a>
									<?php
								}
								
								
								////////////
								if($act=="verify")
								{
								mysqli_query($connect,"update vir_program set verify_st=1 where id=$pid");
								?>
								<script language="javascript">
								alert("Verified Success");
								window.location.href="view_execute.php?dept=<?php echo $dept; ?>&regno=<?php echo $regno; ?>&language=<?php echo $language; ?>";
								</script>
								<?php
								}
								?>
							</form>
									
                                    </ul>
                                 </div>
                                 <!--<div class="read_more">
                                    <div class="center"><a class="main_bt read_bt" href="#">Read More</a></div>
                                 </div>-->
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!-- footer -->
                  <div class="container-fluid">
                     <div class="footer">
                        <p>Virtual Lab
                            <a href="https://themewagon.com/"></a>
                        </p>
                     </div>
                  </div>
               </div>
               <!-- end dashboard inner -->
            </div>
         </div>
      </div>
      <!-- jQuery -->
      <script src="js/jquery.min.js"></script>
      <script src="js/popper.min.js"></script>
      <script src="js/bootstrap.min.js"></script>
      <!-- wow animation -->
      <script src="js/animate.js"></script>
      <!-- select country -->
      <script src="js/bootstrap-select.js"></script>
      <!-- owl carousel -->
      <script src="js/owl.carousel.js"></script> 
      <!-- chart js -->
      <script src="js/Chart.min.js"></script>
      <script src="js/Chart.bundle.min.js"></script>
      <script src="js/utils.js"></script>
      <script src="js/analyser.js"></script>
      <!-- nice scrollbar -->
      <script src="js/perfect-scrollbar.min.js"></script>
      <script>
         var ps = new PerfectScrollbar('#sidebar');
      </script>
      <!-- custom js -->
      <script src="js/custom.js"></script>
      <script src="js/chart_custom_style1.js"></script>
   </body>
</html>