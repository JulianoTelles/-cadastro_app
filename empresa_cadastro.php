<?php
require_once 'includes/db_connect.php';

// Inicialize variáveis
$campos = [
    'codigo_empresa' => '', 'cnpj' => '', 'razao_social' => '', 'nome_fantasia' => '',
    'cnae' => '', 'natureza_juridica' => '', 'data_abertura' => '', 'endereco' => '',
    'cep' => '', 'telefone' => '', 'email' => '',
];
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Limpeza e coleta dos dados
    foreach ($campos as $key => $value) {
        if (isset($_POST[$key])) {
            $campos[$key] = trim($_POST[$key]);
            // Remove formatações de máscaras (CNPJ, CEP)
            if ($key === 'cnpj' || $key === 'cep') {
                $campos[$key] = preg_replace('/\D/', '', $campos[$key]);
            }
        }
    }

    // Validação básica (verificação de campos obrigatórios)
    if (empty($campos['codigo_empresa'])) $erros['codigo_empresa'] = "Código é obrigatório.";
    if (empty($campos['cnpj']) || strlen($campos['cnpj']) !== 14) $erros['cnpj'] = "CNPJ inválido.";
    if (empty($campos['razao_social'])) $erros['razao_social'] = "Razão Social é obrigatória.";

    // Se não houver erros, insere no banco
    if (empty($erros)) {
        $sql = "INSERT INTO empresas (codigo_empresa, cnpj, razao_social, nome_fantasia, cnae, natureza_juridica, data_abertura, endereco, cep, telefone, email) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        if ($stmt = $link->prepare($sql)) {
            $stmt->bind_param("sssssssssss", 
                $campos['codigo_empresa'], $campos['cnpj'], $campos['razao_social'], $campos['nome_fantasia'], 
                $campos['cnae'], $campos['natureza_juridica'], $campos['data_abertura'], $campos['endereco'], 
                $campos['cep'], $campos['telefone'], $campos['email']
            );
            
            if ($stmt->execute()) {
                header("location: empresa_cadastro.php?success=1");
                exit;
            } else {
                // Trata erro de duplicidade (CNPJ ou Código)
                if ($link->errno == 1062) {
                     echo "<div class='alert alert-danger'>Erro: Código de Empresa ou CNPJ já cadastrado.</div>";
                } else {
                     echo "<div class='alert alert-danger'>Erro ao salvar: " . $stmt->error . "</div>";
                }
            }
            $stmt->close();
        }
    }
}
// Fechar o PHP para iniciar o HTML...
?>


<div class="form-container">
    <div class="card">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Cadastro de Empresa (Dados e-Social)</h5>
        </div>
        <div class="card-body">
            <form action="empresa_cadastro.php" method="post" id="formEmpresa">
                
                <h6 class="mt-3 mb-3 text-success">Dados Básicos</h6>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Código Empresa</label>
                        <input type="text" name="codigo_empresa" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">CNPJ (apenas números)</label>
                        <input type="text" name="cnpj" class="form-control" required maxlength="14" oninput="formatCnpj(this)">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Nome Fantasia</label>
                        <input type="text" name="nome_fantasia" class="form-control">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Razão Social</label>
                        <input type="text" name="razao_social" class="form-control" required>
                    </div>
                </div>

                <h6 class="mt-4 mb-3 text-success">Dados e-Social e Contato</h6>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">CNAE</label>
                        <input type="text" name="cnae" class="form-control" maxlength="7">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Natureza Jurídica (e-Social Tabela 05)</label>
                        <input type="text" name="natureza_juridica" class="form-control" maxlength="4">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Data Abertura</label>
                        <input type="date" name="data_abertura" class="form-control">
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">CEP</label>
                        <input type="text" name="cep" class="form-control" maxlength="8" oninput="formatCep(this)">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Telefone</label>
                        <input type="text" name="telefone" class="form-control" oninput="formatPhone(this)">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Endereço Completo</label>
                    <input type="text" name="endereco" class="form-control">
                </div>

                <div class="d-grid gap-2 mt-4">
                    <button type="submit" class="btn btn-success btn-lg">Salvar Cadastro da Empresa</button>
                </div>
            </form>
        </div>
    </div>
</div>