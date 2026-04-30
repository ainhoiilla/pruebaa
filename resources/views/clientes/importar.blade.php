<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Importar Clientes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        * { box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: #0f172a;
            color: #e2e8f0;
            min-height: 100vh;
            padding: 40px 0;
        }

        .glass-card {
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 24px;
            padding: 40px;
        }

        .page-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .page-header .icon-circle {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #6366f1, #a855f7);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 1.6rem;
            color: white;
            box-shadow: 0 8px 24px rgba(99, 102, 241, 0.35);
        }

        .page-header h2 {
            font-size: 1.75rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .page-header p { color: #64748b; }

        .dropzone-area {
            border: 2px dashed rgba(99, 102, 241, 0.3);
            border-radius: 20px;
            padding: 48px;
            text-align: center;
            transition: all 0.3s ease;
            background: rgba(99, 102, 241, 0.04);
            cursor: pointer;
        }

        .dropzone-area:hover {
            border-color: #6366f1;
            background: rgba(99, 102, 241, 0.1);
        }

        .dropzone-area.has-file {
            border-color: #22c55e;
            border-style: solid;
            background: rgba(34, 197, 94, 0.08);
        }

        .dropzone-area.has-file .icon-box {
            background: rgba(34, 197, 94, 0.15);
            color: #4ade80;
        }

        .dropzone-formats {
            display: inline-block;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: #64748b;
        }

        .file-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(34, 197, 94, 0.12);
            border: 1px solid rgba(34, 197, 94, 0.25);
            color: #4ade80;
            padding: 8px 16px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .file-badge i { font-size: 1rem; }

        .btn-remove-file {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 1px solid rgba(239, 68, 68, 0.3);
            background: rgba(239, 68, 68, 0.1);
            color: #f87171;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.2s;
            margin-left: 4px;
        }

        .btn-remove-file:hover {
            background: rgba(239, 68, 68, 0.25);
            color: #fca5a5;
        }

        .icon-box {
            width: 72px;
            height: 72px;
            background: rgba(99, 102, 241, 0.12);
            color: #818cf8;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 28px;
        }

        .dropzone-area h5 { color: #c7d2fe; font-weight: 700; }
        .dropzone-area p { color: #64748b; }

        .format-guide {
            background: rgba(15, 23, 42, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 16px;
            padding: 24px;
            margin-top: 32px;
        }

        .format-guide h6 { color: #a5b4fc; font-weight: 700; }

        .table-preview { font-size: 0.85rem; margin-bottom: 0; color: #e2e8f0; }
        .table-preview th {
            color: #818cf8;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 0.5px;
            border: none;
        }
        .table-preview td { border: none; color: #94a3b8; }

        .btn-import {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border: none;
            border-radius: 14px;
            padding: 14px 28px;
            font-weight: 700;
            color: white;
            font-size: 0.95rem;
            transition: all 0.3s;
        }

        .btn-import:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(99, 102, 241, 0.4);
            color: white;
        }

        .back-link {
            color: #94a3b8;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            margin-bottom: 20px;
            transition: color 0.3s;
        }

        .back-link:hover { color: #818cf8; }

        .alert {
            border-radius: 14px;
            border: none;
            padding: 14px 20px;
            font-size: 0.9rem;
            font-weight: 500;
            animation: alertIn 0.4s ease-out;
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.12), rgba(34, 197, 94, 0.06));
            color: #4ade80;
            border-left: 4px solid #22c55e;
        }

        .alert-danger {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.12), rgba(239, 68, 68, 0.06));
            color: #f87171;
            border-left: 4px solid #ef4444;
        }

        @keyframes alertIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
<div class="container" style="max-width: 800px;">
    @include('partials.header')
    <a href="{{ route('clientes.index') }}" class="back-link">
        <i class="bi bi-arrow-left"></i> Volver al listado
    </a>

    <div class="glass-card">
        <div class="page-header">
            <div class="icon-circle">
                <i class="bi bi-cloud-arrow-up"></i>
            </div>
            <h2>Importar Clientes</h2>
            <p>Carga masiva de datos mediante archivo CSV</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-auto mb-4">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-auto mb-4">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li><i class="bi bi-exclamation-circle-fill me-2"></i>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('clientes.importar') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <div class="dropzone-area" id="dropzone">
                    <div class="icon-box" id="dropzone-icon">
                        <i class="bi bi-cloud-arrow-up"></i>
                    </div>
                    <h5 id="dropzone-title">Haz clic para seleccionar archivo</h5>
                    <p class="small mb-2" id="dropzone-subtitle"></p>
                    <span class="dropzone-formats">CSV, TXT</span>
                    <input type="file" name="csv_file" id="csv_file" class="d-none" accept=".csv,.txt">
                    <div id="file-name" class="d-none mt-3"></div>
                </div>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-import">
                    <i class="bi bi-send-fill me-2"></i> Procesar Importación
                </button>
            </div>
        </form>

        <div class="format-guide">
            <h6 class="mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-info-circle"></i> Formato esperado del archivo
            </h6>
            <div class="table-responsive">
                <table class="table table-sm table-preview table-borderless">
                    <thead>
                        <tr>
                            <th>nombre</th>
                            <th>apellidos</th>
                            <th>dni <span style="color:#64748b; font-weight:400; text-transform:none;">(opcional)</span></th>
                            <th>iban</th>
                            <th>referencia <span style="color:#64748b; font-weight:400; text-transform:none;">(opcional)</span></th>
                            <th>fecha de firma <span style="color:#64748b; font-weight:400; text-transform:none;">(opcional)</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Juan</td>
                            <td>Pérez García</td>
                            <td>12345678Z</td>
                            <td>ES21000...</td>
                            <td>BAZ1234</td>
                            <td>2025-10-22</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="small mt-3 mb-0" style="color: #475569;">
                * Solo se importan los datos del cliente. Los recibos se generan después desde una remesa.<br>
                * Cada fila debe tener al menos <strong>DNI</strong> o <strong>IBAN</strong>. Si ya existe un cliente con ese DNI, referencia de mandato o combinación IBAN+apellidos, se actualizan sus datos en lugar de duplicar.
            </p>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const dropzone = document.getElementById('dropzone');
        const fileInput = document.getElementById('csv_file');
        const fileNameDisplay = document.getElementById('file-name');
        const title = document.getElementById('dropzone-title');
        const subtitle = document.getElementById('dropzone-subtitle');
        const formatsLabel = dropzone.querySelector('.dropzone-formats');
        const form = dropzone.closest('form');
        const submitBtn = form.querySelector('.btn-import');

        // Click en dropzone abre el selector (pero no si se hace click en el botón quitar)
        dropzone.addEventListener('click', (e) => {
            if (e.target.closest('.btn-remove-file')) return;
            fileInput.click();
        });

        // Prevenir comportamiento por defecto
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(evt => {
            dropzone.addEventListener(evt, e => { e.preventDefault(); e.stopPropagation(); });
            document.body.addEventListener(evt, e => { e.preventDefault(); e.stopPropagation(); });
        });

        // Selección con click
        fileInput.addEventListener('change', function() {
            if (this.files.length) {
                showFile(this.files[0]);
            }
        });

        // Validar antes de enviar
        form.addEventListener('submit', function(e) {
            if (!fileInput.files.length) {
                e.preventDefault();
                dropzone.style.borderColor = '#ef4444';
                title.textContent = 'Selecciona un archivo primero';
                subtitle.textContent = 'Haz clic aquí';
                title.style.color = '#f87171';
                setTimeout(() => {
                    dropzone.style.borderColor = '';
                    title.style.color = '';
                    title.textContent = 'Haz clic para seleccionar archivo';
                    subtitle.textContent = '';
                }, 2500);
            }
        });

        function showFile(file) {
            title.textContent = 'Archivo listo';
            subtitle.textContent = '';
            formatsLabel.style.display = 'none';

            fileNameDisplay.innerHTML =
                '<i class="bi bi-file-earmark-check"></i> ' + file.name +
                ' <button type="button" class="btn-remove-file" title="Quitar archivo"><i class="bi bi-x"></i></button>';
            fileNameDisplay.className = 'file-badge mt-3';

            dropzone.classList.add('has-file');

            // Listener para el botón quitar
            fileNameDisplay.querySelector('.btn-remove-file').addEventListener('click', (e) => {
                e.stopPropagation();
                removeFile();
            });
        }

        function removeFile() {
            fileInput.value = '';
            fileNameDisplay.className = 'd-none mt-3';
            fileNameDisplay.innerHTML = '';
            formatsLabel.style.display = '';
            title.textContent = 'Haz clic para seleccionar archivo';
            subtitle.textContent = '';
            dropzone.classList.remove('has-file');
        }

        // Auto-dismiss alerts
        document.querySelectorAll('.alert-auto').forEach(function(alert) {
            setTimeout(function() {
                alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                setTimeout(function() { alert.remove(); }, 500);
            }, 4000);
        });
    });
</script>
</body>
</html>
