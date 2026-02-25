<?php
header('Content-Type: text/html; charset=utf-8');
require_once 'config/db_config.php';
require_once 'api/processar.php';

$gerenciador = new GerenciadorOS();
$stats = $gerenciador->obterEstatisticas();
$ordens = $gerenciador->listarOS();
$veiculos = $gerenciador->obterVeiculos();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Manutencao de Frota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-primary">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">Sistema de Manutencao de Frota</span>
    </div>
</nav>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5>Pendentes</h5>
                    <h2><?= $stats['pendente'] ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5>Em Andamento</h5>
                    <h2><?= $stats['em_andamento'] ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5>Finalizadas</h5>
                    <h2><?= $stats['finalizado'] ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-secondary">
                <div class="card-body">
                    <h5>Total</h5>
                    <h2><?= $stats['total'] ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5>Ordens de Servico</h5>
            <button class="btn btn-primary" onclick="abrirModalNova()">Nova OS</button>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <select class="form-select" onchange="filtrarStatus(this.value)">
                    <option value="">Todos os Status</option>
                    <option value="pendente">Pendente</option>
                    <option value="em_andamento">Em Andamento</option>
                    <option value="finalizado">Finalizado</option>
                </select>
            </div>
            <table class="table table-striped" id="tabelaOS">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Veículo</th>
                        <th>Problema</th>
                        <th>Status</th>
                        <th>Data</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ordens as $os): ?>
                    <tr>
                        <td><?= $os['id'] ?></td>
                        <td><?= $os['placa'] ?> - <?= $os['modelo'] ?></td>
                        <td><?= $os['descricao_problema'] ?></td>
                        <td>
                            <?php
                            $badges = [
                                'pendente' => 'warning',
                                'em_andamento' => 'info',
                                'finalizado' => 'success'
                            ];
                            $badge = $badges[$os['status']] ?? 'secondary';
                            ?>
                            <span class="badge bg-<?= $badge ?>"><?= ucfirst(str_replace('_', ' ', $os['status'])) ?></span>
                        </td>
                        <td><?= date('d/m/Y', strtotime($os['data_entrada'])) ?></td>
                        <td>
                            <button class="btn btn-sm btn-info" onclick="editarOS(<?= $os['id'] ?>)">Editar</button>
                            <button class="btn btn-sm btn-danger" onclick="deletarOS(<?= $os['id'] ?>)">Deletar</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5>Veiculos Cadastrados</h5>
            <button class="btn btn-success" onclick="abrirModalVeiculo()">+ Novo Veiculo</button>
        </div>
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Placa</th>
                        <th>Modelo</th>
                        <th>Ano</th>
                        <th>Status</th>
                        <th>Acoes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($veiculos as $v): ?>
                    <tr>
                        <td><?= $v['id'] ?></td>
                        <td><strong><?= $v['placa'] ?></strong></td>
                        <td><?= $v['modelo'] ?></td>
                        <td><?= $v['ano'] ?></td>
                        <td>
                            <?php
                            $badges_v = [
                                'ativo' => 'success',
                                'inativo' => 'secondary',
                                'manutencao' => 'warning'
                            ];
                            $badge_v = $badges_v[$v['status']] ?? 'secondary';
                            ?>
                            <span class="badge bg-<?= $badge_v ?>"><?= ucfirst($v['status']) ?></span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="editarVeiculo(<?= $v['id'] ?>, '<?= $v['placa'] ?>', '<?= $v['modelo'] ?>', <?= $v['ano'] ?>, '<?= $v['status'] ?>')">Editar</button>
                            <button class="btn btn-sm btn-danger" onclick="deletarVeiculo(<?= $v['id'] ?>, '<?= $v['placa'] ?>')">Deletar</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Nova OS -->
