<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Cuenta - MyReminder</title>
    <link rel="stylesheet" href="../../public/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: linear-gradient(135deg, rgba(102, 126, 234, 0.9) 0%, rgba(118, 75, 162, 0.9) 50%, rgba(240, 147, 251, 0.9) 100%),
                              url('https://images.unsplash.com/photo-1557672172-298e090d0f80?w=800');
            background-attachment: fixed;
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
            min-height: 100vh;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -100px;
            left: -100px;
            animation: float 6s ease-in-out infinite;
            z-index: 0;
        }

        body::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            bottom: -50px;
            right: -50px;
            animation: float 8s ease-in-out infinite reverse;
            z-index: 0;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-30px); }
        }

        .contenedor-auth {
            position: relative;
            z-index: 1;
            width: 100%;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .caja-registro {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 500px;
            padding: 50px 40px;
            animation: slideUp 0.8s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header-registro {
            text-align: center;
            margin-bottom: 40px;
        }

        .icono-myreminder {
            font-size: 4em;
            margin-bottom: 15px;
            animation: bounce 2s ease-in-out infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .header-registro h1 {
            font-size: 2.5em;
            color: #222;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .header-registro p {
            color: #666;
            font-size: 1.05em;
            margin: 0;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: #333;
            font-weight: 600;
            font-size: 1.05em;
        }

        .form-group input {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1.05em;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 5px rgba(102, 126, 234, 0.1);
        }

        .form-group input::placeholder {
            color: #999;
        }

        .btn-crear {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.15em;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 20px;
            font-family: 'Poppins', sans-serif;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-crear:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-crear:active {
            transform: translateY(-1px);
        }

        #mensaje {
            text-align: center;
            margin: 15px 0;
            padding: 15px;
            border-radius: 8px;
            display: none;
            font-weight: 500;
        }

        #mensaje.success {
            background: #c8e6c9;
            color: #2e7d32;
            display: block;
        }

        #mensaje.error {
            background: #ffcdd2;
            color: #c62828;
            display: block;
        }

        .divider {
            text-align: center;
            margin: 30px 0;
            position: relative;
            color: #999;
            font-size: 0.95em;
        }

        .divider::before,
        .divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 40%;
            height: 1px;
            background: #e0e0e0;
        }

        .divider::before {
            left: 0;
        }

        .divider::after {
            right: 0;
        }

        .btn-login {
            width: 100%;
            padding: 16px;
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
            border-radius: 10px;
            font-size: 1.1em;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
            text-decoration: none;
            display: block;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-login:hover {
            background: #667eea;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .footer-auth {
            text-align: center;
            margin-top: 30px;
            color: #999;
            font-size: 0.9em;
        }

        @media (max-width: 600px) {
            .caja-registro {
                padding: 35px 25px;
            }
            .header-registro h1 {
                font-size: 2em;
            }
            .icono-myreminder {
                font-size: 3em;
            }
            .form-group input {
                padding: 12px 15px;
                font-size: 1em;
            }
        }
    </style>
</head>
<body>
    <div class="contenedor-auth">
        <div class="caja-registro">
            <div class="header-registro">
                <div class="icono-myreminder">📋</div>
                <h1>MyReminder</h1>
                <p>Crear Nueva Cuenta</p>
            </div>

            <form id="formRegistro">
                <div class="form-group">
                    <label for="nombre">👤 Nombre Completo</label>
                    <input 
                        type="text" 
                        id="nombre"
                        name="nombre" 
                        placeholder="Tu nombre completo" 
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="correo">📧 Correo Electrónico</label>
                    <input 
                        type="email" 
                        id="correo"
                        name="correo" 
                        placeholder="tu@email.com" 
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="clave">🔐 Contraseña</label>
                    <input 
                        type="password" 
                        id="clave"
                        name="clave" 
                        placeholder="Crea una contraseña segura" 
                        required
                    >
                </div>

                <button type="submit" class="btn-crear">Crear Cuenta</button>
            </form>

            <div id="mensaje"></div>

            <div class="divider">¿Ya tienes cuenta?</div>

            <a href="login.php" class="btn-login">Iniciar Sesión</a>

            <div class="footer-auth">
                <p>© 2026 MyReminder - Tu información segura</p>
            </div>
        </div>
    </div>

    <script src="../../public/js/registro.js"></script>
</body>
</html>