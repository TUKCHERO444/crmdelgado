/**
 * Sale registration logic
 */

function updateLoteInfo(lote) {
    if (!lote) return;

    const montoTotalInput = document.getElementById('monto_total');
    const monedaSelect = document.getElementById('moneda');
    const cuotaInicialInput = document.getElementById('cuota_inicial');

    if (montoTotalInput) montoTotalInput.value = lote.precio;
    if (monedaSelect) monedaSelect.value = lote.moneda;
    if (cuotaInicialInput) cuotaInicialInput.max = lote.precio;
}

function parseJsonData(elementId, dataAttribute) {
    const element = document.getElementById(elementId);
    if (!element) return [];

    const raw = element.getAttribute(dataAttribute);
    if (!raw) return [];

    try {
        return JSON.parse(raw);
    } catch (error) {
        console.error('No se pudo parsear la data de busqueda:', error);
        return [];
    }
}

function createSearchSelect(config) {
    const wrapper = document.getElementById(config.wrapperId);
    const input = document.getElementById(config.inputId);
    const hiddenInput = document.getElementById(config.hiddenInputId);
    const dropdown = document.getElementById(config.dropdownId);

    if (!wrapper || !input || !hiddenInput || !dropdown) return;

    function renderResults(items) {
        if (!items.length) {
            dropdown.innerHTML = '<div class="search-empty">No se encontraron resultados</div>';
            dropdown.classList.add('show');
            return;
        }

        dropdown.innerHTML = items
            .map(function(item) {
                return (
                    '<button type="button" class="search-item" data-id="' + item.id + '">' +
                    item.label +
                    '</button>'
                );
            })
            .join('');

        dropdown.classList.add('show');
    }

    function closeDropdown() {
        dropdown.classList.remove('show');
    }

    function doSearch(term) {
        const normalized = term.trim().toLowerCase();
        const filtered = config.items
            .filter(function(item) {
                if (!normalized) return true;
                return item.searchText.indexOf(normalized) !== -1;
            })
            .slice(0, 8);

        renderResults(filtered);
    }

    input.addEventListener('focus', function() {
        doSearch(input.value);
    });

    input.addEventListener('input', function() {
        hiddenInput.value = '';
        doSearch(input.value);
    });

    dropdown.addEventListener('click', function(event) {
        const button = event.target.closest('.search-item');
        if (!button) return;

        const selectedId = button.getAttribute('data-id');
        const selected = config.items.find(function(item) {
            return String(item.id) === String(selectedId);
        });

        if (!selected) return;

        input.value = selected.label;
        hiddenInput.value = selected.id;
        closeDropdown();

        if (typeof config.onSelect === 'function') {
            config.onSelect(selected.raw);
        }
    });

    document.addEventListener('click', function(event) {
        if (!wrapper.contains(event.target)) {
            closeDropdown();
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const clientes = parseJsonData('cliente_data', 'data-clientes').map(function(cliente) {
        const fullName = [cliente.nombres, cliente.apellido_paterno, cliente.apellido_materno]
            .filter(Boolean)
            .join(' ');
        return {
            id: cliente.id,
            label: cliente.dni + ' - ' + fullName,
            searchText: (cliente.dni + ' ' + fullName).toLowerCase(),
            raw: cliente
        };
    });

    const lotes = parseJsonData('lote_data', 'data-lotes').map(function(lote) {
        const label = lote.proyecto + ' - MZ ' + lote.manzana + ' Lote ' + lote.numero_lote;
        return {
            id: lote.id,
            label: label,
            searchText: (lote.proyecto + ' ' + lote.manzana + ' ' + lote.numero_lote).toLowerCase(),
            raw: lote
        };
    });

    createSearchSelect({
        wrapperId: 'cliente-search-select',
        inputId: 'cliente_search',
        hiddenInputId: 'id_cliente',
        dropdownId: 'cliente_results',
        items: clientes
    });

    createSearchSelect({
        wrapperId: 'lote-search-select',
        inputId: 'lote_search',
        hiddenInputId: 'id_lote',
        dropdownId: 'lote_results',
        items: lotes,
        onSelect: updateLoteInfo
    });

    const selectedClienteId = document.getElementById('id_cliente') ? document.getElementById('id_cliente').value : '';
    const selectedLoteId = document.getElementById('id_lote') ? document.getElementById('id_lote').value : '';
    const clienteInput = document.getElementById('cliente_search');
    const loteInput = document.getElementById('lote_search');

    if (selectedClienteId && clienteInput) {
        const selectedCliente = clientes.find(function(item) {
            return String(item.id) === String(selectedClienteId);
        });
        if (selectedCliente) clienteInput.value = selectedCliente.label;
    }

    if (selectedLoteId && loteInput) {
        const selectedLote = lotes.find(function(item) {
            return String(item.id) === String(selectedLoteId);
        });
        if (selectedLote) {
            loteInput.value = selectedLote.label;
            updateLoteInfo(selectedLote.raw);
        }
    }

    const montoTotalInput = document.getElementById('monto_total');
    if (montoTotalInput) {
        montoTotalInput.addEventListener('input', function() {
            const cuotaInicialInput = document.getElementById('cuota_inicial');
            if (cuotaInicialInput) cuotaInicialInput.max = this.value;
        });
    }

    const saleForm = document.getElementById('sale-form');
    if (saleForm) {
        saleForm.addEventListener('submit', function(e) {
            const clienteId = document.getElementById('id_cliente').value;
            const loteId = document.getElementById('id_lote').value;
            const total = parseFloat(document.getElementById('monto_total').value);
            const inicial = parseFloat(document.getElementById('cuota_inicial').value);

            if (!clienteId || !loteId) {
                e.preventDefault();
                alert('Debe seleccionar un cliente y un lote desde la busqueda.');
                return;
            }

            if (inicial > total) {
                e.preventDefault();
                alert('La cuota inicial no puede ser mayor al monto total.');
            }
        });
    }
});
