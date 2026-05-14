<?php include('../dbconnect/connection.php'); ?>
	<table class="table" id="room">
										<thead> 
											<tr>
												<th> ID </th>
												<th>Parent First Name</th>
												<th>Parent Last Name</th>
												<th>Address</th>
												<th>Phone</th>
												<th>E-mail</th>
												<th>Student ID</th>
												
												<th>Action</th>
											</tr>
										</thead>
										<tbody>
				
											<?php
											$parent = $connection->query("SELECT * FROM parent ORDER BY student_id ASC");
											while($row=$parent->fetch_array()){?>
											<tr>
												<td><?php echo $row['id']?></td>
												<td><?php echo $row['parent_fname']?></td>
												<td><?php echo $row['parent_lname']?></td>
												<td><?php echo $row['parent_address']?></td>
												<td><?php echo $row['parent_phone']?></td>
												<td><?php echo $row['parent_email']?></td>
												<td><?php echo $row['student_id']?></td>
												
												<td><button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#delete_parent<?php echo $row['id']?>"><span class="glyphicon glyphicon-trash"></span></button>
												<button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#edit_parent<?php echo $row['id']?>"><span class="glyphicon glyphicon-edit"></span></button>
												</td>
											</tr>


											<?php }
											?>	
											
										</tbody>
										
									</table>

