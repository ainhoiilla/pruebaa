<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Bloqueado</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: #0f172a;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            color: white;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: -50%; left: -50%;
            width: 200%; height: 200%;
            background: radial-gradient(circle at 40% 30%, rgba(239, 68, 68, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 60% 70%, rgba(220, 38, 38, 0.08) 0%, transparent 50%);
            animation: meshPulse 15s ease-in-out infinite;
            z-index: 0;
        }

        @keyframes meshPulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.05); opacity: 0.8; }
        }

        .blocked-container {
            text-align: center;
            padding: 60px 40px;
            max-width: 520px;
            position: relative;
            z-index: 1;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .shield-icon {
            width: 96px;
            height: 96px;
            background: rgba(239, 68, 68, 0.12);
            border: 2px solid rgba(239, 68, 68, 0.2);
            border-radius: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 32px;
            font-size: 2.8rem;
            animation: pulse 3s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.15); }
            50% { box-shadow: 0 0 0 20px rgba(239, 68, 68, 0); }
        }

        h1 {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 20px;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, #fecaca, #f87171);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        p {
            color: #94a3b8;
            font-size: 1rem;
            line-height: 1.8;
            margin-bottom: 8px;
        }

        .error-code {
            color: #334155;
            font-size: 0.8rem;
            margin-top: 48px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
    </style>
</head>
<body>
    <div class="blocked-container">
        <div class="shield-icon">&#128683;</div>
        <h1>Acceso Bloqueado</h1>
        <p>Tu dirección IP ha sido bloqueada por demasiados intentos de acceso fallidos.</p>
        <p>Si crees que se trata de un error, contacta con el administrador del sistema.</p>
        <div class="error-code">Error 403 — Forbidden</div>
    </div>
</body>
</html>
