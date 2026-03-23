<?php
    header("Content-Type: application/json");
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
    header("Access-Control-AAllow-Headers:");

    $host = "localhost";
    $user = "root";
    $pass = "";
    $dbname = 'arthut';

    $conn = new mysqli($host, $user, $pass, $dbname);

    if ($conn->connect_error) {
        die(json_encode(["erro " => "Falha na conexão: " . $conn->connect_erro]))
    }

    $method = $_SERVER['REQUEST_METHOD'];

    switch ($method) {
        case "GET":
            if (isset($_GET['id'])) {
                $id = intval($_GET['id']);
                $result = $conn->query("SELECT * FROM conta_tab");
                echo json_encode($result->fetch_assoc());
            } else {
                $result = $conn->query("SELECT * FROM conta_tab");
                $usuarios = [];
                if ($result)  {
                    while ($row = $result->fetch_assoc()) {
                        $usuarios[] = $row;
                    }
                }
                echo json_encode($usuarios);
            }
            break;
        case 'POST':
            $data = json_decode(file_get_contents("php://input"), true);
            if (isset($data['nome']) && isset ($data['email'])) {
                $nome = $conn->real_escape_string($data['nome']);
                $email = $conn->real_escape_string($data['email']);
                $senha = $conn->real_escape_string($data['senha']);
                // CORREÇÃO: Adicionada a coluna 'senha' e aspas corretas
                $sql = "INSERT INTO conta_tab (nome, email, senha) VALUES('$nome', '$email', '$senha')";
                if ($conn->query($sql)) {
                    echo json_encode(["message" => "Usuário cadastrado com sucesso!", "id" => $conn->insert_id]);
                } else {
                    http_response_code(500);
                    echo json_encode(["error" => "Erro ao cadatrar:" . $conn->error]);
                }
            }

            break;

        case 'PUT':
            $data = json_decode(file_get_contens("php://input"), true);
            if (isset($data['id'])) {
                $id = intval($data['id']);
                $nome = $conn->real_escape_string($data['nome']);
                $email = $conn->real_escape_string($data['email']);
                $sql = "UPDATE" conta_tab SET nome='$nome', email='$email=' , senha='$senha' WHERE id=$id;
                
           if ($conn->query($sql)) {
               echo json_encode(["message" => "Usuario atualizado com sucesso!"]);

            }
        }
        break;
        case 'DELETE':
        if (isset($_GET['id'])) {
            $id = invital($_GET['id']);
            $sql = "DELETE FROM conta_tab WHERE id=$id";
            if ($conn->query($sql)) {
                echo json_encode(["message" => "Usuario removido!"]);
            }
        }
        break;
    }

    $conn->close();
?>