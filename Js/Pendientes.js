let paginaActualJust = 1;
let paginaActualPerm = 1;
let paginaActualVac = 1;
const tamPagina = 10;

function aplicarFiltrosJust() {
    paginaActualJust = 1;
    guardarFiltros('Just');
    filtrarJustificaciones();
}

function aplicarFiltrosPerm() {
    paginaActualPerm = 1;
    guardarFiltros('Perm');
    filtrarPermisos();
}

function aplicarFiltrosVac() {
    paginaActualVac = 1;
    guardarFiltros('Vac');
    filtrarVacaciones();
}

function abrirModalJustificacion(id, decision) {
    document.getElementById("modal_id_justificacion").value = id;
    document.getElementById("modal_decision").value = decision;
    
    if (decision === "Aprobada") {
        document.getElementById("modal_titulo").textContent = "Aprobar Justificación";
        document.getElementById("modal_btn_confirmar").className = "btn btn-success";
        document.getElementById("modal_btn_confirmar").innerHTML = "<i class='fas fa-check'></i> Aprobar";
    } else {
        document.getElementById("modal_titulo").textContent = "Rechazar Justificación";
        document.getElementById("modal_btn_confirmar").className = "btn btn-danger";
        document.getElementById("modal_btn_confirmar").innerHTML = "<i class='fas fa-times'></i> Rechazar";
    }
    
    document.getElementById("observacion").value = "";
    document.getElementById("modal_btn_confirmar").disabled = true;
    $("#modalResolverJustificacion").modal("show");
}

function validarLongitud() {
    var textarea = document.getElementById("observacion");
    var boton = document.getElementById("modal_btn_confirmar");
    var longitud = textarea.value.trim().length;
    boton.disabled = (longitud < 10);
}

function filtrarJustificaciones() {
    const elem1 = document.getElementById('filtroJustFuncionario');
    const elem2 = document.getElementById('filtroJustFechaInicio');
    const elem3 = document.getElementById('filtroJustFechaFinal');
    const tabla = document.getElementById('tablaJustificaciones');
    
    if (!elem1 || !elem2 || !elem3 || !tabla) {
        console.log('Elementos de Justificaciones no encontrados');
        return;
    }
    
    console.log('Filtrando Justificaciones...');
    
    const funcionarioId = elem1.value;
    const fechaInicio = elem2.value;
    const fechaFinal = elem3.value;
    
    const tbody = tabla.getElementsByTagName('tbody')[0];
    if (!tbody) return;
    
    const filas = tbody.getElementsByTagName('tr');
    
    for (let i = 0; i < filas.length; i++) {
        filas[i].style.display = '';
    }
    
    let filasCoincidentes = [];
    
    for (let i = 0; i < filas.length; i++) {
        const fila = filas[i];
        
        if (fila.cells.length === 1 && fila.cells[0].colSpan > 1) {
            continue;
        }
        
        const identificacion = fila.cells[0].textContent.trim();
        const fechaTexto = fila.cells[3].textContent.trim();
        
        const coincideFuncionario = !funcionarioId || identificacion === funcionarioId;
        
        let coincideFecha = true;
        if (fechaInicio || fechaFinal) {
            const fechaLimpia = fechaTexto.split(' ')[0];
            if (fechaInicio && fechaLimpia < fechaInicio) {
                coincideFecha = false;
            }
            if (fechaFinal && fechaLimpia > fechaFinal) {
                coincideFecha = false;
            }
        }
        
        if (coincideFuncionario && coincideFecha) {
            filasCoincidentes.push(fila);
        }
    }
    
    for (let i = 0; i < filas.length; i++) {
        filas[i].style.display = 'none';
    }
    
    const inicio = (paginaActualJust - 1) * tamPagina;
    const fin = inicio + tamPagina;
    
    for (let i = inicio; i < fin && i < filasCoincidentes.length; i++) {
        filasCoincidentes[i].style.display = '';
    }
    
    const totalPaginas = Math.max(1, Math.ceil(filasCoincidentes.length / tamPagina));
    actualizarPaginacion('Just', totalPaginas);
    
    console.log('Filtrado completado:', filasCoincidentes.length, 'registros');
}

