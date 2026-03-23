<?php
include 'config.php';

$usuario_edit = [
    'id' => '',
    'nome' => '',
    'email' => '',
    'senha' => ''
];
$mod0_edicao = false;

if (isset($GET['editar'])) {
    $id = $GET['editar'];
    $stm = $pdo->prepare("SELECT * FROM conta_tab WHERE id = :id");
    $stm->execute([ 'id' => $id ]);

    $dados = $stm ->fetch(PDO::FETCH_ASSOC);

if ($dados) {
    $usuario_edit = $dados;
    $mod0_edicao = true;
    }
}   
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciamento de Usuários - Fullstack PHP</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f2f5; margin: 0; padding: 20px; display: flex; flex-direction: column; align-items: center; }
        .container { background: white; padding: 25px; border-radius: 12px; width: 100%; max-width: 500px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h1 { color: #1a73e8; text-align: center; margin-top: 0; }
        form { display: flex; flex-direction: column; gap: 10px; margin-bottom: 20px; }
        input { padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 16px; }
        button { padding: 12px; background: #1a73e8; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; }
        button:hover { background: #1557b0; }
        .user-card { background: #fff; border: 1px solid #eee; padding: 15px; border-radius: 8px; margin-top: 10px; display: flex; justify-content: space-between; align-items: center; }
        .user-info { display: flex; flex-direction: column; }
        .actions button { padding: 6px 12px; font-size: 12px; margin-left: 5px; }
        .btn-delete { background: #d93025; }
        .btn-delete:hover { background: #a51d16; }
        .status { text-align: center; font-size: 14px; margin-bottom: 10px; color: #666; }
    </style>
</head>
<body>

    <div class="container">
        <h1>Usuários API PHP</h1>
        <p class="status" id="statusMsg">Carregando usuários...</p>

        <form id="userForm">
            <input type="hidden" id="userId">
            <input type="text" id="userName" placeholder="Nome Completo" required>
            <input type="email" id="userEmail" placeholder="E-mail" required>
            <input type="password" id="userSenha" placeholder="Senha" required>
            <button type="submit" id="btnSubmit">Cadastrar Usuário</button>
        </form>

        <div id="userList">
            <!-- Lista de usuários aparecerá aqui -->
        </div>
    </div>

    <script>
        const API_URL = 'api.php';
        const form = document.getElementById('userForm');
        const userList = document.getElementById('userList');
        const statusMsg = document.getElementById('statusMsg');

        // Buscar usuários
        async function fetchUsers() {
            try {
                const res = await fetch(API_URL);
                const data = await res.json();
                renderUsers(data);
                statusMsg.innerText = data.length + " usuário(s) encontrado(s).";
            } catch (err) {
                statusMsg.innerText = "Erro ao conectar com a API PHP.";
            }
        }

        function renderUsers(users) {
            userList.innerHTML = '';
            users.forEach(user => {
                const div = document.createElement('div');
                div.className = 'user-card';
                div.innerHTML = `
                    <div class="user-info">
                        <strong>${user.nome}</strong>
                        <span>${user.email}</span>
                        <span>${user.senha}</span>
                    </div>
                    <div class="actions">
                        <button onclick="editUser(${user.id}, '${user.nome}', '${user.email}', '${user.senha}')">Editar</button>
                        <button class="btn-delete" onclick="deleteUser(${user.id}, '${user.nome}')">Excluir</button>
                    </div>
                `;
                userList.appendChild(div);
            });
        }

        // Cadastrar ou Editar
        form.onsubmit = async (e) => {
            e.preventDefault();
            const id = document.getElementById('userId').value;
            const nome = document.getElementById('userName').value;
            const email = document.getElementById('userEmail').value;
            const senha = document.getElementById('userSenha').value;

            const method = id ? 'PUT' : 'POST';
            const body = JSON.stringify({ id, nome, email, senha });

            await fetch(API_URL, {
                method: method,
                headers: { 'Content-Type': 'application/json' },
                body: body
            });

            form.reset();
            document.getElementById('userId').value = '';
            document.getElementById('btnSubmit').innerText = 'Cadastrar Usuário';
            fetchUsers();
        };

        function editUser(id, nome, email, senha) {
            document.getElementById('userId').value = id;
            document.getElementById('userName').value = nome;
            document.getElementById('userEmail').value = email;
            document.getElementById('userSenha').value = senha;
            document.getElementById('btnSubmit').innerText = 'Atualizar Usuário';
        }

        async function deleteUser(id, nome) {
            if (confirm(`Deseja excluir este usuário: ${nome} ?`)) {
                await fetch(`${API_URL}?id=${id}`, { method: 'DELETE' });
                fetchUsers();
            }
        }

        fetchUsers();
    </script>
</body>
</html>