-- --------------------------------------------------------
-- Tabela: usuarios
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS 'usuarios' (
    'id' INT AUTO_INCREMENT PRIMARY KEY,
    'nome' VARCHAR(100) NOT NULL,
    'senha' VARCHAR(255) NOT NULL, -- Armazenar HASH da senha!
    'data_cadastro' TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    'tipo' ENUM('administrador', 'gerente', 'usuario') NOT NULL DEFAULT 'usuario'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Tabela: empresas
-- Adicionando campos essenciais (Código, CNPJ, Razão Social, etc.) e campos e-Social relevantes
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS 'empresas' (
    'id' INT AUTO_INCREMENT PRIMARY KEY,
    'codigo_empresa' VARCHAR(20) UNIQUE NOT NULL COMMENT 'Código interno da empresa',
    'cnpj' VARCHAR(14) UNIQUE NOT NULL,
    'razao_social' VARCHAR(255) NOT NULL,
    'nome_fantasia' VARCHAR(150),
    'cnae' VARCHAR(7) COMMENT 'Classificação Nacional de Atividades Econômicas',
    'natureza_juridica' VARCHAR(4) COMMENT 'Natureza Jurídica (Tabela 05)',
    'data_abertura' DATE,
    'endereco' VARCHAR(255),
    'cep' VARCHAR(8),
    'telefone' VARCHAR(20),
    'email' VARCHAR(100),
    'ind_situacao' ENUM('1', '2') NOT NULL DEFAULT '1' COMMENT 'Indicativo de Situação (1-Ativa, 2-Suspensa/Inativa)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Exemplo: Inserir um usuário administrador (senha: admin123)
-- Sempre use password_hash() no PHP, mas para teste rápido, você pode usar SHA2.
INSERT INTO `usuarios` (`nome`, `senha`, `tipo`) VALUES 
('Admin Geral', SHA2('admin123', 256), 'administrador');