<div class="modal fade" id="modalNova" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nova Ordem de Servico</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formNova">
                    <div class="mb-3">
                        <label>Veículo</label>
                        <select class="form-select" name="veiculo_id" required>
                            <option value="">Selecione</option>
                            <?php foreach ($veiculos as $v): ?>
                            <option value="<?= $v['id'] ?>"><?= $v['placa'] ?> - <?= $v['modelo'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Descricao do Problema</label>
                        <textarea class="form-control" name="descricao_problema" rows="3" required></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="salvarNova()">Salvar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Editar OS -->
<div class="modal fade" id="modalEditar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Ordem de Servico</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formEditar">
                    <input type="hidden" name="os_id" id="edit_os_id">
                    <div class="mb-3">
                        <label>Status</label>
                        <select class="form-select" name="status">
                            <option value="pendente">Pendente</option>
                            <option value="em_andamento">Em Andamento</option>
                            <option value="finalizado">Finalizado</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Observacoes</label>
                        <textarea class="form-control" name="observacoes" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="salvarEdicao()">Salvar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Novo Veiculo -->
<div class="modal fade" id="modalVeiculo" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cadastrar Novo Veiculo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formVeiculo">
                    <div class="mb-3">
                        <label>Placa</label>
                        <input type="text" class="form-control" name="placa" placeholder="Ex: AAA1234" required>
                    </div>
                    <div class="mb-3">
                        <label>Modelo</label>
                        <input type="text" class="form-control" name="modelo" placeholder="Ex: Scania R450" required>
                    </div>
                    <div class="mb-3">
                        <label>Ano</label>
                        <input type="number" class="form-control" name="ano" placeholder="Ex: 2024" min="1990" max="2030" required>
                    </div>
                    <div class="mb-3">
                        <label>Status</label>
                        <select class="form-select" name="status">
                            <option value="ativo">Ativo</option>
                            <option value="manutencao">Manutencao</option>
                            <option value="inativo">Inativo</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" onclick="salvarVeiculo()">Cadastrar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Editar Veiculo -->
<div class="modal fade" id="modalEditarVeiculo" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Veiculo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formEditarVeiculo">
                    <input type="hidden" name="veiculo_id" id="edit_veiculo_id">
                    <div class="mb-3">
                        <label>Placa</label>
                        <input type="text" class="form-control" name="placa" id="edit_placa" readonly>
                    </div>
                    <div class="mb-3">
                        <label>Modelo</label>
                        <input type="text" class="form-control" name="modelo" id="edit_modelo" required>
                    </div>
                    <div class="mb-3">
                        <label>Ano</label>
                        <input type="number" class="form-control" name="ano" id="edit_ano" min="1990" max="2030" required>
                    </div>
                    <div class="mb-3">
                        <label>Status</label>
                        <select class="form-select" name="status" id="edit_status_veiculo">
                            <option value="ativo">Ativo</option>
                            <option value="manutencao">Manutencao</option>
                            <option value="inativo">Inativo</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-warning" onclick="salvarEdicaoVeiculo()">Salvar</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
let modalNova, modalEditar, modalVeiculo, modalEditarVeiculo;

document.addEventListener('DOMContentLoaded', function() {
    modalNova = new bootstrap.Modal(document.getElementById('modalNova'));
    modalEditar = new bootstrap.Modal(document.getElementById('modalEditar'));
    modalVeiculo = new bootstrap.Modal(document.getElementById('modalVeiculo'));
    modalEditarVeiculo = new bootstrap.Modal(document.getElementById('modalEditarVeiculo'));
});

function abrirModalNova() {
    document.getElementById('formNova').reset();
    modalNova.show();
}

async function salvarNova() {
    const form = document.getElementById('formNova');
    const formData = new FormData(form);
    formData.append('acao', 'criar');
    
    try {
        const response = await fetch('api/processar.php', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();
        
        if (data.sucesso) {
            alert('Ordem criada com sucesso!');
            modalNova.hide();
            location.reload();
        } else {
            alert('Erro: ' + data.mensagem);
        }
    } catch (error) {
        alert('Erro ao criar ordem');
    }
}

async function editarOS(id) {
    document.getElementById('edit_os_id').value = id;
    modalEditar.show();
}

async function salvarEdicao() {
    const form = document.getElementById('formEditar');
    const formData = new FormData(form);
    formData.append('acao', 'atualizar');
    
    try {
        const response = await fetch('api/processar.php', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();
        
        if (data.sucesso) {
            alert('Ordem atualizada!');
            modalEditar.hide();
            location.reload();
        } else {
            alert('Erro: ' + data.mensagem);
        }
    } catch (error) {
        alert('Erro ao atualizar');
    }
}

async function deletarOS(id) {
    if (!confirm('Tem certeza que deseja deletar esta OS?')) return;
    
    const formData = new FormData();
    formData.append('acao', 'deletar');
    formData.append('os_id', id);
    
    try {
        const response = await fetch('api/processar.php', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();
        
        if (data.sucesso) {
            alert('Ordem deletada!');
            location.reload();
        } else {
            alert('Erro: ' + data.mensagem);
        }
    } catch (error) {
        alert('Erro ao deletar');
    }
}

function abrirModalVeiculo() {
    document.getElementById('formVeiculo').reset();
    modalVeiculo.show();
}

async function salvarVeiculo() {
    const form = document.getElementById('formVeiculo');
    const formData = new FormData(form);
    formData.append('acao', 'criar_veiculo');
    
    try {
        const response = await fetch('api/processar.php', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();
        
        if (data.sucesso) {
            alert('Veiculo cadastrado com sucesso!');
            modalVeiculo.hide();
            location.reload();
        } else {
            alert('Erro: ' + data.mensagem);
        }
    } catch (error) {
        alert('Erro ao cadastrar veiculo');
    }
}

function editarVeiculo(id, placa, modelo, ano, status) {
    document.getElementById('edit_veiculo_id').value = id;
    document.getElementById('edit_placa').value = placa;
    document.getElementById('edit_modelo').value = modelo;
    document.getElementById('edit_ano').value = ano;
    document.getElementById('edit_status_veiculo').value = status;
    modalEditarVeiculo.show();
}

async function salvarEdicaoVeiculo() {
    const form = document.getElementById('formEditarVeiculo');
    const formData = new FormData(form);
    formData.append('acao', 'atualizar_veiculo');
    
    try {
        const response = await fetch('api/processar.php', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();
        
        if (data.sucesso) {
            alert('Veiculo atualizado com sucesso!');
            modalEditarVeiculo.hide();
            location.reload();
        } else {
            alert('Erro: ' + data.mensagem);
        }
    } catch (error) {
        alert('Erro ao atualizar veiculo');
    }
}

async function deletarVeiculo(id, placa) {
    if (!confirm(`Tem certeza que deseja deletar o veiculo ${placa}?`)) return;
    
    const formData = new FormData();
    formData.append('acao', 'deletar_veiculo');
    formData.append('veiculo_id', id);
    
    try {
        const response = await fetch('api/processar.php', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();
        
        if (data.sucesso) {
            alert('Veiculo deletado com sucesso!');
            location.reload();
        } else {
            alert('Erro: ' + data.mensagem);
        }
    } catch (error) {
        alert('Erro ao deletar veiculo');
    }
}

async function filtrarStatus(status) {
    const url = status ? `api/processar.php?acao=listar&status=${status}` : `api/processar.php?acao=listar`;
    
    try {
        const response = await fetch(url);
        const data = await response.json();
        
        if (data.sucesso) {
            atualizarTabela(data.dados);
        }
    } catch (error) {
        alert('Erro ao filtrar');
    }
}

function atualizarTabela(ordens) {
    const tbody = document.querySelector('#tabelaOS tbody');
    tbody.innerHTML = '';
    
    ordens.forEach(os => {
        const badges = {
            'pendente': 'warning',
            'em_andamento': 'info',
            'finalizado': 'success'
        };
        const badge = badges[os.status] || 'secondary';
        const statusTexto = os.status.replace('_', ' ');
        const data = new Date(os.data_entrada).toLocaleDateString('pt-BR');
        
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${os.id}</td>
            <td>${os.placa} - ${os.modelo}</td>
            <td>${os.descricao_problema}</td>
            <td><span class="badge bg-${badge}">${statusTexto}</span></td>
            <td>${data}</td>
            <td>
                <button class="btn btn-sm btn-info" onclick="editarOS(${os.id})">Editar</button>
                <button class="btn btn-sm btn-danger" onclick="deletarOS(${os.id})">Deletar</button>
            </td>
        `;
        tbody.appendChild(tr);
    });
}
</script>

</body>
</html>