<?php
include("protect.php");
include("dbconnect.php");
extract($_REQUEST);
$msg="";
$uname=$_SESSION['uname'];

$qry=mysqli_query($connect,"select * from vir_student where regno='$uname'");
$row=mysqli_fetch_array($qry);
$dept=$row['department'];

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
                                    <h2><?php echo $row['name']; ?> [<?php echo $row['department']; ?>: <?php echo $row['regno']; ?>]</h2>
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
												   <p class="overview"><b><?php echo $row['name']; ?></b>Student</p>
                                                   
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
                        <div class="col-md-6">
                           <div class="white_shd full margin_bottom_30">
                              <div class="full graph_head">
                                 <div class="heading1 margin_0">
                                    <h2>Progress Bar</h2>
                                 </div>
                              </div>
                              <div class="full progress_bar_inner">
                                 <div class="row">
                                    <div class="col-md-12">
                                       <div class="progress_bar">
                                          <!-- Skill Bars -->
										  <?php
										  $pq1=mysqli_query($connect,"select sum(percent),count(*) from vir_result where regno='$uname' && language='C Program'");
										  $pr1=mysqli_fetch_array($pq1);
										  if($pr1['sum(percent)']>0 && $pr1['count(*)']>0)
										  {
										  $per=$pr1['sum(percent)']/$pr1['count(*)'];
										  $per=round($per,2);
										  if($per>0)
										  {
										  ?>
                                          <span class="skill" style="width:<?php echo $per; ?>%;">C <span class="info_valume"><?php echo $per; ?>%</span></span>                  
                                          <div class="progress skill-bar ">
                                             <div class="progress-bar progress-bar-animated progress-bar-striped" role="progressbar" aria-valuenow="<?php echo $per; ?>" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo $per; ?>%;">
                                             </div>
                                          </div>
										  <?php
										  }
										  }
										  $pq1=mysqli_query($connect,"select sum(percent),count(*) from vir_result where regno='$uname' && language='CPP'");
										  $pr1=mysqli_fetch_array($pq1);
										  if($pr1['sum(percent)']>0 && $pr1['count(*)']>0)
										  {
										  $per=$pr1['sum(percent)']/$pr1['count(*)'];
										  $per=round($per,2);
										  if($per>0)
										  {
										  ?>
                                          <span class="skill" style="width:<?php echo $per; ?>%;">CPP <span class="info_valume"><?php echo $per; ?>%</span></span>   
                                          <div class="progress skill-bar">
                                             <div class="progress-bar progress-bar-animated progress-bar-striped" role="progressbar" aria-valuenow="<?php echo $per; ?>" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo $per; ?>%;">
                                             </div>
                                          </div>
										  <?php
										  }
										  }
										  $pq1=mysqli_query($connect,"select sum(percent),count(*) from vir_result where regno='$uname' && language='Java'");
										  $pr1=mysqli_fetch_array($pq1);
										  if($pr1['sum(percent)']>0 && $pr1['count(*)']>0)
										  {
										  $per=$pr1['sum(percent)']/$pr1['count(*)'];
										  $per=round($per,2);
										  if($per>0)
										  {
										  ?>
                                          <span class="skill" style="width:<?php echo $per; ?>%;">Java <span class="info_valume"><?php echo $per; ?>%</span></span>
                                          <div class="progress skill-bar">
                                             <div class="progress-bar progress-bar-animated progress-bar-striped" role="progressbar" aria-valuenow="<?php echo $per; ?>" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo $per; ?>%;">
                                             </div>
                                          </div>
										  <?php
										  }
										  }
										  $pq1=mysqli_query($connect,"select sum(percent),count(*) from vir_result where regno='$uname' && language='PHP'");
										  $pr1=mysqli_fetch_array($pq1);
										  if($pr1['sum(percent)']>0 && $pr1['count(*)']>0)
										  {
										  $per=$pr1['sum(percent)']/$pr1['count(*)'];
										  $per=round($per,2);
										  if($per>0)
										  {
										  ?>
                                          <span class="skill" style="width:<?php echo $per; ?>%;">PHP <span class="info_valume"><?php echo $per; ?>%</span></span>
                                          <div class="progress skill-bar">
                                             <div class="progress-bar progress-bar-animated progress-bar-striped" role="progressbar" aria-valuenow="<?php echo $per; ?>" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo $per; ?>%;">
                                             </div>
                                          </div>
										  <?php
										  }
										  }
										  ?>
                                          <!--<span class="skill" style="width:48%;">Other <span class="info_valume">48%</span></span>
                                          <div class="progress skill-bar">
                                             <div class="progress-bar progress-bar-animated progress-bar-striped" role="progressbar" aria-valuenow="48" aria-valuemin="0" aria-valuemax="100" style="width: 48%;">
                                             </div>
                                          </div>-->
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <!-- end progress bar -->
                     </div>
                     <div class="row column4 graph">
                        <div class="col-md-6 margin_bottom_30">
                           <div class="dash_blog">
                              <div class="dash_blog_inner">
                                 <div class="dash_head">
                                    <h3><span><i class="fa fa-calendar"></i> Lab Time</span><span class="plus_green_bt"><a href="#">+</a></span></h3>
                                 </div>
                                 <div class="list_cont">
                                    <p>Day & Periods </p>
                                 </div>
                                 <div class="task_list_main">
                                    <ul class="task_list">
                                      <form name="form1" class="contact-form" method="post">
					<div class="row">
							<div class="col-lg-1">
							</div>
							
							<div class="col-lg-3">
							
							<select class="form-control" name="language2">
							<option value="">-All-</option>
							<option <?php if($language2=="C Program") echo "selected"; ?>>C Program</option>
							<option <?php if($language2=="CPP") echo "selected"; ?>>CPP</option>
							<option <?php if($language2=="Java") echo "selected"; ?>>Java</option>
							<option <?php if($language2=="PHP") echo "selected"; ?>>PHP</option>
							</select>

							</div>
							<div class="col-lg-3">
							<button class="btn btn-primary btn-round mb-30" type="submit" name="btn2">Go</button>
							</div>
						</div>
							</form>
							<?php
							if(isset($btn2))
							{
								
								if($language2!="")
								{
									
									$q.=" && language='$language2'";
									 
								}
							$qry1=mysqli_query($connect,"select * from vir_time where dept='$dept' $q");
							$num1=mysqli_num_rows($qry1);
							if($num1>0)
							{
							while($row1=mysqli_fetch_array($qry1))
							{
							$lg=$row1['language'];
								if($lg=="CPP")
								{
								$a="2";
								}
								else if($lg=="Java")
								{
								$a="3";
								}
								else if($lg=="PHP")
								{
								$a="4";
								}
								else
								{
								$a="1";
								}
								
								$dy=date("l");
								$ch1=mktime(date('H')+5,date('i')+30,date('s'));
								//$rtime=date('h:i:s A',$ch1);
								$rh=date('H',$ch1);
								$rm=date('i',$ch1);
								$s1="";
												$fh=$row1['from_hour'];
												$fm=$row1['from_min'];
												$th=$row1['to_hour'];
												$tm=$row1['to_min'];
												
												if($rh==$fh)
												{
													if($rh==$th)
													{
														if($rm<=$tm)
														{
														$s1="1";
														}
													}
													else if($rm>=$fm && $rm<60)
													{
													
													$s1="1";
													}
												}
												else if($rh>=$fh && $rh<$th)
												{
												$s1="1";
												}
												else if($rh==$th)
												{
													if($rm<=$tm)
													{
													$s1="1";
													}
												}
												else
												{
												$s1="";
												}
							?>	
                                       <li>
									  
										  
                                          <span class="name_user"><?php echo $row1['language']; ?></span>
                                          <span class="msg_user"><?php echo " - ".$row1['day1']; ?></span>
										  <span class="msg_user"><?php
							echo " - ".$row1['from_hour'].":".$row1['from_min']." to ".$row1['to_hour'].":".$row1['to_min'];
							
							?></span>
                                         <span class="msg_user">
										 <?php
										 //echo '<a href="lab.php?lab='.$a.'&rid='.$row['id'].'">Attend Lab</a>';
										
							if($s1=="1" && $dy==$row1['day1'])
								{
								echo '<a href="lab.php?lab='.$a.'&rid='.$row1['id'].'">Attend Lab</a>';
								}
								else
								{
								
								}
							?>
                                          </span>
                                       </li>
                                    <?php
									}
								}
								else
								{
								echo "Empty Result!!";
								}
							}
							?>
                                    </ul>
									
									<p>&nbsp;</p>
									<h3>Lab Attend Status</h3>
									<?php
									$score=0;
									$score2=0;
									$score3=0;
									$score4=0;
									//////////////////////////////////////
									$qb=mysqli_query($connect,"select * from vir_assign where language='C Program' && dept='$dept'");
									$nb=mysqli_num_rows($qb);
									$rb=mysqli_fetch_array($qb);
									
									$qc=mysqli_query($connect,"select * from vir_program where language='C Program' && regno='$uname' && lab_id>0");
									$nc=mysqli_num_rows($qc);
									if($nc>0)
									{
									$x=0;
										while($rc=mysqli_fetch_array($qc))
										{
											if($rc['verify_st']=="1")
											{
											$x++;
											}
										}
									}
									if($x>0)
									{
										$sc1=($x/$nb)*100;
										$score=round($sc1,2);
									}
									
									//////////////////////
									$qb2=mysqli_query($connect,"select * from vir_assign where language='CPP' && dept='$dept'");
									$nb2=mysqli_num_rows($qb2);
									$rb2=mysqli_fetch_array($qb2);
									
									$qc2=mysqli_query($connect,"select * from vir_program where language='CPP' && regno='$uname' && lab_id>0");
									$nc2=mysqli_num_rows($qc2);
									if($nc2>0)
									{
									$x=0;
										while($rc2=mysqli_fetch_array($qc2))
										{
											if($rc2['verify_st']=="1")
											{
											$x++;
											}
										}
									}
									if($x>0)
									{
										$sc1=($x/$nb2)*100;
										$score2=round($sc1,2);
									}
									
									//////////////////////
									$qb3=mysqli_query($connect,"select * from vir_assign where language='Java' && dept='$dept'");
									$nb3=mysqli_num_rows($qb3);
									$rb3=mysqli_fetch_array($qb3);
									
									$qc3=mysqli_query($connect,"select * from vir_program where language='Java' && regno='$uname' && lab_id>0 ");
									$nc3=mysqli_num_rows($qc3);
									if($nc3>0)
									{
									$x=0;
										while($rc3=mysqli_fetch_array($qc3))
										{
											if($rc3['verify_st']=="1")
											{
											$x++;
											}
										}
									}
									if($x>0)
									{
										$sc1=($x/$nb3)*100;
										$score3=round($sc1,2);
									}
									
									//////////////////////
									$qb4=mysqli_query($connect,"select * from vir_assign where language='PHP' && dept='$dept'");
									$nb4=mysqli_num_rows($qb4);
									$rb4=mysqli_fetch_array($qb4);
									
									$qc4=mysqli_query($connect,"select * from vir_program where language='PHP' && regno='$uname' && lab_id>0");
									$nc4=mysqli_num_rows($qc4);
									if($nc4>0)
									{
									$x=0;
										while($rc4=mysqli_fetch_array($qc4))
										{
											if($rc4['verify_st']=="1")
											{
											$x++;
											}
										}
									}
									if($x>0)
									{
										$sc1=($x/$nb4)*100;
										$score4=round($sc1,2);
									}
									
									//////////////////////
									
									?>
									<table class="table">
									<tr>
									<td>Language</td>
									<td>Total Programs</td>
									<td>Attend</td>
									<td>Percentage %</td>
									</tr>
									<tr>
									<td><?php echo "C Program"; ?></td>
									<td><?php echo $nb; ?></td>
									<td><?php echo $nc; ?></td>
									<td><?php echo $score; ?></td>
									</tr>
									<tr>
									<td><?php echo "CPP"; ?></td>
									<td><?php echo $nb2; ?></td>
									<td><?php echo $nc2; ?></td>
									<td><?php echo $score2; ?></td>
									</tr>
									<tr>
									<td><?php echo "Java"; ?></td>
									<td><?php echo $nb3; ?></td>
									<td><?php echo $nc3; ?></td>
									<td><?php echo $score3; ?></td>
									</tr>
									<tr>
									<td><?php echo "PHP"; ?></td>
									<td><?php echo $nb4; ?></td>
									<td><?php echo $nc4; ?></td>
									<td><?php echo $score4; ?></td>
									</tr>
									</table>
									
                                 </div>
                                <!-- <div class="read_more">
                                    <div class="center"><a class="main_bt read_bt" href="#">Read More</a></div>
                                 </div>-->
                              </div>
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="dash_blog">
                              <div class="dash_blog_inner">
                                 <div class="dash_head">
                                    <h3><span><i class="fa fa-comments-o"></i> Test</span><span class="plus_green_bt"><a href="#">+</a></span></h3>
                                 </div>
                                 <div class="list_cont">
                                    <p>Information</p>
                                 </div>
                                 <div class="msg_list_main">
                                    <ul class="msg_list">
                                      	<?php
							
							$qry2=mysqli_query($connect,"select * from vir_test where dept='$dept' order by id desc");
							$num2=mysqli_num_rows($qry2);
							if($num2>0)
							{
							while($row2=mysqli_fetch_array($qry2))
							{
							?>	
                                       <li>
									  
										  <span>
                                          <span class="name_user"><?php echo $row2['language']; ?></span>
                                          <span class="msg_user"><?php echo "Time Duration: ".$row2['time_min']." minutes"; 
							echo "<br>No. of Questions: ".$row2['num_ques'];
							echo "<br>Each Question Mark: ".$row2['mark']; 
							
								
							
							?></span>
										  <span class="msg_user"><?php echo $row2['rdate']; ?></span>
                                         <span class="time_ago">
										 <?php
										 $st=0;
										 if($rdate==$row2['rdate'])
										 {
										 	$tid=$row2['id'];
										 	$qry23=mysqli_query($connect,"select * from vir_result where tid=$tid && regno='$uname'");
											$num23=mysqli_num_rows($qry23);
											if($num23>0)
											{
											$row23=mysqli_fetch_array($qry23);
											$st=$row23['test_st'];
											}
							
												if($st==0)
												{
													if($row2['language']=="C Program")
													{
														if($score>70)
														{
														?> <a href="lab_test.php?tid=<?php echo $row2['id']; ?>">Attend Test</a><?php
														}
														else
														{
														echo "Test - Not Eligible";
														}
													}
													else if($row2['language']=="CPP")
													{
														if($score2>70)
														{
														?> <a href="lab_test.php?tid=<?php echo $row2['id']; ?>">Attend Test</a><?php
														}
														else
														{
														echo "Test - Not Eligible";
														}
													}
													else if($row2['language']=="Java")
													{
														if($score3>70)
														{
														?> <a href="lab_test.php?tid=<?php echo $row2['id']; ?>">Attend Test</a><?php
														}
														else
														{
														echo "Test - Not Eligible";
														}
													}
													else if($row2['language']=="PHP")
													{
														if($score4>70)
														{
														?> <a href="lab_test.php?tid=<?php echo $row2['id']; ?>">Attend Test</a><?php
														}
														else
														{
														echo "Test - Not Eligible";
														}
													}
										 ?>
										
										 <?php
										 		}
										 }
										 ?>
										 </span>
                                       </li>
                                    <?php
									}
								}
								else
								{
								echo "No Test!!";
								}
							
							?>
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