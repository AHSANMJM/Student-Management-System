<?php include('../dbconnect/connection.php'); ?>


	<table class="table" id="room">
		<thead> 
			<tr>
			<th>Course ID</th>
			<th>Project ID</th>
			<th>Duration (months)</th>
			
			<th>Action</th>
			</tr>
		</thead>
		<tbody>
											
	<?php
	$courseprojects = $connection->query("SELECT * FROM courseprojects ORDER BY course_id ASC");
	while($row=$courseprojects->fetch_array()){?>
	<tr>
		<td><?php echo $row['course_id']?></td>
		<td><?php echo $row['project_id']?></td>
		<td>
		<?php echo $row['duration']?> 
		</td>
											
		<td><button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#delete_courseprojects<?php echo $row['id']?>"><span class="glyphicon glyphicon-trash"></span></button>
		<button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#edit_courseprojects<?php echo $row['id']?>"><span class="glyphicon glyphicon-edit"></span></button>
		</td>
	</tr>

<?php } ?>	
											
	</tbody>
</table>

