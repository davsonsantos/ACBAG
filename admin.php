<?php
session_start();
$configFile = __DIR__ . '/config.json';
$config = json_decode(file_get_contents($configFile), true);
if (isset($_POST['login']) && $_POST['password'] === $config['admin_password']) {
    $_SESSION['admin'] = true;
}
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}
$message = '';
$error = '';
if (isset($_POST['save_config']) && isset($_SESSION['admin'])) {
    foreach (['bg_color', 'h1_color', 'site_title', 'site_description', 'whatsapp_number', 'instagram_url', 'facebook_url'] as $key) {
        if (isset($_POST[$key])) {
            $config[$key] = $_POST[$key];
        }
    }
    if (file_put_contents($configFile, json_encode($config, JSON_PRETTY_PRINT)) !== false) {
        $message = 'Configurações salvas com sucesso!';
    } else {
        $error = 'Erro ao salvar configurações.';
    }
}
if (isset($_POST['change_password']) && isset($_SESSION['admin'])) {
    if (!empty($_POST['new_password'])) {
        $config['admin_password'] = $_POST['new_password'];
        file_put_contents($configFile, json_encode($config, JSON_PRETTY_PRINT));
        $message = 'Senha alterada!';
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_POST) && empty($_FILES) && isset($_SERVER['CONTENT_LENGTH']) && $_SERVER['CONTENT_LENGTH'] > 0) {
    $error = 'O arquivo enviado excede o limite máximo permitido pelo servidor (post_max_size).';
}

