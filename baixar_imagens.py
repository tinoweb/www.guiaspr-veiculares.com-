#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Script para baixar imagens do site de referência (Goiás)
e organizar na estrutura do projeto DetranPR
"""

import os
import requests
from bs4 import BeautifulSoup
from urllib.parse import urljoin, urlparse
import time

# Configurações
URL_REFERENCIA = "https://lpva-goias.com/expresso/index.php?token=vias"
PASTA_DESTINO = "img"
TIMEOUT = 30

# Mapeamento de imagens do Goiás para o projeto
MAPEAMENTO_IMAGENS = {
    "1.svg": "1.svg",
    "2.svg": "2.svg",
    "logo2.svg": "logo2.svg",
    "expresso2.svg": "expresso2.svg",
    "logo3.svg": "logo3.svg",
    "apple.svg": "apple.svg",
    "play.svg": "play.svg",
    "lupa.JPG": "lupa.JPG"
}

def criar_pasta_destino():
    """Cria a pasta de destino se não existir"""
    if not os.path.exists(PASTA_DESTINO):
        os.makedirs(PASTA_DESTINO)
        print(f"✅ Pasta '{PASTA_DESTINO}' criada com sucesso!")
    else:
        print(f"📁 Pasta '{PASTA_DESTINO}' já existe.")

def baixar_pagina(url):
    """Baixa o HTML da página"""
    print(f"🌐 Acessando: {url}")
    try:
        headers = {
            'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36'
        }
        response = requests.get(url, headers=headers, timeout=TIMEOUT)
        response.raise_for_status()
        print("✅ Página carregada com sucesso!")
        return response.text
    except requests.exceptions.RequestException as e:
        print(f"❌ Erro ao baixar página: {e}")
        return None

def extrair_urls_imagens(html, base_url):
    """Extrai todas as URLs de imagens da página"""
    print("\n🔍 Extraindo URLs das imagens...")
    soup = BeautifulSoup(html, 'html.parser')
    
    urls_imagens = []
    
    # Procurar por tags <img>
    for img in soup.find_all('img'):
        src = img.get('src')
        if src:
            url_completa = urljoin(base_url, src)
            urls_imagens.append(url_completa)
    
    # Procurar por referências a SVG em outros lugares
    for link in soup.find_all(['link', 'source']):
        href = link.get('href') or link.get('src')
        if href and ('.svg' in href or '.png' in href or '.jpg' in href):
            url_completa = urljoin(base_url, href)
            urls_imagens.append(url_completa)
    
    print(f"✅ Encontradas {len(urls_imagens)} imagens")
    return urls_imagens

def baixar_imagem(url, nome_arquivo):
    """Baixa uma imagem específica"""
    caminho_destino = os.path.join(PASTA_DESTINO, nome_arquivo)
    
    try:
        headers = {
            'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
        }
        response = requests.get(url, headers=headers, timeout=TIMEOUT, stream=True)
        response.raise_for_status()
        
        with open(caminho_destino, 'wb') as f:
            for chunk in response.iter_content(chunk_size=8192):
                f.write(chunk)
        
        tamanho = os.path.getsize(caminho_destino)
        print(f"  ✅ {nome_arquivo} ({tamanho} bytes)")
        return True
    except Exception as e:
        print(f"  ❌ Erro ao baixar {nome_arquivo}: {e}")
        return False

def baixar_todas_imagens(urls_imagens):
    """Baixa todas as imagens encontradas"""
    print("\n📥 Baixando imagens...\n")
    
    sucesso = 0
    falha = 0
    
    # Criar um dicionário para mapear nomes de arquivo
    for url in urls_imagens:
        nome_original = os.path.basename(urlparse(url).path)
        
        # Verificar se é uma imagem que precisamos
        for chave, valor in MAPEAMENTO_IMAGENS.items():
            if chave.lower() in nome_original.lower() or nome_original.lower() in chave.lower():
                if baixar_imagem(url, valor):
                    sucesso += 1
                else:
                    falha += 1
                time.sleep(0.5)  # Pequeno delay entre downloads
                break
    
    print(f"\n📊 Resultado: {sucesso} sucesso, {falha} falhas")
    return sucesso

def criar_imagens_placeholder():
    """Cria imagens placeholder SVG para as que faltarem"""
    print("\n🎨 Criando placeholders para imagens faltantes...\n")
    
    imagens_svg = {
        "1.svg": """<svg width="24" height="24" xmlns="http://www.w3.org/2000/svg">
    <rect width="24" height="24" fill="#0047AB"/>
    <text x="12" y="16" text-anchor="middle" fill="white" font-size="10">PR</text>
</svg>""",
        "2.svg": """<svg width="32" height="32" xmlns="http://www.w3.org/2000/svg">
    <circle cx="16" cy="16" r="15" fill="#0047AB"/>
    <text x="16" y="21" text-anchor="middle" fill="white" font-size="14" font-weight="bold">PR</text>
