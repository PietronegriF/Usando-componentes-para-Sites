#!/usr/bin/env python3
"""Gera as ilustrações SVG da Vértice Motors: 16 carros x 3 cenas (estúdio, estrada, noite),
avatares e ícones de serviço. Uso: gerar_imagens.py <pasta de saída>"""
import os, sys

OUT = sys.argv[1]
os.makedirs(OUT, exist_ok=True)


def shade(hexc, f):
    h = hexc.lstrip('#')
    r, g, b = (int(h[i:i + 2], 16) for i in (0, 2, 4))
    if f < 0:
        r, g, b = (int(c * (1 + f)) for c in (r, g, b))
    else:
        r, g, b = (int(c + (255 - c) * f) for c in (r, g, b))
    return '#%02x%02x%02x' % (r, g, b)


# Geometria lateral (frente do carro à direita). Chão em y=324.
TIPOS = {
    'sedan': dict(
        wheels=(212, 598, 38),
        body='M82,288 C80,268 82,254 100,249 L200,240 C226,232 246,196 290,174 C322,158 362,152 412,152 L470,152 C516,154 550,178 584,214 C594,224 606,230 622,233 L692,244 C724,250 738,264 740,284 L742,298 C742,303 738,306 732,306 L92,306 C86,306 82,302 82,296 Z',
        win=['M262,232 C280,200 304,182 334,174 L402,172 L404,232 Z', 'M418,172 L468,172 C504,176 534,196 558,232 L418,232 Z'],
        seams=[292, 410, 560], seam_y=(232, 300), handles=[(335, 248), (445, 248)], mirror=(566, 234),
        light=(704, 252), tail=(82, 260)),
    'suv': dict(
        wheels=(218, 602, 42),
        body='M78,296 C76,270 78,246 98,240 L168,232 L206,164 C212,154 222,150 236,150 L596,150 C620,150 636,158 648,184 L664,226 L708,238 C730,244 742,258 742,282 L744,300 C744,305 740,308 734,308 L88,308 C82,308 78,304 78,298 Z',
        win=['M234,226 L254,172 L406,172 L406,226 Z', 'M422,172 L584,172 C600,172 610,178 616,194 L630,226 L422,226 Z'],
        seams=[300, 412, 600], seam_y=(226, 304), handles=[(350, 244), (450, 244)], mirror=(624, 230),
        light=(704, 246), tail=(78, 252), rails=True),
    'esportivo': dict(
        wheels=(208, 604, 40),
        body='M64,296 C60,280 62,266 84,262 L224,248 C262,214 316,190 380,184 C436,180 476,190 520,212 C546,224 570,232 610,238 L706,252 C732,258 746,268 748,288 L748,302 C748,306 744,308 738,308 L74,308 C68,308 64,304 64,298 Z',
        win=['M300,244 C330,210 366,196 410,194 C448,194 482,208 512,226 L536,244 Z'],
        seams=[400, 540], seam_y=(244, 296), handles=[(450, 252)], mirror=(530, 236),
        light=(708, 262), tail=(64, 268), wing=True),
    'hatch': dict(
        wheels=(224, 578, 38),
        body='M90,296 C86,272 88,254 106,248 L196,240 C220,236 238,200 280,172 C300,160 330,154 360,154 L546,154 C586,156 612,188 636,226 C642,234 650,238 664,240 L700,248 C724,254 734,266 736,286 L738,300 C738,305 734,308 728,308 L98,308 C93,308 90,304 90,298 Z',
        win=['M262,232 C276,200 296,178 328,172 L396,172 L398,232 Z', 'M412,172 L544,172 C574,174 594,198 612,232 L412,232 Z'],
        seams=[290, 404, 548], seam_y=(232, 302), handles=[(338, 248), (440, 248)], mirror=(560, 236),
        light=(700, 256), tail=(90, 260)),
    'picape': dict(
        wheels=(214, 630, 44),
        body='M70,300 L70,222 L88,214 L338,214 L346,188 C352,170 364,160 382,158 L520,156 C546,156 562,166 574,186 L598,230 L700,242 C728,248 742,262 744,286 L746,302 C746,306 742,310 736,310 L80,310 C74,310 70,306 70,300 Z',
        win=['M372,208 L386,176 L468,174 L468,208 Z', 'M480,174 L510,174 C526,176 536,184 546,206 L480,208 Z'],
        seams=[472, 556], seam_y=(208, 304), handles=[(422, 226), (512, 226)], mirror=(558, 214),
        light=(704, 250), tail=(70, 236), bed=True),
    'eletrico': dict(
        wheels=(210, 600, 40),
        body='M68,296 C64,276 66,260 88,254 L214,238 C256,204 306,176 376,166 L462,164 C528,166 580,198 618,230 L704,246 C732,252 744,266 744,288 L744,302 C744,306 740,308 734,308 L78,308 C72,308 68,304 68,298 Z',
        win=['M262,232 C298,194 336,180 384,174 L466,172 C520,176 560,204 584,232 Z'],
        seams=[300, 470], seam_y=(232, 298), handles=[], mirror=(574, 232),
        light=(706, 256), tail=(68, 262), barra=True),
}