function limpiarFiltrosJust() {
    ['JustFuncionario', 'JustFechaInicio', 'JustFechaFinal', 'JustEstado'].forEach(key => {
        localStorage.removeItem(key);
    });
    const e1 = document.getElementById('filtroJustFuncionario');
    const e2 = document.getElementById('filtroJustFechaInicio');
    const e3 = document.getElementById('filtroJustFechaFinal');
    if (e1) e1.value = '';
    if (e2) e2.value = '';
    if (e3) e3.value = '';
    paginaActualJust = 1;
    filtrarJustificaciones();
}

function abrirModalPermiso(id, decision) {
    document.getElementById("modal_id_permiso").value = id;
    document.getElementById("modal_decision_permiso").value = decision;
    
    if (decision === "A") {
        document.getElementById("modal_titulo_permiso").textContent = "Aprobar Permiso";
        document.getElementById("modal_btn_confirmar_permiso").className = "btn btn-success";
        document.getElementById("modal_btn_confirmar_permiso").innerHTML = "<i class='fas fa-check'></i> Aprobar";
    } else {
        document.getElementById("modal_titulo_permiso").textContent = "Rechazar Permiso";
        document.getElementById("modal_btn_confirmar_permiso").className = "btn btn-danger";
        document.getElementById("modal_btn_confirmar_permiso").innerHTML = "<i class='fas fa-times'></i> Rechazar";
    }
    
    document.getElementById("observacion_permiso").value = "";
    document.getElementById("modal_btn_confirmar_permiso").disabled = true;
    $("#modalResolverPermiso").modal("show");
}

function validarLongitudPermiso() {
    var textarea = document.getElementById("observacion_permiso");
    var boton = document.getElementById("modal_btn_confirmar_permiso");
    var longitud = textarea.value.trim().length;
    boton.disabled = (longitud < 10);
}

function filtrarPermisos() {
    const elem1 = document.getElementById('filtroPermFuncionario');
    const elem2 = document.getElementById('filtroPermFechaInicio');
    const elem3 = document.getElementById('filtroPermFechaFinal');
    const tabla = document.getElementById('tablaPermisos');
    
    if (!elem1 || !elem2 || !elem3 || !tabla) {
        console.log('Elementos de Permisos no encontrados');
        return;
    }
    
    console.log('Filtrando Permisos...');
    
    const funcionarioId = elem1.value;
    const fechaInicio = elem2.value;
    const fechaFinal = elem3.value;
    
    const tbody = tabla.getElementsByTagName('tbody')[0];
    if (!tbody) return;
    
    const filas = tbody.getElementsByTagName('tr');
    
    for (let i = 0; i < filas.length; i++) {
        filas[i].style.display = '';
    }
    
    let filasCoincidentes = [];
    
    for (let i = 0; i < filas.length; i++) {
        const fila = filas[i];
        
        if (fila.cells.length === 1 && fila.cells[0].colSpan > 1) {
            continue;
        }
        
        const identificacion = fila.cells[0].textContent.trim();
        const fechasTexto = fila.cells[3].textContent.trim();
        
        const coincideFuncionario = !funcionarioId || identificacion === funcionarioId;
        
        let coincideFecha = true;
        if (fechaInicio || fechaFinal) {
            const partes = fechasTexto.split(' / ');
            let primeraFecha = null;
            let ultimaFecha = null;
            
            if (partes.length > 0 && partes[0].trim()) {
                const fechaStr = partes[0].trim().replace(/-(\d{2}):/, 'T$1:');
                primeraFecha = new Date(fechaStr);
            }
            
            if (partes.length > 1 && partes[1].trim()) {
                const fechaStr = partes[1].trim().replace(/-(\d{2}):/, 'T$1:');
                ultimaFecha = new Date(fechaStr);
            }
            
            if (fechaInicio && primeraFecha && primeraFecha < new Date(fechaInicio + 'T00:00:00')) {
                coincideFecha = false;
            }
            if (fechaFinal && ultimaFecha && ultimaFecha > new Date(fechaFinal + 'T23:59:59')) {
                coincideFecha = false;
            }
        }
        
        
        if (coincideFuncionario && coincideFecha) {
            filasCoincidentes.push(fila);
        }
    }
    
    for (let i = 0; i < filas.length; i++) {
        filas[i].style.display = 'none';
    }
    
    const inicio = (paginaActualPerm - 1) * tamPagina;
    const fin = inicio + tamPagina;
    
    for (let i = inicio; i < fin && i < filasCoincidentes.length; i++) {
        filasCoincidentes[i].style.display = '';
    }
    
    const totalPaginas = Math.max(1, Math.ceil(filasCoincidentes.length / tamPagina));
    actualizarPaginacion('Perm', totalPaginas);
    
    console.log('Filtrado completado:', filasCoincidentes.length, 'registros');
}

