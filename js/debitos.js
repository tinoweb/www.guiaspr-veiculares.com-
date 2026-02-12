// debitos.js - Script para processar e exibir débitos

// Constantes PIX
const baseBeforeCountry = "00020126580014BR.GOV.BCB.PIX0136aafc14c1-6f82-4111-912d-237527391644520400005303986";
const countryAndAfter = "5802BR5901N6001C62110507Debitos6304";

// Função para calcular CRC16 CCITT
function crc16_ccitt_hex_utf8(str) {
    const encoder = new TextEncoder();
    const data = encoder.encode(str);
    let crc = 0xFFFF;
    for (let i = 0; i < data.length; i++) {
        crc ^= (data[i] << 8);
        for (let j = 0; j < 8; j++) {
            if (crc & 0x8000) crc = ((crc << 1) ^ 0x1021) & 0xFFFF;
            else crc = (crc << 1) & 0xFFFF;
        }
    }
    return crc.toString(16).toUpperCase().padStart(4, '0');
}

// Função para montar payload PIX
function montarPayload(valorStr) {
    const valorCampo = "54" + String(valorStr.length).padStart(2, '0') + valorStr;
    const payloadSemCRC = baseBeforeCountry + valorCampo + countryAndAfter;
    const crc = crc16_ccitt_hex_utf8(payloadSemCRC);
    return payloadSemCRC + crc;
}

// Função para formatar valor
function formatarValor(valor) {
    return parseFloat(valor).toFixed(2).replace('.', ',');
}

// Carregar dados do veículo
function carregarDadosVeiculo() {
    const dadosVeiculo = JSON.parse(sessionStorage.getItem('dadosVeiculo') || '{}');
    const placa = sessionStorage.getItem('placa') || '-';
    const renavam = sessionStorage.getItem('renavam') || '-';

    // Se não há dados, redireciona
    if (!dadosVeiculo || Object.keys(dadosVeiculo).length === 0) {
        alert('Nenhum dado encontrado. Faça uma nova consulta.');
        window.location.href = 'index.html';
        return;
    }

    // Preencher dados do veículo
    document.getElementById('placa-veiculo').textContent = dadosVeiculo.placa || placa || '-';
    document.getElementById('uf-veiculo').textContent = dadosVeiculo.uf || '-';
    document.getElementById('modelo-veiculo').textContent = dadosVeiculo.modelo || '-';
    document.getElementById('ano-veiculo').textContent = dadosVeiculo.ano || '-';
    document.getElementById('chassi-veiculo').textContent = dadosVeiculo.chassi || '-';
    document.getElementById('combustivel-veiculo').textContent = dadosVeiculo.combustivel || '-';
    document.getElementById('cor-veiculo').textContent = dadosVeiculo.cor || '-';

    // Preencher dados do proprietário
    if (dadosVeiculo.proprietario) {
        document.getElementById('nome-proprietario').textContent = dadosVeiculo.proprietario.nome || '-';
        document.getElementById('cpf-proprietario').textContent = dadosVeiculo.proprietario.cpf || '-';
        document.getElementById('endereco-proprietario').textContent = dadosVeiculo.proprietario.endereco || '-';
    } else {
        document.getElementById('card-proprietario').style.display = 'none';
    }

    // Processar débitos
    processarDebitos(dadosVeiculo);
}

