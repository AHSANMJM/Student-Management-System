<?php include('../dbconnect/connection.php'); ?>
	<table class="table" id="room">
		<thead> 
			<tr>
				<th> Student ID </th>
				<th> First Name </th>
				<th> Last Name </th>
				<th> Gender </th>
				<th> Date of Birth </th>
				<th> Address </th>
				<th> Ciy </th>
				<th> Phone </th>
				<th> E-mail </th>
				<th> Parent Name </th>
				<th> Blood Group</th>
				<th> Batch ID </th>
				<th> Branch ID </th>
				<th> Course ID </th>
				
				<th>Action</th>
			</tr>
		</thead>
		<tbody>
		<?php
			$students = $connection->query("SELECT * FROM students ORDER BY student_id ASC");
			while($row=$students->fetch_array()){?>
			<tr>
				<td><?php echo @$row['student_id']?></td>
				<td><?php echo @$row['first_name']?></td>
				<td><?php echo @$row['last_name']?></td>
				<td><?php echo @$row['gender']?></td>
				<td><?php echo @$row['birthday']?></td>
				<td><?php echo @$row['address']?></td>
				<td><?php echo @$row['city']?></td>
				<td><?php echo @$row['phone_no']?></td>
				<td><?php echo @$row['email_id']?></td>
				<td><?php echo @$row['parent_fname']?></td>
				<td><?php echo @$row['blood_group']?></td>
				<td><?php echo @$row['batch']?></td>
				<td><?php echo @$row['branch_id']?></td>
				<td><?php echo @$row['course_id']?></td>
											
				<td><button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#delete_student<?php echo $row['id']?>"><span class="glyphicon glyphicon-trash"></span></button>
				<button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#edit_student<?php echo $row['id']?>"><span class="glyphicon glyphicon-edit"></span></button>
				</td>
			</tr>
										<?php }  ?>	
			</tbody>
		</table>

