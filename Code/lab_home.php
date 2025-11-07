<?php
include("protect3.php");
include("dbconnect.php");
extract($_REQUEST);
$msg="";
$uname=$_SESSION['labname'];

$qry=mysqli_query($connect,"select * from vir_staff where uname='$uname'");
$row=mysqli_fetch_array($qry);


$rdate=date("d-m-Y");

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
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
      <![endif]-->
   </head>
   <body class="dashboard dashboard_1">
      <div class="full_container">
         <div class="inner_container">
            <!-- Sidebar  -->
            <nav id="sidebar">
               <div class="sidebar_blog_1">
                  <div class="sidebar-header">
                     <div class="logo_section">
                        <a href=""></a>
                     </div>
                  </div>
                  <div class="sidebar_user_info">
                     <div class="icon_setting"></div>
                     <div class="user_profle_side">
                        <div class="user_img"><?php
									   if($row['photo']!="")
									   {
									   ?> <span><img src="photo/<?php echo $row['photo']; ?>" class="img-responsive" alt="#" /></span><?php
									   }
									   else
									   {
									   ?>
                                          <span><img src="images/proimg.jpg" class="img-responsive" alt="#" /></span>
                                         <?php
										 }
										 ?></div>
                        <div class="user_info">
                           <h6><?php echo $row['name']; ?> [<?php echo $row['uname']; ?>]</h6>
                           <p><span class="online_animation"></span> Online</p>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="sidebar_blog_2">
                  <h4>Lab IN-Charge</h4>
                  <ul class="list-unstyled components">
				  <li><a href="lab_home.php"><i class="fa fa-dashboard yellow_color"></i> <span>Dashboard</span></a></li>
                    
					 <li><a href="view_program.php"><i class="fa fa-diamond purple_color"></i> <span>Load Programs</span></a></li>
					 
					 <li><a href="assign_pgm.php"><i class="fa fa-diamond purple_color"></i> <span>Assign Programs</span></a></li>
                    
					<li><a href="view_execute.php"><i class="fa fa-diamond purple_color"></i> <span>View Executed Programs</span></a></li>
					
					<li><a href="logout.php"><i class="fa fa-briefcase blue1_color"></i> <span>Logout</span></a></li>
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
                           <a href=""><?php
									   if($row['photo']!="")
									   {
									   ?> <span><img src="photo/<?php echo $row['photo']; ?>" class="img-responsive" alt="#" /></span><?php
									   }
									   else
									   {
									   ?>
                                          <span><img src="images/proimg.jpg" class="img-responsive" alt="#" /></span>
                                         <?php
										 }
										 ?></a>
                        </div>
                        <div class="right_topbar">
                           <div class="icon_info">
                             
                              <ul class="user_profile_dd">
                                 <li>
                                    <a class="dropdown-toggle" data-toggle="dropdown"><?php
									   if($row['photo']!="")
									   {
									   ?> <span><img src="photo/<?php echo $row['photo']; ?>" class="img-responsive" alt="#" /></span><?php
									   }
									   else
									   {
									   ?>
                                          <span><img src="images/proimg.jpg" class="img-responsive" alt="#" /></span>
                                         <?php
										 }
										 ?><span class="name_user"><?php echo $row['name']; ?></span></a>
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
                              <h2>Dashboard</h2>
                           </div>
                        </div>
                     </div>
                   
                    
                     <!-- graph -->
                     
                     <!-- end graph -->
                     <div class="row column3">
                        <!-- testimonial -->
                        <div class="col-md-6">
                           <div class="dark_bg full margin_bottom_30">
                              <div class="full graph_head">
                                 <div class="heading1 margin_0">
                                    <h2><?php echo $row['name']; ?> [<?php echo $row['uname']; ?>]</h2>
                                 </div>
                              </div>
                              <div class="full graph_revenue">
                                 <div class="row">
                                    <div class="col-md-12">
                                       <div class="content testimonial">
                                          <div id="testimonial_slider" class="carousel slide" data-ride="carousel">
                                             <!-- Wrapper for carousel items -->
                                             <div class="carousel-inner">
                                                <div class="item carousel-item active">
                                                   <div class="img-box"><?php
									   if($row['photo']!="")
									   {
									   ?> <span><img src="photo/<?php echo $row['photo']; ?>" class="img-responsive" alt="#" /></span><?php
									   }
									   else
									   {
									   ?>
                                          <span><img src="images/proimg.jpg" class="img-responsive" alt="#" /></span>
                                         <?php
										 }
										 ?></div>
												   <p class="overview"><b><?php echo $row['name']; ?></b>Lab IN-Charge</p>
                                                   
										  <p><i class="fa fa-phone"></i> : <?php echo $row['mobile']; ?></p>
                                          <p><i class="fa fa-envelope-o"></i> : <?php echo $row['email']; ?></p>
                                                   
                                                </div>
                                                
                                             </div>
                                             <!-- Carousel controls -->
                                             <a class="carousel-control left carousel-control-prev" href="#testimonial_slider" data-slide="prev">
                                             <i class="fa fa-angle-left"></i>
                                             </a>
                                             <a class="carousel-control right carousel-control-next" href="#testimonial_slider" data-slide="next">
                                             <i class="fa fa-angle-right"></i>
                                             </a>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <!-- end testimonial -->
                        <!-- progress bar -->
                        
                        <!-- end progress bar -->
                     </div>
                    
                  </div>
                  <!-- footer -->
                  <div class="container-fluid">
                     <div class="footer">
                        <p><?php include("title1.php"); ?>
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