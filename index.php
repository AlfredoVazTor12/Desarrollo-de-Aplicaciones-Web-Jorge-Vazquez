<?php
require 'includes/auth_guard.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevTrack | Dashboard General</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">
        <header class="topbar">
            <h1>Panel de Control</h1>
            <div style="display: flex; align-items: center; gap: 20px; flex-wrap: wrap;">
                <div style="font-weight: bold; font-size: 0.85rem; color: #5e6c84;">
                    FECHA DEL SISTEMA: <span id="fecha-actual">Cargando...</span>
                </div>
                <span style="font-weight: bold; font-size: 0.85rem; color: #0052cc;">
                    USUARIO: <?= htmlspecialchars($_SESSION['usuario_nombre']) ?>
                </span>
                <a href="logout.php" class="btn-secondary" style="text-decoration: none;">Cerrar Sesión</a>
            </div>
        </header>

        <div class="dashboard-grid">
            <section class="panel">
                <div class="panel-header">
                    <h3>Registrar Nuevo Proyecto</h3>
                </div>
                <div class="panel-body">
                    <form id="form-proyecto">
                        <div class="form-group">
                            <label for="nombre">Nombre del Proyecto *</label>
                            <input type="text" id="nombre" class="form-control" placeholder="Ej: API Restful">
                        </div>
                        <div class="form-group">
                            <label for="email">Correo del Líder Técnico *</label>
                            <input type="text" id="email" class="form-control" placeholder="admin@devtrack.com">
                        </div>
                        <div class="form-group">
                            <label for="tecnologia">Tecnología Principal *</label>
                            <select id="tecnologia" class="form-control">
                                <option value="">-- Seleccione una --</option>
                                <option value="js">JavaScript / Node.js</option>
                                <option value="py">Python / Django</option>
                                <option value="java">Java / Spring</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label><input type="checkbox" id="repositorio"> Crear repositorio público inmediatamente</label>
                        </div>
                        <button type="submit" class="btn-primary full-width">Guardar Proyecto</button>
                    </form>
                </div>
            </section>

            <aside class="panel">
                <div class="panel-header"><h3>Herramientas: Calculadora</h3></div>
                <div class="panel-body">
                    <input type="text" id="calc-display" class="calc-display" readonly value="0">
                    <div class="calc-grid">
                        <button class="calc-btn" onclick="calcInput('7')">7</button>
                        <button class="calc-btn" onclick="calcInput('8')">8</button>
                        <button class="calc-btn" onclick="calcInput('9')">9</button>
                        <button class="calc-btn op" onclick="calcInput('/')">/</button>
                        <button class="calc-btn" onclick="calcInput('4')">4</button>
                        <button class="calc-btn" onclick="calcInput('5')">5</button>
                        <button class="calc-btn" onclick="calcInput('6')">6</button>
                        <button class="calc-btn op" onclick="calcInput('*')">*</button>
                        <button class="calc-btn" onclick="calcInput('1')">1</button>
                        <button class="calc-btn" onclick="calcInput('2')">2</button>
                        <button class="calc-btn" onclick="calcInput('3')">3</button>
                        <button class="calc-btn op" onclick="calcInput('-')">-</button>
                        <button class="calc-btn op" style="background-color: #dc3545; color: white;" onclick="calcClear()">C</button>
                        <button class="calc-btn" onclick="calcInput('0')">0</button>
                        <button class="calc-btn op" style="background-color: #28a745; color: white;" onclick="calcEval()">=</button>
                        <button class="calc-btn op" onclick="calcInput('+')">+</button>
                    </div>
                </div>
            </aside>
        </div>
    </main>

    <script src="assets/js/script.js"></script>
</body>
</html>