</svg>""",
        "logo2.svg": """<svg width="150" height="50" xmlns="http://www.w3.org/2000/svg">
    <rect width="150" height="50" fill="#0047AB"/>
    <text x="75" y="30" text-anchor="middle" fill="white" font-size="16" font-weight="bold">GOVERNO DO PARANÁ</text>
</svg>""",
        "expresso2.svg": """<svg width="120" height="40" xmlns="http://www.w3.org/2000/svg">
    <rect width="120" height="40" fill="#00A86B"/>
    <text x="60" y="25" text-anchor="middle" fill="white" font-size="14" font-weight="bold">EXPRESSO</text>
</svg>""",
        "logo3.svg": """<svg width="120" height="40" xmlns="http://www.w3.org/2000/svg">
    <rect width="120" height="40" fill="#0047AB"/>
    <text x="60" y="25" text-anchor="middle" fill="white" font-size="12">Governo PR</text>
</svg>""",
        "apple.svg": """<svg width="120" height="40" xmlns="http://www.w3.org/2000/svg">
    <rect width="120" height="40" rx="5" fill="#000"/>
    <text x="60" y="25" text-anchor="middle" fill="white" font-size="12">App Store</text>
</svg>""",
        "play.svg": """<svg width="120" height="40" xmlns="http://www.w3.org/2000/svg">
    <rect width="120" height="40" rx="5" fill="#000"/>
    <text x="60" y="25" text-anchor="middle" fill="white" font-size="12">Google Play</text>
</svg>"""
    }
    
    criados = 0
    for nome, conteudo in imagens_svg.items():
        caminho = os.path.join(PASTA_DESTINO, nome)
        if not os.path.exists(caminho):
            with open(caminho, 'w', encoding='utf-8') as f:
                f.write(conteudo)
            print(f"  ✅ {nome} (placeholder)")
            criados += 1
    
    # Criar lupa.JPG placeholder
    if not os.path.exists(os.path.join(PASTA_DESTINO, "lupa.JPG")):
        try:
            from PIL import Image, ImageDraw, ImageFont
            
            img = Image.new('RGB', (400, 300), color='#f0f0f0')
            draw = ImageDraw.Draw(img)
            
            # Desenhar círculo de lupa
            draw.ellipse([150, 75, 250, 175], outline='#0047AB', width=5)
            draw.line([220, 150, 270, 200], fill='#0047AB', width=5)
            
            img.save(os.path.join(PASTA_DESTINO, "lupa.JPG"))
            print(f"  ✅ lupa.JPG (placeholder)")
            criados += 1
        except ImportError:
            print("  ⚠️  PIL não disponível. lupa.JPG não criada.")
    
    if criados > 0:
        print(f"\n✅ {criados} placeholders criados")
    else:
        print("\n✅ Todas as imagens já existem")

def verificar_imagens():
    """Verifica quais imagens estão presentes"""
    print("\n📋 Verificando imagens na pasta...\n")
    
    faltantes = []
    presentes = []
    
    for nome in MAPEAMENTO_IMAGENS.values():
        caminho = os.path.join(PASTA_DESTINO, nome)
        if os.path.exists(caminho):
            tamanho = os.path.getsize(caminho)
            presentes.append(f"  ✅ {nome} ({tamanho} bytes)")
        else:
            faltantes.append(f"  ❌ {nome}")
    
    print("Imagens presentes:")
    for item in presentes:
        print(item)
    
    if faltantes:
        print("\nImagens faltantes:")
        for item in faltantes:
            print(item)
    
    return len(faltantes) == 0

def main():
    """Função principal"""
    print("=" * 60)
    print("🚗 SCRIPT DE DOWNLOAD DE IMAGENS - DetranPR")
    print("=" * 60)
    
    # Criar pasta de destino
    criar_pasta_destino()
    
    # Baixar página
    html = baixar_pagina(URL_REFERENCIA)
    
    if html:
        # Extrair URLs
        urls_imagens = extrair_urls_imagens(html, URL_REFERENCIA)
        
        # Baixar imagens
        if urls_imagens:
            baixar_todas_imagens(urls_imagens)
    else:
        print("\n⚠️  Não foi possível baixar a página. Criando apenas placeholders.")
    
    # Criar placeholders para imagens faltantes
    criar_imagens_placeholder()
    
    # Verificar resultado final
    print("\n" + "=" * 60)
    if verificar_imagens():
        print("\n🎉 SUCESSO! Todas as imagens estão disponíveis!")
    else:
        print("\n⚠️  Algumas imagens ainda estão faltando.")
        print("Você pode baixá-las manualmente do site de referência.")
    
    print("=" * 60)
    print("\n✅ Processo concluído!")
    print(f"📁 Imagens salvas em: {os.path.abspath(PASTA_DESTINO)}")
    print("\n💡 Próximos passos:")
    print("   1. Abra index.html no navegador")
    print("   2. Verifique se todas as imagens aparecem")
    print("   3. Adapte cores/logos para o Paraná se necessário")

if __name__ == "__main__":
    main()