def roda(cx, r):
    raios = ''.join(
        f'<rect x="{cx - 3}" y="{286 - int(r * .62)}" width="6" height="{int(r * .55)}" rx="2" fill="url(#aro)" transform="rotate({a} {cx} 286)"/>'
        for a in range(0, 360, 72))
    return (f'<circle cx="{cx}" cy="286" r="{r + 9}" fill="#0b0f15"/>'
            f'<circle cx="{cx}" cy="286" r="{r}" fill="#171b22"/>'
            f'<circle cx="{cx}" cy="286" r="{int(r * .84)}" fill="none" stroke="#2b323d" stroke-width="2"/>'
            f'<circle cx="{cx}" cy="286" r="{int(r * .66)}" fill="url(#aro)"/>'
            f'<circle cx="{cx}" cy="286" r="{int(r * .5)}" fill="#1d222b"/>{raios}'
            f'<path d="M{cx - int(r * .5)},{286 + 2} A{int(r * .5)},{int(r * .5)} 0 0 0 {cx + int(r * .5)},{286 + 2}" fill="none" stroke="#d92d3a" stroke-width="4" opacity=".85"/>'
            f'<circle cx="{cx}" cy="286" r="{max(6, int(r * .16))}" fill="url(#aro)" stroke="#2b323d" stroke-width="1.500"/>')


