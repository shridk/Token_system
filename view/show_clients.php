<?php
include('../model/Model.php');
include('for_find_clients_of_forms.php');
$dept_no=$_GET['id'];
$day_book_selection=$_GET['id1'];
$table_name=$_GET['id2'];
$selected_date=$_GET['id3'];
$status=$_GET['id4'];
$feature_type=$_GET['id5'];
$id=$_GET['id6'];
if($id == '')
{
  echo "<tr><td colspan='4'><center><b>Client Not Exists</b></center></td><tr>";
  exit();
}
else
{
  $id_array = explode(",", $id);
}
?>
<!--<tr><td colspan="2"><center><b>Client Names</b></center></td><tr>-->

<?php
///////////////////////////////////////////////////////////////////////CLIENT TOKEN///////////////////////////////////////////////////////////////
if($day_book_selection == 'Client Token')
{
	if($feature_type == 'Client Token')////////////////////for first table///////////////////////////////////////////////////////////////////////
	{  
		echo '<tr><th colspan="4"><center><font color="#663300"><b>Client Names For Client Token('.$status.')</b></font></center></th><tr>';
		if($status=='Pending' || $status=='Complete')
	   {
	        $count=1;
			//$color = 1 ;
	        //echo "<tr><td colspan='4'><center><b>Client Names For Client Token(".$status.")</b></center></td><tr>";
			$client_token_clients = mysql_query("select client_name,token_no from client_info where department='$dept_no' and date='$selected_date' and status='$status'");
			while($client_token_clients_res = mysql_fetch_assoc($client_token_clients))
			{
			//echo '<tr><td>'.$count.'</td><td>'.$client_token_clients_res['client_name'].'</td></tr>';	
			if($count%2 != 0)
		         echo '<tr style="background-color:#EED7ED">';   
			echo '<td>'.$count.'</td><td>'.$client_token_clients_res['client_name'].'</td><td>'.$client_token_clients_res['token_no'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="updateclient.php" method="post">'.'<input type="text" id="txt_token_no" name="txt_token_no" value="'.$client_token_clients_res['token_no'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
			$count++;				
	        }      

        }  
		elseif($status=='Approved By HOD' || $status=='Approved By Manager' || $status=='Approved By GM' || $status=='Authorized By Admin')		
		{		   
			$count=1;
	        //echo "<tr><td colspan='4'><center><b>Client Names For By Incoming Email Client Token(".$status.")</b></center></td><tr>";
			$size_of_array = sizeof($id_array);
			for($i=0;$i<$size_of_array;$i++)
			{
				$client_token_clients = mysql_query("select client_name,token_no from client_info where department='$dept_no' and date='$selected_date' and token_no='$id_array[$i]'");
				while($client_token_clients_res = mysql_fetch_assoc($client_token_clients))
				{
				if($count%2 != 0)
		         echo '<tr style="background-color:#EED7ED">';  
				echo '<td>'.$count.'</td><td>'.$client_token_clients_res['client_name'].'</td><td>'.$client_token_clients_res['token_no'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="updateclient.php" method="post">'.'<input type="text" id="txt_token_no" name="txt_token_no" value="'.$client_token_clients_res['token_no'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';	
				$count++;		
				}  
			}
		}
		
	}
	elseif($feature_type == 'By Incoming Email')////////////////////for second table(sub type)///////////////////////////////////////////////////////////
	{	
	   echo '<tr><td colspan="4"><center><font color="#663300"><b>Client Names For By Incoming Email Client Token('.$status.')</b></font></center></td><tr>';	 
	   if($status=='Pending' || $status=='Complete')
	   {    
	        $count=1;
	       
			$size_of_array = sizeof($id_array);
			for($i=0;$i<$size_of_array;$i++)
			{
				$client_token_clients = mysql_query("select client_name,token_no from client_info where department='$dept_no' and date='$selected_date' and status='$status' and token_no='$id_array[$i]'");
				while($client_token_clients_res = mysql_fetch_assoc($client_token_clients))
				{
				if($count%2 != 0)
		         echo '<tr style="background-color:#EED7ED">';  
				echo '<td>'.$count.'</td><td>'.$client_token_clients_res['client_name'].'</td><td>'.$client_token_clients_res['token_no'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="updateclient.php" method="post">'.'<input type="text" id="txt_token_no" name="txt_token_no" value="'.$client_token_clients_res['token_no'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
				$count++;		
				}      
			}

        }  
		elseif($status=='Approved By HOD' || $status=='Approved By Manager' || $status=='Approved By GM' || $status=='Authorized By Admin')		
		{		   
			$count=1;
	        //echo "<tr><td colspan='4'><center><b>Client Names For By Incoming Email Client Token(".$status.")</b></center></td><tr>";
			$size_of_array = sizeof($id_array);
			for($i=0;$i<$size_of_array;$i++)
			{
				$client_token_clients = mysql_query("select client_name,token_no from client_info where department='$dept_no' and date='$selected_date' and token_no='$id_array[$i]'");
				while($client_token_clients_res = mysql_fetch_assoc($client_token_clients))
				{
				if($count%2 != 0)
		         echo '<tr style="background-color:#EED7ED">';  
				echo '<td>'.$count.'</td><td>'.$client_token_clients_res['client_name'].'</td><td>'.$client_token_clients_res['token_no'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="updateclient.php" method="post">'.'<input type="text" id="txt_token_no" name="txt_token_no" value="'.$client_token_clients_res['token_no'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';	
				$count++;		
				}  
			}
		}		
	}  
	elseif($feature_type == 'By Outgoing Email')
	{	
	   echo '<tr><td colspan="4"><center><font color="#663300"><b>Client Names For By Outgoing Email Client Token('.$status.')</b></font></center></td><tr>';		 
	   if($status=='Pending' || $status=='Complete')
	   {
	        $count=1;
	        
			$size_of_array = sizeof($id_array);
			for($i=0;$i<$size_of_array;$i++)
			{
				$client_token_clients = mysql_query("select client_name,token_no from client_info where department='$dept_no' and date='$selected_date' and status='$status' and token_no='$id_array[$i]'");
				while($client_token_clients_res = mysql_fetch_assoc($client_token_clients))
				{
				if($count%2 != 0)
		         echo '<tr style="background-color:#EED7ED">';  
				echo '<td>'.$count.'</td><td>'.$client_token_clients_res['client_name'].'</td><td>'.$client_token_clients_res['token_no'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="updateclient.php" method="post">'.'<input type="text" id="txt_token_no" name="txt_token_no" value="'.$client_token_clients_res['token_no'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
				$count++;		
				}      
			}

        }  
		elseif($status=='Approved By HOD' || $status=='Approved By Manager' || $status=='Approved By GM' || $status=='Authorized By Admin')		
		{		   
			$count=1;
	        //echo "<tr><td colspan='4'><center><b>Client Names For By Outgoing Email Client Token(".$status.")</b></center></td><tr>";
			$size_of_array = sizeof($id_array);
			for($i=0;$i<$size_of_array;$i++)
			{
				$client_token_clients = mysql_query("select client_name,token_no from client_info where department='$dept_no' and date='$selected_date' and token_no='$id_array[$i]'");
				while($client_token_clients_res = mysql_fetch_assoc($client_token_clients))
				{
				if($count%2 != 0)
		         echo '<tr style="background-color:#EED7ED">';  
				echo '<td>'.$count.'</td><td>'.$client_token_clients_res['client_name'].'</td><td>'.$client_token_clients_res['token_no'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="updateclient.php" method="post">'.'<input type="text" id="txt_token_no" name="txt_token_no" value="'.$client_token_clients_res['token_no'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';	
				$count++;
				}  
			}
		}		
		
	} 
	elseif($feature_type == 'By Incoming Phone')
	{
	   echo '<tr><td colspan="4"><center><font color="#663300"><b>Client Names For By Incoming Phone Client Token('.$status.')</b></font></center></td><tr>';		 
	   if($status=='Pending' || $status=='Complete')
	   {
	        $count=1;
	        
			$size_of_array = sizeof($id_array);
			for($i=0;$i<$size_of_array;$i++)
			{
				$client_token_clients = mysql_query("select client_name,token_no from client_info where department='$dept_no' and date='$selected_date' and status='$status' and token_no='$id_array[$i]'");
				while($client_token_clients_res = mysql_fetch_assoc($client_token_clients))
				{
				if($count%2 != 0)
		         echo '<tr style="background-color:#EED7ED">';  
				echo '<td>'.$count.'</td><td>'.$client_token_clients_res['client_name'].'</td><td>'.$client_token_clients_res['token_no'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="updateclient.php" method="post">'.'<input type="text" id="txt_token_no" name="txt_token_no" value="'.$client_token_clients_res['token_no'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
				$count++;		
				}      
			}

        }  
		elseif($status=='Approved By HOD' || $status=='Approved By Manager' || $status=='Approved By GM' || $status=='Authorized By Admin')		
		{		   
			$count=1;
	       // echo "<tr><td colspan='4'><center><b>Client Names For By Outgoing Email Client Token(".$status.")</b></center></td><tr>";
			$size_of_array = sizeof($id_array);
			for($i=0;$i<$size_of_array;$i++)
			{
				$client_token_clients = mysql_query("select client_name,token_no from client_info where department='$dept_no' and date='$selected_date' and token_no='$id_array[$i]'");
				while($client_token_clients_res = mysql_fetch_assoc($client_token_clients))
				{
				if($count%2 != 0)
		         echo '<tr style="background-color:#EED7ED">';  
				echo '<td>'.$count.'</td><td>'.$client_token_clients_res['client_name'].'</td><td>'.$client_token_clients_res['token_no'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="updateclient.php" method="post">'.'<input type="text" id="txt_token_no" name="txt_token_no" value="'.$client_token_clients_res['token_no'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';	
				$count++;		
				}  
			}
		}
	
	}
	elseif($feature_type == 'By Outgoing Phone')
	{
	   echo '<tr><td colspan="4"><center><font color="#663300"><b>Client Names For By Outgoing Phone Client Token('.$status.')</b></font></center></td><tr>';		 
	   if($status=='Pending' || $status=='Complete')
	   {
	        $count=1;
	        
			$size_of_array = sizeof($id_array);
			for($i=0;$i<$size_of_array;$i++)
			{
				$client_token_clients = mysql_query("select client_name,token_no from client_info where department='$dept_no' and date='$selected_date' and status='$status' and token_no='$id_array[$i]'");
				while($client_token_clients_res = mysql_fetch_assoc($client_token_clients))
				{
				if($count%2 != 0)
		         echo '<tr style="background-color:#EED7ED">';  
				echo '<td>'.$count.'</td><td>'.$client_token_clients_res['client_name'].'</td><td>'.$client_token_clients_res['token_no'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="updateclient.php" method="post">'.'<input type="text" id="txt_token_no" name="txt_token_no" value="'.$client_token_clients_res['token_no'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
				$count++;		
				}      
			}

        }  
		elseif($status=='Approved By HOD' || $status=='Approved By Manager' || $status=='Approved By GM' || $status=='Authorized By Admin')		
		{		   
			$count=1;
	        //echo "<tr><td colspan='4'><center><b>Client Names For By Outgoing Email Client Token(".$status.")</b></center></td><tr>";
			$size_of_array = sizeof($id_array);
			for($i=0;$i<$size_of_array;$i++)
			{
				$client_token_clients = mysql_query("select client_name,token_no from client_info where department='$dept_no' and date='$selected_date' and token_no='$id_array[$i]'");
				while($client_token_clients_res = mysql_fetch_assoc($client_token_clients))
				{
				if($count%2 != 0)
		         echo '<tr style="background-color:#EED7ED">';  
				echo '<td>'.$count.'</td><td>'.$client_token_clients_res['client_name'].'</td><td>'.$client_token_clients_res['token_no'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="updateclient.php" method="post">'.'<input type="text" id="txt_token_no" name="txt_token_no" value="'.$client_token_clients_res['token_no'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';	
				$count++;		
				}  
			}
		}
	
	}
	elseif($feature_type == 'Outside Visit')
	{	
	   echo '<tr><td colspan="4"><center><font color="#663300"><b>Client Names For Outside Visit Client Token('.$status.')</b></font></center></td><tr>';		 
	   if($status=='Pending' || $status=='Complete')
	   {
	        $count=1;
	        
			$size_of_array = sizeof($id_array);
			for($i=0;$i<$size_of_array;$i++)
			{
				$client_token_clients = mysql_query("select client_name,token_no from client_info where department='$dept_no' and date='$selected_date' and status='$status' and token_no='$id_array[$i]'");
				while($client_token_clients_res = mysql_fetch_assoc($client_token_clients))
				{
				if($count%2 != 0)
		         echo '<tr style="background-color:#EED7ED">';  
				echo '<td>'.$count.'</td><td>'.$client_token_clients_res['client_name'].'</td><td>'.$client_token_clients_res['token_no'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="updateclient.php" method="post">'.'<input type="text" id="txt_token_no" name="txt_token_no" value="'.$client_token_clients_res['token_no'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
				$count++;		
				}      
			}

        }  
		elseif($status=='Approved By HOD' || $status=='Approved By Manager' || $status=='Approved By GM' || $status=='Authorized By Admin')		
		{		   
			$count=1;
	       // echo "<tr><td colspan='4'><center><b>Client Names For By Outgoing Email Client Token(".$status.")</b></center></td><tr>";
			$size_of_array = sizeof($id_array);
			for($i=0;$i<$size_of_array;$i++)
			{
				$client_token_clients = mysql_query("select client_name,token_no from client_info where department='$dept_no' and date='$selected_date' and token_no='$id_array[$i]'");
				while($client_token_clients_res = mysql_fetch_assoc($client_token_clients))
				{
				if($count%2 != 0)
		         echo '<tr style="background-color:#EED7ED">';  
				echo '<td>'.$count.'</td><td>'.$client_token_clients_res['client_name'].'</td><td>'.$client_token_clients_res['token_no'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="updateclient.php" method="post">'.'<input type="text" id="txt_token_no" name="txt_token_no" value="'.$client_token_clients_res['token_no'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';	
				$count++;		
				}  
			}
		}
	
	}
	elseif($feature_type == 'Client Visit')
	{
	   echo '<tr><td colspan="4"><center><font color="#663300"><b>Client Names For Client Visit Client Token('.$status.')</b></font></center></td><tr>';		 
	   if($status=='Pending' || $status=='Complete')
	   {
	        $count=1;
	        
			$size_of_array = sizeof($id_array);
			for($i=0;$i<$size_of_array;$i++)
			{
				$client_token_clients = mysql_query("select client_name,token_no from client_info where department='$dept_no' and date='$selected_date' and status='$status' and token_no='$id_array[$i]'");
				while($client_token_clients_res = mysql_fetch_assoc($client_token_clients))
				{
				if($count%2 != 0)
		         echo '<tr style="background-color:#EED7ED">';  
				echo '<td>'.$count.'</td><td>'.$client_token_clients_res['client_name'].'</td><td>'.$client_token_clients_res['token_no'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="updateclient.php" method="post">'.'<input type="text" id="txt_token_no" name="txt_token_no" value="'.$client_token_clients_res['token_no'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
				$count++;		
				}      
			}

        }  
		elseif($status=='Approved By HOD' || $status=='Approved By Manager' || $status=='Approved By GM' || $status=='Authorized By Admin')		
		{		   
			$count=1;
	        //echo "<tr><td colspan='4'><center><b>Client Names For By Outgoing Email Client Token(".$status.")</b></center></td><tr>";
			$size_of_array = sizeof($id_array);
			for($i=0;$i<$size_of_array;$i++)
			{
				$client_token_clients = mysql_query("select client_name,token_no from client_info where department='$dept_no' and date='$selected_date' and token_no='$id_array[$i]'");
				while($client_token_clients_res = mysql_fetch_assoc($client_token_clients))
				{
				if($count%2 != 0)
		         echo '<tr style="background-color:#EED7ED">';  
				echo '<td>'.$count.'</td><td>'.$client_token_clients_res['client_name'].'</td><td>'.$client_token_clients_res['token_no'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="updateclient.php" method="post">'.'<input type="text" id="txt_token_no" name="txt_token_no" value="'.$client_token_clients_res['token_no'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';	
				$count++;		
				}  
			}
		}
	
	}
	elseif($feature_type == 'Courier Inward')
	{	
	   echo '<tr><td colspan="4"><center><font color="#663300"><b>Client Names For Courier Inward Client Token('.$status.')</b></font></center></td><tr>';			 
	   if($status=='Pending' || $status=='Complete')
	   {
	        $count=1;
	        
			$size_of_array = sizeof($id_array);
			for($i=0;$i<$size_of_array;$i++)
			{
				$client_token_clients = mysql_query("select client_name,token_no from client_info where department='$dept_no' and date='$selected_date' and status='$status' and token_no='$id_array[$i]'");
				while($client_token_clients_res = mysql_fetch_assoc($client_token_clients))
				{
				if($count%2 != 0)
		         echo '<tr style="background-color:#EED7ED">';  
				echo '<td>'.$count.'</td><td>'.$client_token_clients_res['client_name'].'</td><td>'.$client_token_clients_res['token_no'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="updateclient.php" method="post">'.'<input type="text" id="txt_token_no" name="txt_token_no" value="'.$client_token_clients_res['token_no'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
				$count++;		
				}      
			}

        }  
		elseif($status=='Approved By HOD' || $status=='Approved By Manager' || $status=='Approved By GM' || $status=='Authorized By Admin')		
		{		   
			$count=1;
	        //echo "<tr><td colspan='4'><center><b>Client Names For By Outgoing Email Client Token(".$status.")</b></center></td><tr>";
			$size_of_array = sizeof($id_array);
			for($i=0;$i<$size_of_array;$i++)
			{
				$client_token_clients = mysql_query("select client_name,token_no from client_info where department='$dept_no' and date='$selected_date' and token_no='$id_array[$i]'");
				while($client_token_clients_res = mysql_fetch_assoc($client_token_clients))
				{
				if($count%2 != 0)
		         echo '<tr style="background-color:#EED7ED">';  
				echo '<td>'.$count.'</td><td>'.$client_token_clients_res['client_name'].'</td><td>'.$client_token_clients_res['token_no'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="updateclient.php" method="post">'.'<input type="text" id="txt_token_no" name="txt_token_no" value="'.$client_token_clients_res['token_no'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';	
				$count++;		
				}  
			}
		}
	
	}
	
}
elseif($day_book_selection == 'Memo')
{   
   if($feature_type == 'Memo')
   {   
	 if($status == 'Created')
	 {    
	   echo '<tr><td colspan="4"><center><font color="#663300"><b>Employee Names For Memo('.$status.')</b></font></center></td><tr>';			
		$count=1;
	   $size_of_array = sizeof($id_array);
	   for($i=0;$i<$size_of_array;$i++)
	   {		   
		   $memo_emp = mysql_query("select issued_to created_by,memo_code from memo_details where issued_date='$selected_date' and memo_code='$id_array[$i]' and status='Created'");		   
		   while($memo_emp_res = mysql_fetch_assoc($memo_emp))
		   {		   
			$emp_res = mysql_fetch_assoc(mysql_query("select emp_name from emp where emp_no='$memo_emp_res[created_by]'"));			 			
			//echo '<tr><td>'.$count.'</td><td>'.$client_name_res['cust_name'].'</td></tr>';	
			if($count%2 != 0)
		         echo '<tr style="background-color:#EED7ED">';  
			echo '<td>'.$count.'</td><td>'.$emp_res['emp_name'].'</td><td>'.$memo_emp_res['memo_code'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="memo_details_update.php" method="post">'.'<input type="text" id="cmb_memo" name="cmb_memo" value="'.$memo_emp_res['memo_code'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';	
			$count++;
		   }
		 }
	  }
       elseif($status == 'Completed')
      {
          
	   echo '<tr><td colspan="4"><center><font color="#663300"><b>Employee Names For Memo('.$status.')</b></font></center></td><tr>';			
		$count=1;
	   $size_of_array = sizeof($id_array);
	   for($i=0;$i<$size_of_array;$i++)
	   {		   
		   $memo_emp = mysql_query("select issued_to,memo_code from memo_details where completed_date='$selected_date' and memo_code='$id_array[$i]' and status='Completed'");		   
		   while($memo_emp_res = mysql_fetch_assoc($memo_emp))
		   {		   
			$emp_res = mysql_fetch_assoc(mysql_query("select emp_name from emp where emp_no='$memo_emp_res[issued_to]'"));			 			
			//echo '<tr><td>'.$count.'</td><td>'.$client_name_res['cust_name'].'</td></tr>';	
			if($count%2 != 0)
		         echo '<tr style="background-color:#EED7ED">';  
			echo '<td>'.$count.'</td><td>'.$emp_res['emp_name'].'</td><td>'.$memo_emp_res['memo_code'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="memo_details_update.php" method="post">'.'<input type="text" id="cmb_memo" name="cmb_memo" value="'.$memo_emp_res['memo_code'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';	
			$count++;
		   }
		 }
	   
      }
    elseif($status == 'Approved')
    {
     echo '<tr><td colspan="4"><center><font color="#663300"><b>Employee Names For Memo('.$status.')</b></font></center></td><tr>';			
		$count=1;
	   $size_of_array = sizeof($id_array);
	   for($i=0;$i<$size_of_array;$i++)
	   {		   
		   $memo_emp = mysql_query("select issued_to,memo_code from memo_details where approved_date='$selected_date' and memo_code='$id_array[$i]' and status='Approved'");		   
		   while($memo_emp_res = mysql_fetch_assoc($memo_emp))
		   {		   
			$emp_res = mysql_fetch_assoc(mysql_query("select emp_name from emp where emp_no='$memo_emp_res[issued_to]'"));			 			
			//echo '<tr><td>'.$count.'</td><td>'.$client_name_res['cust_name'].'</td></tr>';	
			if($count%2 != 0)
		         echo '<tr style="background-color:#EED7ED">';  
			echo '<td>'.$count.'</td><td>'.$emp_res['emp_name'].'</td><td>'.$memo_emp_res['memo_code'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="memo_details_update.php" method="post">'.'<input type="text" id="cmb_memo" name="cmb_memo" value="'.$memo_emp_res['memo_code'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';	
			$count++;
		   }
		 }
	   
     }
    elseif($status == 'Authorized')
    {
     echo '<tr><td colspan="4"><center><font color="#663300"><b>Employee Names For Memo('.$status.')</b></font></center></td><tr>';			
		$count=1;
	   $size_of_array = sizeof($id_array);
	   for($i=0;$i<$size_of_array;$i++)
	   {		   
		   $memo_emp = mysql_query("select issued_to,memo_code from memo_details where authorized_date='$selected_date' and memo_code='$id_array[$i]' and status='Authorized'");		   
		   while($memo_emp_res = mysql_fetch_assoc($memo_emp))
		   {		   
			$emp_res = mysql_fetch_assoc(mysql_query("select emp_name from emp where emp_no='$memo_emp_res[issued_to]'"));			 			
			//echo '<tr><td>'.$count.'</td><td>'.$client_name_res['cust_name'].'</td></tr>';	
			if($count%2 != 0)
		         echo '<tr style="background-color:#EED7ED">';  
			echo '<td>'.$count.'</td><td>'.$emp_res['emp_name'].'</td><td>'.$memo_emp_res['memo_code'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="memo_details_update.php" method="post">'.'<input type="text" id="cmb_memo" name="cmb_memo" value="'.$memo_emp_res['memo_code'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';	
			$count++;
		   }
		 }
    }
	}
	elseif($feature_type == 'Low')
	{
		echo '<tr><td colspan="4"><center><font color="#663300"><b>Employee Names For Memo('.$status.')</b></font></center></td><tr>';			
		if($status == 'Created' || $status == 'Seen' || $status == 'Memo Task Done' || $status == 'Completed' || $status == 'Approved' || $status == 'Authorized')
		{  	       
		   $count=1;	
		   $size_of_array = sizeof($id_array);
		  for($i=0;$i<$size_of_array;$i++)
		  {	   
		   $memo_emp = mysql_query("select issued_to,memo_code from memo_details where priority='Low' and status='$status' and memo_code='$id_array[$i]'");		   
		   while($memo_emp_res = mysql_fetch_assoc($memo_emp))
		   {		   
			$emp_name_res = mysql_fetch_assoc(mysql_query("select emp_name from emp where emp_no='$memo_emp_res[issued_to]'"));				
	
			if($count%2 != 0)
		         echo '<tr style="background-color:#EED7ED">';  
			echo '<td>'.$count.'</td><td>'.$emp_name_res['emp_name'].'</td><td>'.$memo_emp_res['memo_code'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="memo_details_update.php" method="post">'.'<input type="text" id="cmb_memo" name="cmb_memo" value="'.$memo_emp['memo_code'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';	
			$count++;
		   }
		  }
		}			
	}
	elseif($feature_type == 'Medium')
	{
		echo '<tr><td colspan="4"><center><font color="#663300"><b>Employee Names For Memo('.$status.')</b></font></center></td><tr>';			
		if($status == 'Created' || $status == 'Seen' || $status == 'Memo Task Done' || $status == 'Completed'  || $status == 'Approved' || $status == 'Authorized')
		{  	       
		   $count=1;	
		   $size_of_array = sizeof($id_array);
		  for($i=0;$i<$size_of_array;$i++)
		  {	   
		   $memo_emp = mysql_query("select issued_to,memo_code from memo_details where priority='Medium' and status='$status' and memo_code='$id_array[$i]'");		   
		   while($memo_emp_res = mysql_fetch_assoc($memo_emp))
		   {		   
			$emp_name_res = mysql_fetch_assoc(mysql_query("select emp_name from emp where emp_no='$memo_emp_res[issued_to]'"));				
	
			if($count%2 != 0)
		         echo '<tr style="background-color:#EED7ED">';  
			echo '<td>'.$count.'</td><td>'.$emp_name_res['emp_name'].'</td><td>'.$memo_emp_res['memo_code'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="memo_details_update.php" method="post">'.'<input type="text" id="cmb_memo" name="cmb_memo" value="'.$memo_emp['memo_code'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';	
			$count++;
		   }
		  }
		}	
	}
	elseif($feature_type == 'High')
	{
		echo '<tr><td colspan="4"><center><font color="#663300"><b>Employee Names For Memo('.$status.')</b></font></center></td><tr>';			
		if($status == 'Created' || $status == 'Seen' || $status == 'Memo Task Done' || $status == 'Completed'  || $status == 'Approved' || $status == 'Authorized')
		{  	       
		   $count=1;	
		   $size_of_array = sizeof($id_array);
		  for($i=0;$i<$size_of_array;$i++)
		  {	   
		   $memo_emp = mysql_query("select issued_to,memo_code from memo_details where priority='High' and status='$status' and memo_code='$id_array[$i]'");		   
		   while($memo_emp_res = mysql_fetch_assoc($memo_emp))
		   {		   
			$emp_name_res = mysql_fetch_assoc(mysql_query("select emp_name from emp where emp_no='$memo_emp_res[issued_to]'"));				
	
			if($count%2 != 0)
		         echo '<tr style="background-color:#EED7ED">';  
			echo '<td>'.$count.'</td><td>'.$emp_name_res['emp_name'].'</td><td>'.$memo_emp_res['memo_code'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="memo_details_update.php" method="post">'.'<input type="text" id="cmb_memo" name="cmb_memo" value="'.$memo_emp['memo_code'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';	
			$count++;
		   }
		  }
		}	
	}
}
elseif($day_book_selection == 'Inward Record')
{
		if($feature_type == 'Inward Record')  
         {
		 if($status=='')
		 {
		echo '<tr><th colspan="4"><center><font color="#663300"><b>Client Names For Inward Record(Prepared)</b></font></center></th><tr>';
		}
		else
		{
		 echo '<tr><th colspan="4"><center><font color="#663300"><b>Client Names For Inward Record('.$status.')</b></font></center></th><tr>';
		}
			if($status=='')
		   {
				$count=1;
				//$color = 1 ;
				//echo "<tr><td colspan='4'><center><b>Client Names Inward Records(".$status.")</b></center></td><tr>";
				$size_of_array = sizeof($id_array);
			 /* for($i=0;$i<$size_of_array;$i++)
				  {	   	*/	  
					$inward_record_clients=mysql_query("select inward_no,customer_master.cust_code,cust_name,reciver from inward_record,emp,dept,customer_master where customer_master.cust_code=inward_record.cust_code and emp.dept_no=dept.dept_no and inward_record.reciver=emp.emp_no and emp.dept_no='$dept_no' and inward_record.date='$selected_date' and inward_record.status='$status'");
			
					  while($inward_record_clients_res=mysql_fetch_assoc($inward_record_clients))
					  {	
					  // $dept=mysql_fetch_assoc(mysql_query("select dept_no from emp where emp_no='$inward_record_clients_res[reciver]'"));
					  
					   /*$inward_client_name_res=mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$inward_record_clients_res[cust_code]'"));*/
							if($count%2 != 0)
								 echo '<tr style="background-color:#EED7ED">';   
							echo '<td>'.$count.'</td><td>'.$inward_record_clients_res['cust_name'].'</td><td>'.$inward_record_clients_res['inward_no'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="update_inward_record.php" method="post">'.'<input type="text" id="txt_inward_no" name="txt_inward_no" value="'.$inward_record_clients_res['inward_no'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
							$count++;				
							}    //close while 
					//	} //close for
		
				}//close if
				
				
				
					elseif($status=='Posted')
			   {
					$count=1;
					//$color = 1 ;
					//echo "<tr><td colspan='4'><center><b>Client Names Inward Records(".$status.")</b></center></td><tr>";
					$size_of_array = sizeof($id_array);
				  /*for($i=0;$i<$size_of_array;$i++)
					  {	 */  		  
						$inward_record_clients=mysql_query("select inward_no,customer_master.cust_code,cust_name,reciver,token_no from inward_record,emp,dept,customer_master where customer_master.cust_code=inward_record.cust_code and emp.dept_no=dept.dept_no and inward_record.reciver=emp.emp_no and emp.dept_no='$dept_no' and inward_record.date='$selected_date' and inward_record.status='$status'");
				
						  while($inward_record_clients_res=mysql_fetch_assoc($inward_record_clients))
						  {	
						  
						  
						   /*$inward_client_name_res=mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$inward_record_clients_res[cust_code]'"));*/
								if($count%2 != 0)
									 echo '<tr style="background-color:#EED7ED">';   
								echo '<td>'.$count.'</td><td>'.$inward_record_clients_res['cust_name'].'</td><td>'.$inward_record_clients_res['inward_no'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="update_inward_record.php" method="post">'.'<input type="text" id="txt_inward_no" name="txt_inward_no" value="'.$inward_record_clients_res['inward_no'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
								$count++;				
								}    //close while 
							//} //close for
			
					}//close elseif
				
				elseif($status=='Approved By HOD' || $status=='Approved By Manager' || $status=='Approved By GM' || $status=='Authorized By Admin')	
				{
				  $count=1;
				//$color = 1 ;
				//echo "<tr><td colspan='4'><center><b>Client Names For Client Token(".$status.")</b></center></td><tr>";
				/*$size_of_array = sizeof($id_array);
			  for($i=0;$i<$size_of_array;$i++)
				  {	   	*/	  
					$inward_record_clients=mysql_query("select inward_no,customer_master.cust_code,cust_name,reciver,token_no from inward_record,emp,dept,customer_master where customer_master.cust_code=inward_record.cust_code and emp.dept_no=dept.dept_no and inward_record.reciver=emp.emp_no and emp.dept_no='$dept_no' and inward_record.date='$selected_date' and inward_record.generic_status='$status'");
					  while($inward_record_clients_res=mysql_fetch_assoc($inward_record_clients))
					  {	
					 					  
					  /* $inward_client_name_res=mysql_fetch_assoc(mysql_query("select cust_name from customer_master,inward_record where customer_master.cust_code=inward_record.cust_code and customer_master.cust_code='$inward_record_clients_res[cust_code]'"));*/
					  
							if($count%2 != 0)
								 echo '<tr style="background-color:#EED7ED">';   
							echo '<td>'.$count.'</td><td>'.$inward_record_clients_res['cust_name'].'</td><td>'.$inward_record_clients_res['inward_no'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="update_inward_record.php" method="post">'.'<input type="text" id="txt_inward_no" name="txt_inward_no" value="'.$inward_record_clients_res['inward_no'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
							$count++;				
							}    //close while 
	//					} //close for
				}//close elseif
		  }	 
		
}
elseif($day_book_selection == 'Outward Record')
{
       
		
		if($feature_type == 'Outward Record') 
		 
			 {
					if($status=='')
					{
					echo '<tr><th colspan="4"><center><font color="#663300"><b>Client Names For Outward Record(Prepared)</b></font></center></th><tr>';
					}
					else
					{
					 echo '<tr><th colspan="4"><center><font color="#663300"><b>Client Names For Outward Record('.$status.')</b></font></center></th><tr>';
					}
					if($status=='')
				   {
						$count=1;
						//$color = 1 ;
						//echo "<tr><td colspan='4'><center><b>Client Names Inward Records(".$status.")</b></center></td><tr>";
						
							$outward_record_clients=mysql_query("select outward_no,customer_master.cust_code,cust_name,giver from outward_record,emp,dept,customer_master where customer_master.cust_code=outward_record.cust_code and emp.dept_no=dept.dept_no and outward_record.giver=emp.emp_no and emp.dept_no='$dept_no' and outward_record.date='$selected_date' and outward_record.status='$status'");
						  while($outward_record_clients_res=mysql_fetch_assoc($outward_record_clients))
							  {	
												  
							   /*$inward_client_name_res=mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$inward_record_clients_res[cust_code]'"));*/
									if($count%2 != 0)
										 echo '<tr style="background-color:#EED7ED">';   
									echo '<td>'.$count.'</td><td>'.$outward_record_clients_res['cust_name'].'</td><td>'.$outward_record_clients_res['outward_no'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="update_outward_record.php" method="post">'.'<input type="text" id="txt_outward_no" name="txt_outward_no" value="'.$outward_record_clients_res['outward_no'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
									$count++;					
									}    //close while 
								//} //close for
				
						}//close if
				
				elseif($status=='Posted')
			   {
					$count=1;
					//$color = 1 ;
					//echo "<tr><td colspan='4'><center><b>Client Names Inward Records(".$status.")</b></center></td><tr>";
					$size_of_array = sizeof($id_array);
				  /*for($i=0;$i<$size_of_array;$i++)
					  {	 */  		  
						$outward_record_clients=mysql_query("select outward_no,customer_master.cust_code,cust_name,giver from outward_record,emp,dept,customer_master where customer_master.cust_code=outward_record.cust_code and emp.dept_no=dept.dept_no and outward_record.giver=emp.emp_no and emp.dept_no='$dept_no' and outward_record.date='$selected_date' and outward_record.status='$status'");
						
						  while($outward_record_clients_res=mysql_fetch_assoc($outward_record_clients))
						  {	
						  
						  
						   /*$inward_client_name_res=mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$inward_record_clients_res[cust_code]'"));*/
								if($count%2 != 0)
									 echo '<tr style="background-color:#EED7ED">';   
								echo '<td>'.$count.'</td><td>'.$outward_record_clients_res['cust_name'].'</td><td>'.$outward_record_clients_res['outward_no'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="update_outward_record.php" method="post">'.'<input type="text" id="txt_outward_no" name="txt_outward_no" value="'.$outward_record_clients_res['outward_no'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
								$count++;				
								}    //close while 
							//} //close for
			
					}//close elseif
					
					
				elseif($status=='Approved By HOD' || $status=='Approved By Manager' || $status=='Approved By GM' || $status=='Authorized By Admin')
			   {
					$count=1;
					//$color = 1 ;
					//echo "<tr><td colspan='4'><center><b>Client Names Inward Records(".$status.")</b></center></td><tr>";
					$size_of_array = sizeof($id_array);
				  /*for($i=0;$i<$size_of_array;$i++)
					  {	 */  		  
						$outward_record_clients=mysql_query("select outward_no,customer_master.cust_code,cust_name,giver from outward_record,emp,dept,customer_master where customer_master.cust_code=outward_record.cust_code and emp.dept_no=dept.dept_no and outward_record.giver=emp.emp_no and emp.dept_no='$dept_no' and outward_record.date='$selected_date' and outward_record.generic_status='$status'");
						
						  while($outward_record_clients_res=mysql_fetch_assoc($outward_record_clients))
						  {	
						   /*$inward_client_name_res=mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$inward_record_clients_res[cust_code]'"));*/
								if($count%2 != 0)
									 echo '<tr style="background-color:#EED7ED">';   
								echo '<td>'.$count.'</td><td>'.$outward_record_clients_res['cust_name'].'</td><td>'.$outward_record_clients_res['outward_no'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="update_outward_record.php" method="post">'.'<input type="text" id="txt_outward_no" name="txt_outward_no" value="'.$outward_record_clients_res['outward_no'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
								$count++;				
								}    //close while 
							//} //close for
			
					}//close elseif
					
					elseif($status=='Discrepancy')
					{	
						
					 /* $count=1;
					  $status='Posted';
					  $outward_descripancy_client=mysql_query("select distinct cust_code,outward_no from outward_record,emp,dept where date='$selected_date' and outward_record.status='Posted' and emp.dept_no=dept.dept_no and outward_record.giver=emp.emp_no and emp.dept_no='$dept_no'");
			
			
			while($outward_descripancy_client_res= mysql_fetch_assoc($outward_descripancy_client))
					{
					  $outward_record_clients=mysql_query("select distinct customer_master.cust_code,cust_name,file_qty,file_name from customer_master,ward_stock where customer_master.cust_code=ward_stock.cust_code and customer_master.cust_code='$outward_descripancy_client_res[cust_code]' and file_qty <0  and last_issue_date='$selected_date'");
						  while($outward_record_clients_res=mysql_fetch_assoc($outward_record_clients))
							  {					  							  
									if($count%2 != 0)
										 echo '<tr style="background-color:#EED7ED">'; 
										 
									echo '<td>'.$count.'</td><td>'.$outward_record_clients_res['cust_name'].'</td><td>File Name: '.$outward_record_clients_res['file_name'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="../report/date_wise_report.php" method="post">'.'<input type="text" id="txt_cust_no" name="txt_cust_no" value="'.$outward_descripancy_client_res['cust_code'].'" style="display:none" />'.'<input type="text" id="txt_date" name="txt_date" value="'.$selected_date.'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="Print"/></form></td></tr>';
									$count++;				
								}    //close while 
						}  //close while */		
						$count=1;	
						for($i = 0;$i<sizeof($id_array);$i++)			
						{					
							$res_clients_of_descripany = mysql_fetch_assoc(mysql_query("select file_qty,file_name,cust_code from ward_stock where cust_code='$id_array[$i]'"));// and file_qty<0 and last_issue_date='$selected_date'
							
							 $client_name_of_descripany=mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$res_clients_of_descripany[cust_code]'"));
							 
								if($count%2 != 0)
									echo '<tr style="background-color:#EED7ED">'; 
											 
								echo '<td>'.$count.'</td><td>'.$client_name_of_descripany['cust_name'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="../report/date_wise_report.php" method="post">'.'<input type="text" id="txt_cust_no" name="txt_cust_no" value="'.$res_clients_of_descripany['cust_code'].'" style="display:none" />'.'<input type="text" id="txt_date" name="txt_date" value="'.$selected_date.'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="Print"/></form></td></tr>';
							$count++;	

						}
						
					}
				
			}//close if					
}
elseif($day_book_selection == 'Courier Inward')
{      
      if($feature_type == 'Courier Inward') 
      {
     	  
	  echo '<tr><th colspan="4"><center><font color="#663300"><b>Client Names For Courier Inward('.$status.')</b></font></center></th><tr>';
			$count=1;	
			for($i = 0;$i<sizeof($id_array);$i++)			
			{					
				$courier_inward_client_res = mysql_fetch_assoc(mysql_query("select courier_code,cust_code,assigned_to from courier_inword where courier_code='$id_array[$i]'"));
				$courier_client_name_res=mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$courier_inward_client_res[cust_code]'"));
				 
					if($count%2 != 0)														 
					echo '<tr style="background-color:#EED7ED">';   
			echo '<td>'.$count.'</td><td>'.$courier_client_name_res['cust_name'].'</td><td>'.$courier_inward_client_res['courier_code'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="updatecourierinward.php" method="post">'.'<input type="text" id="cmb_courier" name="cmb_courier" value="'.$courier_inward_client_res['courier_code'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
				$count++;	
			}
			
     }
    elseif($feature_type == 'Small Envelop')
      {
	  
	  	echo '<tr><th colspan="4"><center><font color="#663300"><b>Client Names For Courier Inward Small Envelop('.$status.')</b></font></center></th><tr>';
			$count=1;	
			for($i = 0;$i<sizeof($id_array);$i++)			
			{					
				$courier_inward_client_res = mysql_fetch_assoc(mysql_query("select courier_code,cust_code,assigned_to from courier_inword where courier_code='$id_array[$i]'"));
				$courier_client_name_res=mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$courier_inward_client_res[cust_code]'"));
				 
					if($count%2 != 0)														 
					echo '<tr style="background-color:#EED7ED">';   
			echo '<td>'.$count.'</td><td>'.$courier_client_name_res['cust_name'].'</td><td>'.$courier_inward_client_res['courier_code'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="updatecourierinward.php" method="post">'.'<input type="text" id="cmb_courier" name="cmb_courier" value="'.$courier_inward_client_res['courier_code'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
				$count++;	
			}
	  
	  }
      elseif($feature_type == 'Medium Envelop')
      {
	  	
	  	echo '<tr><th colspan="4"><center><font color="#663300"><b>Client Names For Courier Inward Medium Envelop('.$status.')</b></font></center></th><tr>';
			$count=1;	
			for($i = 0;$i<sizeof($id_array);$i++)			
			{					
				$courier_inward_client_res = mysql_fetch_assoc(mysql_query("select courier_code,cust_code,assigned_to from courier_inword where courier_code='$id_array[$i]'"));
				$courier_client_name_res=mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$courier_inward_client_res[cust_code]'"));
				 
					if($count%2 != 0)														 
					echo '<tr style="background-color:#EED7ED">';   
			echo '<td>'.$count.'</td><td>'.$courier_client_name_res['cust_name'].'</td><td>'.$courier_inward_client_res['courier_code'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="updatecourierinward.php" method="post">'.'<input type="text" id="cmb_courier" name="cmb_courier" value="'.$courier_inward_client_res['courier_code'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
				$count++;	
			}
	  }
    elseif($feature_type == 'Large Envelop')
      {
	  	
	  	echo '<tr><th colspan="4"><center><font color="#663300"><b>Client Names For Courier Inward Large Envelop('.$status.')</b></font></center></th><tr>';
			$count=1;	
			for($i = 0;$i<sizeof($id_array);$i++)			
			{					
				$courier_inward_client_res = mysql_fetch_assoc(mysql_query("select courier_code,cust_code,assigned_to from courier_inword where courier_code='$id_array[$i]'"));
				$courier_client_name_res=mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$courier_inward_client_res[cust_code]'"));
				 
					if($count%2 != 0)														 
					echo '<tr style="background-color:#EED7ED">';   
			echo '<td>'.$count.'</td><td>'.$courier_client_name_res['cust_name'].'</td><td>'.$courier_inward_client_res['courier_code'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="updatecourierinward.php" method="post">'.'<input type="text" id="cmb_courier" name="cmb_courier" value="'.$courier_inward_client_res['courier_code'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
				$count++;	
			}
	  }
     
}
elseif($day_book_selection == 'Courier Outward')
{     
      if($feature_type == 'Courier Outward') 
       { 
		echo '<tr><th colspan="4"><center><font color="#663300"><b>Client Names For Courier Outward('.$status.')</b></font></center></th><tr>';
			$count=1;	
			for($i = 0;$i<sizeof($id_array);$i++)			
			{					
				$courier_clients_res = mysql_fetch_assoc(mysql_query("select courier_code, cust_code from courier_details where courier_code='$id_array[$i]'"));// $id_array[$i]
				
				 $client_name_res=mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$courier_clients_res[cust_code]'"));
				 
					if($count%2 != 0)														 
					echo '<tr style="background-color:#EED7ED">';   
			echo '<td>'.$count.'</td><td>'.$client_name_res['cust_name'].'</td><td>'.$courier_clients_res['courier_code'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="courier_details_update.php" method="post">'.'<input type="text" id="cmb_courier" name="cmb_courier" value="'.$courier_clients_res['courier_code'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
				$count++;	
			}
      }
      elseif($feature_type == 'Small Envelop') 
      { 
        		
		echo '<tr><th colspan="4"><center><font color="#663300"><b>Client Names For Courier Outward Small Envelop('.$status.')</b></font></center></th><tr>';
			$count=1;	
			for($i = 0;$i<sizeof($id_array);$i++)			
			{					
				$courier_clients_res = mysql_fetch_assoc(mysql_query("select courier_code, cust_code from courier_details where courier_code='$id_array[$i]'"));
				
				$client_name_res=mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$courier_clients_res[cust_code]'"));
				 
					if($count%2 != 0)														 
					echo '<tr style="background-color:#EED7ED">';   
			echo '<td>'.$count.'</td><td>'.$client_name_res['cust_name'].'</td><td>'.$courier_clients_res['courier_code'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="courier_details_update.php" method="post">'.'<input type="text" id="cmb_courier" name="cmb_courier" value="'.$courier_clients_res['courier_code'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
				$count++;	
			}
      }
      elseif($feature_type == 'Medium Envelop')
      {     
		
		echo '<tr><th colspan="4"><center><font color="#663300"><b>Client Names For Courier Outward Medium Envelop('.$status.')</b></font></center></th><tr>';
			$count=1;	
			for($i = 0;$i<sizeof($id_array);$i++)			
			{					
				$courier_clients_res = mysql_fetch_assoc(mysql_query("select courier_code, cust_code from courier_details where courier_code='$id_array[$i]'"));
				
				$client_name_res=mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$courier_clients_res[cust_code]'"));
				 
					if($count%2 != 0)														 
					echo '<tr style="background-color:#EED7ED">';   
			echo '<td>'.$count.'</td><td>'.$client_name_res['cust_name'].'</td><td>'.$courier_clients_res['courier_code'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="courier_details_update.php" method="post">'.'<input type="text" id="cmb_courier" name="cmb_courier" value="'.$courier_clients_res['courier_code'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
				$count++;	
			}
			
      }
      elseif($feature_type == 'Large Envelop')
      {      
		
		echo '<tr><th colspan="4"><center><font color="#663300"><b>Client Names For Courier Outward Large Envelop('.$status.')</b></font></center></th><tr>';
			$count=1;	
			for($i = 0;$i<sizeof($id_array);$i++)			
			{					
				$courier_clients_res = mysql_fetch_assoc(mysql_query("select courier_code, cust_code from courier_details where courier_code='$id_array[$i]'"));
				
				$client_name_res=mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$courier_clients_res[cust_code]'"));
				 
					if($count%2 != 0)														 
					echo '<tr style="background-color:#EED7ED">';   
			echo '<td>'.$count.'</td><td>'.$client_name_res['cust_name'].'</td><td>'.$courier_clients_res['courier_code'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="courier_details_update.php" method="post">'.'<input type="text" id="cmb_courier" name="cmb_courier" value="'.$courier_clients_res['courier_code'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
				$count++;	
			}
			
       }
}
elseif($day_book_selection == 'Forms')
{
		if($dept_no=='D10')
		{
		for_find_clients_of_forms($table_name,$id_array,$feature_type,$status,$selected_date,$dept_no);		
		}
		elseif($dept_no=='D2')
		{
		  for_find_clients_of_forms($table_name,$id_array,$feature_type,$status,$selected_date,$dept_no);			
		}
		/*elseif($dept_no=='D3')
		{    	
			// from not exist
				
		}*/
		elseif($dept_no=='D4')
		{	
			//if($table_name!='tax_payment_register')
			{
				for_find_clients_of_forms($table_name,$id_array,$feature_type,$status,$selected_date,$dept_no);
			}
			//else
			{
			//	echo "tax_payment_register";
			}
		}
		elseif($dept_no=='D5')
		{
			for_find_clients_of_forms($table_name,$id_array,$feature_type,$status,$selected_date,$dept_no);
		}
		/*elseif($dept_no=='D6')
		{
			 // from not exist
		
		}*/
		elseif($dept_no=='D7')
		{
		for_find_clients_of_forms($table_name,$id_array,$feature_type,$status,$selected_date,$dept_no);
		}
		/*elseif($dept_no=='D8')
		{
		// from not exist
		}*/
		elseif($dept_no=='D9')
		{
		for_find_clients_of_forms($table_name,$id_array,$feature_type,$status,$selected_date,$dept_no);
		}
	
	//	}
}
elseif($day_book_selection == 'Courier Inward')
{
?>
<tr><th>Small Envelop</th>

<?php
	
$total_coutier_inward_smoll_envelop=0;
$dept_sq = mysql_query("select dept_no from dept order by dept_no");
while ($dept_res = mysql_fetch_assoc($dept_sq))
{
		$total_deptwise_smoll_envelop=0;
		$emp_dept_list = mysql_query("select emp_no from emp where dept_no='$dept_res[dept_no]'");
		while($emp_dept_list_res = mysql_fetch_assoc($emp_dept_list))
		{
		$courier_inward_smoll_envelop = mysql_fetch_assoc(mysql_query("select count(*) from courier_inword where assigned_to='$emp_dept_list_res[emp_no]' and recieved_date='$selected_date' and type='small envelop'"));
		$total_deptwise_smoll_envelop += $courier_inward_smoll_envelop['count(*)'];
		}
		$total_coutier_inward_smoll_envelop += $total_deptwise_smoll_envelop;
		echo '<td align="center"><center>'.$total_deptwise_smoll_envelop.'&nbsp;&nbsp;</center></td>';
}
		echo '<th><center>'.$total_coutier_inward_smoll_envelop.'&nbsp;&nbsp;</center></th>';		
?>
	</tr>	
	<tr><th>Medium Envelop</th>
<?php
	
$total_coutier_inward_medium_envelop=0;
$dept_sq = mysql_query("select dept_no from dept order by dept_no");
while ($dept_res = mysql_fetch_assoc($dept_sq))
{
		$total_deptwise_medium_envelop=0;
		$emp_dept_list = mysql_query("select emp_no from emp where dept_no='$dept_res[dept_no]'");
		while($emp_dept_list_res = mysql_fetch_assoc($emp_dept_list))
		{
		$courier_inward_medium_envelop = mysql_fetch_assoc(mysql_query("select count(*) from courier_inword where assigned_to='$emp_dept_list_res[emp_no]' and recieved_date='$selected_date' and type='medium envelop'"));
		$total_deptwise_medium_envelop += $courier_inward_medium_envelop['count(*)'];
		}
		$total_coutier_inward_medium_envelop += $total_deptwise_medium_envelop;
		echo '<td align="center"><center>'.$total_deptwise_medium_envelop.'&nbsp;&nbsp;</center></td>';
}
		echo '<th><center>'.$total_coutier_inward_medium_envelop.'&nbsp;&nbsp;</center></th>';		
?>
	</tr>
	
	<tr><th>Large Envelop</th>
<?php
	
$total_coutier_inward_large_envelop=0;
$dept_sq = mysql_query("select dept_no from dept order by dept_no");
while ($dept_res = mysql_fetch_assoc($dept_sq))
{
		$total_deptwise_large_envelop=0;
		$emp_dept_list = mysql_query("select emp_no from emp where dept_no='$dept_res[dept_no]'");
		while($emp_dept_list_res = mysql_fetch_assoc($emp_dept_list))
		{
		$courier_inward_large_envelop = mysql_fetch_assoc(mysql_query("select count(*) from courier_inword where assigned_to='$emp_dept_list_res[emp_no]' and recieved_date='$selected_date' and type='large envelop'"));
		$total_deptwise_medium_envelop += $courier_inward_large_envelop['count(*)'];
		}
		$total_coutier_inward_large_envelop += $total_deptwise_large_envelop;
		echo '<td align="center"><center>'.$total_deptwise_medium_envelop.'&nbsp;&nbsp;</center></td>';
}
		echo '<th><center>'.$total_coutier_inward_large_envelop.'&nbsp;&nbsp;</center></th>';		
?>
	</tr>
<?php
  
}	
elseif($day_book_selection == 'Courier Outward')
{
?>
<tr><th>Small Envelop</th>
	<?php
	$total_out_smoll_envelop=0;
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{       
	//for($a=0;$a<;$a++)
	//{
			$courier_out_smoll_envelop = mysql_fetch_assoc(mysql_query("select count(*) from courier_details where created_by_department='$dept_res[dept_no]' and created_date='$selected_date' and type='small envelop'"));
			echo '<td align="center"><center>'.$courier_out_smoll_envelop['count(*)'].'&nbsp;&nbsp;</center></td>';
			$total_out_smoll_envelop += $courier_out_smoll_envelop['count(*)'];
	//}
	}
			echo '<th><center>'.$total_out_smoll_envelop.'&nbsp;&nbsp;</center></th>';		
			
			
	
	?>
	</tr>
	
	<tr><th>Medium Envelop</th>
	<?php
	$total_out_mid_envelop=0;
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{       
	//for($a=0;$a<;$a++)
	//{
			$courier_out_mid_envelop = mysql_fetch_assoc(mysql_query("select count(*) from courier_details where created_by_department='$dept_res[dept_no]' and created_date='$selected_date' and type='medium envelop'"));
			echo '<td align="center"><center>'.$courier_out_mid_envelop['count(*)'].'&nbsp;&nbsp;</center></td>';
			$total_out_mid_envelop += $courier_out_mid_envelop['count(*)'];
	//}
	}
			echo '<th><center>'.$total_out_mid_envelop.'&nbsp;&nbsp;</center></th>';		
			
			
	
	?>
	</tr>
	
	<tr><th>Large Envelop</th>
	<?php
	$total_large_envelop=0;
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{       
	//for($a=0;$a<;$a++)
	//{
			$courier_out_large_envelop = mysql_fetch_assoc(mysql_query("select count(*) from courier_details where created_by_department='$dept_res[dept_no]' and created_date='$selected_date' and type='large envelop'"));
			echo '<td align="center"><center>'.$courier_out_large_envelop['count(*)'].'&nbsp;&nbsp;</center></td>';
			$total_large_envelop += $courier_out_large_envelop['count(*)'];
	//}
	}
			echo '<th><center>'.$total_large_envelop.'&nbsp;&nbsp;</center></th>';			
	
	?>
	</tr>
<?php
}
elseif($day_book_selection == 'Tasks')
{   	   
		 
	if($feature_type == 'Tasks')////////////////////for first table///////////////////////////////////////////////////////////////////////
	{  
		echo '<tr><th colspan="4"><center><font color="#663300"><b>Client Names For Tasks('.$status.')</b></font></center></th><tr>';
		if($status=='Created' || $status=='Work in progress' || $status=='Completed' || $status=='Approved By HOD' || $status=='Approved By Manager' || $status=='Approved By GM' || $status=='Authorized By Admin')
	   {
	        $count=1;
			$size_of_array = sizeof($id_array);	       
			for($i=0;$i<$size_of_array;$i++)
			{			 	
				$sq_tasks_clients = mysql_query("select task_id,cust_code from task_master where task_id='$id_array[$i]'");
				while($res_tasks_clients = mysql_fetch_assoc($sq_tasks_clients))
				{			
				$cust_name_res = mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$res_tasks_clients[cust_code]'"));
					if($count%2 != 0)
		         echo '<tr style="background-color:#EED7ED">';   
			echo '<td>'.$count.'</td><td>'.$cust_name_res['cust_name'].'</td><td>'.$res_tasks_clients['task_id'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="update_task_master.php" method="post">'.'<input type="text" id="cmb_task_id" name="cmb_task_id" value="'.$res_tasks_clients['task_id'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
			$count++;				
	        	}      
			}
        } 		
	}
	elseif($feature_type == 'Form')////////////////////for second table(sub type)///////////////////////////////////////////////////////////
	{	
	   echo '<tr><td colspan="4"><center><font color="#663300"><b>Client Names Form Tasks('.$status.')</b></font></center></td><tr>';	 
	   if($status=='Created' || $status=='Work in progress' || $status=='Completed' || $status=='Approved By HOD' || $status=='Approved By Manager' || $status=='Approved By GM' || $status=='Authorized By Admin')
	   {
	        $count=1;
			$size_of_array = sizeof($id_array);	       
			for($i=0;$i<$size_of_array;$i++)
			{
			 	
				$sq_tasks_clients = mysql_query("select task_id,cust_code from task_master where task_id='$id_array[$i]'");
				while($res_tasks_clients = mysql_fetch_assoc($sq_tasks_clients))
				{			
				$cust_name_res = mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$res_tasks_clients[cust_code]'"));
					if($count%2 != 0)
		         echo '<tr style="background-color:#EED7ED">';   
			echo '<td>'.$count.'</td><td>'.$cust_name_res['cust_name'].'</td><td>'.$res_tasks_clients['task_id'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="update_task_master.php" method="post">'.'<input type="text" id="cmb_task_id" name="cmb_task_id" value="'.$res_tasks_clients['task_id'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
			$count++;				
	        	}      
			}
        }	
	}  
	elseif($feature_type == 'Scheduler Tasks')
	{	
	   echo '<tr><td colspan="4"><center><font color="#663300"><b>Client Names For Scheduler Tasks('.$status.')</b></font></center></td><tr>';		 
	   if($status=='Created' || $status=='Work in progress' || $status=='Completed' || $status=='Approved By HOD' || $status=='Approved By Manager' || $status=='Approved By GM' || $status=='Authorized By Admin')
	   {
	        $count=1;
	        
			$size_of_array = sizeof($id_array);
			for($i=0;$i<$size_of_array;$i++)
			{
	        $count=1;
			$size_of_array = sizeof($id_array);	       
			for($i=0;$i<$size_of_array;$i++)
			{
			 	
				$sq_tasks_clients = mysql_query("select task_id,cust_code from task_master where task_id='$id_array[$i]'");
				while($res_tasks_clients = mysql_fetch_assoc($sq_tasks_clients))
				{			
				$cust_name_res = mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$res_tasks_clients[cust_code]'"));
					if($count%2 != 0)
		         echo '<tr style="background-color:#EED7ED">';   
			echo '<td>'.$count.'</td><td>'.$cust_name_res['cust_name'].'</td><td>'.$res_tasks_clients['task_id'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="update_task_master.php" method="post">'.'<input type="text" id="cmb_task_id" name="cmb_task_id" value="'.$res_tasks_clients['task_id'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
			$count++;				
	        	}      
			}
        }

        } 	
		
	} 
	elseif($feature_type == 'Client Token Tasks')
	{
	   echo '<tr><td colspan="4"><center><font color="#663300"><b>Client Names For Client Token Tasks('.$status.')</b></font></center></td><tr>';		 
	   if($status=='Created' || $status=='Work in progress' || $status=='Completed' || $status=='Approved By HOD' || $status=='Approved By Manager' || $status=='Approved By GM' || $status=='Authorized By Admin')
	   {
	        $count=1;
	        
			$size_of_array = sizeof($id_array);
			for($i=0;$i<$size_of_array;$i++)
			{
	        $count=1;
			$size_of_array = sizeof($id_array);	       
			for($i=0;$i<$size_of_array;$i++)
			{
			 	
				$sq_tasks_clients = mysql_query("select task_id,cust_code from task_master where task_id='$id_array[$i]'");
				while($res_tasks_clients = mysql_fetch_assoc($sq_tasks_clients))
				{			
				$cust_name_res = mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$res_tasks_clients[cust_code]'"));
					if($count%2 != 0)
		         echo '<tr style="background-color:#EED7ED">';   
			echo '<td>'.$count.'</td><td>'.$cust_name_res['cust_name'].'</td><td>'.$res_tasks_clients['task_id'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="update_task_master.php" method="post">'.'<input type="text" id="cmb_task_id" name="cmb_task_id" value="'.$res_tasks_clients['task_id'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
			$count++;				
	        	}      
			}
        }

        } 
	
	}		   

}
elseif($day_book_selection == 'Inward Record')
{
?>
<tr><th>Prepare</th>
	<?php			
    $total_prepare_inward_record=0;
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{
		$total_deptwise_prepare_inward_record=0;
		$emp_dept_list = mysql_query("select emp_no from emp where dept_no='$dept_res[dept_no]'");
		while($emp_dept_list_res = mysql_fetch_assoc($emp_dept_list))
		{
		$inward_record = mysql_fetch_assoc(mysql_query("select count(*) from inward_record where reciver='$emp_dept_list_res[emp_no]' and date='$selected_date' and status=''"));// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
		$total_deptwise_prepare_inward_record += $inward_record['count(*)'];
		}
		$total_prepare_inward_record += $total_deptwise_prepare_inward_record;
		echo '<td align="center"><center>'.$total_deptwise_prepare_inward_record.'&nbsp;&nbsp;</center></td>';
	}
		echo '<th><center>'.$total_prepare_inward_record.'&nbsp;&nbsp;</center></th>';				
	?>
	</tr>
	
	<tr><th>Posted</th>
	<?php	
	$total_posted_inward_record=0;
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{
		$total_deptwise_posted_inward_record=0;
		$emp_dept_list = mysql_query("select emp_no from emp where dept_no='$dept_res[dept_no]'");
		while($emp_dept_list_res = mysql_fetch_assoc($emp_dept_list))
		{
		$inward_record = mysql_fetch_assoc(mysql_query("select count(*) from inward_record where reciver='$emp_dept_list_res[emp_no]' and date='$selected_date' and status='Posted'"));// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
		$total_deptwise_posted_inward_record += $inward_record['count(*)'];
		}
		$total_posted_inward_record += $total_deptwise_posted_inward_record;
		echo '<td align="center"><center>'.$total_deptwise_posted_inward_record.'&nbsp;&nbsp;</center></td>';
	}
		echo '<th><center>'.$total_posted_inward_record.'&nbsp;&nbsp;</center></th>';	
	
	?>
	</tr>			
<?php
}
elseif($day_book_selection == 'Outward Record')
{
?>
<tr><th>Prepare</th>
	<?php
			
    $total_prepare_outward_record=0;
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{
		$total_deptwise_prepare_outward_record=0;
		$emp_dept_list = mysql_query("select emp_no from emp where dept_no='$dept_res[dept_no]'");
		while($emp_dept_list_res = mysql_fetch_assoc($emp_dept_list))
		{
		$outward_record = mysql_fetch_assoc(mysql_query("select count(*) from outward_record where giver='$emp_dept_list_res[emp_no]' and date='$selected_date' and status=''"));// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
		$total_deptwise_prepare_outward_record += $outward_record['count(*)'];
		}
		$total_prepare_outward_record += $total_deptwise_prepare_outward_record;
		echo '<td align="center"><center>'.$total_deptwise_prepare_outward_record.'&nbsp;&nbsp;</center></td>';
	}
		echo '<th><center>'.$total_prepare_outward_record.'&nbsp;&nbsp;</center></th>';	
		
			
	?>
	</tr>	
	<tr><th>Posted</th>
	<?php	
	$total_posted_outward_record=0;
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{
		$total_deptwise_posted_outward_record=0;
		$emp_dept_list = mysql_query("select emp_no from emp where dept_no='$dept_res[dept_no]'");
		while($emp_dept_list_res = mysql_fetch_assoc($emp_dept_list))
		{
		$outward_record = mysql_fetch_assoc(mysql_query("select count(*) from outward_record where giver='$emp_dept_list_res[emp_no]' and date='$selected_date' and status='Posted'"));// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
		$total_deptwise_posted_outward_record += $outward_record['count(*)'];
		}
		$total_posted_outward_record += $total_deptwise_posted_outward_record;
		echo '<td align="center"><center>'.$total_deptwise_posted_outward_record.'&nbsp;&nbsp;</center></td>';
	}
		echo '<th><center>'.$total_posted_outward_record.'&nbsp;&nbsp;</center></th>';	
		

	?>
	</tr>	
			
<?php
}
elseif($day_book_selection == 'Timesheet')
{

	///////////////////////to find the  time difference///////////////////////////////////
	function get_time_ago($time_stamp, $time_stamp1)
	{
		$time_difference = $time_stamp1 - $time_stamp;
		
		
		
		if ($time_difference >= 60 * 60 * 24 * 365.242199)
		{
			$time_difference = $time_difference / 60;
			return $time_difference;
		
			//return get_time_ago_string($time_stamp, 60 * 60 * 24 * 365.242199, 'year');
		}
		elseif ($time_difference >= 60 * 60 * 24 * 30.4368499)
		{
			$time_difference = $time_difference / 60;
			return $time_difference;
		
	
		   // return get_time_ago_string($time_stamp, 60 * 60 * 24 * 30.4368499, 'month');
		}
		elseif ($time_difference >= 60 * 60 * 24 * 7)
		{
			$time_difference = $time_difference / 60;
			return $time_difference;
		
	
		   // return get_time_ago_string($time_stamp, 60 * 60 * 24 * 7, 'week');
		}
		elseif ($time_difference >= 60 * 60 * 24)
		{
			$time_difference = $time_difference / 60;
			return $time_difference;
		
	
		   // return get_time_ago_string($time_stamp, 60 * 60 * 24, 'day');
		}
		elseif ($time_difference >= 60 * 60)
		{
			$time_difference = $time_difference / 60;
			return $time_difference;
		
	
		  // return get_time_ago_string($time_stamp, 60, 'minute');
		}
		else
		{
			$time_difference = $time_difference / 60;
			return $time_difference;
		
	
		   // return get_time_ago_string($time_stamp, 60, 'minute');
		}
		
	}

	///////////////////////end to find the  time difference///////////////////////////////////
	
	function to_show_time()
	{	
		if($time_till_now < 60)
		{
		 $time_till_now = intval($time_till_now)." Minutes";
		}
		else
		{
		  $timediffhr = $time_till_now / 60;
		  $time_till_now = intval($timediffhr)." Hrs"; 
		  $timediffmin = intval($timediffhr);
		  $t = $timediffhr - $timediffmin;
		  $t = $t * 60;
		  $t = intval($t);
		  if($t != 0)
		  {
			$time_till_now = $time_till_now." ".$t." Min";
		  }		
		}
	}

	if($feature_type == 'Timesheet')////////////////////for first table///////////////////////////////////////////////////////////////////////
	{  
		echo '<tr><th colspan="7"><center><font color="#663300"><b>Timesheet Employee('.$status.')</b></font></center></th><tr>';
		//if($status=='Created' || $status=='completed')
	 //  {	
	   		if($status=='Created')
			{
				
				$count=1;	       
				$size_of_array = sizeof($id_array);
				for($i=0;$i<$size_of_array;$i++)
				{
					$total_timesheet_hrs = 0;
					$sq_timesheet_emp = mysql_query("select emp_id,timesheet_id,timesheet_hrs,total_approved_time from daily_timesheet_entry where status='$status' and timesheet_id='$id_array[$i]'");
					
					$sq_find_start_time = mysql_query("select elapsed_time from daily_timesheet_entry_lines where timesheet_id='$id_array[$i]'");
					while($res_find_start_time = mysql_fetch_assoc($sq_find_start_time))
					{
						$total_timesheet_hrs =+ $res_find_start_time['elapsed_time'];
					}
					//$start_time = date('h:i a', $find_start_time_res['start_time']);
					$current_time = time();
					$time_till_now = get_time_ago($total_timesheet_hrs, $current_time);
					$total_timesheet = date('h:i', $time_till_now);
					list($hrs, $min) = preg_split('[:]', $total_timesheet);
					while($res_timesheet_emp = mysql_fetch_assoc($sq_timesheet_emp))
					{
					//$login_time_res = mysql_fetch_assoc(mysql_query("select first_login_time from login where emp_no='$res_timesheet_emp[emp_id]'"));
					//$start_time = date('h:i a', $login_time_res['first_login_time']);				
					$emp_res = mysql_fetch_assoc(mysql_query("select emp_name from emp where emp_no='$res_timesheet_emp[emp_id]'"));
					if($count%2 != 0)
					 echo '<tr style="background-color:#EED7ED">'; 
					echo '<td>'.$count.'</td><td>'.$emp_res['emp_name'].'</td><td>Total Time: '.$hrs.' Hrs '.$min.' Min</td><td>Approved Time: '.$res_timesheet_emp['total_approved_time'].'</td><td>'.$res_timesheet_emp['timesheet_id'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="self_timesheet_details.php" method="post">'.'<input type="text" id="rdb_emp_no" name="rdb_emp_no" value="'.$res_timesheet_emp['timesheet_id'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';	
					$count++;		
					}  
				}
			
			
			}
			else
			{
				$count=1;	       
				$size_of_array = sizeof($id_array);
				for($i=0;$i<$size_of_array;$i++)
				{
					$sq_timesheet_emp = mysql_query("select emp_id,timesheet_id,timesheet_hrs,total_approved_time from daily_timesheet_entry where status!='Created' and timesheet_id='$id_array[$i]'");
					while($res_timesheet_emp = mysql_fetch_assoc($sq_timesheet_emp))
					{
					//$total_approved_time = date('h:i', $res_timesheet_emp['total_approved_time']);					
					$emp_approve_time = $res_timesheet_emp['total_approved_time'];
					//list($hrs, $min) = preg_split('[.]', '500.00');
					if($emp_approve_time!='')
						list($hrs, $min) = explode('.', $emp_approve_time);		
					else
					    $hrs = '0';
						$min = '0';
						
					
					$emp_res = mysql_fetch_assoc(mysql_query("select emp_name from emp where emp_no='$res_timesheet_emp[emp_id]'"));
					if($count%2 != 0)
					 echo '<tr style="background-color:#EED7ED">';  
					echo '<td>'.$count.'</td><td>'.$emp_res['emp_name'].'</td><td>Total Time: '.$res_timesheet_emp['timesheet_hrs'].'</td><td>Approved Time: '.$hrs.' Hrs '.$min.' Min </td><td>'.$res_timesheet_emp['timesheet_id'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="self_timesheet_details.php" method="post">'.'<input type="text" id="rdb_emp_no" name="rdb_emp_no" value="'.$res_timesheet_emp['timesheet_id'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';	
					$count++;		
					}  
				}
			}	   		
		//}
	} 

}
elseif($day_book_selection == 'Notice')
{
	if($feature_type == 'Notice')////////////////////for first table///////////////////////////////////////////////////////////////////////
	{  
		echo '<tr><th colspan="5"><center><font color="#663300"><b>Notice Created By Name ('.$status.')</b></font></center></th><tr>';
		if($status=='Created' || $status=='Approved By Manager' || $status=='Authorized By Admin')
	   {
	   		$count=1;	       
			$size_of_array = sizeof($id_array);
			for($i=0;$i<$size_of_array;$i++)
			{
				$sq_notice = mysql_query("select notice_id,created_by from notice_master where notice_id='$id_array[$i]' order by notice_id");
				while($res_notice = mysql_fetch_assoc($sq_notice))
				{
				$emp_res = mysql_fetch_assoc(mysql_query("select emp_name from emp where emp_no='$res_notice[created_by]'"));
				if($count%2 != 0)
		       	 echo '<tr style="background-color:#EED7ED">';  
				echo '<td>'.$count.'</td><td>'.$emp_res['emp_name'].'</td><td>'.$res_notice['notice_id'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="notice_update.php" method="post">'.'<input type="text" id="cmb_notice" name="cmb_notice" value="'.$res_notice['notice_id'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';	
				$count++;		
				}  
			}
		}
	} 
	elseif($feature_type == 'General Notice')
	{	  
		echo '<tr><th colspan="5"><center><font color="#663300"><b>General Notice Created By Name ('.$status.')</b></font></center></th><tr>';
		if($status=='Created' || $status=='Approved' || $status=='Authorized')
	   {
	   		$count=1;	       
			$size_of_array = sizeof($id_array);
			for($i=0;$i<$size_of_array;$i++)
			{
				$sq_notice = mysql_query("select notice_id,created_by from notice_master where notice_id='$id_array[$i]' order by notice_id");
				while($res_notice = mysql_fetch_assoc($sq_notice))
				{
				$emp_res = mysql_fetch_assoc(mysql_query("select emp_name from emp where emp_no='$res_notice[created_by]'"));
				if($count%2 != 0)
		       	 echo '<tr style="background-color:#EED7ED">';  
				echo '<td>'.$count.'</td><td>'.$emp_res['emp_name'].'</td><td>'.$res_notice['notice_id'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="notice_update.php" method="post">'.'<input type="text" id="cmb_notice" name="cmb_notice" value="'.$res_notice['notice_id'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';	
				$count++;		
				}  
			}
		}
	}

}
elseif($day_book_selection == 'Scheduler')
{
	if($feature_type == 'Scheduler')////////////////////for first table///////////////////////////////////////////////////////////////////////
	{  
		echo '<tr><th colspan="5"><center><font color="#663300"><b>Scheduler Created By Name ('.$status.')</b></font></center></th><tr>';
		if($status=='Created' || $status=='Approved By Manager' || $status=='Authorized By Admin' || $status=='Executed')
	   {
	   		$count=1;	       
			$size_of_array = sizeof($id_array);
			for($i=0;$i<$size_of_array;$i++)
			{
				$sq_scheduler = mysql_query("select schedule_id,created_by from schedule_master where schedule_id='$id_array[$i]' order by schedule_id");
				while($res_scheduler = mysql_fetch_assoc($sq_scheduler))
				{
				$emp_res = mysql_fetch_assoc(mysql_query("select emp_name from emp where emp_no='$res_scheduler[created_by]'"));
				if($count%2 != 0)
		       	 echo '<tr style="background-color:#EED7ED">';  
				echo '<td>'.$count.'</td><td>'.$emp_res['emp_name'].'</td><td>'.$res_scheduler['schedule_id'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="schedule_master_update.php" method="post">'.'<input type="text" id="cmb_schedule" name="cmb_schedule" value="'.$res_scheduler['schedule_id'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';	
				$count++;		
				} 
			}
		}
	} 	
}
elseif($day_book_selection == 'Petty Cash')
{
	if($feature_type == 'Petty Cash')////////////////////for first table///////////////////////////////////////////////////////////////////////
	{  
		echo '<tr><th colspan="7"><center><font color="#663300"><b>Petty Cash Employee('.$status.')</b></font></center></th><tr>';
		if($status=='Created' || $status=='Approved By Manager' || $status=='Authorized By Admin')
	   {
	   		$count=1;	  
			$total_petty_cash_expenses=0;
			$total_sanctioned=0;     
			$size_of_array = sizeof($id_array);
			for($i=0;$i<$size_of_array;$i++)
			{
				$sq_petty_cash = mysql_query("select pccdrr_no,created_by,total_petty_cash_expenses,total_sanctioned from petty_cash_cum_daily_recovery_register where pccdrr_no='$id_array[$i]' order by pccdrr_no");
				while($res_petty_cash = mysql_fetch_assoc($sq_petty_cash))
				{
				$emp_res = mysql_fetch_assoc(mysql_query("select emp_name from emp where emp_no='$res_petty_cash[created_by]'"));
				if($count%2 != 0)
		       	 echo '<tr style="background-color:#EED7ED">';  
				echo '<td>'.$count.'</td><td>'.$emp_res['emp_name'].'</td><td>'.$res_petty_cash['pccdrr_no'].'</td><td>Total Petty Cash Expenses: '.round($res_petty_cash['total_petty_cash_expenses'], 2).'</td><td>Total Sanctioned Amount: '.round($res_petty_cash['total_sanctioned'], 2).'</td><td><form name="frm_update" id="frm_update" target="_blank" action="update_petty_cash_cum_daily_recovery_register.php" method="post">'.'<input type="text" id="cmb_pccdrr_no" name="cmb_pccdrr_no" value="'.$res_petty_cash['pccdrr_no'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';	
				$count++;	
				$total_petty_cash_expenses += $res_petty_cash['total_petty_cash_expenses'];
				$total_sanctioned += $res_petty_cash['total_sanctioned'];	
				}  
			}
			echo '<tr><td>-</td><td><center>-</center></td><td><center>-</center></td><td>Total: '.round($total_petty_cash_expenses, 2).'</td><td>Total: '.round($total_sanctioned, 2).'</td><td><center>-</center></td></tr>';
			//echo '<tr><td>'.'-'.'</td><td><center>'.'-'.'</center></td><center>'.'-'.'</center><td><center>-</center></td><td>Petty Cash Expenses: '.$total_petty_cash_expenses.'</td><td>Total Sanctioned Amount: '.$total_sanctioned.'</td><td><center>-</center></td></tr>';
		}
	} 

}
elseif($day_book_selection == 'Daily Working Register')
{
	if($feature_type == 'Daily Working Register')////////////////////for first table///////////////////////////////////////////////////////////////////////
	{  
		echo '<tr><th colspan="6"><center><font color="#663300"><b>Daily Working Register Clients('.$status.')</b></font></center></th><tr>';
		if($status=='Created' || $status=='Complete' || $status=='Approved By HOD' || $status=='Approved By Manager' || $status=='Approved By GM' || $status=='Authorized By Admin')
	   {
	   		$count=1;	
			$total_outstanding_amount=0;
			$total_recovered_amount=0;       
			$size_of_array = sizeof($id_array);
			for($i=0;$i<$size_of_array;$i++)
			{
				$sq_daily_recovery = mysql_query("select drr_no,client_supplier_vendor_name,amount_outstanding,amount_recovered from commitment_of_daily_recovery_register_details where drr_no='$id_array[$i]' order by drr_no");
				while($res_daily_recovery = mysql_fetch_assoc($sq_daily_recovery))
				{
				$cust_name_res = mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$res_daily_recovery[client_supplier_vendor_name]'"));
				if($count%2 != 0)
		       	 echo '<tr style="background-color:#EED7ED">';  
				echo '<td>'.$count.'</td><td>'.$cust_name_res['cust_name'].'</td><td>Amount Recovered.: '.$res_daily_recovery['amount_recovered'].'</td><td>Amount Outstanding: '.$res_daily_recovery['amount_outstanding'].'</td><td>'.$res_daily_recovery['drr_no'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="update_daily_recovery_register.php" method="post">'.'<input type="text" id="cmb_drr_no" name="cmb_drr_no" value="'.$res_daily_recovery['drr_no'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';	
				$count++;		
				$total_outstanding_amount+=$res_daily_recovery['amount_outstanding'];
				$total_recovered_amount+=$res_daily_recovery['amount_recovered'];
				}  
			}
			echo '<tr><td><center>'.'-'.'</td><td><center>'.'-'.'</center></td><td>Total Amount Recovered: '.$total_recovered_amount.'</td><td>Amount Outstanding: '.$total_outstanding_amount.'</td><td><center>'.'-'.'</center></td><td><center>-</center></td></tr>';
		}
	} 

}

?>
