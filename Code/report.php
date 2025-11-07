<?php
include("protect.php");
include("dbconnect.php");
extract($_REQUEST);
$msg="";
$uname=$_SESSION['uname'];

$qry=mysqli_query($connect,"select * from vir_student where regno='$uname'");
$row=mysqli_fetch_array($qry);
$dept=$row['department'];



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
                           <h6><?php echo $row['name']; ?> [<?php echo $row['regno']; ?>]</h6>
                           <p><span class="online_animation"></span> Online</p>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="sidebar_blog_2">
                  <h4>General</h4>
                  <ul class="list-unstyled components">
				  <li><a href="stu_home.php"><i class="fa fa-dashboard yellow_color"></i> <span>Dashboard</span></a></li>
                     <!--<li class="active">
                        <a href="#dashboard" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-dashboard yellow_color"></i> <span>Dashboard</span></a>
                        <ul class="collapse list-unstyled" id="dashboard">
                           <li>
                              <a href="dashboard.html">> <span>Default Dashboard</span></a>                           </li>
                           <li>
                              <a href="dashboard_2.html">> <span>Dashboard style 2</span></a>                           </li>
                        </ul>
                     </li>-->
                     <li><a href="report.php"><i class="fa fa-table purple_color2"></i> <span>Report</span></a></li>
                     <li><a href="logout.php"><i class="fa fa-briefcase blue1_color"></i> <span>Logout</span></a></li>
                     <!--<li><a href="tables.html"><i class="fa fa-table purple_color2"></i> <span>Tables</span></a></li>
                     <li>
                        <a href="#apps" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-object-group blue2_color"></i> <span>Apps</span></a>
                        <ul class="collapse list-unstyled" id="apps">
                           <li><a href="email.html">> <span>Email</span></a></li>
                           <li><a href="calendar.html">> <span>Calendar</span></a></li>
                           <li><a href="media_gallery.html">> <span>Media Gallery</span></a></li>
                        </ul>
                     </li>
                     <li><a href="price.html"><i class="fa fa-briefcase blue1_color"></i> <span>Pricing Tables</span></a></li>
                     <li>
                        <a href="contact.html">
                        <i class="fa fa-paper-plane red_color"></i> <span>Contact</span></a>
                     </li>
                     <li class="active">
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
                              <h2>Report</h2>
                           </div>
                        </div>
                     </div>
                   <div class="row">
                    <div class="col-md-12">
                           <div class="white_shd full margin_bottom_30">
                              <div class="full graph_head">
                                 <div class="heading1 margin_0">
                                    <h2>Test Marks</h2>
                                 </div>
                              </div>
                              <div class="table_section padding_infor_info">
                                 <div class="table-responsive-sm">
								  <?php
									   
									   $qs=mysqli_query($connect,"select * from vir_result where regno='$uname'");
									   $ns=mysqli_num_rows($qs);
									   
									   if($ns>0)
									   {
									   ?>
                                    <table class="table">
                                       <thead>
                                          <tr>
                                             <th>#</th>
                                             <th>Test</th>
                                             <th>Date</th>
                                             <th>Program Mark</th>
                                             <th>No. of Programs</th>
                                             <th>Test Mark</th>
                                             <th>Percentage (%)</th>
                                          </tr>
                                       </thead>
                                       <tbody>
									  	<?php
										$i=0;
										while($rs=mysqli_fetch_array($qs))
										{
										$i++;
										$tid=$rs['tid'];
										$qs2=mysqli_query($connect,"select * from vir_test where id=$tid");
										$rs2=mysqli_fetch_array($qs2);
										
										$tt=$rs2['mark']*$rs2['num_ques'];
										?>
                                          <tr>
                                             <td><?php echo $i; ?></td>
                                             <td><?php echo $rs['language']; ?></td>
                                             <td><?php echo $rs['rdate']; ?></td>
                                             <td><?php echo $rs2['mark']; ?></td>
											 <td><?php echo $rs2['num_ques']; ?></td>
                                             <td><?php echo $rs['test_mark']." / ".$tt; ?></td>
                                             <td><?php echo $rs['percent']; ?></td>
                                           
                                          </tr>
										 <?php
										 }
										 ?>
                                       </tbody>
                                    </table>
									<?php
									}
									else
									{
									echo "No Result";
									}
									?>
                                 </div>
                              </div>
                           </div>
                        </div>
                     <!-- graph -->
                     
                     <!-- end graph -->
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