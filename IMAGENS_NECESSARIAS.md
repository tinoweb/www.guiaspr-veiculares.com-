# 🖼️ Guia de Imagens Necessárias

## 📋 Lista Completa de Imagens

Para o funcionamento completo do novo sistema, você precisa ter as seguintes imagens no diretório `img/`:

### 1. Header Superior

#### 1.svg
- **Local**: Header superior (barra azul)
- **Uso**: Ícone ao lado do texto "Você está em um site oficial do Governo do Paraná"
- **Dimensões sugeridas**: 24x24px
- **Formato**: SVG
- **Descrição**: Ícone de escudo ou brasão do governo

---

### 2. Menu Principal

#### 2.svg
- **Local**: Menu principal (barra branca)
- **Uso**: Logo/ícone principal ao lado da barra de busca
- **Dimensões sugeridas**: 32x32px
- **Formato**: SVG
- **Descrição**: Logo do DetranPR ou ícone institucional

---

### 3. Área de Conteúdo

#### lupa.JPG
- **Local**: Lado direito do formulário de consulta
- **Uso**: Imagem ilustrativa/decorativa
- **Dimensões sugeridas**: 400px largura
- **Formato**: JPG
- **Descrição**: Imagem de lupa ou ilustração relacionada a consulta

---

### 4. Rodapé - Logos Principais

#### logo2.svg
- **Local**: Rodapé (esquerda)
- **Uso**: Logo do Governo do Paraná
- **Dimensões sugeridas**: 50px altura
- **Formato**: SVG
- **Descrição**: Logotipo oficial do Governo do Paraná

#### expresso2.svg
- **Local**: Rodapé (esquerda, após divisor)
- **Uso**: Logo Expresso ou DetranPR
- **Dimensões sugeridas**: 40px altura
- **Formato**: SVG
- **Descrição**: Logo do serviço Expresso

#### logo3.svg
- **Local**: Rodapé final (centro, final da página)
- **Uso**: Logo final do Governo do Paraná
- **Dimensões sugeridas**: 40px altura
- **Formato**: SVG
- **Descrição**: Versão alternativa do logo do governo

---

### 5. Rodapé - Lojas de Aplicativos

#### apple.svg
- **Local**: Rodapé (seção "Baixe nosso app")
- **Uso**: Botão/link para App Store
- **Dimensões sugeridas**: 40px altura
- **Formato**: SVG
- **Descrição**: Logo "Disponível na App Store"

#### play.svg
- **Local**: Rodapé (seção "Baixe nosso app")
- **Uso**: Botão/link para Google Play
- **Dimensões sugeridas**: 40px altura
- **Formato**: SVG
- **Descrição**: Logo "Disponível no Google Play"

---

## 🎨 Ícones de Redes Sociais

**NOTA**: Os ícones de redes sociais (Instagram e Facebook) já estão embutidos no código como SVG inline. Não é necessário criar arquivos separados para eles.

---

## 📥 Como Obter as Imagens

### Opção 1: Extrair do Site de Referência
1. Acesse: `https://lpva-goias.com/expresso/index.php?token=vias`
2. Abra as ferramentas de desenvolvedor (F12)
3. Vá na aba "Network" ou "Rede"
4. Filtre por "Img"
5. Faça download das imagens
6. Adapte as cores para o Paraná se necessário

### Opção 2: Usar Imagens Existentes
- Verifique se o diretório `img/` já possui imagens do projeto anterior
- Reutilize as compatíveis
- Substitua apenas as que precisam atualização

### Opção 3: Criar Novas
- Use ferramentas como:
  - **Figma** (design)
  - **Inkscape** (SVG)
  - **Photoshop** (edição)
- Siga as diretrizes visuais do Governo do Paraná

---

## 🔧 Especificações Técnicas

### Formato SVG
- Vetorial, escalável
- Tamanho de arquivo pequeno
- Ideal para logos e ícones
- Suporta transparência

### Formato JPG
- Para imagens fotográficas
- Comprima para web (qualidade 85%)
- Otimize o tamanho do arquivo

### Otimização
- Use ferramentas como:
  - TinyPNG (PNG/JPG)
  - SVGOMG (SVG)
  - ImageOptim (geral)

---

## 📁 Estrutura de Diretório

```
img/
├── 1.svg              # Header - Ícone governo
├── 2.svg              # Menu - Logo principal
├── lupa.JPG           # Conteúdo - Ilustração
├── logo2.svg          # Rodapé - Logo Governo PR
├── expresso2.svg      # Rodapé - Logo Expresso
├── logo3.svg          # Rodapé - Logo final
├── apple.svg          # Rodapé - App Store
└── play.svg           # Rodapé - Google Play
```

---

## ⚠️ Fallback

Se algumas imagens não estiverem disponíveis temporariamente:

1. **1.svg e 2.svg**: O site funcionará, mas sem ícones no header
2. **lupa.JPG**: Área ficará vazia, mas não quebra layout
3. **Logos do rodapé**: Rodapé ficará sem logos, mas estrutura mantém
4. **apple.svg e play.svg**: Botões de app não aparecerão

**Recomendação**: Configure todas antes de ir para produção.

---

## 🎯 Prioridade de Implementação

### Alta Prioridade (Essenciais):
1. ✅ logo2.svg - Logo principal do governo
2. ✅ 2.svg - Logo do menu

### Média Prioridade (Importantes):
3. ✅ lupa.JPG - Melhora UX
4. ✅ logo3.svg - Identidade visual

### Baixa Prioridade (Opcionais):
5. ⭕ apple.svg - Funcionalidade extra
6. ⭕ play.svg - Funcionalidade extra
7. ⭕ 1.svg - Detalhe visual
8. ⭕ expresso2.svg - Marca secundária

---

## 🔍 Validação

Para verificar se todas as imagens estão carregando:

1. Abra a página no navegador
2. Pressione F12 (DevTools)
3. Vá em "Console"
4. Procure por erros 404 (imagens não encontradas)
5. Vá em "Network" > "Img" para ver quais carregaram

---

## 📞 Dúvidas

Se precisar de ajuda para:
- Adaptar cores das imagens de Goiás para Paraná
- Otimizar tamanhos
- Converter formatos
- Criar imagens alternativas

Entre em contato com o desenvolvedor ou designer do projeto.

---

**Última atualização**: 15/11/2025
