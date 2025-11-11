// Auditoria.js - Funciones para filtros, paginación y exportación de Resoluciones
let paginaActualFiltrada = 1;
const tamPaginaFiltrada = 10;
let filasFiltradasGlobal = [];

function aplicarFiltros() {
    paginaActualFiltrada = 1;
    guardarFiltrosRes();
    filtrarResoluciones();
}

function filtrarResoluciones() {
    const tipo = document.getElementById('filtroResTipo').value;
    const funcionarioId = document.getElementById('filtroResFuncionario').value;
    const fechaInicio = document.getElementById('filtroResFechaInicio').value;
    const fechaFinal = document.getElementById('filtroResFechaFinal').value;
    
    const tabla = document.getElementById('tablaResoluciones');
    if (!tabla) {
        console.error('No se encontró la tabla');
        return;
    }
    
    const tbody = tabla.getElementsByTagName('tbody')[0];
    if (!tbody) {
        console.error('No se encontró tbody');
        return;
    }
    
    const filas = tbody.getElementsByTagName('tr');
    
    // Primero mostrar todas las filas
    for (let i = 0; i < filas.length; i++) {
        filas[i].style.display = '';
    }
    
    let filasCoincidentes = [];
    
    for (let i = 0; i < filas.length; i++) {
        const fila = filas[i];
        
        // Saltar fila de mensaje vacío
        if (fila.cells.length === 1 && fila.cells[0].colSpan > 1) {
            continue;
        }
        
        const identificacion = fila.cells[2].textContent.trim();
        const tipoFila = fila.cells[1].textContent.trim();
        const fechaInicioFila = fila.cells[4].textContent.trim();
        const fechaFinFila = fila.cells[5].textContent.trim();
        
        let coincideTipo = !tipo;
        if (tipo) {
            coincideTipo = (tipoFila === tipo) || 
                          (tipo === 'JUS' && tipoFila.includes('Justificación')) ||
                          (tipo === 'PER' && tipoFila.includes('Permiso')) ||
                          (tipo === 'VAC' && tipoFila.includes('Vacación'));
        }
        
        const coincideFuncionario = !funcionarioId || identificacion === funcionarioId;
        
        let coincideFecha = true;
        if (fechaInicio || fechaFinal) {
            const fechaInicioFilaLimpia = fechaInicioFila.split(' ')[0]; 
            const fechaFinFilaLimpia = fechaFinFila.split(' ')[0];       
            
            if (fechaInicio && fechaInicioFilaLimpia < fechaInicio) {
                coincideFecha = false;
            }
            if (fechaFinal && fechaFinFilaLimpia > fechaFinal) {
                coincideFecha = false;
            }
        }
        
        if (coincideTipo && coincideFuncionario && coincideFecha) {
            filasCoincidentes.push(fila);
        }
    }
    
    filasFiltradasGlobal = filasCoincidentes;
    console.log('Total filas coincidentes:', filasCoincidentes.length);
    
    // Ocultar todas las filas
    for (let i = 0; i < filas.length; i++) {
        filas[i].style.display = 'none';
    }
    
    // Mostrar solo las filas de la página actual
    const inicio = (paginaActualFiltrada - 1) * tamPaginaFiltrada;
    const fin = inicio + tamPaginaFiltrada;
    
    for (let i = inicio; i < fin && i < filasCoincidentes.length; i++) {
        filasCoincidentes[i].style.display = '';
    }
    
    const totalPaginas = Math.max(1, Math.ceil(filasCoincidentes.length / tamPaginaFiltrada));
    actualizarPaginacion(totalPaginas);
}

function actualizarPaginacion(totalPaginas) {
    const paginacionNav = document.getElementById('paginacionOriginal');
    
    if (!paginacionNav) {
        console.error('No se encontró #paginacionOriginal');
        return;
    }
    
    let paginacion = paginacionNav.querySelector('ul.pagination');
    
    if (!paginacion) {
        console.error('No se encontró ul.pagination');
        return;
    }
    
    paginacion.innerHTML = '';
    
    // Botón Anterior
    const prevItem = document.createElement('li');
    prevItem.className = 'page-item ' + (paginaActualFiltrada <= 1 ? 'disabled' : '');
    const prevLink = document.createElement('a');
    prevLink.className = 'page-link';
    prevLink.href = '#';
    prevLink.textContent = 'Anterior';
    prevLink.onclick = function(e) {
        e.preventDefault();
        if (paginaActualFiltrada > 1) {
            paginaActualFiltrada--;
            filtrarResoluciones();
        }
    };
    prevItem.appendChild(prevLink);
    paginacion.appendChild(prevItem);
    
    // Números de página
    for (let i = 1; i <= totalPaginas; i++) {
        const pageItem = document.createElement('li');
        pageItem.className = 'page-item ' + (i === paginaActualFiltrada ? 'active' : '');
        const pageLink = document.createElement('a');
        pageLink.className = 'page-link';
        pageLink.href = '#';
        pageLink.textContent = i;
        pageLink.onclick = (function(pageNum) {
            return function(e) {
                e.preventDefault();
                paginaActualFiltrada = pageNum;
                filtrarResoluciones();
            };
        })(i);
        pageItem.appendChild(pageLink);
        paginacion.appendChild(pageItem);
    }
    
    // Botón Siguiente
    const nextItem = document.createElement('li');
    nextItem.className = 'page-item ' + (paginaActualFiltrada >= totalPaginas ? 'disabled' : '');
    const nextLink = document.createElement('a');
    nextLink.className = 'page-link';
    nextLink.href = '#';
    nextLink.textContent = 'Siguiente';
    nextLink.onclick = function(e) {
        e.preventDefault();
        if (paginaActualFiltrada < totalPaginas) {
            paginaActualFiltrada++;
            filtrarResoluciones();
        }
    };
    nextItem.appendChild(nextLink);
    paginacion.appendChild(nextItem);
}

