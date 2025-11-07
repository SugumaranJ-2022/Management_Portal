<?php
session_start();
include("dbconnect.php");
extract($_REQUEST);
$uname=$_SESSION['uname'];
$current="";
$answer="";

$qry=mysqli_query($connect,"select * from vir_student where regno='$uname'");
$row=mysqli_fetch_array($qry);
$dept=$row['department'];

if(!empty($_POST))
{
	$current=$_POST['cppcode'];
	$file="helloc.c";
	file_put_contents($file, $current);
	
	putenv("PATH=C:\Program Files (x86)\Dev-Cpp\MinGW64\bin");
	
	



	shell_exec("g++ helloc.c -o helloc.exe");//compile
	
	
	$answer=shell_exec("helloc.exe");
	
	$runcmd = "./a.out > output.txt";
$process_stdin = popen($runcmd, 'w');
fwrite($process_stdin, "text to send to process");
pclose($process_stdin);

}
/////////////////
if($fid!="")
{
	
	$fq=mysqli_query($connect,"select * from vir_program where regno='$uname' && id=$fid");
	$fr=mysqli_fetch_array($fq);
	$fn2=$fr['filename'];
	$ss=explode(".",$fn2);
	
	$cc="";
	if($fname=="")
	{
	$fname=$ss[0];
		$xn=file("program/$uname/$fn2");
		foreach($xn as $xnn)
		{
		$cc.=$xnn;
		}
		
		$cppcode=$cc;
	}
}
?>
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
<form method="post">
<table border="0">
<tr>
<td>
	<textarea name="cppcode" style="background:#FFFFFF;" placeholder="Enter C code" class="txtarea"><?php  echo $cppcode; ?></textarea>
	<br />
	<input type="text" name="fname" value="<?php echo $fname; ?>" required />.c
	<select name="labpgm">
	<option value="">-Lab Program-</option>
	<?php
	$i=0;
	$cq=mysqli_query($connect,"select * from vir_assign where dept='$dept' && language='C Program'");
	while($cr=mysqli_fetch_array($cq))
	{
	$i++;
	?>
	<option value="<?php echo $cr['id']; ?>"><?php echo "Program".$i; ?></option>
	<?php
	}
	?>
	</select>
	<input type="submit" name="btn2" value="Save" />
	<?php
	if(isset($btn2))
	{
	
	$fn=$fname.".c";
	$fp=fopen("program/$uname/$fn","w");
	fwrite($fp,$cppcode);
	
		/////////////////////
		$q4=mysqli_query($connect,"select * from vir_program where regno='$uname' && filename='$fn'");
		$n4=mysqli_num_rows($q4);
		if($n4==0)
		{
		$mq=mysqli_query($connect,"select max(id) from vir_program");
		$mr=mysqli_fetch_array($mq);
		$id=$mr['max(id)']+1;
		mysqli_query($connect,"insert into vir_program(id,regno,language,filename,lab_id) values($id,'$uname','C Program','$fn','$labpgm')");
		}
		else
		{
		mysqli_query($connect,"update vir_program set lab_id='$labpgm' where regno='$uname' && filename='$fn'");
		}
		////////////////////
	echo "File Saved";
	}
	?>
	<br />
	<br />
	<input type="submit" value="Save and Run" name="btn" />
</td>
<td>
	<?php
	
	if(isset($btn))
	{
		if($fname=="")
		{
		$fname="sample";
		}
	$fn=$fname.".c";
	$fp=fopen("program/$uname/$fn","w");
	fwrite($fp,$cppcode);
	/////////////////////
		$q4=mysqli_query($connect,"select * from vir_program where regno='$uname' && filename='$fn'");
		$n4=mysqli_num_rows($q4);
		if($n4==0)
		{
		$mq=mysqli_query($connect,"select max(id) from vir_program");
		$mr=mysqli_fetch_array($mq);
		$id=$mr['max(id)']+1;
		mysqli_query($connect,"insert into vir_program(id,regno,language,filename,lab_id) values($id,'$uname','C Program','$fn','$labpgm')");
		}
		else
		{
		mysqli_query($connect,"update vir_program set lab_id='$labpgm' where regno='$uname' && filename='$fn'");
		}
		////////////////////
	?>
	<textarea name="ccode2" style="background:#99CCFF" placeholder="See Result" class="txtarea"><?php  echo $answer; ?></textarea>
<?php
	}
	?>
</td>
</tr>
</table>
</form>
