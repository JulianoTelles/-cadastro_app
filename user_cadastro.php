<?php
// Inclui a conexão com o banco de dados
require_once 'includes/db_connect.php';

$nome = $senha = $tipo = "";
$nome_err = $senha_err = $tipo_err = "";

// Processa o formulário
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Validação do Nome
    if (empty(trim($_POST["nome"]))) {
        $nome_err = "Por favor, insira um nome.";
    } else {
        $nome = trim($_POST["nome"]);
    }
    
    // 2. Validação da Senha
    if (empty(trim($_POST["senha"]))) {
        $senha_err = "Por favor, insira uma senha.";
    } elseif (strlen(trim($_POST["senha"])) < 6) {
        $senha_err = "A senha deve ter pelo menos 6 caracteres.";
    } else {
        $senha = trim($_POST["senha"]);
    }
    
    // 3. Validação do Tipo
    $tipos_validos = ['administrador', 'gerente', 'usuario'];
    if (!in_array($_POST["tipo"], $tipos_validos)) {
        $tipo_err = "Tipo de usuário inválido.";
    } else {
        $tipo = $_POST["tipo"];
    }

    // 4. Se não houver erros, insere no banco de dados
    if (empty($nome_err) && empty($senha_err) && empty($tipo_err)) {
        $sql = "INSERT INTO usuarios (nome, senha, tipo) VALUES (?, ?, ?)";
        
        if ($stmt = $link->prepare($sql)) {
            // Criptografa a senha antes de salvar
            $hashed_password = password_hash($senha, PASSWORD_DEFAULT);
            
            // Binda (vincula) as variáveis
            $stmt->bind_param("sss", $param_nome, $param_senha, $param_tipo);
            
            $param_nome = $nome;
            $param_senha = $hashed_password;
            $param_tipo = $tipo;
            
            if ($stmt->execute()) {
                header("location: user_cadastro.php?success=1"); // Redireciona com sucesso
                exit;
            } else {
                echo "<div class='alert alert-danger'>Erro ao executar a consulta. Tente novamente mais tarde.</div>";
            }
            $stmt->close();
        }
    }
}
// Incluir o código HTML base (do item 3.1)
// NOTA: Para simplificar, vou ignorar o cabeçalho e rodapé HTML aqui, mas você deve incluí-los.
?>

<div class="form-container">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Cadastro de Novo Usuário</h5>
        </div>
        <div class="card-body">
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success" role="alert">
                    Usuário cadastrado com sucesso!
                </div>
            <?php endif; ?>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <div class="mb-3">
                    <label class="form-label">Nome Completo</label>
                    <input type="text" name="nome" class="form-control <?php echo (!empty($nome_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $nome; ?>">
                    <span class="invalid-feedback"><?php echo $nome_err; ?></span>
                </div>    
                <div class="mb-3">
                    <label class="form-label">Senha</label>
                    <input type="password" name="senha" class="form-control <?php echo (!empty($senha_err)) ? 'is-invalid' : ''; ?>">
                    <span class="invalid-feedback"><?php echo $senha_err; ?></span>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tipo de Usuário</label>
                    <select name="tipo" class="form-select <?php echo (!empty($tipo_err)) ? 'is-invalid' : ''; ?>">
                        <option value="usuario">Usuário Comum</option>
                        <option value="gerente">Gerente</option>
                        <option value="administrador">Administrador</option>
                    </select>
                    <span class="invalid-feedback"><?php echo $tipo_err; ?></span>
                </div>
                <div class="d-grid gap-2">
                    <input type="submit" class="btn btn-primary" value="Cadastrar Usuário">
                </div>
            </form>
        </div>
    </div>
</div>

<script src="js/script.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>