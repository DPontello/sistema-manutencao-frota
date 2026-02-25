<?php
$isDirectAccess = realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '');

if ($isDirectAccess) {
    header('Content-Type: application/json; charset=utf-8');
}

require_once __DIR__ . '/../config/db_config.php';

class GerenciadorOS {
    private $db;
    
    public function __construct() {
        global $pdo;
        $this->db = $pdo;
    }
    
    public function listarOS($filtroStatus = '') {
        $sql = "SELECT os.*, v.placa, v.modelo 
                FROM ordens_servico os
                JOIN veiculos v ON os.veiculo_id = v.id";
        
        if ($filtroStatus) {
            $sql .= " WHERE os.status = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$filtroStatus]);
        } else {
            $stmt = $this->db->query($sql);
        }
        
        return $stmt->fetchAll();
    }
    
    public function criarOS($veiculoId, $descricao) {
        $sql = "INSERT INTO ordens_servico (veiculo_id, descricao_problema, status, data_entrada) 
                VALUES (?, ?, 'pendente', NOW())";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$veiculoId, $descricao]);
        return $this->db->lastInsertId();
    }
    
    public function atualizarOS($osId, $status, $observacoes = null) {
        if ($status == 'finalizado') {
            $sql = "UPDATE ordens_servico 
                    SET status = ?, observacoes = ?, data_conclusao = NOW() 
                    WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$status, $observacoes, $osId]);
        } else {
            $sql = "UPDATE ordens_servico 
                    SET status = ?, observacoes = ? 
                    WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$status, $observacoes, $osId]);
        }
        return true;
    }
    
    public function deletarOS($osId) {
        $stmt = $this->db->prepare("DELETE FROM ordens_servico WHERE id = ?");
        return $stmt->execute([$osId]);
    }
    
    public function obterVeiculos() {
        return $this->db->query("SELECT * FROM veiculos ORDER BY placa")->fetchAll();
    }
    
    public function criarVeiculo($placa, $modelo, $ano, $status = 'ativo') {
        $sql = "INSERT INTO veiculos (placa, modelo, ano, status) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$placa, $modelo, $ano, $status]);
        return $this->db->lastInsertId();
    }
    
    public function atualizarVeiculo($veiculoId, $modelo, $ano, $status) {
        $sql = "UPDATE veiculos SET modelo = ?, ano = ?, status = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$modelo, $ano, $status, $veiculoId]);
    }
    
    public function deletarVeiculo($veiculoId) {
        $stmt = $this->db->prepare("DELETE FROM veiculos WHERE id = ?");
        return $stmt->execute([$veiculoId]);
    }
    
    public function obterEstatisticas() {
        $sql = "SELECT status, COUNT(*) as quantidade 
                FROM ordens_servico 
                GROUP BY status";
        $result = $this->db->query($sql)->fetchAll();
        
        $stats = [
            'pendente' => 0,
            'em_andamento' => 0,
            'finalizado' => 0,
            'total' => 0
        ];
        
        foreach ($result as $row) {
            $stats[$row['status']] = (int)$row['quantidade'];
            $stats['total'] += (int)$row['quantidade'];
        }
        
        return $stats;
    }
}

if ($isDirectAccess) {
    try {
        $gerenciador = new GerenciadorOS();
        $acao = $_REQUEST['acao'] ?? '';

        if ($acao == 'listar') {
            $filtro = $_GET['status'] ?? '';
            echo json_encode([
                'sucesso' => true,
                'dados' => $gerenciador->listarOS($filtro)
            ]);
        }
        elseif ($acao == 'criar') {
            $veiculoId = (int)($_POST['veiculo_id'] ?? 0);
            $descricao = $_POST['descricao_problema'] ?? '';
            $osId = $gerenciador->criarOS($veiculoId, $descricao);
            echo json_encode([
                'sucesso' => true,
                'mensagem' => 'Ordem criada',
                'dados' => ['os_id' => $osId]
            ]);
        }
        elseif ($acao == 'atualizar') {
            $osId = (int)($_POST['os_id'] ?? 0);
            $status = $_POST['status'] ?? '';
            $obs = $_POST['observacoes'] ?? null;
            $gerenciador->atualizarOS($osId, $status, $obs);
            echo json_encode(['sucesso' => true, 'mensagem' => 'Atualizada']);
        }
        elseif ($acao == 'deletar') {
            $osId = (int)($_POST['os_id'] ?? 0);
            $gerenciador->deletarOS($osId);
            echo json_encode(['sucesso' => true, 'mensagem' => 'Deletada']);
        }
        elseif ($acao == 'criar_veiculo') {
            $placa = $_POST['placa'] ?? '';
            $modelo = $_POST['modelo'] ?? '';
            $ano = (int)($_POST['ano'] ?? 0);
            $status = $_POST['status'] ?? 'ativo';
            $veiculoId = $gerenciador->criarVeiculo($placa, $modelo, $ano, $status);
            echo json_encode([
                'sucesso' => true, 
                'mensagem' => 'Veiculo cadastrado',
                'dados' => ['veiculo_id' => $veiculoId]
            ]);
        }
        elseif ($acao == 'atualizar_veiculo') {
            $veiculoId = (int)($_POST['veiculo_id'] ?? 0);
            $modelo = $_POST['modelo'] ?? '';
            $ano = (int)($_POST['ano'] ?? 0);
            $status = $_POST['status'] ?? 'ativo';
            $gerenciador->atualizarVeiculo($veiculoId, $modelo, $ano, $status);
            echo json_encode([
                'sucesso' => true, 
                'mensagem' => 'Veiculo atualizado'
            ]);
        }
        elseif ($acao == 'deletar_veiculo') {
            $veiculoId = (int)($_POST['veiculo_id'] ?? 0);
            $gerenciador->deletarVeiculo($veiculoId);
            echo json_encode([
                'sucesso' => true, 
                'mensagem' => 'Veiculo deletado'
            ]);
        }
        elseif ($acao == 'veiculos') {
            echo json_encode([
                'sucesso' => true,
                'dados' => $gerenciador->obterVeiculos()
            ]);
        }
        elseif ($acao == 'estatisticas') {
            echo json_encode([
                'sucesso' => true,
                'dados' => $gerenciador->obterEstatisticas()
            ]);
        }
    } catch (Exception $e) {
        echo json_encode([
            'sucesso' => false,
            'mensagem' => $e->getMessage()
        ]);
    }
    exit;
}
