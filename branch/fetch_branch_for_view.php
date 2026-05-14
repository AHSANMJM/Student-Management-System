<?php include('../dbconnect/connection.php'); ?>
<table class="table" id="room">
	<thead> 
	<tr>
		<th>Branch ID</th>
		<th>branch Type</th>
		<th>branch Place</th>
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
			</tr>
			
		<?php }  ?>	
											
	</tbody>
	</table>