def carro(tipo, cor, noite=False):
    t = TIPOS[tipo]
    esc, claro = shade(cor, -.38), shade(cor, .28)
    w1, w2, r = t['wheels']
    vid1, vid2 = ('#26384a', '#0f1822') if noite else ('#c4dcee', '#4f7390')
    luz = '#fff4b8' if noite else '#fff6d0'
    g = []
    g.append(f'<clipPath id="corpo"><path d="{t["body"]}"/></clipPath>')
    # sombra no chão
    g.append('<ellipse cx="400" cy="328" rx="345" ry="13" fill="#000" opacity=".28"/>')
    # carroceria
    g.append(f'<path d="{t["body"]}" fill="url(#lata)"/>')
    g.append('<g clip-path="url(#corpo)">'
             f'<rect x="40" y="276" width="740" height="40" fill="url(#baixo)"/>'
             '<rect x="40" y="140" width="740" height="180" fill="url(#brilho)"/>'
             f'<path d="M60,252 L740,252" stroke="{claro}" stroke-width="2" opacity=".5"/>'
             f'<path d="M60,282 L740,282" stroke="{esc}" stroke-width="2" opacity=".45"/></g>')
    g.append(f'<path d="{t["body"]}" fill="none" stroke="{esc}" stroke-width="1.800"/>')
    # vidros
    for w in t['win']:
        g.append(f'<path d="{w}" fill="url(#vidro)"/><path d="{w}" fill="none" stroke="#0e1620" stroke-width="3" opacity=".7"/>')
    if len(t['win']) == 1:
        pass
    g.append(f'<g fill="#fff" opacity="{.18 if not noite else .08}">' + ''.join(
        f'<path d="{w}" transform="translate(10 6) scale(.92)" style="clip-path:inset(0)"/>' for w in []) + '</g>')
    # frestas das portas
    y0, y1 = t['seam_y']
    for x in t['seams']:
        g.append(f'<path d="M{x},{y0} L{x + 2},{y1}" stroke="{esc}" stroke-width="1.600" opacity=".7" fill="none"/>')
    for (hx, hy) in t['handles']:
        g.append(f'<rect x="{hx}" y="{hy}" width="24" height="5" rx="2.500" fill="{esc}"/><rect x="{hx}" y="{hy - 1}" width="24" height="2" rx="1" fill="{claro}" opacity=".7"/>')
    mx, my = t['mirror']
    g.append(f'<path d="M{mx},{my} l18,-2 q6,0 5,7 l-3,6 l-20,-2 z" fill="{esc}"/>')
    if t.get('rails'):
        g.append('<path d="M240,146 L590,146" stroke="#1a222d" stroke-width="5" stroke-linecap="round"/>')
    if t.get('wing'):
        g.append(f'<path d="M58,256 L124,240 L128,247 L64,266 Z" fill="{esc}"/><path d="M96,252 L100,266 L106,266 L104,248 Z" fill="{esc}"/>')
    if t.get('bed'):
        g.append('<rect x="88" y="214" width="250" height="9" fill="#10161e"/><path d="M92,214 L336,214" stroke="#0a0f15" stroke-width="3"/>')
        g.append(f'<rect x="88" y="223" width="250" height="3" fill="{claro}" opacity=".5"/>')
    # rodas
    wh = [roda(w1, r), roda(w2, r)]
    # faróis e lanternas
    lx, ly = t['light']
    g.append(f'<path d="M{lx},{ly} C{lx + 16},{ly + 2} {lx + 30},{ly + 8} {lx + 34},{ly + 16} L{lx},{ly + 18} Z" fill="{luz}" stroke="{esc}" stroke-width="1"/>'
             f'<path d="M{lx + 8},{ly + 5} L{lx + 28},{ly + 11}" stroke="#fff" stroke-width="2" opacity=".9"/>')
    tx, ty = t['tail']
    g.append(f'<path d="M{tx},{ty} L{tx + 20},{ty - 4} L{tx + 20},{ty + 14} L{tx},{ty + 18} Z" fill="#e5383b"/>'
             f'<path d="M{tx + 3},{ty + 4} L{tx + 17},{ty + 2}" stroke="#ffd0d0" stroke-width="2" opacity=".8"/>')
    if t.get('barra'):
        g.append(f'<rect x="{lx - 28}" y="{ly + 2}" width="50" height="3" rx="1.500" fill="#fff"/><rect x="{tx - 2}" y="{ty + 2}" width="48" height="3" rx="1.500" fill="#ff4a55"/>')
    # grade / para-choque dianteiro
    g.append(f'<rect x="{lx + 8}" y="{ly + 24}" width="26" height="6" rx="2" fill="#10161e"/>')
    sx, sy = {'suv': (.86, 1.13), 'hatch': (.88, 1)}.get(tipo, (1, 1))
    if sx != 1 or sy != 1:
        c1, c2 = (400 + (w - 400) * sx for w in (w1, w2))
        wh = [roda(int(c1), r), roda(int(c2), r)]
        corpo_g = f'<g transform="translate({400 - 400 * sx:.1f} {324 - 324 * sy:.1f}) scale({sx} {sy})">' + '\n'.join(g) + '</g>'
    else:
        corpo_g = '\n'.join(g)
    return corpo_g + '\n' + '\n'.join(wh), (esc, claro, vid1, vid2, luz)


def defs(cor, esc, claro, vid1, vid2):
    return f'''<linearGradient id="lata" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="{claro}"/><stop offset=".42" stop-color="{cor}"/><stop offset="1" stop-color="{esc}"/></linearGradient>
<linearGradient id="baixo" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#000" stop-opacity="0"/><stop offset="1" stop-color="#000" stop-opacity=".38"/></linearGradient>
<linearGradient id="brilho" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#fff" stop-opacity="0"/><stop offset=".35" stop-color="#fff" stop-opacity=".22"/><stop offset=".5" stop-color="#fff" stop-opacity="0"/><stop offset=".8" stop-color="#fff" stop-opacity=".12"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></linearGradient>
<linearGradient id="vidro" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="{vid1}"/><stop offset="1" stop-color="{vid2}"/></linearGradient>
<radialGradient id="aro" cx=".4" cy=".35" r=".8"><stop offset="0" stop-color="#f3f6f9"/><stop offset=".6" stop-color="#aab3be"/><stop offset="1" stop-color="#6b7684"/></radialGradient>'''


