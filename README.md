# Sistema de Manutencao de Frota

Sistema web para gerenciamento de ordens de servico de veiculos de frota, desenvolvido com PHP puro, MySQL e Bootstrap.

## Tecnologias

- **Backend:** PHP 8.2
- **Banco de Dados:** MySQL 8.0
- **Frontend:** HTML5, CSS3, Bootstrap 5, JavaScript (ES6+)
- **Infraestrutura:** Docker, Docker Compose
- **Servidor Web:** Apache

## Funcionalidades

### Ordens de Servico (OS)
- Criar nova ordem de servico
- Editar status (Pendente, Em Andamento, Finalizado)
- Adicionar observacoes
- Deletar ordens
- Filtrar por status
- Visualizacao em tabela responsiva

### Veiculos
- Cadastrar novos veiculos
- Editar informacoes (modelo, ano, status)
- Alterar status (Ativo, Manutencao, Inativo)
- Deletar veiculos
- Listagem completa

### Dashboard
- Contador de OS pendentes
- Contador de OS em andamento
- Contador de OS finalizadas
- Total geral de ordens

## Como Rodar

### Pre-requisitos
- Docker Desktop instalado
- Porta 8000, 3306 e 8080 disponiveis

### Instalacao

1. Clone o repositorio:
```bash
git clone https://github.com/seu-usuario/sistema-manutencao-frota.git
cd sistema-manutencao-frota
```

2. Inicie os containers Docker:
```bash
docker-compose up -d
```

3. Aguarde a inicializacao (30 segundos)

4. Acesse o sistema:
- **Aplicacao Principal:** http://127.0.0.1:8000
- **PHPMyAdmin:** http://127.0.0.1:8080
  - Usuario: `usuario_app`
  - Senha: `senha_app`

## Estrutura do Projeto

```
sistema-manutencao-frota/
├── api/
│   └── processar.php          # API REST - CRUD completo
├── config/
│   └── db_config.php          # Configuracao de conexao MySQL
├── database/
│   └── schema.sql             # Schema e dados iniciais
├── index.php                  # Interface principal
├── docker-compose.yml         # Orquestracao de containers
└── README.md                  # Documentacao
```

## API Endpoints

| Endpoint | Metodo | Acao | Parametros |
|----------|--------|------|------------|
| `api/processar.php?acao=listar` | GET | Listar OS | `status` (opcional) |
| `api/processar.php?acao=criar` | POST | Criar OS | `veiculo_id`, `descricao_problema` |
| `api/processar.php?acao=atualizar` | POST | Atualizar OS | `os_id`, `status`, `observacoes` |
| `api/processar.php?acao=deletar` | POST | Deletar OS | `os_id` |
| `api/processar.php?acao=veiculos` | GET | Listar veiculos | - |
| `api/processar.php?acao=criar_veiculo` | POST | Criar veiculo | `placa`, `modelo`, `ano`, `status` |
| `api/processar.php?acao=atualizar_veiculo` | POST | Atualizar veiculo | `veiculo_id`, `modelo`, `ano`, `status` |
| `api/processar.php?acao=deletar_veiculo` | POST | Deletar veiculo | `veiculo_id` |
| `api/processar.php?acao=estatisticas` | GET | Obter estatisticas | - |

## Comandos Uteis

### Parar containers
```bash
docker-compose down
```

### Ver logs
```bash
docker-compose logs -f
```

### Reiniciar banco de dados
```bash
docker-compose down
docker-compose up -d
```

### Acessar MySQL via terminal
```bash
docker-compose exec mysql mysql -uusuario_app -psenha_app sistema_frota
```

## Banco de Dados

### Tabelas

**veiculos**
- `id` - ID unico
- `placa` - Placa do veiculo (unica)
- `modelo` - Modelo/marca
- `ano` - Ano de fabricacao
- `status` - ativo, inativo, manutencao

**ordens_servico**
- `id` - ID unico
- `veiculo_id` - FK para veiculos
- `descricao_problema` - Descricao do problema
- `status` - pendente, em_andamento, finalizado
- `data_entrada` - Data de criacao
- `data_conclusao` - Data de finalizacao
- `observacoes` - Observacoes adicionais

## Seguranca

- Prepared Statements para prevenir SQL Injection
- Validacao de dados no backend
- Headers de seguranca configurados
- Charset UTF-8 em todas as respostas

## Autor

Desenvolvido como projeto de demonstracao tecnica.

## Licenca

Este projeto e de codigo aberto para fins educacionais.
