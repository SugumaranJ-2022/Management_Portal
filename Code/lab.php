<?php
include("protect.php");
include("dbconnect.php");
extract($_REQUEST);
$msg="";
$uname=$_SESSION['uname'];

$qry=mysqli_query($connect,"select * from vir_student where regno='$uname'");
$row=mysqli_fetch_array($qry);
$dept=$row['department'];

/////////////////////////////////////////
$qry2=mysqli_query($connect,"select * from vir_time where id=$rid");
$row2=mysqli_fetch_array($qry2);


$dy=date("l");
$ch1=mktime(date('H')+5,date('i')+30,date('s'));
$rh=date('H',$ch1);
$rm=date('i',$ch1);
$s1="";
$fh=$row2['from_hour'];
$fm=$row2['from_min'];
$th=$row2['to_hour'];
$tm=$row2['to_min'];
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
if($s1=="1" && $dy==$row2['day1'])
{
echo "";
}
else
{
?>
<script language="javascript">
window.location.href="stu_home.php";
</script>
<?php
}
///////////////////////////////

$rdate=date("d-m-Y");
$dy=date("l");
$ch1=mktime(date('H')+5,date('i')+30,date('s'));
$rh=date('H',$ch1);
$rm=date('i',$ch1);
$rtime="$rh:$rm";
$mon=date("m");
$yr=date("Y");

$lbq1=mysqli_query($connect,"select * from vir_attendance where regno='$uname' && rdate='$rdate' && time_id='$rid'");
$lbn1=mysqli_num_rows($lbq1);
echo "cccc";
echo $lbn1;
if($lbn1==0)
{
$mq=mysqli_query($connect,"select max(id) from vir_attendance");
$mr=mysqli_fetch_array($mq);
$id=$mr['max(id)']+1;

$ins=mysqli_query($connect,"insert into vir_attendance(id,dept,regno,time_id,rdate,rtime,rtime2,seconds,month,year) values($id,'$dept','$uname','$rid','$rdate','$rtime','','0','$mon','$yr')");

}



//////////////////////////////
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
                     <li>
                        <a href="#element" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-diamond purple_color"></i> <span>Files</span></a>
                        <ul class="collapse list-unstyled" id="element">
						
						<?php
									if($lab=="1")
									{
									$lang="C Program";
									}
									else if($lab=="2")
									{
									$lang="CPP";
									}
									else if($lab=="3")
									{
									$lang="Java";
									}
									else if($lab=="4")
									{
									$lang="PHP";
									}
									
									$fq=mysqli_query($connect,"select * from vir_program where regno='$uname' && language='$lang'");
								while($fr=mysqli_fetch_array($fq))
								{
								
								?>
								
								<li><a href="lab.php?lab=<?php echo $lab; ?>&fid=<?php echo $fr['id']; ?>&rid=<?php echo $rid; ?>">> <span><?php echo $fr['filename']; ?></span></a></li>
								
								<?php
								}
									?>
                          
                        </ul>
                     </li>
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
                        
                        <!-- end testimonial -->
                        <!-- progress bar -->
                        
                        <!-- end progress bar -->
                     </div>
                     <div class="row column4 graph">
                        <div class="col-md-12 margin_bottom_30">
                           <div class="dash_blog">
                              <div class="dash_blog_inner">
                                 <div class="dash_head">
								 
								 <iframe src="store_att.php?rid=<?php echo $rid; ?>" width="5" height="5" frameborder="0"></iframe>
								 
								 
                                    <h3><span><i class="fa fa-calendar"></i> <?php
									if($lab=="1")
									{
									echo "C Program";
									$lang="C Program";
									}
									else if($lab=="2")
									{
									echo "CPP";
									$lang="CPP";
									}
									else if($lab=="3")
									{
									echo "Java";
									$lang="Java";
									}
									else if($lab=="4")
									{
									echo "PHP";
									$lang="PHP";
									}
									?>  Lab </span><span class="plus_green_bt"><a href="#">+</a></span></h3>
                                 </div>
                                 <div class="list_cont">
                                    <p><?php echo "Lab Time: ".$row2['from_hour'].":".$row2['from_min']." to ".$row2['to_hour'].":".$row2['to_min']; ?></p>
                                 </div>
                                 <div class="task_list_main">
                                    <ul class="task_list">
                                      <?php
									  
								if($lab=="1")
								{
								?><iframe src="cmd.php?fid=<?php echo $fid; ?>&rid=<?php echo $rid; ?>" width="100%" height="700" frameborder="0"></iframe><?php
								}
								else if($lab=="2")
								{
								?><iframe src="cmdcpp.php?fid=<?php echo $fid; ?>&rid=<?php echo $rid; ?>" width="100%" height="700" frameborder="0"></iframe><?php
								}
								else if($lab=="3")
								{
								?><iframe src="cmdjava.php?fid=<?php echo $fid; ?>&rid=<?php echo $rid; ?>" width="100%" height="700" frameborder="0"></iframe><?php
								}
								else if($lab=="4")
								{
									
								?><iframe src="cmdphp.php?fid=<?php echo $fid; ?>&rid=<?php echo $rid; ?>" width="100%" height="700" frameborder="0"></iframe><?php
								}
								?>
                                    </ul>
									
									
									
									<?php
///////////////
	$qry2=mysqli_query($connect,"select * from vir_assign where dept='$dept' && language='$lang'");
?>
<p>&nbsp;</p>
<h3>Lab Program</h3>
<table class="table" border="1" width="70%" cellpadding="5" cellspacing="0">
	<tr>
	<td>Program</td>
	<td>Question</td>
	<td>Attend</td>
	<td>Status</td>
	</tr>
	<?php
	$i=0;
	while($row2=mysqli_fetch_array($qry2))
	{
	$i++;
	$qq=mysqli_query($connect,"select * from vir_question where id=".$row2['qid']."");
	$rr=mysqli_fetch_array($qq);
	?>
	<tr>
	<td><?php echo $i; ?></td>
	<td><?php echo $rr['question']; ?></td>
	<td><?php 
	$q4=mysqli_query($connect,"select * from vir_program where lab_id='".$row2['id']."' && regno='$uname' ");
	$n4=mysqli_num_rows($q4);
		if($n4>0)
		{
		$r4=mysqli_fetch_array($q4);
	echo '<a href="lab.php?lab='.$lab.'&fid='.$r4['id'].'&rid='.$rid.'">Attend</a>'; 
		}
		else
		{
		echo '-';
		}
	
	?></td>
	<td><?php
	$q41=mysqli_query($connect,"select * from vir_program where lab_id='".$row2['id']."' && regno='$uname' ");
	$n41=mysqli_num_rows($q41);
		if($n41>0)
		{
		$r41=mysqli_fetch_array($q41);
			if($r41['verify_st']=="1")
			{
			echo "Verified";
			}
			else
			{
			echo "Not Verified";
			}
	
		}
	?></td>
	</tr>
	<?php
	}
	?>
	</table>
                                 </div>
                                <!-- <div class="read_more">
                                    <div class="center"><a class="main_bt read_bt" href="#">Read More</a></div>
                                 </div>-->
                              </div>
                           </div>
                        </div>
                        <!--<div class="col-md-6">
                           
                        </div>-->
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