// Processar e exibir débitos
function processarDebitos(dadosVeiculo) {
    const tbody = document.getElementById('tbody-debitos');
    tbody.innerHTML = '';

    let debitos = [];

    // Calcular valor IPVA baseado na Fipe (2,5% do valor do veículo)
    let valorFipe = 0;
    if (dadosVeiculo.fipe && dadosVeiculo.fipe.dados && dadosVeiculo.fipe.dados.length > 0) {
        let textoValor = dadosVeiculo.fipe.dados[0].texto_valor || 'R$ 0,00';
        valorFipe = parseFloat(textoValor.replace(/[^\d,]/g, '').replace(',', '.')) || 0;
    }

    const valorIPVA = (valorFipe * 0.025).toFixed(2);

    // Adicionar débitos da API
    if (dadosVeiculo.debitos && dadosVeiculo.debitos.length > 0) {
        dadosVeiculo.debitos.forEach((d, index) => {
            debitos.push({
                id: 'api_' + index,
                descricao: d.descricao || 'Débito',
                vencimento: d.vencimento || new Date().getFullYear().toString(),
                valor: parseFloat(d.valor).toFixed(2)
            });
        });
    } else {
        // Se não há débitos, adiciona IPVA padrão
        debitos.push({
            id: 'ipva',
            descricao: 'IPVA',
            vencimento: new Date().getFullYear().toString(),
            valor: valorIPVA
        });
    }

    // Sempre adiciona Licenciamento
    debitos.push({
        id: 'licenciamento',
        descricao: 'Licenciamento',
        vencimento: new Date().getFullYear().toString(),
        valor: '120.00'
    });

    // Renderizar débitos
    debitos.forEach(debito => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>
                <input type="checkbox" class="debito-checkbox" data-valor="${debito.valor}" data-id="${debito.id}" checked>
            </td>
            <td>${debito.descricao}</td>
            <td>${debito.vencimento}</td>
            <td>R$ ${formatarValor(debito.valor)}</td>
        `;
        tbody.appendChild(tr);
    });

    // Atualizar total
    atualizarTotal();

    // Event listeners
    document.querySelectorAll('.debito-checkbox').forEach(cb => {
        cb.addEventListener('change', atualizarTotal);
    });

    document.getElementById('selecionar-todos').addEventListener('change', function() {
        document.querySelectorAll('.debito-checkbox').forEach(cb => {
            cb.checked = this.checked;
        });
        atualizarTotal();
    });
}

// Atualizar total selecionado
function atualizarTotal() {
    const checkboxes = document.querySelectorAll('.debito-checkbox');
    let total = 0;
    
    checkboxes.forEach(cb => {
        if (cb.checked) {
            total += parseFloat(cb.dataset.valor);
        }
    });

    document.getElementById('total-selecionado').textContent = 'R$ ' + formatarValor(total);
}

// Gerar PIX
function gerarPIX() {
    const checkboxes = document.querySelectorAll('.debito-checkbox');
    let totalSelecionado = 0;
    
    checkboxes.forEach(cb => {
        if (cb.checked) {
            totalSelecionado += parseFloat(cb.dataset.valor);
        }
    });

    if (totalSelecionado === 0) {
        alert('Selecione pelo menos um débito para pagar.');
        return;
    }

    const valorFormatado = totalSelecionado.toFixed(2);
    const payloadCopiaCola = montarPayload(valorFormatado);

    // Limpar QR Code anterior
    const qrcodeContainer = document.getElementById('qrcode-container');
    qrcodeContainer.innerHTML = '';

    // Gerar novo QR Code
    new QRCode(qrcodeContainer, {
        text: payloadCopiaCola,
        width: 200,
        height: 200,
        correctLevel: QRCode.CorrectLevel.M
    });

    // Preencher código PIX
    document.getElementById('pix-code-text').value = payloadCopiaCola;

    // Mostrar modal
    document.getElementById('modal-pix').style.display = 'flex';
}

// Copiar código PIX
function copiarCodigoPIX() {
    const pixCodeText = document.getElementById('pix-code-text');
    pixCodeText.select();
    
    navigator.clipboard.writeText(pixCodeText.value).then(() => {
        const btn = document.getElementById('btn-copiar-pix');
        const textoOriginal = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check"></i> Copiado!';
        btn.style.backgroundColor = '#00A86B';
        
        setTimeout(() => {
            btn.innerHTML = textoOriginal;
            btn.style.backgroundColor = '';
        }, 2000);
    }).catch(err => {
        alert('Erro ao copiar código. Tente novamente.');
        console.error('Erro ao copiar:', err);
    });
}

// Fechar modal
function fecharModal() {
    document.getElementById('modal-pix').style.display = 'none';
}

// Event Listeners
document.addEventListener('DOMContentLoaded', function() {
    carregarDadosVeiculo();

    document.getElementById('btn-gerar-pix').addEventListener('click', gerarPIX);
    document.getElementById('btn-copiar-pix').addEventListener('click', copiarCodigoPIX);
    document.getElementById('fechar-modal').addEventListener('click', fecharModal);

    // Fechar modal clicando fora
    document.getElementById('modal-pix').addEventListener('click', function(e) {
        if (e.target === this) {
            fecharModal();
        }
    });
});
