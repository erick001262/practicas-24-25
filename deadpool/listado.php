<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Contactos</title>
    <style>
        table {
            width: 90%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #4682B4;
            color: white;
        }
        .btn-delete, .btn-edit, .btn-exit, .btn-delete-all, .btn-recover, .btn-enter {
            padding: 5px 10px;
            border: none;
            cursor: pointer;
            color: white;
        }
        .btn-delete {
            background-color: red;
        }
        .btn-edit {
            background-color: blue;
        }
        .btn-enter {
            background-color: green;
        }
        .btn-exit {
            background-color: darkgreen;
        }
        .btn-delete-all {
            background-color: darkorange;
        }
        .btn-delete:hover {
            background-color: darkred;
        }
        .btn-edit:hover {
            background-color: darkblue;
        }
        .btn-enter:hover {
            background-color: darkgreen;
        }
        .btn-exit:hover {
            background-color: darkgreen;
        }
        .btn-delete-all:hover {
            background-color: darkorange;
        }
    </style>
</head>
<body>

<h2>Listado de Contactos</h2>

<table>
    <tr>
        <th>Email</th>
        <th>Nombre</th>
        <th>Fecha</th>
        <th>Borrar</th>
        <th>Editar</th>
        <th>Entrar</th>
    </tr>

    <?php
    // Configuración de conexión
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "login";

    // Crear la conexión
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Verificar la conexión
    if ($conn->connect_error) {
        die("Conexión fallida: " . $conn->connect_error);
    }

    // Si se presiona el botón de borrar un registro específico
    if (isset($_POST['delete'])) {
        $id = $conn->real_escape_string($_POST['id']);
        $delete_sql = "DELETE FROM datos WHERE id = $id";
        if ($conn->query($delete_sql) === TRUE) {
            echo "<p>Registro eliminado con éxito.</p>";
        } else {
            echo "<p>Error al eliminar registro: " . $conn->error . "</p>";
        }
    }

    // Si se presiona el botón de borrar todos los registros
    if (isset($_POST['delete_all'])) {
        $delete_all_sql = "DELETE FROM datos";
        if ($conn->query($delete_all_sql) === TRUE) {
            echo "<p>Todos los registros han sido eliminados.</p>";
        } else {
            echo "<p>Error al eliminar todos los registros: " . $conn->error . "</p>";
        }
    }

    // Consulta para obtener los datos de la tabla
    $sql = "SELECT id, email, nombre, fecha FROM datos";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Salida de datos por cada fila
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["nombre"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["fecha"]) . "</td>";
            echo "<td>
                    <form method='POST' onsubmit='return confirm(\"¿Estás seguro de que deseas eliminar este registro?\")'>
                        <input type='hidden' name='id' value='" . $row['id'] . "'>
                        <button type='submit' name='delete' class='btn-delete'>Borrar</button>
                    </form>
                  </td>";
            echo "<td>
                    <form method='POST' action='editar.php'>
                        <input type='hidden' name='id' value='" . $row['id'] . "'>
                        <button type='submit' class='btn-edit'>Editar</button>      
                    </form>
                  </td>";
            echo "<td>
                    <form method='POST' action='entrar.php'>
                        <input type='hidden' name='id' value='" . $row['id'] . "'>
                        <button type='submit' class='btn-enter'>Entrar</button>      
                    </form>
                  </td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='6'>No hay resultados</td></tr>";
    }

    // Cerrar la conexión
    $conn->close();
    ?>
</table>

<!-- Botón para borrar todos los registros -->
<form method="POST" onsubmit='return confirm("¿Estás seguro de que deseas eliminar todos los registros?")'>
    <button type="submit" name="delete_all" class="btn-delete-all">Borrar Todo</button>
</form>

<!-- Botón para salir del listado y volver al login -->
<a href="http://localhost/deadpool/prueba%201.php"><button class="btn-exit">Salir</button></a>

</body>
</html>
