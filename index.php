<?php
require 'connect.php';
$stmt = $pdo -> prepare('SELECT * FROM exam_players');
$stmt -> execute();
$fetch = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="style.css">
	<title><h1>Players</h1></title>
</head>
<body>
	<h1>Players</h1>
	<div content = 'content'>
		<table>
	<form method = 'POST'>
     player_name : <input type="text"  name="player_name" value = '<?htmlspecialchars('player_name')?>'><br>
  age: <input type="int" name="age" value = '<?htmlspecialchars('player_name')?>'><br>
  city_id : <input type="int"  name="city_id" value = '<?htmlspecialchars('player_name')?>'><br>
</form>
<button type = 'submit'>Submit</button>
		<a href="add.php"><button>ADD new player</button></a>
		<?php foreach ($fetch as $row): ?>
			<div class="content">
				<p>player_name: <?= htmlspecialchars($row['player_name'])?></p>
				<p>age: <?= htmlspecialchars($row['age'])?></p>
				<p>city_id: <?= htmlspecialchars($row['cityid'])?></p>
				<a href="add.php?id=<?= $row['player_name']?>"><button>ADD</button></a>
			</div>
		<?php endforeach; ?>
	</form>

	<table border='1'>
	<tr>
		<th>Player_name</th>
		<th>age</th>
		<th>city name</th>
		</th>
	</tr>

	<tr>
		<td>Hari</td>
		<td>12</td>
		<td>Kathmandu</td>

	</tr>
	<tr>
		<td>Ram</td>
		<td>24</td>
		<td>Chitwan</td>
		
	</tr>
	<tr>
		<td>sita</td>
		<td>21</td>
		<td>Dharan</td>
		
	</tr>
	<tr>
		<td>Chari</td>
		<td>23</td>
		<td>Butwal</td>
		
	</tr>
	<tr>
		<td>Gita</td>
		<td>16</td>
		<td>Pokhara/td>
		
	</tr>
</table>
</table>
</div>
</body>
</html>



/* 'SELECT * FROM player_name , age , INNER JOIN city_id FROM exam_players JOIN exam_cities ON exam_players.cityid = exam_cities.city_id'