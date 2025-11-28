(function () {
    document.addEventListener('DOMContentLoaded', () => {
        if (typeof window.APP_DATA === 'undefined') {
            return;
        }

        const { clasificaciones = [], defectos = {}, empleados = [], config = {} } = window.APP_DATA;
        const maxCantidad = parseInt(config.maxCantidad, 10) || 999;

        const state = {
            data: {},
            currentClasificacionId: null,
        };

        const elementos = {
            selectClasificacion: document.getElementById('clasificacion-select'),
            matrizContenedor: document.getElementById('matriz-contenedor'),
            matrizWrapper: document.getElementById('matriz-wrapper'),
            matrizVacia: document.getElementById('matriz-vacia'),
            totalGeneral: document.getElementById('total-general'),
            clasificacionActualText: document.getElementById('clasificacion-actual-text'),
            clasificacionActualBadge: document.getElementById('clasificacion-actual'),
            fechaInput: document.getElementById('fecha-registro'),
            turnoInputs: document.querySelectorAll('#turno-group input[type="radio"]'),
            btnGuardar: document.getElementById('btn-guardar'),
            btnLimpiar: document.getElementById('btn-limpiar'),
            btnReporte: document.getElementById('btn-reporte'),
            reporteModal: document.getElementById('reporte-modal'),
            reporteContenido: document.getElementById('reporte-contenido'),
            cerrarReporte: document.getElementById('cerrar-reporte'),
            cerrarReporteAccion: document.getElementById('cerrar-reporte-accion'),
        };

        const escapeHtml = (value) => {
            if (value === null || value === undefined) {
                return '';
            }
            return String(value).replace(/[&<>"']/g, (char) => {
                const map = {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;',
                };
                return map[char] || char;
            });
        };

        if (!elementos.selectClasificacion || !elementos.matrizContenedor) {
            return;
        }

        inicializarEstado();
        configurarEventos();

        function inicializarEstado() {
            clasificaciones.forEach((clasificacion) => {
                const clasId = parseInt(clasificacion.id, 10);
                if (!state.data[clasId]) {
                    state.data[clasId] = {};
                }
                (defectos[clasId] || []).forEach((defecto) => {
                    const defId = parseInt(defecto.id, 10);
                    if (!state.data[clasId][defId]) {
                        state.data[clasId][defId] = {};
                    }
                    empleados.forEach((empleado) => {
                        const empId = parseInt(empleado.id, 10);
                        state.data[clasId][defId][empId] = state.data[clasId][defId][empId] ?? 0;
                    });
                });
            });
        }

        function configurarEventos() {
            elementos.selectClasificacion.addEventListener('change', (event) => {
                const clasId = parseInt(event.target.value, 10);
                if (Number.isNaN(clasId)) {
                    limpiarVistaClasificacion();
                    return;
                }
                if (!state.data[clasId]) {
                    state.data[clasId] = {};
                }
                state.currentClasificacionId = clasId;
                renderMatriz(clasId);
                actualizarBadgeClasificacion(clasId);
            });

            elementos.matrizContenedor.addEventListener('input', (event) => {
                const input = event.target;
                if (!input.classList.contains('matrix-input')) {
                    return;
                }
                manejarCambioInput(input);
            });

            if (elementos.btnLimpiar) {
                elementos.btnLimpiar.addEventListener('click', () => {
                    if (!state.currentClasificacionId) {
                        window.App?.showToast('Selecciona una clasificación para limpiar.', 'warning');
                        return;
                    }
                    if (window.App && !window.App.confirm('¿Deseas limpiar todos los valores de la clasificación actual?')) {
                        return;
                    }
                    reiniciarClasificacion(state.currentClasificacionId);
                    renderMatriz(state.currentClasificacionId);
                    window.App?.showToast('La clasificación se limpió correctamente.', 'info');
                });
            }

            if (elementos.btnGuardar) {
                elementos.btnGuardar.addEventListener('click', guardarRegistro);
            }

            if (elementos.btnReporte) {
                elementos.btnReporte.addEventListener('click', mostrarReporte);
            }

            [elementos.cerrarReporte, elementos.cerrarReporteAccion].forEach((boton) => {
                boton && boton.addEventListener('click', cerrarReporteModal);
            });

            if (elementos.reporteModal) {
                elementos.reporteModal.addEventListener('click', (event) => {
                    if (event.target === elementos.reporteModal) {
                        cerrarReporteModal();
                    }
                });
            }
        }

        function limpiarVistaClasificacion() {
            state.currentClasificacionId = null;
            elementos.matrizContenedor.innerHTML = '';
            elementos.matrizContenedor.classList.add('hidden');
            elementos.matrizVacia?.classList.remove('hidden');
            elementos.clasificacionActualText.textContent = '—';
            if (elementos.clasificacionActualBadge) {
                elementos.clasificacionActualBadge.style.backgroundColor = '';
                elementos.clasificacionActualBadge.style.color = '';
            }
        }

        function renderMatriz(clasId) {
            const defectosClasificacion = defectos[clasId] || [];
            if (!defectosClasificacion.length) {
                elementos.matrizContenedor.innerHTML = '<div class="p-10 text-center text-slate-400">No hay defectos configurados para esta clasificación.</div>';
                elementos.matrizContenedor.classList.remove('hidden');
                elementos.matrizVacia?.classList.add('hidden');
                actualizarTotalesClasificacion();
                return;
            }

            if (!empleados.length) {
                elementos.matrizContenedor.innerHTML = '<div class="p-10 text-center text-slate-400">No hay empleados activos asignados a tu supervisión.</div>';
                elementos.matrizContenedor.classList.remove('hidden');
                elementos.matrizVacia?.classList.add('hidden');
                actualizarTotalesClasificacion();
                return;
            }

            let headerCols = '<th class="sticky left-0 bg-white px-6 py-4 text-left text-sm font-semibold text-slate-600 shadow">Defecto</th>';
            empleados.forEach((empleado) => {
                headerCols += `<th class="px-6 py-4 text-center text-sm font-semibold text-slate-600">${escapeHtml(empleado.nombre)}</th>`;
            });

            let bodyRows = '';
            defectosClasificacion.forEach((defecto) => {
                const defId = parseInt(defecto.id, 10);
                if (!state.data[clasId][defId]) {
                    state.data[clasId][defId] = {};
                    empleados.forEach((empleado) => {
                        state.data[clasId][defId][parseInt(empleado.id, 10)] = 0;
                    });
                }
                let row = `<tr class="border-b border-slate-100 hover:bg-slate-50/80">`;
                row += `<td class="sticky left-0 bg-white/95 backdrop-blur px-4 py-3 text-sm font-medium text-slate-700 shadow">${escapeHtml(defecto.nombre)}</td>`;
                empleados.forEach((empleado) => {
                    const empId = parseInt(empleado.id, 10);
                    const valor = state.data[clasId][defId][empId] ?? 0;
                    row += `
                        <td class="px-4 py-3 text-center align-middle">
                            <div class="relative group inline-flex flex-col items-center">
                                <input type="number" inputmode="numeric" pattern="[0-9]*" min="0" max="${maxCantidad}" value="${valor}" data-defecto-id="${defId}" data-empleado-id="${empId}" class="matrix-input h-14 w-24 rounded-xl border-2 border-slate-200 bg-white text-lg font-semibold text-slate-700 text-center shadow-sm transition-all duration-200 focus:border-primario focus:outline-none focus:ring-4 focus:ring-primario/20 hover:border-primario/60 hover:shadow-lg">
                                <span class="pointer-events-none absolute -top-8 left-1/2 -translate-x-1/2 rounded-lg bg-slate-900 px-2 py-1 text-xs text-white opacity-0 shadow-lg transition-all duration-200 group-hover:opacity-100">Ingresa cantidad de defectos</span>
                                <span class="pointer-events-none absolute -bottom-5 text-xs text-slate-400 counter">${valor}/${maxCantidad}</span>
                            </div>
                        </td>`;
                });
                row += '</tr>';
                bodyRows += row;
            });

            let footerRow = '<tr class="bg-slate-100 text-sm font-semibold text-slate-700">';
            footerRow += '<td class="sticky left-0 bg-slate-100 px-4 py-3 shadow">Total por empleado</td>';
            empleados.forEach((empleado) => {
                footerRow += `<td class="px-4 py-3 text-center" data-total-empleado="${empleado.id}">0</td>`;
            });
            footerRow += '</tr>';

            const tablaHtml = `
                <table class="min-w-full border-separate" style="border-spacing:0">
                    <thead class="bg-slate-50">
                        <tr>${headerCols}</tr>
                    </thead>
                    <tbody>${bodyRows}</tbody>
                    <tfoot>${footerRow}</tfoot>
                </table>
            `;

            elementos.matrizContenedor.innerHTML = tablaHtml;
            elementos.matrizContenedor.classList.remove('hidden');
            elementos.matrizVacia?.classList.add('hidden');
            actualizarTotalesClasificacion();
            actualizarTotalGeneral();
        }

        function manejarCambioInput(input) {
            const clasId = state.currentClasificacionId;
            if (!clasId) {
                return;
            }
            const defectoId = parseInt(input.getAttribute('data-defecto-id'), 10);
            const empleadoId = parseInt(input.getAttribute('data-empleado-id'), 10);
            let valor = parseInt(input.value, 10);

            if (Number.isNaN(valor) || valor < 0) {
                valor = 0;
            }
            if (valor > maxCantidad) {
                valor = maxCantidad;
            }
            input.value = valor;

            const contador = input.parentElement?.querySelector('.counter');
            if (contador) {
                contador.textContent = `${valor}/${maxCantidad}`;
            }

            state.data[clasId][defectoId][empleadoId] = valor;

            actualizarTotalesClasificacion();
            actualizarTotalGeneral();
        }

        function actualizarTotalesClasificacion() {
            const clasId = state.currentClasificacionId;
            if (!clasId) {
                return;
            }
            const totales = {};
            const clasificacionDatos = state.data[clasId] || {};

            Object.values(clasificacionDatos).forEach((defecto) => {
                Object.entries(defecto).forEach(([empleadoId, cantidad]) => {
                    totales[empleadoId] = (totales[empleadoId] || 0) + (cantidad || 0);
                });
            });

            empleados.forEach((empleado) => {
                const celda = elementos.matrizContenedor.querySelector(`[data-total-empleado="${empleado.id}"]`);
                if (celda) {
                    celda.textContent = totales[empleado.id] ?? 0;
                }
            });
        }

        function actualizarTotalGeneral() {
            let total = 0;
            Object.values(state.data).forEach((clasificacion) => {
                Object.values(clasificacion).forEach((defecto) => {
                    Object.values(defecto).forEach((cantidad) => {
                        total += cantidad || 0;
                    });
                });
            });
            if (elementos.totalGeneral) {
                elementos.totalGeneral.textContent = total;
            }
        }

        function actualizarBadgeClasificacion(clasId) {
            const clasificacion = clasificaciones.find((item) => parseInt(item.id, 10) === parseInt(clasId, 10));
            if (!clasificacion) {
                elementos.clasificacionActualText.textContent = '—';
                return;
            }
            elementos.clasificacionActualText.textContent = clasificacion.nombre;
            if (elementos.clasificacionActualBadge) {
                elementos.clasificacionActualBadge.style.backgroundColor = `${clasificacion.color}15`;
                elementos.clasificacionActualBadge.style.color = clasificacion.textColor;
                elementos.clasificacionActualBadge.style.borderColor = `${clasificacion.color}40`;
            }
        }

        function reiniciarClasificacion(clasId) {
            const clasificacionDatos = state.data[clasId] || {};
            Object.keys(clasificacionDatos).forEach((defectoId) => {
                Object.keys(clasificacionDatos[defectoId]).forEach((empleadoId) => {
                    clasificacionDatos[defectoId][empleadoId] = 0;
                });
            });
        }

        function construirPayload() {
            const fecha = elementos.fechaInput?.value;
            const turnoSeleccionado = Array.from(elementos.turnoInputs).find((input) => input.checked);
            const turno = turnoSeleccionado ? parseInt(turnoSeleccionado.value, 10) : null;
            const detalles = [];

            Object.entries(state.data).forEach(([clasificacionId, defectosDatos]) => {
                Object.entries(defectosDatos).forEach(([defectoId, empleadosDatos]) => {
                    Object.entries(empleadosDatos).forEach(([empleadoId, cantidad]) => {
                        const valor = parseInt(cantidad, 10) || 0;
                        if (valor > 0) {
                            detalles.push({
                                clasificacion_id: parseInt(clasificacionId, 10),
                                defecto_id: parseInt(defectoId, 10),
                                empleado_id: parseInt(empleadoId, 10),
                                cantidad: valor,
                            });
                        }
                    });
                });
            });

            return { fecha, turno, detalles };
        }

        async function guardarRegistro() {
            const payload = construirPayload();

            if (!payload.fecha) {
                window.App?.showToast('Selecciona una fecha para el registro.', 'warning');
                elementos.fechaInput?.focus();
                return;
            }

            if (!payload.turno) {
                window.App?.showToast('Selecciona un turno para el registro.', 'warning');
                return;
            }

            if (!payload.detalles.length) {
                window.App?.showToast('Registra al menos un defecto antes de guardar.', 'warning');
                return;
            }

            if (elementos.btnGuardar) {
                elementos.btnGuardar.disabled = true;
                elementos.btnGuardar.classList.add('opacity-60', 'cursor-not-allowed');
            }

            try {
                const respuesta = await fetch('index.php?route=registro/guardar', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': window.APP_DATA?.csrfToken || ''
                    },
                    body: JSON.stringify({
                        fecha: payload.fecha,
                        turno: payload.turno,
                        defectos: payload.detalles,
                        csrf_token: window.APP_DATA?.csrfToken || ''
                    }),
                });

                const resultado = await respuesta.json();

                if (!respuesta.ok) {
                    throw new Error(resultado?.message || 'No fue posible guardar.');
                }

                window.App?.showToast(resultado.message || 'Registro guardado correctamente.', 'success');
                reiniciarEstadoCompleto();
                if (state.currentClasificacionId) {
                    renderMatriz(state.currentClasificacionId);
                }
                actualizarTotalGeneral();
                cerrarReporteModal();
            } catch (error) {
                window.App?.showToast(error.message || 'Ocurrió un error al guardar.', 'error');
            } finally {
                if (elementos.btnGuardar) {
                    elementos.btnGuardar.disabled = false;
                    elementos.btnGuardar.classList.remove('opacity-60', 'cursor-not-allowed');
                }
            }
        }

        function reiniciarEstadoCompleto() {
            Object.keys(state.data).forEach((clasId) => {
                reiniciarClasificacion(parseInt(clasId, 10));
            });
        }

        function construirResumen() {
            const resumen = {
                totalGeneral: 0,
                empleados: {},
                clasificaciones: {},
            };

            Object.entries(state.data).forEach(([clasificacionId, defectosDatos]) => {
                Object.entries(defectosDatos).forEach(([defectoId, empleadosDatos]) => {
                    Object.entries(empleadosDatos).forEach(([empleadoId, cantidad]) => {
                        const valor = parseInt(cantidad, 10) || 0;
                        if (valor <= 0) {
                            return;
                        }
                        resumen.totalGeneral += valor;

                        if (!resumen.clasificaciones[clasificacionId]) {
                            resumen.clasificaciones[clasificacionId] = {
                                total: 0,
                                defectos: {},
                            };
                        }
                        resumen.clasificaciones[clasificacionId].total += valor;
                        resumen.clasificaciones[clasificacionId].defectos[defectoId] = (resumen.clasificaciones[clasificacionId].defectos[defectoId] || 0) + valor;

                        if (!resumen.empleados[empleadoId]) {
                            resumen.empleados[empleadoId] = 0;
                        }
                        resumen.empleados[empleadoId] += valor;
                    });
                });
            });

            return resumen;
        }

        function mostrarReporte() {
            const resumen = construirResumen();
            if (!resumen.totalGeneral) {
                window.App?.showToast('Aún no hay datos capturados para generar el reporte.', 'warning');
                return;
            }

            const bloquesClasificacion = Object.entries(resumen.clasificaciones)
                .map(([clasificacionId, data]) => {
                    const clasificacion = clasificaciones.find((item) => parseInt(item.id, 10) === parseInt(clasificacionId, 10));
                    if (!clasificacion) {
                        return '';
                    }

                    const defectosHtml = Object.entries(data.defectos).map(([defectoId, total]) => {
                        const defecto = (defectos[clasificacionId] || []).find((item) => parseInt(item.id, 10) === parseInt(defectoId, 10));
                        if (!defecto) {
                            return '';
                        }
                        return `
                            <div class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-2">
                                <span class="text-sm font-medium text-slate-600">${escapeHtml(defecto.nombre)}</span>
                                <span class="text-sm font-semibold text-slate-800">${total}</span>
                            </div>
                        `;
                    }).join('');

                    return `
                        <div class="rounded-2xl border border-slate-200 overflow-hidden">
                            <div class="px-4 py-3" style="background-color:${clasificacion.color}20;color:${clasificacion.textColor};">
                                <div class="text-sm font-semibold uppercase tracking-wide">${escapeHtml(clasificacion.nombre)}</div>
                                <div class="text-2xl font-bold text-slate-800">${data.total}</div>
                            </div>
                            <div class="p-4 grid gap-3">
                                ${defectosHtml}
                            </div>
                        </div>
                    `;
                }).join('');

            const empleadosHtml = Object.entries(resumen.empleados)
                .sort(([, totalA], [, totalB]) => totalB - totalA)
                .map(([empleadoId, total]) => {
                    const empleado = empleados.find((item) => parseInt(item.id, 10) === parseInt(empleadoId, 10));
                    if (!empleado) {
                        return '';
                    }
                    return `
                        <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3">
                            <div>
                                <p class="text-sm font-semibold text-slate-700">${escapeHtml(empleado.nombre)}</p>
                                <p class="text-xs text-slate-500">Ficha ${escapeHtml(empleado.numero)}</p>
                            </div>
                            <span class="text-lg font-semibold text-slate-800">${total}</span>
                        </div>
                    `;
                }).join('');

            elementos.reporteContenido.innerHTML = `
                <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-6 py-5 text-emerald-700">
                    <div class="text-sm uppercase tracking-wider font-semibold">Total general</div>
                    <div class="text-4xl font-bold mt-2">${resumen.totalGeneral}</div>
                    <p class="text-xs text-emerald-600 mt-2">Suma de todos los defectos capturados antes de guardar.</p>
                </div>
                <div class="grid gap-4 md:grid-cols-2">
                    ${bloquesClasificacion}
                </div>
                <div class="space-y-3">
                    <h4 class="text-base font-semibold text-slate-700">Totales por empleado</h4>
                    ${empleadosHtml}
                </div>
            `;

            elementos.reporteModal.classList.remove('hidden');
            elementos.reporteModal.classList.add('flex');
        }

        function cerrarReporteModal() {
            if (!elementos.reporteModal) return;
            elementos.reporteModal.classList.add('hidden');
            elementos.reporteModal.classList.remove('flex');
        }
    });
})();
