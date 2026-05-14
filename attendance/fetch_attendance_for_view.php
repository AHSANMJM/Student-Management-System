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
			$branchs = $connection->query("SELECT * FROM attendance ORDER BY attendance ASC");
			while($row=$branchs->fetch_array()){?>
			<tr>
				<td><?php echo $row['attendance']?></td>
			</tr>
			
		<?php }  ?>	
											
	</tbody>
	</table>