def cena_estudio(cor, miolo, esc, claro, v1, v2):
    b1, b2 = shade(cor, .9), shade(cor, .66)
    return f'''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 400" role="img"><defs>{defs(cor, esc, claro, v1, v2)}
<linearGradient id="fundo" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="{b1}"/><stop offset="1" stop-color="{b2}"/></linearGradient>
<radialGradient id="foco" cx=".5" cy=".45" r=".6"><stop offset="0" stop-color="#fff" stop-opacity=".75"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></radialGradient>
<linearGradient id="piso" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#000" stop-opacity=".06"/><stop offset="1" stop-color="#000" stop-opacity=".16"/></linearGradient></defs>
<rect width="800" height="400" fill="url(#fundo)"/><rect width="800" height="400" fill="url(#foco)"/>
<rect y="318" width="800" height="82" fill="url(#piso)"/><path d="M0,318 H800" stroke="#000" opacity=".08"/>
{miolo}</svg>'''


def cena_estrada(cor, miolo, esc, claro, v1, v2):
    return f'''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 400" role="img"><defs>{defs(cor, esc, claro, v1, v2)}
<linearGradient id="ceu" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#5b8def"/><stop offset=".62" stop-color="#bcd7ff"/><stop offset="1" stop-color="#ffd9a8"/></linearGradient>
<linearGradient id="asf" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#3a4452"/><stop offset="1" stop-color="#232a34"/></linearGradient></defs>
<rect width="800" height="400" fill="url(#ceu)"/>
<circle cx="640" cy="150" r="46" fill="#fff6dc" opacity=".85"/>
<path d="M0,250 L90,190 L170,236 L270,170 L380,240 L470,196 L580,248 L690,182 L800,244 V300 H0 Z" fill="#8aa6c9" opacity=".7"/>
<path d="M0,278 L120,236 L240,272 L380,226 L520,274 L660,238 L800,270 V310 H0 Z" fill="#5f7d9e" opacity=".85"/>
<rect y="300" width="800" height="100" fill="url(#asf)"/><rect y="298" width="800" height="5" fill="#cbd3dc"/>
<g stroke="#f4f4f4" stroke-width="5" stroke-dasharray="44 36" opacity=".8"><path d="M0,372 H800"/></g>
<g transform="translate(46 22) scale(.9)">{miolo}</g></svg>'''


def cena_noite(cor, miolo, esc, claro, v1, v2):
    return f'''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 400" role="img"><defs>{defs(cor, esc, claro, v1, v2)}
<linearGradient id="noite" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#070b14"/><stop offset="1" stop-color="#1b2740"/></linearGradient>
<linearGradient id="feixe" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#fff4b8" stop-opacity=".55"/><stop offset="1" stop-color="#fff4b8" stop-opacity="0"/></linearGradient>
<linearGradient id="molhado" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#1c2638"/><stop offset="1" stop-color="#0a0f19"/></linearGradient></defs>
<rect width="800" height="400" fill="url(#noite)"/>
<g fill="#fff" opacity=".75"><circle cx="90" cy="50" r="1.500"/><circle cx="210" cy="90" r="1.200"/><circle cx="330" cy="40" r="1.600"/><circle cx="470" cy="70" r="1.200"/><circle cx="560" cy="30" r="1.500"/><circle cx="700" cy="85" r="1.600"/><circle cx="760" cy="40" r="1.100"/><circle cx="140" cy="130" r="1.100"/></g>
<path d="M0,262 L60,232 L140,262 L230,222 L330,266 L430,228 L540,268 L640,236 L740,262 L800,244 V310 H0 Z" fill="#0d1424"/>
<g fill="#ffd88a" opacity=".5"><rect x="60" y="252" width="3" height="3"/><rect x="230" y="246" width="3" height="3"/><rect x="430" y="250" width="3" height="3"/><rect x="640" y="256" width="3" height="3"/></g>
<rect y="308" width="800" height="92" fill="url(#molhado)"/>
<g transform="translate(34 24) scale(.88)"><path d="M740,266 L900,214 L900,330 Z" fill="url(#feixe)"/>{miolo}</g>
<ellipse cx="420" cy="352" rx="330" ry="18" fill="#ffd88a" opacity=".09"/></svg>'''


