<?php include('../dbconnect/connection.php'); ?>
	<table class="table" id="warehouse">
										<thead> 
											<tr>
												<th>course ID</th>
												<th>course Name</th>
												<th>Course Type</th>
												<th>Course Fee</th>
												
												<th>Action</th>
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
											
												<td><button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#delete_course<?php echo $row['course_id']?>"><span class="glyphicon glyphicon-trash"></span></button>
												<button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#edit_course<?php echo $row['course_id']?>"><span class="glyphicon glyphicon-edit"></span></button>
												</td>
											</tr>


											<?php }
											?>	
											
										</tbody>
										
									</table>