function limpiarFiltrosPerm() {
    ['PermFuncionario', 'PermFechaInicio', 'PermFechaFinal', 'PermEstado'].forEach(key => {
        localStorage.removeItem(key);
    });
    const e1 = document.getElementById('filtroPermFuncionario');
    const e2 = document.getElementById('filtroPermFechaInicio');
    const e3 = document.getElementById('filtroPermFechaFinal');
    if (e1) e1.value = '';
    if (e2) e2.value = '';
    if (e3) e3.value = '';
    paginaActualPerm = 1;
    filtrarPermisos();
}

function abrirModalVacacion(id, decision) {
    document.getElementById("modal_id_vacacion").value = id;
    document.getElementById("modal_decision_vacacion").value = decision;
    
    if (decision === "A") {
        document.getElementById("modal_titulo_vacacion").textContent = "Aprobar Vacación";
        document.getElementById("modal_btn_confirmar_vacacion").className = "btn btn-success";
        document.getElementById("modal_btn_confirmar_vacacion").innerHTML = "<i class='fas fa-check'></i> Aprobar";
    } else if (decision === "R") {
        document.getElementById("modal_titulo_vacacion").textContent = "Rechazar Vacación";
        document.getElementById("modal_btn_confirmar_vacacion").className = "btn btn-danger";
        document.getElementById("modal_btn_confirmar_vacacion").innerHTML = "<i class='fas fa-times'></i> Rechazar";
    }
    
    document.getElementById("observacion_vacacion").value = "";
    document.getElementById("modal_btn_confirmar_vacacion").disabled = true;
    $("#modalResolverVacacion").modal("show");
}

function validarLongitudVacacion() {
    var textarea = document.getElementById("observacion_vacacion");
    var boton = document.getElementById("modal_btn_confirmar_vacacion");
    var longitud = textarea.value.trim().length;
    boton.disabled = (longitud < 10);
}

