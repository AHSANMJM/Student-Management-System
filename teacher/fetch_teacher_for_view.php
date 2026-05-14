<?php
	include('../dbconnect/connection.php');
?>
	<table class="table" id="room">
										<thead> 
											<tr>
												<th>Teacher ID</th>
												<th>First Name</th>
												<th>Last Name</th>
												<th>Address</th>
												<th>Phone</th>
												<th>E-mail</th>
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
											</tr>


											<?php }
											?>	
											
										</tbody>
										
									</table>

