<?php include('../dbconnect/connection.php'); ?>
<table class="table" id="room">
	<thead> 
	<tr>
		<th>branch ID</th>
		<th>branch Type</th>
		<th>branch Place</th>
		
		<th>Action</th>
	</tr>
	</thead>
	<tbody>
		<?php
			$branchs = $connection->query("SELECT * FROM branch ORDER BY branch_id ASC");
			while($row=$branchs->fetch_array()){?>
			<tr>
				<td><?php echo $row['branch_id']?></td>
				<td><?php echo $row['branch_name']?></td>
				<td><?php echo $row['branch_place']?></td>
				<td><button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#delete_branch<?php echo $row['branch_id']?>"><span class="glyphicon glyphicon-trash"></span></button>
				<button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#edit_branch<?php echo $row['branch_id']?>"><span class="glyphicon glyphicon-edit"></span></button>
				</td>
			</tr>
			
		<?php }  ?>	
											
	</tbody>
	</table>