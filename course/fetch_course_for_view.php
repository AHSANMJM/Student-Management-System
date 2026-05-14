<?php include('../dbconnect/connection.php'); ?>
	<table class="table" id="warehouse">
										<thead> 
											<tr>
												<th>Course ID</th>
												<th>course Name</th>
												<th>Course Type</th>
												<th>Course Fee</th>
											</tr>
										</thead>
										<tbody>
											
											<?php
											$courses = $connection->query("SELECT * FROM course ORDER BY course_id ASC");

											while($row=$courses->fetch_array()){?>
											<tr>
												<td><?php echo $row['course_id']?></td>
												<td><?php echo $row['course_name']?></td>
												<td><?php echo $row['course_type']?></td>
												<td><?php echo $row['fee']?>.00</td>
											
											</tr>


											<?php }
											?>	
											
										</tbody>
										
									</table>

