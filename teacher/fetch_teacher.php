<?php
	include('../dbconnect/connection.php');
?>
	<table class="table" id="room">
										<thead> 
											<tr>
												<th>teacher ID</th>
												<th>First Name</th>
												<th>Last Name</th>
												<th>Address</th>
												<th>Phone</th>
												<th>E-mail</th>
												
												<th>Action</th>
											</tr>
										</thead>
										<tbody>
				
											<?php
											$teachers = $connection->query("SELECT * FROM teacher ORDER BY teacher_id ASC");
											while($row=$teachers->fetch_array()){?>
											<tr>
												<td><?php echo $row['teacher_id']?></td>
												<td><?php echo $row['teacher_fname']?></td>
												<td><?php echo $row['teacher_lname']?></td>
												<td><?php echo $row['teacher_address']?></td>
												<td><?php echo $row['teacher_phone']?></td>
												<td><?php echo $row['teacher_email']?></td>
											
												<td><button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#delete_teacher<?php echo $row['teacher_id']?>"><span class="glyphicon glyphicon-trash"></span></button>
												<button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#edit_teacher<?php echo $row['teacher_id']?>"><span class="glyphicon glyphicon-edit"></span></button>
												</td>
											</tr>


											<?php }
											?>	
											
										</tbody>
										
									</table>