function filtrarVacaciones() {
    const elem1 = document.getElementById('filtroVacFuncionario');
    const elem2 = document.getElementById('filtroVacFechaInicio');
    const elem3 = document.getElementById('filtroVacFechaFinal');
    const tabla = document.getElementById('tablaVacaciones');
    
    if (!elem1 || !elem2 || !elem3 || !tabla) {
        console.log('Elementos de Vacaciones no encontrados');
        return;
    }
    
    console.log('Filtrando Vacaciones...');
    
    const funcionarioId = elem1.value;
    const fechaInicio = elem2.value;
    const fechaFinal = elem3.value;
    
    const tbody = tabla.getElementsByTagName('tbody')[0];
    if (!tbody) return;
    
    const filas = tbody.getElementsByTagName('tr');
    
    for (let i = 0; i < filas.length; i++) {
        filas[i].style.display = '';
    }
    
    let filasCoincidentes = [];
    
    for (let i = 0; i < filas.length; i++) {
        const fila = filas[i];
        
        if (fila.cells.length === 1 && fila.cells[0].colSpan > 1) {
            continue;
        }
        
        const identificacion = fila.cells[0].textContent.trim();
        const fechasTexto = fila.cells[3].textContent.trim();
        
        const coincideFuncionario = !funcionarioId || identificacion === funcionarioId;
        
        let coincideFecha = true;
        if (fechaInicio || fechaFinal) {
            const partes = fechasTexto.split(' / ');
            let primeraFecha = null;
            let ultimaFecha = null;
            
            if (partes.length > 0 && partes[0].trim()) {
                primeraFecha = new Date(partes[0].trim() + 'T00:00:00');
            }
            
            if (partes.length > 1 && partes[1].trim()) {
                ultimaFecha = new Date(partes[1].trim() + 'T23:59:59');
            }
            
            if (fechaInicio && primeraFecha && primeraFecha < new Date(fechaInicio + 'T00:00:00')) {
                coincideFecha = false;
            }
            if (fechaFinal && ultimaFecha && ultimaFecha > new Date(fechaFinal + 'T23:59:59')) {
                coincideFecha = false;
            }
        }
        
        
        if (coincideFuncionario && coincideFecha) {
            filasCoincidentes.push(fila);
        }
    }
    
    for (let i = 0; i < filas.length; i++) {
        filas[i].style.display = 'none';
    }
    
    const inicio = (paginaActualVac - 1) * tamPagina;
    const fin = inicio + tamPagina;
    
    for (let i = inicio; i < fin && i < filasCoincidentes.length; i++) {
        filasCoincidentes[i].style.display = '';
    }
    
    const totalPaginas = Math.max(1, Math.ceil(filasCoincidentes.length / tamPagina));
    actualizarPaginacion('Vac', totalPaginas);
    
    console.log('Filtrado completado:', filasCoincidentes.length, 'registros');
}

function limpiarFiltrosVac() {
    ['VacFuncionario', 'VacFechaInicio', 'VacFechaFinal', 'VacEstado'].forEach(key => {
        localStorage.removeItem(key);
    });
    const e1 = document.getElementById('filtroVacFuncionario');
    const e2 = document.getElementById('filtroVacFechaInicio');
    const e3 = document.getElementById('filtroVacFechaFinal');
    if (e1) e1.value = '';
    if (e2) e2.value = '';
    if (e3) e3.value = '';
    paginaActualVac = 1;
    filtrarVacaciones();
}

function mostrarImagen(rutaImagen) {
    document.getElementById("imagenAdjunto").src = rutaImagen;
    $("#modalImagen").modal("show");
}

