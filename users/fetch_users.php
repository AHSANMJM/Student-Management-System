<?php include('../dbconnect/connection.php'); ?>
<table class="table" id="room">
	<thead> 
	<tr>
		<th>Username</th>
		<th>Password</th>
		
		<th>Action</th>
	</tr>
	</thead>
	<tbody>
		<?php
			$users = $connection->query("SELECT * FROM users ORDER BY username ASC");
			while($row=$users->fetch_array()){?>
			<tr>
				<td><?php echo $row['username']?></td>
				<td><?php echo $row['password']?></td>
				<td><button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#delete_users<?php echo $row['username']?>"><span class="glyphicon glyphicon-trash"></span></button>
				<button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#edit_users<?php echo $row['username']?>"><span class="glyphicon glyphicon-edit"></span></button>
				</td>
			</tr>
			
		<?php }  ?>	
											
	</tbody>
	</table>