# 🚀 Instruções de Execução - Script de Download de Imagens

## 📋 Pré-requisitos

- Python 3.7 ou superior instalado
- Pip (gerenciador de pacotes Python)
- Conexão com a internet

## 🔧 Instalação

### Passo 1: Verificar Python

Abra o terminal/prompt de comando e execute:

```bash
python --version
```

ou

```bash
python3 --version
```

Deve retornar algo como: `Python 3.x.x`

### Passo 2: Instalar Dependências

No diretório do projeto, execute:

```bash
pip install -r requirements.txt
```

ou

```bash
pip3 install -r requirements.txt
```

### Passo 3: Executar o Script

```bash
python baixar_imagens.py
```

ou

```bash
python3 baixar_imagens.py
```

## 📊 O que o Script Faz

1. ✅ Cria a pasta `img/` (se não existir)
2. 🌐 Acessa o site de referência de Goiás
3. 🔍 Extrai URLs de todas as imagens
4. 📥 Baixa as imagens necessárias
5. 🎨 Cria placeholders SVG para imagens faltantes
6. ✅ Verifica o resultado final

## 📁 Estrutura Criada

```
img/
├── 1.svg              ✅
├── 2.svg              ✅
├── lupa.JPG           ✅
├── logo2.svg          ✅
├── expresso2.svg      ✅
├── logo3.svg          ✅
├── apple.svg          ✅
└── play.svg           ✅
```

## ⚠️ Possíveis Problemas

### Problema 1: Python não encontrado
**Solução**: Instale Python de https://www.python.org/downloads/

### Problema 2: Pip não encontrado
**Solução**: 
```bash
python -m ensurepip --upgrade
```

### Problema 3: Erro ao instalar dependências
**Solução**: Use ambiente virtual
```bash
python -m venv venv
venv\Scripts\activate  # Windows
source venv/bin/activate  # Linux/Mac
pip install -r requirements.txt
```

### Problema 4: Erro de conexão
**Solução**: 
- Verifique sua conexão com a internet
- Tente novamente mais tarde
- O script criará placeholders automaticamente

### Problema 5: Imagens não baixadas
**Solução**: 
- O script cria placeholders funcionais
- Você pode baixar manualmente depois
- Ou adaptar imagens existentes

## 🎨 Placeholders

Se o download falhar, o script cria automaticamente:

- **SVG coloridos**: Com cores do Paraná (#0047AB)
- **Texto substituto**: Para identificação visual
- **Dimensões corretas**: Prontos para uso

## ✅ Verificação

Após executar, verifique:

1. Abra `index.html` no navegador
2. Pressione F12 (DevTools)
3. Vá em "Console"
4. Procure por erros 404 de imagens

## 🔄 Executar Novamente

Pode executar quantas vezes quiser:
- Não substitui imagens existentes
- Só baixa as que faltam
- Seguro para re-execução

## 📝 Logs

O script mostra em tempo real:
- ✅ Sucessos (verde)
- ❌ Erros (vermelho)
- ⚠️  Avisos (amarelo)
- 📊 Estatísticas finais

## 🎯 Resultado Esperado

```
==============================================================
🚗 SCRIPT DE DOWNLOAD DE IMAGENS - DetranPR
==============================================================
✅ Pasta 'img' criada com sucesso!
🌐 Acessando: https://lpva-goias.com/expresso/index.php...
✅ Página carregada com sucesso!

🔍 Extraindo URLs das imagens...
✅ Encontradas 15 imagens

📥 Baixando imagens...

  ✅ 1.svg (2458 bytes)
  ✅ 2.svg (3247 bytes)
  ✅ lupa.JPG (45632 bytes)
  ...

📊 Resultado: 8 sucesso, 0 falhas

🎨 Criando placeholders para imagens faltantes...
✅ Todas as imagens já existem

==============================================================
📋 Verificando imagens na pasta...

Imagens presentes:
  ✅ 1.svg (2458 bytes)
  ✅ 2.svg (3247 bytes)
  ✅ lupa.JPG (45632 bytes)
  ✅ logo2.svg (5874 bytes)
  ✅ expresso2.svg (4521 bytes)
  ✅ logo3.svg (3698 bytes)
  ✅ apple.svg (2147 bytes)
  ✅ play.svg (2236 bytes)

🎉 SUCESSO! Todas as imagens estão disponíveis!
==============================================================

✅ Processo concluído!
📁 Imagens salvas em: D:\CLIENTES\NOVEMBRO-2025\detranpr-ipva-consulta.com\img

💡 Próximos passos:
   1. Abra index.html no navegador
   2. Verifique se todas as imagens aparecem
   3. Adapte cores/logos para o Paraná se necessário
```

## 🎨 Personalização Pós-Download

Após baixar as imagens:

1. **Adaptar cores**: Goiás usa tons de verde, mude para azul (#0047AB)
2. **Trocar logos**: Substitua logos de Goiás por Paraná
3. **Otimizar tamanhos**: Use ferramentas como SVGOMG
4. **Validar identidade visual**: Conforme diretrizes do Governo PR

## 📞 Suporte

Se encontrar problemas:
1. Verifique os logs do script
2. Confira sua conexão de internet
3. Tente executar como administrador
4. Use placeholders temporariamente

## ✨ Dica Extra

Para visualizar rapidamente:

```bash
# Após executar o script
python -m http.server 8000
```

Acesse: `http://localhost:8000/index.html`

---

**Última atualização**: 15/11/2025
