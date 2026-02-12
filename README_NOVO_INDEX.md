# 🚗 Novo Index - DetranPR IPVA Consulta

## 📋 Visão Geral

Foi criado um novo sistema de consulta de IPVA com design moderno, baseado no layout do portal de Goiás, mas adaptado para o Paraná. O sistema mantém todas as funcionalidades originais com uma interface totalmente renovada.

## 📁 Estrutura de Arquivos Criados

```
detranpr-ipva-consulta.com/
├── index.html              # Página principal com formulário de consulta
├── debitos.html           # Página de exibição de débitos
├── css/
│   ├── style.css          # Estilos principais (index)
│   └── debitos.css        # Estilos específicos da página de débitos
├── js/
│   └── debitos.js         # Lógica de processamento de débitos e PIX
└── img/                   # Diretório de imagens (ver seção abaixo)
```

## 🎨 Funcionalidades Implementadas

### Página Principal (index.html)
- ✅ Header moderno com logo do governo
- ✅ Menu de navegação responsivo
- ✅ Breadcrumb de navegação
- ✅ Formulário de consulta (Placa + Renavam)
- ✅ Modal de carregamento
- ✅ Integração com API de consulta
- ✅ Rodapé completo com redes sociais

### Página de Débitos (debitos.html)
- ✅ Exibição de dados do veículo
- ✅ Exibição de dados do proprietário
- ✅ Tabela de débitos com seleção múltipla
- ✅ Cálculo automático de totais
- ✅ Geração de QR Code PIX
- ✅ Código PIX Copia e Cola
- ✅ Modal de pagamento PIX

## 🔧 Configurações Técnicas

### API de Consulta
- **Endpoint**: `https://wdapi2.com.br/consulta/{placa}/{token}`
- **Token**: `fa9745a1706d16327a9cdfd794c33112`
- **Método**: GET

### Cálculo de Débitos
- **IPVA**: 2,5% do valor FIPE do veículo
- **Licenciamento**: Valor fixo de R$ 120,00

### PIX
- **Chave PIX**: `aafc14c1-6f82-4111-912d-237527391644`
- **Geração de QR Code**: Biblioteca QRCode.js
- **CRC16**: Implementado conforme padrão PIX

## 🖼️ Imagens Necessárias

O sistema requer os seguintes arquivos de imagem no diretório `img/`:

### Obrigatórias:
1. **1.svg** - Ícone do governo (usado no header superior)
2. **2.svg** - Logo/ícone principal (usado no menu)
3. **lupa.JPG** - Imagem ilustrativa da lupa
4. **logo2.svg** - Logo do Governo do Paraná (rodapé)
5. **expresso2.svg** - Logo Expresso (rodapé)
6. **logo3.svg** - Logo final (rodapé)
7. **apple.svg** - Ícone App Store
8. **play.svg** - Ícone Google Play

### Como Obter as Imagens:
Você pode:
1. Extrair diretamente da página de referência: `https://lpva-goias.com/expresso/index.php?token=vias`
2. Usar as imagens existentes do projeto anterior (se compatíveis)
3. Criar versões personalizadas para o Paraná

## 📱 Responsividade

O sistema é totalmente responsivo com breakpoints:
- **Desktop**: > 768px
- **Tablet**: 481px - 768px
- **Mobile**: < 480px

## 🎯 Fluxo de Uso

1. Usuário acessa **index.html**
2. Preenche Placa e Renavam
3. Clica em "Consultar"
4. Sistema consulta API
5. Redireciona para **debitos.html**
6. Exibe dados do veículo e débitos
7. Usuário seleciona débitos a pagar
8. Clica em "Pagar via PIX"
9. Sistema gera QR Code e código PIX
10. Usuário efetua pagamento

## 🔄 Diferenças da Versão Anterior

### Melhorias:
- ✨ Design 100% moderno e atualizado
- 🎨 Interface inspirada em portais governamentais atuais
- 📱 Responsividade aprimorada
- 🚀 Código mais limpo e organizado
- 💳 Sistema PIX integrado e funcional

### Mantido:
- ✅ Todas as funcionalidades de consulta
- ✅ Integração com API
- ✅ Geração de PIX
- ✅ Cálculo de débitos

## 🛠️ Tecnologias Utilizadas

- **HTML5**: Estrutura semântica
- **CSS3**: Flexbox, Grid, Transitions
- **JavaScript ES6+**: Async/Await, Fetch API
- **Font Awesome 6**: Ícones
- **QRCode.js**: Geração de QR Codes

## 📝 Personalização

### Alterar Cores:
No arquivo `css/style.css`, procure por:
- `#0047AB` - Cor principal (azul Paraná)
- `#00A86B` - Cor do botão PIX (verde)

### Alterar Textos:
- Header: Edite "Governo do Paraná" em `index.html` e `debitos.html`
- Rodapé: Versão, ano, etc.

### Alterar API:
No arquivo `index.html`, linha com `fetch()`, altere:
- Endpoint
- Token
- Parâmetros

## ⚠️ Importante

1. **Backup**: Mantenha o arquivo `ANTES_index.html` como backup
2. **Imagens**: Configure todas as imagens antes de usar em produção
3. **API**: Valide se a API está respondendo corretamente
4. **Testes**: Teste em diferentes dispositivos e navegadores
5. **SSL**: Use HTTPS em produção para segurança

## 🚀 Deploy

Para colocar em produção:
1. Configure todas as imagens
2. Valide a API
3. Teste todas as funcionalidades
4. Configure SSL/HTTPS
5. Faça backup do sistema anterior
6. Substitua os arquivos

## 📞 Suporte

Para dúvidas ou problemas:
- Verifique o console do navegador (F12)
- Valide a resposta da API
- Confirme que todas as imagens estão carregando
- Teste em modo incógnito

## 📜 Licença

Sistema desenvolvido para uso governamental - DetranPR
© 2025 Governo do Paraná

---

**Desenvolvido com ❤️ seguindo as melhores práticas de desenvolvimento web**