CARROS = [
    ('aurora-gt', 'esportivo', '#d62839'), ('titan-x7', 'suv', '#1f3a5f'), ('nimbus-e', 'eletrico', '#2347e8'),
    ('brisa-city', 'hatch', '#f2a900'), ('colosso-4x4', 'picape', '#3c4a3e'), ('lince-sedan', 'sedan', '#9aa3ad'),
    ('zenite-sport', 'esportivo', '#eceff2'), ('mistral-suv', 'suv', '#7a2e4d'), ('orion-hatch', 'hatch', '#12a38a'),
    ('pampa-pro', 'picape', '#b5651d'), ('vega-eletrico', 'eletrico', '#1a2233'), ('solaris-sedan', 'sedan', '#c9a227'),
    ('artemis-cross', 'suv', '#0e7c86'), ('falcao-rs', 'hatch', '#ff6b00'), ('gaucho-xl', 'picape', '#5c6b7a'),
    ('aero-s', 'sedan', '#7c3aed'),
]
for slug, tipo, cor in CARROS:
    for sufixo, cena, noite in (('', cena_estudio, False), ('-estrada', cena_estrada, False), ('-noite', cena_noite, True)):
        miolo, (esc, claro, v1, v2, _) = carro(tipo, cor, noite)
        open(os.path.join(OUT, slug + sufixo + '.svg'), 'w').write(cena(cor, miolo, esc, claro, v1, v2))


def avatar(slug, iniciais, c1, c2):
    open(os.path.join(OUT, slug + '.svg'), 'w').write(f'''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200" role="img">
<defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="{c1}"/><stop offset="1" stop-color="{c2}"/></linearGradient></defs>
<rect width="200" height="200" fill="url(#g)"/><circle cx="100" cy="78" r="34" fill="#fff" opacity=".28"/>
<path d="M30,200 Q30,128 100,128 Q170,128 170,200 Z" fill="#fff" opacity=".28"/>
<text x="100" y="116" text-anchor="middle" font-family="Barlow Condensed, Arial Narrow, sans-serif" font-weight="700" font-size="64" fill="#fff">{iniciais}</text></svg>''')


for s, i, a, b in [('ana', 'AL', '#2347e8', '#6c8bff'), ('bruno', 'BM', '#d62839', '#ff7b86'), ('carla', 'CR', '#12a38a', '#6fe0c9'),
                   ('diego', 'DF', '#14202e', '#4a5f78'), ('elisa', 'ES', '#f2a900', '#ffd466'), ('fabio', 'FT', '#7a2e4d', '#c46b92')]:
    avatar(s, i, a, b)


def servico(slug, icone, c1, c2):
    open(os.path.join(OUT, slug + '.svg'), 'w').write(f'''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 400" role="img">
<defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="{c1}"/><stop offset="1" stop-color="{c2}"/></linearGradient></defs>
<rect width="800" height="400" fill="url(#g)"/>
<g fill="none" stroke="#fff" stroke-width="14" stroke-linecap="round" stroke-linejoin="round" opacity=".92" transform="translate(400 200)">{icone}</g>
<g fill="#fff" opacity=".07"><circle cx="90" cy="320" r="150"/><circle cx="720" cy="60" r="120"/></g></svg>''')


servico('servico-financiamento', '<rect x="-110" y="-70" width="220" height="140" rx="18"/><path d="M-110,-20 H110"/><path d="M-80,30 H-20"/><path d="M40,30 H80"/>', '#2347e8', '#14202e')
servico('servico-troca', '<path d="M-90,-30 H60 M30,-60 L62,-30 L30,0"/><path d="M90,35 H-60 M-30,5 L-62,35 L-30,65"/>', '#d62839', '#5a0f1a')
servico('servico-revisao', '<circle cx="0" cy="0" r="62"/><circle cx="0" cy="0" r="18"/><path d="M0,-62 V-98 M0,62 V98 M-62,0 H-98 M62,0 H98 M-44,-44 L-70,-70 M44,44 L70,70 M44,-44 L70,-70 M-44,44 L-70,70"/>', '#12a38a', '#0a3d36')
servico('servico-garantia', '<path d="M0,-100 L90,-62 V10 Q90,70 0,105 Q-90,70 -90,10 V-62 Z"/><path d="M-36,5 L-8,34 L40,-22"/>', '#f2a900', '#6b4700')
servico('servico-venda', '<path d="M-100,40 H100 M-80,40 V-10 L-40,-60 H40 L80,-10 V40"/><circle cx="-50" cy="52" r="20"/><circle cx="50" cy="52" r="20"/><path d="M-30,-10 H30"/>', '#7c3aed', '#2b1357')
print('ok', len(os.listdir(OUT)))
