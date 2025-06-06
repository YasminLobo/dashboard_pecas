<?php
require_once 'db_connection.php';

// Buscar todos os monitoramentos
$monitoramentos = $pdo->query("
    SELECT p.id_prod, DATE_FORMAT(p.data_hora, '%d/%m/%Y %H:%i') as data_hora, 
           c.cor, m.material, t.tamanho, c.id_cor, m.id_material, t.id_tamanho
    FROM tb_prod p
    LEFT JOIN tb_cor c ON p.cor = c.id_cor
    LEFT JOIN tb_material m ON p.material = m.id_material
    LEFT JOIN tb_tamanho t ON p.tamanho = t.id_tamanho
    ORDER BY p.data_hora DESC
")->fetchAll(PDO::FETCH_ASSOC);

// Buscar opções para os selects
$cores = $pdo->query("SELECT * FROM tb_cor")->fetchAll(PDO::FETCH_ASSOC);
$materiais = $pdo->query("SELECT * FROM tb_material")->fetchAll(PDO::FETCH_ASSOC);
$tamanhos = $pdo->query("SELECT * FROM tb_tamanho")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?php include 'head.php'; ?>
    <title>Monitoramento de Peças</title>
    <style>
        .btn-details, .btn-edit, .btn-delete {
            padding: 6px 12px;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s;
            margin: 2px;
        }
        
        .btn-details.inactive { background-color: #f8f9fa; border: 1px solid #dee2e6; color: #6c757d; }
        .btn-details.active { background-color: #0d6efd; border: 1px solid #0d6efd; color: white; }
        
        .btn-edit { background-color: #ffc107; border: 1px solid #ffc107; color: #212529; }
        .btn-edit:hover { background-color: #e0a800; border-color: #d39e00; }
        
        .btn-delete { background-color: #dc3545; border: 1px solid #dc3545; color: white; }
        .btn-delete:hover { background-color: #c82333; border-color: #bd2130; }
        
        .details-content, .edit-form {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-top: 10px;
            display: none;
        }
        
        .highlight-row { background-color: rgba(13, 110, 253, 0.1) !important; }
        
        .form-edit { background-color: white; padding: 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    </style>
    
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <?php include 'sidebar.php'; ?>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Monitoramento de Peças</h1>
                    
                </div>

                <div class="card">
                    <div class="card-header">
                        Histórico de Monitoramentos
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Data/Hora</th>
                                        <th>Cor</th>
                                        <th>Material</th>
                                        <th>Tamanho</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($monitoramentos as $monitoramento): ?>
                                    <tr id="row-<?= $monitoramento['id_prod'] ?>">
                                        <td><?= $monitoramento['id_prod'] ?></td>
                                        <td><?= $monitoramento['data_hora'] ?></td>
                                        <td><?= $monitoramento['cor'] ?? 'N/A' ?></td>
                                        <td><?= $monitoramento['material'] ?? 'N/A' ?></td>
                                        <td><?= $monitoramento['tamanho'] ?? 'N/A' ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-details inactive" 
                                                    onclick="toggleDetails(<?= $monitoramento['id_prod'] ?>)">
                                                <i class="bi bi-eye"></i> Detalhes
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="6" class="p-0">
                                            <div class="details-content" id="details-<?= $monitoramento['id_prod'] ?>">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <h5>Informações Técnicas</h5>
                                                        <p><strong>ID:</strong> <?= $monitoramento['id_prod'] ?></p>
                                                        <p><strong>Data:</strong> <?= $monitoramento['data_hora'] ?></p>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <h5>Especificações</h5>
                                                        <p><strong>Cor:</strong> <?= $monitoramento['cor'] ?? 'N/A' ?></p>
                                                        <p><strong>Material:</strong> <?= $monitoramento['material'] ?? 'N/A' ?></p>
                                                        <p><strong>Tamanho:</strong> <?= $monitoramento['tamanho'] ?? 'N/A' ?></p>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <h5>Ações</h5>
                                                        <button class="btn btn-sm btn-edit" 
                                                                onclick="showEditForm(<?= $monitoramento['id_prod'] ?>)">
                                                            <i class="bi bi-pencil"></i> Editar
                                                        </button>
                                                        
                                                    </div>
                                                </div>
                                                
                                                <!-- Formulário de Edição (inicialmente oculto) -->
                                                <div class="edit-form mt-3" id="edit-form-<?= $monitoramento['id_prod'] ?>">
                                                    <h5>Editar Peça #<?= $monitoramento['id_prod'] ?></h5>
                                                    <form id="form-edit-<?= $monitoramento['id_prod'] ?>" class="form-edit">
                                                        <input type="hidden" name="id_prod" value="<?= $monitoramento['id_prod'] ?>">
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Cor</label>
                                                            <select name="cor" class="form-select">
                                                                <option value="">Selecione...</option>
                                                                <?php foreach ($cores as $cor): ?>
                                                                <option value="<?= $cor['id_cor'] ?>" <?= ($cor['id_cor'] == $monitoramento['id_cor']) ? 'selected' : '' ?>>
                                                                    <?= $cor['cor'] ?>
                                                                </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Material</label>
                                                            <select name="material" class="form-select">
                                                                <option value="">Selecione...</option>
                                                                <?php foreach ($materiais as $material): ?>
                                                                <option value="<?= $material['id_material'] ?>" <?= ($material['id_material'] == $monitoramento['id_material']) ? 'selected' : '' ?>>
                                                                    <?= $material['material'] ?>
                                                                </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Tamanho</label>
                                                            <select name="tamanho" class="form-select">
                                                                <option value="">Selecione...</option>
                                                                <?php foreach ($tamanhos as $tamanho): ?>
                                                                <option value="<?= $tamanho['id_tamanho'] ?>" <?= ($tamanho['id_tamanho'] == $monitoramento['id_tamanho']) ? 'selected' : '' ?>>
                                                                    <?= $tamanho['tamanho'] ?>
                                                                </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                        
                                                        <div class="d-flex justify-content-end">
                                                            <button type="button" class="btn btn-secondary me-2" 
                                                                    onclick="cancelEdit(<?= $monitoramento['id_prod'] ?>)">
                                                                Cancelar
                                                            </button>
                                                            <button type="submit" class="btn btn-primary">
                                                                Salvar Alterações
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal de Confirmação -->
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmar Ação</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="modalMessage">Deseja realmente excluir este registro?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" id="confirmAction">Confirmar</button>
                </div>
            </div>
        </div>
    </div>

    <?php include 'scripts.php'; ?>
    
    <script>
        // Função para mostrar/ocultar detalhes
        function toggleDetails(id) {
            const detailsContent = document.getElementById(`details-${id}`);
            const btn = document.querySelector(`#row-${id} .btn-details`);
            const row = document.getElementById(`row-${id}`);
            
            detailsContent.style.display = detailsContent.style.display === 'block' ? 'none' : 'block';
            btn.classList.toggle('active', detailsContent.style.display === 'block');
            btn.classList.toggle('inactive', detailsContent.style.display !== 'block');
            
            const icon = btn.querySelector('i');
            icon.classList.toggle('bi-eye', detailsContent.style.display !== 'block');
            icon.classList.toggle('bi-eye-fill', detailsContent.style.display === 'block');
            
            row.classList.toggle('highlight-row', detailsContent.style.display === 'block');
        }
        
        // Função para mostrar o formulário de edição
        function showEditForm(id) {
            // Fecha todos os formulários abertos primeiro
            document.querySelectorAll('.edit-form').forEach(form => {
                form.style.display = 'none';
            });
            
            // Mostra o formulário específico
            const editForm = document.getElementById(`edit-form-${id}`);
            editForm.style.display = 'block';
            
            // Rola a página até o formulário
            editForm.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
        
        // Função para cancelar edição
        function cancelEdit(id) {
            document.getElementById(`edit-form-${id}`).style.display = 'none';
        }
        
        // Função para confirmar exclusão
        function confirmDelete(id) {
            const modal = new bootstrap.Modal(document.getElementById('confirmModal'));
            const confirmBtn = document.getElementById('confirmAction');
            
            document.getElementById('modalMessage').textContent = 'Deseja realmente excluir esta peça?';
            
            confirmBtn.onclick = function() {
                deleteRecord(id);
                modal.hide();
            };
            
            modal.show();
        }
        
        // Função para deletar registro
        function deleteRecord(id) {
            fetch('delete_monitoramento.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ id: id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload(); // Recarrega a página após exclusão
                } else {
                    alert('Erro ao excluir: ' + (data.message || 'Erro desconhecido'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Erro na requisição');
            });
        }
        
        // Configurar os formulários de edição
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('[id^="form-edit-"]').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const id = this.id.split('-')[2];
                    saveEdit(id);
                });
            });
        });
        
        // Função para salvar edição
        function saveEdit(id) {
            const form = document.getElementById(`form-edit-${id}`);
            const formData = new FormData(form);
            const data = {};
            
            formData.forEach((value, key) => {
                data[key] = value;
            });
            
            fetch('update_monitoramento.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload(); // Recarrega a página após atualização
                } else {
                    alert('Erro ao atualizar: ' + (data.message || 'Erro desconhecido'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Erro na requisição');
            });
        }
    </script>
</body>
</html>