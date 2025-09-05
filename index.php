<!DOCTYPE html>
<html>
<head>
	<title>Agenda Simples</title>
	<meta charset="UTF-8">
</head>
<body>
	<h1>Agenda de Eventos</h1>

<!--Formulário-->
<form action="salvar.php" method="POST">
<label>Data:</label>
<input type="date" name="data" required><br><br>

<label>Hora:</label>
<input type="time" name="hora" required><br><br>


<label>Descrição:</label><br>
<textarea name="descricao" rows="4" cols="40" required></textarea><br><br>

<button type="submit">Salvar Evento</button>
</form>

<h2>Eventos Agendados:</h2>
<ul>
	<?php
if(file_exists("eventos.txt")) {
$eventos = file("eventos.txt",FILE_IGNORE_NEW_LINES);
sort($eventos);

foreach ($eventos as $index => $evento) {
	echo "<li>".htmlspecialchars($evento).

	"<a href='excluir.php?id=$index' onclick='return confirm(\"Excluir este evento?\")'>[Excluir]</a></li>";
	}
}else {
		echo "<li>Nenhum evento agendado.</li>";
	}
		?>
	</ul>
</body>
</html>