function exportarCSV() {

    if (filasFiltradasGlobal.length === 0) {
        const tabla = document.getElementById('tablaResoluciones');
        const tbody = tabla.getElementsByTagName('tbody')[0];
        const filas = tbody.getElementsByTagName('tr');
        
        for (let i = 0; i < filas.length; i++) {
            if (filas[i].cells.length > 1) {
                filasFiltradasGlobal.push(filas[i]);
            }
        }
    }
    
    if (filasFiltradasGlobal.length === 0) {
        alert('No hay datos para exportar.');
        return;
    }
    
    let csv = 'ID Resolución,Tipo,Identificación Solicitante,Solicitante,Fecha Inicio,Fecha Fin,Decisión,Fecha Resolución,Observaciones\n';

    filasFiltradasGlobal.forEach(fila => {
        const celdas = fila.getElementsByTagName('td');
        let linea = [];
        
        for (let i = 0; i < celdas.length; i++) {
            let valor = celdas[i].textContent.trim();

            valor = valor.replace(/"/g, '""');

            if (valor.includes(',') || valor.includes('"') || valor.includes('\n')) {
                valor = '"' + valor + '"';
            }
            linea.push(valor);
        }
        
        csv += linea.join(',') + '\n';
    });

    const BOM = '\uFEFF';
    const csvConBOM = BOM + csv;

    const blob = new Blob([csvConBOM], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    
    link.setAttribute('href', url);
    link.setAttribute('download', 'resoluciones_' + new Date().toISOString().slice(0,10) + '.csv');
    link.style.visibility = 'hidden';
    
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    
    URL.revokeObjectURL(url);
}

function guardarFiltrosRes() {
    localStorage.setItem('ResType', document.getElementById('filtroResTipo').value);
    localStorage.setItem('ResFuncionario', document.getElementById('filtroResFuncionario').value);
    localStorage.setItem('ResFechaInicio', document.getElementById('filtroResFechaInicio').value);
    localStorage.setItem('ResFechaFinal', document.getElementById('filtroResFechaFinal').value);
}

function restaurarFiltrosRes() {
    const tipo = localStorage.getItem('ResType') || '';
    const funcionario = localStorage.getItem('ResFuncionario') || '';
    const fechaInicio = localStorage.getItem('ResFechaInicio') || '';
    const fechaFinal = localStorage.getItem('ResFechaFinal') || '';
    
    document.getElementById('filtroResTipo').value = tipo;
    document.getElementById('filtroResFuncionario').value = funcionario;
    document.getElementById('filtroResFechaInicio').value = fechaInicio;
    document.getElementById('filtroResFechaFinal').value = fechaFinal;
}

// Inicializar al cargar la página
function inicializarPaginacion() {
    const tabla = document.getElementById('tablaResoluciones');
    if (!tabla) return;
    
    const tbody = tabla.getElementsByTagName('tbody')[0];
    if (!tbody) return;
    
    const filas = tbody.getElementsByTagName('tr');
    let todasLasFilas = [];
    
    for (let i = 0; i < filas.length; i++) {
        if (filas[i].cells.length > 1) {
            todasLasFilas.push(filas[i]);
        }
    }
    
    filasFiltradasGlobal = todasLasFilas;
    
    // Mostrar primera página (10 registros)
    for (let i = 0; i < filas.length; i++) {
        if (filas[i].cells.length > 1) {
            filas[i].style.display = i < tamPaginaFiltrada ? '' : 'none';
        }
    }
    
    const totalPaginas = Math.max(1, Math.ceil(todasLasFilas.length / tamPaginaFiltrada));
    actualizarPaginacion(totalPaginas);
    
    console.log('Paginación inicializada:', todasLasFilas.length, 'registros');
}

// Ejecutar al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    console.log('Auditoria.js cargado');
    restaurarFiltrosRes(); // Restaurar valores guardados
    inicializarPaginacion(); // Inicializar paginación SIN filtrar
});
