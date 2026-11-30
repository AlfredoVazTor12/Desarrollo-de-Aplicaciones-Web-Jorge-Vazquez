// Fecha del sistema
const contenedorFecha = document.getElementById('fecha-actual');
if (contenedorFecha) {
    const fecha = new Date();
    const opcionesFecha = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    contenedorFecha.textContent = fecha.toLocaleDateString('es-ES', opcionesFecha).toUpperCase();
}

// CREATE: Registrar Nuevo Proyecto
const formulario = document.getElementById('form-proyecto');
if (formulario) {
    formulario.addEventListener('submit', function(evento) {
        evento.preventDefault();

        const nombre = document.getElementById('nombre').value.trim();
        const email = document.getElementById('email').value.trim();
        const tecnologia = document.getElementById('tecnologia').value;
        const repositorio = document.getElementById('repositorio').checked;
        const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        let mensajeError = "";

        if (nombre === "") {
            mensajeError = "El nombre del proyecto es obligatorio.";
        } else if (nombre.length < 4) {
            mensajeError = "El nombre debe tener al menos 4 caracteres.";
        } else if (email === "") {
            mensajeError = "El correo del líder técnico es obligatorio.";
        } else if (!regexEmail.test(email)) {
            mensajeError = "Por favor, introduce un correo electrónico válido.";
        } else if (tecnologia === "") {
            mensajeError = "Debes seleccionar una tecnología principal.";
        } else if (!repositorio) {
            mensajeError = "Debes aceptar crear el repositorio público.";
        }

        if (mensajeError !== "") {
            Swal.fire({
                icon: 'error',
                title: 'Error de Validación',
                text: mensajeError,
                confirmButtonColor: '#0052cc',
                customClass: { popup: 'square-popup' }
            });
            return;
        }

        fetch('api/crear_proyecto.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ nombre, email, tecnologia, repositorio })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: '¡Proyecto Guardado!',
                    text: data.message,
                    confirmButtonColor: '#28a745',
                    customClass: { popup: 'square-popup' }
                });
                formulario.reset();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message,
                    confirmButtonColor: '#0052cc',
                    customClass: { popup: 'square-popup' }
                });
            }
        })
        .catch(() => {
            Swal.fire({ icon: 'error', title: 'Error de Red', text: 'No se pudo conectar con el servidor.' });
        });
    });
}

// UPDATE: Editar Proyecto
function editarProyecto(id, nombreActual, tecActual, progresoActual) {
    Swal.fire({
        title: 'Modificar Proyecto',
        customClass: { popup: 'square-popup' },
        html: `
            <div style="text-align: left; font-size: 0.85rem; margin-bottom: 5px;"><strong>Nombre del Proyecto:</strong></div>
            <input id="swal-nombre" class="form-control" style="margin-bottom:12px" value="${nombreActual}">
            <div style="text-align: left; font-size: 0.85rem; margin-bottom: 5px;"><strong>Tecnología:</strong></div>
            <select id="swal-tec" class="form-control" style="margin-bottom:12px">
                <option value="js" ${tecActual === 'js' ? 'selected' : ''}>JavaScript / Node.js</option>
                <option value="py" ${tecActual === 'py' ? 'selected' : ''}>Python / Django</option>
                <option value="java" ${tecActual === 'java' ? 'selected' : ''}>Java / Spring</option>
            </select>
            <div style="text-align: left; font-size: 0.85rem; margin-bottom: 5px;"><strong>Progreso (%):</strong></div>
            <input id="swal-progreso" type="number" min="0" max="100" class="form-control" value="${progresoActual}">
        `,
        showCancelButton: true,
        confirmButtonText: 'Actualizar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#0052cc',
        preConfirm: () => {
            const nuevoNombre = document.getElementById('swal-nombre').value.trim();
            const nuevaTec = document.getElementById('swal-tec').value;
            const nuevoProg = parseInt(document.getElementById('swal-progreso').value, 10);

            if (nuevoNombre.length < 4) {
                Swal.showValidationMessage('El nombre debe tener al menos 4 caracteres');
                return false;
            }
            if (isNaN(nuevoProg) || nuevoProg < 0 || nuevoProg > 100) {
                Swal.showValidationMessage('El progreso debe estar entre 0 y 100');
                return false;
            }
            return { id, nombre: nuevoNombre, tecnologia: nuevaTec, progreso: nuevoProg };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('api/actualizar_proyecto.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(result.value)
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Actualizado',
                        text: data.message,
                        confirmButtonColor: '#28a745',
                        customClass: { popup: 'square-popup' }
                    }).then(() => location.reload());
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: data.message });
                }
            });
        }
    });
}

// DELETE: Borrado lógico (Soft Delete)
function eliminarProyecto(id) {
    Swal.fire({
        title: '¿Desactivar proyecto?',
        text: 'El proyecto pasará a estado inactivo y se reflejará en los reportes.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonText: 'Cancelar',
        confirmButtonText: 'Sí, desactivar',
        customClass: { popup: 'square-popup' }
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('api/eliminar_proyecto.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    location.reload();
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: data.message });
                }
            });
        }
    });
}

// Calculadora
const calcDisplay = document.getElementById('calc-display');
let currentCalc = "";

function calcInput(valor) {
    if (!calcDisplay) return;
    if (calcDisplay.value === "0" || calcDisplay.value === "Error") {
        currentCalc = valor;
    } else {
        currentCalc += valor;
    }
    calcDisplay.value = currentCalc;
}

function calcClear() {
    if (!calcDisplay) return;
    currentCalc = "";
    calcDisplay.value = "0";
}

function calcEval() {
    if (!calcDisplay) return;
    try {
        if (!/^[0-9+\-*/.() ]+$/.test(currentCalc)) throw new Error("Invalid");
        const resultado = Function('"use strict";return (' + currentCalc + ')')();
        if (resultado !== undefined && isFinite(resultado)) {
            calcDisplay.value = resultado;
            currentCalc = resultado.toString();
        } else {
            throw new Error("Math error");
        }
    } catch (error) {
        calcDisplay.value = "Error";
        currentCalc = "";
    }
}
