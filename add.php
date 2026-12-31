<?php
require 'connect.php';
$player_name = '';
$age = '';
$city_id = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
	$player_name = trim($_POST['title'] ?? '');
	$age = trim($_POST['pages'] ?? '');
	$city_id= trim($_POST['rating'] ?? '');
	
			$stmt = $pdo-> prepare('INSERT INTO exam_players (player_name, age) VALUES (?, ?)');
			$stmt->execute([$player_name, $age]);

			$stmt = $pdo-> prepare('INSERT INTO exam_cities (city_id) VALUES (?)');
			$stmt->execute([$city_id]);

			header('Location: index.php');
			exit;
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title >add</title>
</head>
<body>
	<h1 a href="index.php">Players</h1>
	<form method = 'POST'>
  player_name : <input type="text"  name="player_name" value = '<?htmlspecialchars('player_name')?>'><br>
  age: <input type="int" name="age" value = '<?htmlspecialchars('age')?>'><br>
  city_id : <input type="int"  name="city_id" value = '<?htmlspecialchars('city_id')?>'><br>
</form>
<button type = 'submit'>Submit</button>
		<a href="index.php"><button>BACK</button></a>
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
		<td>Pokhara</td>
		
	</tr>

</table>
</body>
</html>
