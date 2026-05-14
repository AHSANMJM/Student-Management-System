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
											</tr>


											<?php }
											?>	
											
										</tbody>
										
									</table>