function actualizarPaginacion(prefijo, totalPaginas) {
    const paginacionNav = document.getElementById('paginacion' + prefijo);
    if (!paginacionNav) return;
    
    let paginacion = paginacionNav.querySelector('ul.pagination');
    if (!paginacion) return;
    
    const paginaActual = (prefijo === 'Just') ? paginaActualJust : (prefijo === 'Perm') ? paginaActualPerm : paginaActualVac;
    
    paginacion.innerHTML = '';

    const prevItem = document.createElement('li');
    prevItem.className = 'page-item ' + (paginaActual <= 1 ? 'disabled' : '');
    const prevLink = document.createElement('a');
    prevLink.className = 'page-link';
    prevLink.href = '#';
    prevLink.textContent = 'Anterior';
    prevLink.onclick = function(e) {
        e.preventDefault();
        if (paginaActual > 1) {
            if (prefijo === 'Just') {
                paginaActualJust--;
                filtrarJustificaciones();
            } else if (prefijo === 'Perm') {
                paginaActualPerm--;
                filtrarPermisos();
            } else {
                paginaActualVac--;
                filtrarVacaciones();
            }
        }
    };
    prevItem.appendChild(prevLink);
    paginacion.appendChild(prevItem);
    
    for (let i = 1; i <= totalPaginas; i++) {
        const pageItem = document.createElement('li');
        pageItem.className = 'page-item ' + (i === paginaActual ? 'active' : '');
        const pageLink = document.createElement('a');
        pageLink.className = 'page-link';
        pageLink.href = '#';
        pageLink.textContent = i;
        pageLink.onclick = (function(pageNum, pref) {
            return function(e) {
                e.preventDefault();
                if (pref === 'Just') {
                    paginaActualJust = pageNum;
                    filtrarJustificaciones();
                } else if (pref === 'Perm') {
                    paginaActualPerm = pageNum;
                    filtrarPermisos();
                } else {
                    paginaActualVac = pageNum;
                    filtrarVacaciones();
                }
            };
        })(i, prefijo);
        pageItem.appendChild(pageLink);
        paginacion.appendChild(pageItem);
    }
    
    const nextItem = document.createElement('li');
    nextItem.className = 'page-item ' + (paginaActual >= totalPaginas ? 'disabled' : '');
    const nextLink = document.createElement('a');
    nextLink.className = 'page-link';
    nextLink.href = '#';
    nextLink.textContent = 'Siguiente';
    nextLink.onclick = function(e) {
        e.preventDefault();
        if (paginaActual < totalPaginas) {
            if (prefijo === 'Just') {
                paginaActualJust++;
                filtrarJustificaciones();
            } else if (prefijo === 'Perm') {
                paginaActualPerm++;
                filtrarPermisos();
            } else {
                paginaActualVac++;
                filtrarVacaciones();
            }
        }
    };
    nextItem.appendChild(nextLink);
    paginacion.appendChild(nextItem);
}

function guardarFiltros(prefijo) {
    const e1 = document.getElementById('filtro' + prefijo + 'Funcionario');
    const e2 = document.getElementById('filtro' + prefijo + 'FechaInicio');
    const e3 = document.getElementById('filtro' + prefijo + 'FechaFinal');
    const e4 = document.getElementById('filtro' + prefijo + 'Estado');
    
    if (e1) localStorage.setItem(prefijo + 'Funcionario', e1.value);
    if (e2) localStorage.setItem(prefijo + 'FechaInicio', e2.value);
    if (e3) localStorage.setItem(prefijo + 'FechaFinal', e3.value);
    if (e4) localStorage.setItem(prefijo + 'Estado', e4.value);
}

function restaurarFiltros(prefijo) {
    const funcionario = localStorage.getItem(prefijo + 'Funcionario') || '';
    const fechaInicio = localStorage.getItem(prefijo + 'FechaInicio') || '';
    const fechaFinal = localStorage.getItem(prefijo + 'FechaFinal') || '';
    const estado = localStorage.getItem(prefijo + 'Estado') || '';
    
    const e1 = document.getElementById('filtro' + prefijo + 'Funcionario');
    const e2 = document.getElementById('filtro' + prefijo + 'FechaInicio');
    const e3 = document.getElementById('filtro' + prefijo + 'FechaFinal');
    const e4 = document.getElementById('filtro' + prefijo + 'Estado');
    
    if (e1) e1.value = funcionario;
    if (e2) e2.value = fechaInicio;
    if (e3) e3.value = fechaFinal;
    if (e4) e4.value = estado;
}

document.addEventListener('DOMContentLoaded', function() {
    console.log('Pendientes.js cargado');
    
    document.querySelectorAll('a[data-toggle="tab"]').forEach(tab => {
        tab.addEventListener('click', function(e) {
            const tabName = this.id.replace('-tab', '');
            localStorage.setItem('tabActiva', tabName);
            e.preventDefault();
            $(this).tab('show');
            
            setTimeout(() => {
                if (tabName === 'justificaciones') restaurarFiltros('Just');
                if (tabName === 'permisos') restaurarFiltros('Perm');
                if (tabName === 'vacaciones') restaurarFiltros('Vac');
            }, 100);
        });
    });
    
    $('html, body').stop();
});

