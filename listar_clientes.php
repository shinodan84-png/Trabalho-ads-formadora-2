<?php
include('conexao.php');

$sql = "SELECT * FROM cliente";
$result = $conn->query($sql);

echo "<h2>Lista de Clientes</h2>";
echo "<table border='1'><tr><th>ID</th><th>Tipo</th><th>Telefone</th><th>Email</th></tr>";

if ($result->num_rows > 0) {
  while($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['id_cliente']}</td>
            <td>{$row['tipo_cliente']}</td>
            <td>{$row['telefone']}</td>
            <td>{$row['email']}</td>
          </tr>";
  }
} else {
  echo "<tr><td colspan='4'>Nenhum cliente encontrado</td></tr>";
}
echo "</table>";

$conn->close();
?>
