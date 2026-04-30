<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Importar extracto bancario</title>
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
        .header-section {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 32px; gap: 20px; flex-wrap: wrap;
        }
        .header-title h1 {
            font-size: 1.75rem; font-weight: 800; letter-spacing: -0.5px;
            background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
            margin-bottom: 6px;
        }
        .header-title p { color: #64748b; font-size: 0.95rem; margin-bottom: 0; }
        .btn-top {
            padding: 10px 18px; border-radius: 12px;
            font-size: 0.85rem; font-weight: 600;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.05);
            color: #cbd5e1; text-decoration: none;
            transition: all 0.3s;
            display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-top:hover { background: rgba(255, 255, 255, 0.1); color: white; }

        .info-box {
            background: rgba(99, 102, 241, 0.08);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: 14px;
            padding: 18px 22px;
            margin-bottom: 24px;
            color: #c7d2fe;
            font-size: 0.88rem;
            line-height: 1.6;
        }
        .info-box b { color: #e0e7ff; }

        .drop-zone {
            border: 2px dashed rgba(99, 102, 241, 0.35);
            border-radius: 18px;
            padding: 40px 24px;
            text-align: center;
            background: rgba(15, 23, 42, 0.6);
            transition: all 0.3s;
            cursor: pointer;
        }
        .drop-zone:hover, .drop-zone.dragover {
            border-color: #818cf8;
            background: rgba(99, 102, 241, 0.08);
        }
        .drop-zone i {
            font-size: 2.5rem;
            color: #818cf8;
            display: block;
            margin-bottom: 10px;
        }
        .drop-zone .main-text {
            font-weight: 700;
            color: #e0e7ff;
            font-size: 1rem;
            margin-bottom: 4px;
        }
        .drop-zone .sub-text {
            font-size: 0.82rem;
            color: #64748b;
        }
        .drop-zone input[type=file] {
            display: none;
        }
        .selected-file {
            margin-top: 14px;
            color: #4ade80;
            font-weight: 600;
            font-size: 0.88rem;
        }

        .btn-save {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border: none; border-radius: 12px;
            color: white; font-weight: 700;
            padding: 12px 28px; font-size: 0.9rem;
            transition: all 0.3s;
            display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(99, 102, 241, 0.4);
            color: white;
        }

        .alert { border-radius: 14px; border: none; padding: 14px 20px; font-size: 0.9rem; font-weight: 500; }
        .alert-success { background: linear-gradient(135deg, rgba(34,197,94,0.12), rgba(34,197,94,0.06)); color: #4ade80; border-left: 4px solid #22c55e; }
        .alert-danger  { background: linear-gradient(135deg, rgba(239,68,68,0.12), rgba(239,68,68,0.06)); color: #f87171; border-left: 4px solid #ef4444; }
    </style>
</head>
<body>
    <div class="container" style="max-width: 860px;">
        @include('partials.header')
        <div class="glass-card">
            <div class="header-section">
                <div class="header-title">
                    <h1>Importar extracto bancario</h1>
                    <p>Concilia cobros y devoluciones desde un CAMT.053 / CAMT.054</p>
                </div>
                <a href="{{ route('remesas.index') }}" class="btn-top">
                    <i class="bi bi-arrow-left"></i> Volver a remesas
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success mb-3">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger mb-3">
                    <i class="bi bi-exclamation-circle-fill me-2"></i> {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger mb-3">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="info-box">
                <i class="bi bi-info-circle-fill me-2"></i>
                Sube un fichero <b>CAMT.053</b> (extracto diario) o <b>CAMT.054</b> (notificación de cobros/devoluciones) que te proporcione tu banco.
                La aplicación buscará cada transacción por su <b>EndToEndId</b> y actualizará el estado del recibo correspondiente:
                las entradas de tipo <b>CRDT</b> se marcarán como <b>cobradas</b> y las devoluciones (<b>DBIT</b> con <code>RtrInf</code>) como <b>devueltas</b>,
                guardando también el código de motivo si viene informado.
            </div>

            <form method="POST" action="{{ route('extracto.procesar') }}" enctype="multipart/form-data">
                @csrf
                <label class="drop-zone" id="dropZone" for="archivo">
                    <i class="bi bi-cloud-arrow-up-fill"></i>
                    <div class="main-text">Arrastra aquí tu CAMT.053 o CAMT.054</div>
                    <div class="sub-text">o haz clic para seleccionar un fichero .xml</div>
                    <input type="file" name="archivo" id="archivo" accept=".xml" required>
                    <div class="selected-file" id="selectedFile"></div>
                </label>

                <div class="text-end mt-4">
                    <button type="submit" class="btn-save">
                        <i class="bi bi-upload"></i> Procesar extracto
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const input = document.getElementById('archivo');
        const dropZone = document.getElementById('dropZone');
        const selectedFile = document.getElementById('selectedFile');

        input.addEventListener('change', () => {
            if (input.files.length > 0) {
                selectedFile.innerText = '✓ ' + input.files[0].name;
            }
        });

        ['dragenter','dragover'].forEach(ev => {
            dropZone.addEventListener(ev, e => {
                e.preventDefault(); e.stopPropagation();
                dropZone.classList.add('dragover');
            });
        });
        ['dragleave','drop'].forEach(ev => {
            dropZone.addEventListener(ev, e => {
                e.preventDefault(); e.stopPropagation();
                dropZone.classList.remove('dragover');
            });
        });
        dropZone.addEventListener('drop', e => {
            if (e.dataTransfer.files.length > 0) {
                input.files = e.dataTransfer.files;
                selectedFile.innerText = '✓ ' + input.files[0].name;
            }
        });
    </script>
</body>
</html>
