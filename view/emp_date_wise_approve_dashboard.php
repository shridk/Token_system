<?php include("../model/Model.php"); ?>
<html>
<body>
<table id="tblDisplay" width="750">
<tr><th width="10"></th><th style="background-color:#FFC993;">Employee Name</th><th style="background-color:#FFC993;" width="">Timesheet Entry Date</th><th width="" style="background-color:#FFC993;">Total Time Required (Hrs)</th></tr>

<?php

$id  = $_GET['id'];
$id1 = $_GET['id1'];
$id2 = $_GET['id2'];
$id3 = $_GET['id3'];
  $count = 0;


if($id2 == 'all' && $id3 == 'all')
{
if($_SESSION['user_role'] == 'Admin')
{

  $sq1 = mysql_query("select * from daily_timesheet_entry where date between '".$id."' and '".$id1."' order by date desc");
	while($r1 = mysql_fetch_assoc($sq1))
	{
	$emp_no='';
    $sq2 = mysql_query("select * from login where role='Manager' and emp_no='$r1[emp_id]'");
	while($r2 = mysql_fetch_assoc($sq2))
	{
	$emp_no=$r2['emp_no'];

	$sq5 = mysql_query("select * from emp where emp_no='$emp_no' and status<>'disabled'");
	while($r5 = mysql_fetch_assoc($sq5))
	{	

		  echo '<tr onclick="toggle(this)">'.'<td width="10" border="1">'.'<input type="radio" value='.$r1['timesheet_id'].' name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'<td width="300" style="background-color:#FADED1">'.$r5['emp_name'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['date'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['total_time_reqd'].'</td>'.'</tr>';

            $count = $count + 1;
     }
	}
	}
	
	if($count == 1)
    {
     echo '<tr style="display:none">'.'<td>'.'<input type="radio" value="0" name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'</tr>';
    }

}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if($_SESSION['user_role'] == 'Manager')
{   
   
   $sq1 = mysql_query("select * from daily_timesheet_entry where date between '".$id."' and '".$id1."' order by date desc");
	while($r1 = mysql_fetch_assoc($sq1))
	{
	$emp_no='';
    $sq2 = mysql_query("select * from login where role='Department head' and emp_no='$r1[emp_id]'");
	while($r2 = mysql_fetch_assoc($sq2))
	{
	$emp_no=$r2['emp_no'];

	$sq5 = mysql_query("select * from emp where emp_no='$emp_no' and status<>'disabled'");
	while($r5 = mysql_fetch_assoc($sq5))
	{	

		  echo '<tr onclick="toggle(this)">'.'<td width="10" border="1">'.'<input type="radio" value='.$r1['timesheet_id'].' name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'<td width="300" style="background-color:#FADED1">'.$r5['emp_name'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['date'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['total_time_reqd'].'</td>'.'</tr>';

            $count = $count + 1;
     }
	}
}	  

if($count == 1)
  {
     echo '<tr style="display:none">'.'<td>'.'<input type="radio" value="0" name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'</tr>';
  }
}
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
/*else if($_SESSION['user_role'] == 'Department head')
{   
  
	$emp_no='';
    $sq1 = mysql_query("select * from daily_timesheet_entry where date between '".$id."' and '".$id1."' order by date desc");
	while($r1 = mysql_fetch_assoc($sq1))
	{
	
    $sq2 = mysql_query("select * from login where role='Employee' and emp_no='$r1[emp_id]'");
	while($r2 = mysql_fetch_assoc($sq2))
	{
	$emp_no=$r2['emp_no'];
 
	$sq5 = mysql_query("select * from emp where emp_no='$emp_no' and dept_no='$r1[dept_no]'");
	while($r5 = mysql_fetch_assoc($sq5))
	{	    
		  echo '<tr onclick="toggle(this)">'.'<td width="10" border="1">'.'<input type="radio" value='.$r1['timesheet_id'].' name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'<td width="300" style="background-color:#FADED1">'.$r5['emp_name'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['date'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['total_time_reqd'].'</td>'.'</tr>';

            $count = $count + 1;
     }
     }
	}	  
	
 

if($count == 1)
  {
     echo '<tr style="display:none">'.'<td>'.'<input type="radio" value="0" name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'</tr>';

  }
}*/

else if($_SESSION['user_role'] == 'Department head')
{   
  
  $emp_no='';
  $arr_dept = array();
 // echo $_SESSION['emp_number'];
  $sq_dept = mysql_query("select * from dept where hod='$_SESSION[emp_number]'");
  $r = mysql_num_rows($sq_dept);

   while($r_dept = mysql_fetch_assoc($sq_dept))
    {
	 //  echo $r_dept['dept_no'];
       array_push($arr_dept, $r_dept['dept_no']); 
    }
	$len = sizeof($arr_dept);
	//echo $len;
	
  $sq1 = mysql_query("select * from daily_timesheet_entry where  date between '".$id."' and '".$id1."' order by date desc");
  while($r1 = mysql_fetch_assoc($sq1))
	{
	
    $sq2 = mysql_query("select * from login where role='Employee' and emp_no='$r1[emp_id]'");
	while($r2 = mysql_fetch_assoc($sq2))
	{
	$emp_no=$r2['emp_no'];
 
    
	for($i=0;$i<$len;$i++)
	{
	//echo $arr_dept[$i];
	//echo $emp_no;
	//$sq5 = mysql_query("select * from emp where emp_no='$emp_no' and dept_no='$r1[dept_no]'");
	$sq5 = mysql_query("select * from emp where emp_no='$emp_no' and dept_no='$arr_dept[$i]' and status<>'disabled'");
	while($r5 = mysql_fetch_assoc($sq5))
	{	    
		  echo '<tr onclick="toggle(this)">'.'<td width="10" border="1">'.'<input type="radio" value='.$r1['timesheet_id'].' name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'<td width="300" style="background-color:#FADED1">'.$r5['emp_name'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['date'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['total_time_reqd'].'</td>'.'</tr>';

            $count = $count + 1;
     }
	 }
	 
     }
	}	  
	
 

if($count == 1)
  {
     echo '<tr style="display:none">'.'<td>'.'<input type="radio" value="0" name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'</tr>';

  }
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
else if($_SESSION['user_role'] == 'Employee')
{

    $sq1 = mysql_query("select * from daily_timesheet_entry where date between '".$id."' and '".$id1."' and emp_id='$_SESSION[emp_number]' order by date desc");
	while($r1 = mysql_fetch_assoc($sq1))
	{
	$sq5 = mysql_query("select * from emp where emp_no='$r1[emp_id]'");
	while($r5 = mysql_fetch_assoc($sq5))
	{	

		  echo '<tr onclick="toggle(this)">'.'<td width="10" border="1">'.'<input type="radio" value='.$r1['timesheet_id'].' name="rdb_emp_no" id="rdb_emp_no" style="display:none" />'.'</td>'.'<td width="300" style="background-color:#FADED1">'.$r5['emp_name'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['date'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['total_time_reqd'].'</td>'.'</tr>';

            $count = $count + 1;
     }
	}	  
	
	if($count == 1)
    {
     echo '<tr style="display:none">'.'<td>'.'<input type="radio" value="0" name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'</tr>';
    }
}
}

////////////////////////////////////////End of main if//////////////////////////////////////////////////////////////////

if($id2 != 'all' && $id3 == 'all')
{
if($_SESSION['user_role'] == 'Admin')
{

  $sq1 = mysql_query("select * from daily_timesheet_entry where date between '".$id."' and '".$id1."' and emp_id='$id2' order by date desc");
	while($r1 = mysql_fetch_assoc($sq1))
	{
	$emp_no='';
    $sq2 = mysql_query("select * from login where role='Manager' and emp_no='$r1[emp_id]'");
	while($r2 = mysql_fetch_assoc($sq2))
	{
	$emp_no=$r2['emp_no'];

	$sq5 = mysql_query("select * from emp where emp_no='$emp_no' and status<>'disabled'");
	while($r5 = mysql_fetch_assoc($sq5))
	{	

		  echo '<tr onclick="toggle(this)">'.'<td width="10" border="1">'.'<input type="radio" value='.$r1['timesheet_id'].' name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'<td width="300" style="background-color:#FADED1">'.$r5['emp_name'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['date'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['total_time_reqd'].'</td>'.'</tr>';

            $count = $count + 1;
     }
	}
	}
	
	if($count == 1)
    {
     echo '<tr style="display:none">'.'<td>'.'<input type="radio" value="0" name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'</tr>';
    }

}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if($_SESSION['user_role'] == 'Manager')
{   
   
   $sq1 = mysql_query("select * from daily_timesheet_entry where date between '".$id."' and '".$id1."' and emp_id='$id2' order by date desc");
	while($r1 = mysql_fetch_assoc($sq1))
	{
	$emp_no='';
    $sq2 = mysql_query("select * from login where role='Department head' and emp_no='$r1[emp_id]'");
	while($r2 = mysql_fetch_assoc($sq2))
	{
	$emp_no=$r2['emp_no'];

	$sq5 = mysql_query("select * from emp where emp_no='$emp_no' and status<>'disabled'");
	while($r5 = mysql_fetch_assoc($sq5))
	{	

		  echo '<tr onclick="toggle(this)">'.'<td width="10" border="1">'.'<input type="radio" value='.$r1['timesheet_id'].' name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'<td width="300" style="background-color:#FADED1">'.$r5['emp_name'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['date'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['total_time_reqd'].'</td>'.'</tr>';

            $count = $count + 1;
     }
	}
}	  

if($count == 1)
  {
     echo '<tr style="display:none">'.'<td>'.'<input type="radio" value="0" name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'</tr>';
  }
}
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
/*else if($_SESSION['user_role'] == 'Department head')
{   
  
	$emp_no='';
    $sq1 = mysql_query("select * from daily_timesheet_entry where date between '".$id."' and '".$id1."' and emp_id='$id2' order by date desc");
	while($r1 = mysql_fetch_assoc($sq1))
	{
	
    $sq2 = mysql_query("select * from login where role='Employee' and emp_no='$r1[emp_id]'");
	while($r2 = mysql_fetch_assoc($sq2))
	{
	$emp_no=$r2['emp_no'];
 
	$sq5 = mysql_query("select * from emp where emp_no='$emp_no' and dept_no='$r1[dept_no]'");
	while($r5 = mysql_fetch_assoc($sq5))
	{	    
		  echo '<tr onclick="toggle(this)">'.'<td width="10" border="1">'.'<input type="radio" value='.$r1['timesheet_id'].' name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'<td width="300" style="background-color:#FADED1">'.$r5['emp_name'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['date'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['total_time_reqd'].'</td>'.'</tr>';

            $count = $count + 1;
     }
     }
	}	  
	
 

if($count == 1)
  {
     echo '<tr style="display:none">'.'<td>'.'<input type="radio" value="0" name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'</tr>';

  }
}*/

else if($_SESSION['user_role'] == 'Department head')
{   
  
  $emp_no='';
  $arr_dept = array();
 // echo $_SESSION['emp_number'];
  $sq_dept = mysql_query("select * from dept where hod='$_SESSION[emp_number]'");
  $r = mysql_num_rows($sq_dept);

   while($r_dept = mysql_fetch_assoc($sq_dept))
    {
	 //  echo $r_dept['dept_no'];
       array_push($arr_dept, $r_dept['dept_no']); 
    }
	$len = sizeof($arr_dept);
	//echo $len;
	
  $sq1 = mysql_query("select * from daily_timesheet_entry where  date between '".$id."' and '".$id1."' and emp_id='$id2' order by date desc");
  while($r1 = mysql_fetch_assoc($sq1))
	{
	
    $sq2 = mysql_query("select * from login where role='Employee' and emp_no='$r1[emp_id]'");
	while($r2 = mysql_fetch_assoc($sq2))
	{
	$emp_no=$r2['emp_no'];
 
    
	for($i=0;$i<$len;$i++)
	{
	//echo $arr_dept[$i];
	//echo $emp_no;
	//$sq5 = mysql_query("select * from emp where emp_no='$emp_no' and dept_no='$r1[dept_no]'");
	$sq5 = mysql_query("select * from emp where emp_no='$emp_no' and dept_no='$arr_dept[$i]' and status<>'disabled'");
	while($r5 = mysql_fetch_assoc($sq5))
	{	    
		  echo '<tr onclick="toggle(this)">'.'<td width="10" border="1">'.'<input type="radio" value='.$r1['timesheet_id'].' name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'<td width="300" style="background-color:#FADED1">'.$r5['emp_name'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['date'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['total_time_reqd'].'</td>'.'</tr>';

            $count = $count + 1;
     }
	 }
	 
     }
	}	  
	
 

if($count == 1)
  {
     echo '<tr style="display:none">'.'<td>'.'<input type="radio" value="0" name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'</tr>';

  }
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
else if($_SESSION['user_role'] == 'Employee')
{

    $sq1 = mysql_query("select * from daily_timesheet_entry where date between '".$id."' and '".$id1."' and emp_id='$id2' and emp_id='$_SESSION[emp_number]' order by date desc");
	while($r1 = mysql_fetch_assoc($sq1))
	{
	$sq5 = mysql_query("select * from emp where emp_no='$r1[emp_id]' and status<>'disabled'");
	while($r5 = mysql_fetch_assoc($sq5))
	{	

		  echo '<tr onclick="toggle(this)">'.'<td width="10" border="1">'.'<input type="radio" value='.$r1['timesheet_id'].' name="rdb_emp_no" id="rdb_emp_no" style="display:none" />'.'</td>'.'<td width="300" style="background-color:#FADED1">'.$r5['emp_name'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['date'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['total_time_reqd'].'</td>'.'</tr>';

            $count = $count + 1;
     }
	}	  
	
	if($count == 1)
    {
     echo '<tr style="display:none">'.'<td>'.'<input type="radio" value="0" name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'</tr>';
    }
}
}



///////////////////////////////////////End of first else if///////////////////////////////////////////////////////////////

if($id2 == 'all' && $id3 != 'all')
{
if($_SESSION['user_role'] == 'Admin')
{
if($id3=='completed')
{
  $sq1 = mysql_query("select * from daily_timesheet_entry where status='$id3' AND date between '".$id."' and '".$id1."' order by date desc");
	while($r1 = mysql_fetch_assoc($sq1))
	{
	$emp_no='';
    $sq2 = mysql_query("select * from login where role='Manager' and emp_no='$r1[emp_id]'");
	while($r2 = mysql_fetch_assoc($sq2))
	{
	$emp_no=$r2['emp_no'];

	$sq5 = mysql_query("select * from emp where emp_no='$emp_no' and status<>'disabled'");
	while($r5 = mysql_fetch_assoc($sq5))
	{	

		  echo '<tr onclick="toggle(this)">'.'<td width="10" border="1">'.'<input type="radio" value='.$r1['timesheet_id'].' name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'<td width="300" style="background-color:#FADED1">'.$r5['emp_name'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['date'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['total_time_reqd'].'</td>'.'</tr>';

            $count = $count + 1;
     }
	}
	}
	
	if($count == 1)
    {
     echo '<tr style="display:none">'.'<td>'.'<input type="radio" value="0" name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'</tr>';
    }
}
else
{
   $sq1 = mysql_query("select * from daily_timesheet_entry where status='$id3' AND date between '".$id."' and '".$id1."' order by date desc");
	while($r1 = mysql_fetch_assoc($sq1))
	{
	$emp_no='';
   // $sq2 = mysql_query("select * from login where role='Manager' and emp_no='$r1[emp_id]'");
	//while($r2 = mysql_fetch_assoc($sq2))
	//{
	$emp_no=$r1['emp_id'];

	$sq5 = mysql_query("select * from emp where emp_no='$emp_no' and status<>'disabled'");
	while($r5 = mysql_fetch_assoc($sq5))
	{	

		  echo '<tr onclick="toggle(this)">'.'<td width="10" border="1">'.'<input type="radio" value='.$r1['timesheet_id'].' name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'<td width="300" style="background-color:#FADED1">'.$r5['emp_name'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['date'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['total_time_reqd'].'</td>'.'</tr>';

            $count = $count + 1;
     }
	//}
	}
	
	if($count == 1)
    {
     echo '<tr style="display:none">'.'<td>'.'<input type="radio" value="0" name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'</tr>';
    }
}

}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if($_SESSION['user_role'] == 'Manager')
{   
   
   $sq1 = mysql_query("select * from daily_timesheet_entry where status='$id3' AND date between '".$id."' and '".$id1."' order by date desc");
	while($r1 = mysql_fetch_assoc($sq1))
	{
	$emp_no='';
    $sq2 = mysql_query("select * from login where role='Department head' and emp_no='$r1[emp_id]'");
	while($r2 = mysql_fetch_assoc($sq2))
	{
	$emp_no=$r2['emp_no'];

	$sq5 = mysql_query("select * from emp where emp_no='$emp_no' and status<>'disabled'");
	while($r5 = mysql_fetch_assoc($sq5))
	{	

		  echo '<tr onclick="toggle(this)">'.'<td width="10" border="1">'.'<input type="radio" value='.$r1['timesheet_id'].' name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'<td width="300" style="background-color:#FADED1">'.$r5['emp_name'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['date'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['total_time_reqd'].'</td>'.'</tr>';

            $count = $count + 1;
     }
	}
}	  

if($count == 1)
  {
     echo '<tr style="display:none">'.'<td>'.'<input type="radio" value="0" name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'</tr>';
  }
}
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
/*else if($_SESSION['user_role'] == 'Department head')
{   
  
	$emp_no='';
    $sq1 = mysql_query("select * from daily_timesheet_entry where status='$id3' AND date between '".$id."' and '".$id1."' order by date desc");
	while($r1 = mysql_fetch_assoc($sq1))
	{
	
    $sq2 = mysql_query("select * from login where role='Employee' and emp_no='$r1[emp_id]'");
	while($r2 = mysql_fetch_assoc($sq2))
	{
	$emp_no=$r2['emp_no'];
 
	$sq5 = mysql_query("select * from emp where emp_no='$emp_no' and dept_no='$r1[dept_no]'");
	while($r5 = mysql_fetch_assoc($sq5))
	{	    
		  echo '<tr onclick="toggle(this)">'.'<td width="10" border="1">'.'<input type="radio" value='.$r1['timesheet_id'].' name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'<td width="300" style="background-color:#FADED1">'.$r5['emp_name'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['date'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['total_time_reqd'].'</td>'.'</tr>';

            $count = $count + 1;
     }
     }
	}	  
	
 

if($count == 1)
  {
     echo '<tr style="display:none">'.'<td>'.'<input type="radio" value="0" name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'</tr>';

  }
}*/


else if($_SESSION['user_role'] == 'Department head')
{   
  
  $emp_no='';
  $arr_dept = array();
 // echo $_SESSION['emp_number'];
  $sq_dept = mysql_query("select * from dept where hod='$_SESSION[emp_number]'");
  $r = mysql_num_rows($sq_dept);

   while($r_dept = mysql_fetch_assoc($sq_dept))
    {
	 //  echo $r_dept['dept_no'];
       array_push($arr_dept, $r_dept['dept_no']); 
    }
	$len = sizeof($arr_dept);
	//echo $len;
	
  $sq1 = mysql_query("select * from daily_timesheet_entry where status='$id3' AND date between '".$id."' and '".$id1."' order by date desc");
  while($r1 = mysql_fetch_assoc($sq1))
	{
	
    $sq2 = mysql_query("select * from login where role='Employee' and emp_no='$r1[emp_id]'");
	while($r2 = mysql_fetch_assoc($sq2))
	{
	$emp_no=$r2['emp_no'];
 
    
	for($i=0;$i<$len;$i++)
	{
	//echo $arr_dept[$i];
	//echo $emp_no;
	//$sq5 = mysql_query("select * from emp where emp_no='$emp_no' and dept_no='$r1[dept_no]'");
	$sq5 = mysql_query("select * from emp where emp_no='$emp_no' and dept_no='$arr_dept[$i]' and status<>'disabled'");
	while($r5 = mysql_fetch_assoc($sq5))
	{	    
		  echo '<tr onclick="toggle(this)">'.'<td width="10" border="1">'.'<input type="radio" value='.$r1['timesheet_id'].' name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'<td width="300" style="background-color:#FADED1">'.$r5['emp_name'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['date'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['total_time_reqd'].'</td>'.'</tr>';

            $count = $count + 1;
     }
	 }
	 
     }
	}	  
	
 

if($count == 1)
  {
     echo '<tr style="display:none">'.'<td>'.'<input type="radio" value="0" name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'</tr>';

  }
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
else if($_SESSION['user_role'] == 'Employee')
{

    $sq1 = mysql_query("select * from daily_timesheet_entry where status='$id3' AND date between '".$id."' and '".$id1."' and emp_id='$_SESSION[emp_number]' order by date desc");
	while($r1 = mysql_fetch_assoc($sq1))
	{
	$sq5 = mysql_query("select * from emp where emp_no='$r1[emp_id]' and status<>'disabled'");
	while($r5 = mysql_fetch_assoc($sq5))
	{	

		  echo '<tr onclick="toggle(this)">'.'<td width="10" border="1">'.'<input type="radio" value='.$r1['timesheet_id'].' name="rdb_emp_no" id="rdb_emp_no" style="display:none" />'.'</td>'.'<td width="300" style="background-color:#FADED1">'.$r5['emp_name'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['date'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['total_time_reqd'].'</td>'.'</tr>';

            $count = $count + 1;
     }
	}	  
	
	if($count == 1)
    {
     echo '<tr style="display:none">'.'<td>'.'<input type="radio" value="0" name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'</tr>';
    }
}
}

//////////////////////////////////////End of second else if///////////////////////////////////////////////////////////////


else
{
if($_SESSION['user_role'] == 'Admin')
{
if($id3=='completed')
{
  $sq1 = mysql_query("select * from daily_timesheet_entry where status='$id3' and  date between '".$id."' and '".$id1."' and emp_id='$id2' order by date desc");
	while($r1 = mysql_fetch_assoc($sq1))
	{
	$emp_no='';
    $sq2 = mysql_query("select * from login where role='Manager' and emp_no='$r1[emp_id]'");
	while($r2 = mysql_fetch_assoc($sq2))
	{
	$emp_no=$r2['emp_no'];

	$sq5 = mysql_query("select * from emp where emp_no='$emp_no' and status<>'disabled'");
	while($r5 = mysql_fetch_assoc($sq5))
	{	

		  echo '<tr onclick="toggle(this)">'.'<td width="10" border="1">'.'<input type="radio" value='.$r1['timesheet_id'].' name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'<td width="300" style="background-color:#FADED1">'.$r5['emp_name'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['date'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['total_time_reqd'].'</td>'.'</tr>';

            $count = $count + 1;
     }
	}
	}
	
	if($count == 1)
    {
     echo '<tr style="display:none">'.'<td>'.'<input type="radio" value="0" name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'</tr>';
    }
}
else
{
   $sq1 = mysql_query("select * from daily_timesheet_entry where status='$id3' and  date between '".$id."' and '".$id1."' and emp_id='$id2' order by date desc");
	while($r1 = mysql_fetch_assoc($sq1))
	{
	$emp_no='';
   // $sq2 = mysql_query("select * from login where role='Manager' and emp_no='$r1[emp_id]'");
	//while($r2 = mysql_fetch_assoc($sq2))
	//{
	$emp_no=$r1['emp_id'];

	$sq5 = mysql_query("select * from emp where emp_no='$emp_no' and status<>'disabled'");
	while($r5 = mysql_fetch_assoc($sq5))
	{	

		  echo '<tr onclick="toggle(this)">'.'<td width="10" border="1">'.'<input type="radio" value='.$r1['timesheet_id'].' name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'<td width="300" style="background-color:#FADED1">'.$r5['emp_name'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['date'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['total_time_reqd'].'</td>'.'</tr>';

            $count = $count + 1;
   //  }
	}
	}
	
	if($count == 1)
    {
     echo '<tr style="display:none">'.'<td>'.'<input type="radio" value="0" name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'</tr>';
    }
}

}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if($_SESSION['user_role'] == 'Manager')
{   
   
   $sq1 = mysql_query("select * from daily_timesheet_entry where status='$id3' and  date between '".$id."' and '".$id1."' and emp_id='$id2' order by date desc");
	while($r1 = mysql_fetch_assoc($sq1))
	{
	$emp_no='';
    $sq2 = mysql_query("select * from login where role='Department head' and emp_no='$r1[emp_id]'");
	while($r2 = mysql_fetch_assoc($sq2))
	{
	$emp_no=$r2['emp_no'];

	$sq5 = mysql_query("select * from emp where emp_no='$emp_no' and status<>'disabled'");
	while($r5 = mysql_fetch_assoc($sq5))
	{	

		  echo '<tr onclick="toggle(this)">'.'<td width="10" border="1">'.'<input type="radio" value='.$r1['timesheet_id'].' name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'<td width="300" style="background-color:#FADED1">'.$r5['emp_name'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['date'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['total_time_reqd'].'</td>'.'</tr>';

            $count = $count + 1;
     }
	}
}	  

if($count == 1)
  {
     echo '<tr style="display:none">'.'<td>'.'<input type="radio" value="0" name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'</tr>';
  }
}
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
/*else if($_SESSION['user_role'] == 'Department head')
{   
  
	$emp_no='';
    $sq1 = mysql_query("select * from daily_timesheet_entry where status='$id3' and  date between '".$id."' and '".$id1."' and emp_id='$id2' order by date desc");
	while($r1 = mysql_fetch_assoc($sq1))
	{
	
    $sq2 = mysql_query("select * from login where role='Employee' and emp_no='$r1[emp_id]'");
	while($r2 = mysql_fetch_assoc($sq2))
	{
	$emp_no=$r2['emp_no'];
 
	$sq5 = mysql_query("select * from emp where emp_no='$emp_no' and dept_no='$r1[dept_no]'");
	while($r5 = mysql_fetch_assoc($sq5))
	{	    
		  echo '<tr onclick="toggle(this)">'.'<td width="10" border="1">'.'<input type="radio" value='.$r1['timesheet_id'].' name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'<td width="300" style="background-color:#FADED1">'.$r5['emp_name'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['date'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['total_time_reqd'].'</td>'.'</tr>';

            $count = $count + 1;
     }
     }
	}	  
	
 

if($count == 1)
  {
     echo '<tr style="display:none">'.'<td>'.'<input type="radio" value="0" name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'</tr>';

  }
}*/
else if($_SESSION['user_role'] == 'Department head')
{   
  
  $emp_no='';
  $arr_dept = array();
 // echo $_SESSION['emp_number'];
  $sq_dept = mysql_query("select * from dept where hod='$_SESSION[emp_number]'");
  $r = mysql_num_rows($sq_dept);

   while($r_dept = mysql_fetch_assoc($sq_dept))
    {
	 //  echo $r_dept['dept_no'];
       array_push($arr_dept, $r_dept['dept_no']); 
    }
	$len = sizeof($arr_dept);
	//echo $len;
	
  $sq1 = mysql_query("select * from daily_timesheet_entry where status='$id3' and  date between '".$id."' and '".$id1."' and emp_id='$id2' order by date desc");
  while($r1 = mysql_fetch_assoc($sq1))
	{
	
    $sq2 = mysql_query("select * from login where role='Employee' and emp_no='$r1[emp_id]'");
	while($r2 = mysql_fetch_assoc($sq2))
	{
	$emp_no=$r2['emp_no'];
 
    
	for($i=0;$i<$len;$i++)
	{
	//echo $arr_dept[$i];
	//echo $emp_no;
	//$sq5 = mysql_query("select * from emp where emp_no='$emp_no' and dept_no='$r1[dept_no]'");
	$sq5 = mysql_query("select * from emp where emp_no='$emp_no' and dept_no='$arr_dept[$i]' and status<>'disabled'");
	while($r5 = mysql_fetch_assoc($sq5))
	{	    
		  echo '<tr onclick="toggle(this)">'.'<td width="10" border="1">'.'<input type="radio" value='.$r1['timesheet_id'].' name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'<td width="300" style="background-color:#FADED1">'.$r5['emp_name'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['date'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['total_time_reqd'].'</td>'.'</tr>';

            $count = $count + 1;
     }
	 }
	 
     }
	}	  
	
 

if($count == 1)
  {
     echo '<tr style="display:none">'.'<td>'.'<input type="radio" value="0" name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'</tr>';

  }
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
else if($_SESSION['user_role'] == 'Employee')
{

    $sq1 = mysql_query("select * from daily_timesheet_entry where status='$id3' and  date between '".$id."' and '".$id1."' and emp_id='$id2' order by date desc");
	while($r1 = mysql_fetch_assoc($sq1))
	{
	$sq5 = mysql_query("select * from emp where emp_no='$r1[emp_id]' and status<>'disabled'");
	while($r5 = mysql_fetch_assoc($sq5))
	{	

		  echo '<tr onclick="toggle(this)">'.'<td width="10" border="1">'.'<input type="radio" value='.$r1['timesheet_id'].' name="rdb_emp_no" id="rdb_emp_no" style="display:none" />'.'</td>'.'<td width="300" style="background-color:#FADED1">'.$r5['emp_name'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['date'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r1['total_time_reqd'].'</td>'.'</tr>';

            $count = $count + 1;
     }
	}	  
	
	if($count == 1)
    {
     echo '<tr style="display:none">'.'<td>'.'<input type="radio" value="0" name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'</tr>';
    }
}
}

//////////////////////////////////////End of third else if///////////////////////////////////////////////////////////////

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////


$displaystyle = '';
if($count == 0)
{
  echo '<tr>'.'<td colspan="5">'.'<br />'.'<br />'.'<b>'.'<center>'.'No such Records Found'.'</center>'.'</b>'.'</td>'.'</tr>';
  $displaystyle = 'style="display:none"';
}
?>
</center><br><br>
</b>
</td></tr>

<tr><td colspan="5"><center><input type="submit" name="btn_submit" id="btn_submit" value="Show Details" <?php echo $displaystyle; ?> /></center></td></tr>
</table>
</body>
</html>