if (isset($_FILES['catalog_pdf']) && isset($_SESSION['admin'])) {
    if ($_FILES['catalog_pdf']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['catalog_pdf']['name'], PATHINFO_EXTENSION));
        if ($ext === 'pdf') {
            $uploadDir = __DIR__ . '/uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            foreach (glob($uploadDir . 'catalogo_*.pdf') as $oldFile) {
                unlink($oldFile);
            }
            $fileName = 'catalogo_' . time() . '.pdf';
            $targetPath = $uploadDir . $fileName;
            if (move_uploaded_file($_FILES['catalog_pdf']['tmp_name'], $targetPath)) {
                $config['catalog_file'] = 'uploads/' . $fileName;
                if (file_put_contents($configFile, json_encode($config, JSON_PRETTY_PRINT)) !== false) {
                    $message = 'Catálogo enviado com sucesso!';
                } else {
                    $error = 'Upload feito, mas não foi possível salvar no config.json (permissão negada).';
                }
            } else {
                $error = 'Erro ao mover o arquivo para a pasta uploads. Permissão negada.';
            }
        } else {
            $error = 'Apenas arquivos PDF são permitidos.';
        }
    } else {
        $errorCodes = [
            UPLOAD_ERR_INI_SIZE => 'O arquivo excede o limite de tamanho do PHP (upload_max_filesize).',
            UPLOAD_ERR_FORM_SIZE => 'O arquivo excede o limite de tamanho do formulário HTML.',
            UPLOAD_ERR_PARTIAL => 'O upload do arquivo foi feito parcialmente.',
            UPLOAD_ERR_NO_FILE => 'Nenhum arquivo foi enviado.',
            UPLOAD_ERR_NO_TMP_DIR => 'Pasta temporária ausente.',
            UPLOAD_ERR_CANT_WRITE => 'Falha ao escrever o arquivo no disco.',
            UPLOAD_ERR_EXTENSION => 'Uma extensão do PHP interrompeu o upload.'
        ];
        $error = $errorCodes[$_FILES['catalog_pdf']['error']] ?? 'Erro desconhecido no upload.';
    }
}
if (isset($_POST['remove_catalog']) && isset($_SESSION['admin'])) {
    if (!empty($config['catalog_file'])) {
        $oldPath = __DIR__ . '/' . $config['catalog_file'];
        if (file_exists($oldPath)) {
            unlink($oldPath);
        }
        unset($config['catalog_file']);
        file_put_contents($configFile, json_encode($config, JSON_PRETTY_PRINT));
        $message = 'Catálogo removido!';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Admin - ACBAG</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            color: #333;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        .login-box {
            max-width: 400px;
            margin: 100px auto;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .login-box h2 {
            margin-bottom: 20px;
            text-align: center;
        }

        .login-box input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .login-box button {
            width: 100%;
            padding: 12px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .login-box button:hover {
            background: #2980b9;
        }

        .header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .header h1 {
            font-size: 24px;
        }

        .logout {
            background: #e74c3c;
            color: white;
            padding: 8px 16px;
            border-radius: 5px;
            text-decoration: none;
        }

        .logout:hover {
            background: #c0392b;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .card h2 {
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #eee;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .form-group input[type="password"],
        .form-group input[type="text"],
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .form-group input[type="color"] {
            width: 60px;
            height: 40px;
            border: none;
            cursor: pointer;
        }

        .form-group input[type="text"].hex-input {
            width: 100px;
            font-family: monospace;
            text-transform: uppercase;
        }

        .form-group input[type="file"] {
            padding: 10px;
        }

        .color-picker-row {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-primary {
            background: #3498db;
            color: white;
        }

        .btn-primary:hover {
            background: #2980b9;
        }

        .btn-danger {
            background: #e74c3c;
            color: white;
        }

        .btn-danger:hover {
            background: #c0392b;
        }

        .btn-success {
            background: #2ecc71;
            color: white;
        }

        .btn-success:hover {
            background: #27ae60;
        }

        .message {
            padding: 12px;
            background: #2ecc71;
            color: white;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .error {
            background: #e74c3c;
        }

        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .tab {
            padding: 10px 20px;
            background: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            font-size: 14px;
        }

        .tab.active {
            background: #3498db;
            color: white;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .preview-box {
            margin-top: 15px;
            padding: 20px;
            border-radius: 5px;
            text-align: center;
        }

        .file-info {
            margin-top: 10px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .loading-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        .loading-overlay.active {
            display: flex;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid rgba(255, 255, 255, 0.3);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .loading-text {
            color: #fff;
            margin-top: 15px;
            font-size: 16px;
        }

        .progress-bar-container {
            width: 200px;
            height: 6px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 3px;
            margin-top: 10px;
            overflow: hidden;
        }

        .progress-bar-fill {
            height: 100%;
            width: 0%;
            background: #3498db;
            border-radius: 3px;
            transition: width 0.2s;
        }
    </style>
</head>

<body>
    <?php if (!isset($_SESSION['admin'])): ?>
        <div class="login-box">
            <h2>Acesso Admin</h2>
            <form method="POST">
                <input type="password" name="password" placeholder="Senha de acesso" required>
                <button type="submit" name="login">Entrar</button>
            </form>
        </div>
    <?php else: ?>
        <div class="container">
            <div class="header">
                <h1>Painel Admin - ACBAG</h1>
                <div style="display:flex;gap:10px;">
                    <a href="index.php" target="_blank" class="btn btn-primary">Ver Site</a>
                    <a href="?logout" class="logout">Sair</a>
                </div>
            </div>
            <?php if ($message): ?><div class="message"><?= htmlspecialchars($message) ?></div><?php endif; ?>
            <?php if ($error): ?><div class="message error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            <div class="tabs">
                <button class="tab active" onclick="showTab('site')">Site</button>
                <button class="tab" onclick="showTab('colors')">Cores</button>
                <button class="tab" onclick="showTab('catalog')">Catálogo</button>
                <button class="tab" onclick="showTab('settings')">Senha</button>
            </div>
            <div id="site" class="tab-content active">
                <form method="POST">
                    <div class="card">
                        <h2>Informações do Site</h2>
                        <div class="form-group">
                            <label>Título do Site (SEO)</label>
                            <input type="text" class="form-control" name="site_title" value="<?= htmlspecialchars($config['site_title'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Descrição do Site (SEO)</label>
                            <textarea name="site_description" rows="3"><?= htmlspecialchars($config['site_description'] ?? '') ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>Número do WhatsApp (apenas números)</label>
                            <input type="text" name="whatsapp_number" value="<?= htmlspecialchars($config['whatsapp_number'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>URL do Instagram</label>
                            <input type="text" name="instagram_url" value="<?= htmlspecialchars($config['instagram_url'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>URL do Facebook</label>
                            <input type="text" name="facebook_url" value="<?= htmlspecialchars($config['facebook_url'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="actions">
                        <button type="submit" name="save_config" class="btn btn-primary">Salvar</button>
                    </div>
                </form>
            </div>
            <div id="colors" class="tab-content">
                <form method="POST">
                    <div class="card">
                        <h2>Cores do Site</h2>
                        <div class="form-group">
                            <label>Cor de Fundo (body)</label>
                            <div class="color-picker-row">
                                <input type="color" name="bg_color_picker" id="bg_color_picker" value="<?= $config['bg_color'] ?>">
                                <input type="text" name="bg_color" id="bg_color" class="hex-input" value="<?= $config['bg_color'] ?>" maxlength="7">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Cor do Título (h1)</label>
                            <div class="color-picker-row">
                                <input type="color" name="h1_color_picker" id="h1_color_picker" value="<?= $config['h1_color'] ?>">
                                <input type="text" name="h1_color" id="h1_color" class="hex-input" value="<?= $config['h1_color'] ?>" maxlength="7">
                            </div>
                        </div>
                        <div class="preview-box" id="preview" style="background: <?= $config['bg_color'] ?>;">
                            <h1 style="color: <?= $config['h1_color'] ?>;">Pré-visualização do Título</h1>
                        </div>
                    </div>
                    <div class="actions">
                        <button type="submit" name="save_config" class="btn btn-primary">Salvar</button>
                    </div>
                </form>
            </div>
            <div id="catalog" class="tab-content">
                <form id="catalogForm" enctype="multipart/form-data">
                    <div class="card">
                        <h2>Upload do Catálogo</h2>
                        <div class="form-group">
                            <label>Arquivo PDF (substitui o anterior)</label>
                            <input type="file" name="catalog_pdf" accept=".pdf" required>
                        </div>
                        <?php if (!empty($config['catalog_file'])): ?>
                            <div class="file-info">
                                <span>Arquivo atual: <?= htmlspecialchars(basename($config['catalog_file'])) ?></span>
                                <button type="submit" name="remove_catalog" class="btn btn-danger">Remover</button>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="actions">
                        <button type="submit" class="btn btn-success">Enviar Catálogo</button>
                    </div>
                </form>
            </div>
            <div id="settings" class="tab-content">
                <form method="POST">
                    <div class="card">
                        <h2>Alterar Senha</h2>
                        <div class="form-group">
                            <label>Nova Senha</label>
                            <input type="password" name="new_password" placeholder="Digite a nova senha">
                        </div>
                    </div>
                    <div class="actions">
                        <button type="submit" name="change_password" class="btn btn-primary">Alterar</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="loading-overlay" id="loadingOverlay">
            <div class="spinner"></div>
            <div class="loading-text">Enviando catálogo...</div>
            <div class="progress-bar-container">
                <div class="progress-bar-fill" id="progressBar"></div>
            </div>
        </div>
        <script>
            function showTab(tabId) {
                document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
                document.querySelectorAll('.tab').forEach(el => el.classList.remove('active'));
                document.getElementById(tabId).classList.add('active');
                event.target.classList.add('active');
            }

            function syncColor(name) {
                var picker = document.getElementById(name + '_picker');
                var hex = document.getElementById(name);
                picker.addEventListener('input', function() {
                    hex.value = this.value;
                    updatePreview();
                });
                hex.addEventListener('input', function() {
                    if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) {
                        picker.value = this.value;
                        updatePreview();
                    }
                });
            }

            function updatePreview() {
                var preview = document.getElementById('preview');
                preview.style.background = document.getElementById('bg_color').value;
                preview.querySelector('h1').style.color = document.getElementById('h1_color').value;
            }
            syncColor('bg_color');
            syncColor('h1_color');

            const catalogForm = document.getElementById('catalogForm');
            if (catalogForm) {
                catalogForm.addEventListener('submit', function(e) {
                    if (this.querySelector('input[name="remove_catalog"]')) return;
                    const fileInput = this.querySelector('input[name="catalog_pdf"]');
                    if (!fileInput.files.length) return;
                    e.preventDefault();
                    const overlay = document.getElementById('loadingOverlay');
                    const progressBar = document.getElementById('progressBar');
                    overlay.classList.add('active');
                    progressBar.style.width = '0%';
                    const xhr = new XMLHttpRequest();
                    const formData = new FormData(this);
                    xhr.upload.addEventListener('progress', function(e) {
                        if (e.lengthComputable) {
                            const percent = (e.loaded / e.total) * 100;
                            progressBar.style.width = percent + '%';
                        }
                    });
                    xhr.addEventListener('load', function() {
                        progressBar.style.width = '100%';
                        if (xhr.status === 200) {
                            const parser = new DOMParser();
                            const doc = parser.parseFromString(xhr.responseText, 'text/html');
                            const errorEl = doc.querySelector('.message.error');
                            const msgEl = doc.querySelector('.message:not(.error)');
                            
                            overlay.classList.remove('active');
                            
                            if (errorEl) {
                                alert(errorEl.textContent.trim());
                            } else if (msgEl) {
                                alert(msgEl.textContent.trim());
                                location.reload();
                            } else {
                                alert('Erro desconhecido: o servidor não retornou uma mensagem de sucesso ou erro. (Talvez upload excedeu post_max_size de forma severa)');
                            }
                        } else {
                            overlay.classList.remove('active');
                            alert('Erro de conexão ou erro fatal no servidor ao processar o arquivo (Status: ' + xhr.status + ').');
                        }
                    });
                    xhr.addEventListener('error', function() {
                        overlay.classList.remove('active');
                    });
                    xhr.open('POST', 'admin.php');
                    xhr.send(formData);
                });
            }

            <?php if ($message): ?>

                setTimeout(() => {
                    const msg = document.querySelector('.message');
                    if (msg) msg.style.display = 'none';
                }, 3000);
            <?php endif; ?>
        </script>
    <?php endif; ?>
</body>

</html>