#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Genere la galerie des oeuvres et les signatures directement dans index.php,
a partir de data/toiles.txt et data/signatures.txt.

Usage (depuis la racine du site) :
    python3 -_Off-line/outils/generer-galerie.py

Le script remplace uniquement ce qui se trouve entre les marqueurs
<!-- GALERIE:DEBUT --> / <!-- GALERIE:FIN --> et
<!-- SIGNATURES:DEBUT --> / <!-- SIGNATURES:FIN --> dans index.php.
Il ne touche a rien d autre. Aucune dependance : Python 3 standard.
Les dimensions des miniatures sont lues dans l en-tete des fichiers WebP.

Il regenere aussi tout le bloc JSON-LD dedie aux oeuvres (entrees VisualArtwork),
place dans index.php entre les commentaires HTML
<!-- OEUVRES-JSONLD:DEBUT --> et <!-- OEUVRES-JSONLD:FIN -->.
Enfin, il met a jour les images de sitemap.xml entre
<!-- OEUVRES:DEBUT --> et <!-- OEUVRES:FIN -->.
"""
import html
from xml.sax.saxutils import escape
import json
import os
import re
import struct
import sys
import unicodedata

RACINE = os.path.abspath(os.path.join(os.path.dirname(__file__), '..', '..'))


def e(texte):
    """Echappe le HTML et convertit les symboles en entites, en gardant les lettres accentuees."""
    texte = html.escape(normaliser(texte or '').strip(), quote=True)
    entites = {'\u00a9': '&copy;', '\u00ab': '&laquo;', '\u00bb': '&raquo;',
               '\u2019': '&rsquo;', '\u2003': '&emsp;'}
    return ''.join(
        entites.get(ch, f'&#{ord(ch)};')
        if ord(ch) > 127 and not unicodedata.category(ch).startswith('L') else ch
        for ch in texte
    )


def dimensions_webp(chemin):
    """Retourne (largeur, hauteur) d un fichier WebP, ou None."""
    try:
        with open(chemin, 'rb') as f:
            d = f.read(64)
    except OSError:
        return None
    if d[:4] != b'RIFF' or d[8:12] != b'WEBP':
        return None
    codec = d[12:16]
    if codec == b'VP8 ':
        w, h = struct.unpack('<HH', d[26:30])
        return w & 0x3FFF, h & 0x3FFF
    if codec == b'VP8L':
        b = struct.unpack('<I', d[21:25])[0]
        return (b & 0x3FFF) + 1, ((b >> 14) & 0x3FFF) + 1
    if codec == b'VP8X':
        w = int.from_bytes(d[24:27], 'little') + 1
        h = int.from_bytes(d[27:30], 'little') + 1
        return w, h
    return None


def attributs_taille(chemin_relatif):
    """Indique la taille de l image pour que la page ne bouge pas pendant son chargement."""
    dims = dimensions_webp(os.path.join(RACINE, chemin_relatif))
    return f' width="{dims[0]}" height="{dims[1]}"' if dims else ''


def normaliser(texte):
    """Separe les ligatures et arrete le script si un tiret long a ete saisi dans les donnees."""
    texte = texte.replace('\u0153', 'oe')
    texte = re.sub('\u0152(?=[A-Z])', 'OE', texte).replace('\u0152', 'Oe')
    if re.search('[\u2013\u2014]', texte):
        sys.exit('Tiret long interdit : utiliser une virgule, des parentheses ou deux-points dans : ' + texte)
    return texte


def lire_lignes(chemin):
    """Lit les lignes utiles d un fichier de donnees, en ignorant les commentaires."""
    with open(os.path.join(RACINE, chemin), encoding='utf-8') as f:
        return [normaliser(l.strip()) for l in f if l.strip() and not l.strip().startswith('#')]


def champ(parts, i):
    return parts[i].strip() if i < len(parts) else ''


def valeur_ou_manquante(valeur, texte):
    """Affiche la valeur connue ou une mention discrete quand l information manque."""
    return e(valeur) if valeur else f'<span class="missing">{texte}</span>'


SITE = 'https://suzannechristophe.fr/'
ID_SUZANNE = 'https://suzannechristophe.fr/#suzanne'
ID_COLLECTION = 'https://suzannechristophe.fr/#collection'
JSONLD_DEBUT = '<!-- OEUVRES-JSONLD:DEBUT -->'
JSONLD_FIN = '<!-- OEUVRES-JSONLD:FIN -->'


def lire_toiles():
    """Retourne la liste des oeuvres de data/toiles.txt sous forme de dictionnaires."""
    oeuvres = []
    for ligne in lire_lignes('data/toiles.txt'):
        p = ligne.split('|')
        f, t, l, d, tech, dim, prop, c, forme = (champ(p, i) for i in range(9))
        oeuvres.append({'fichier': f, 'titre': t, 'lieu': l, 'date': d, 'technique': tech,
                        'dimensions': dim, 'proprietaire': prop, 'commentaire': c, 'forme': forme})
    return oeuvres


def nombre(txt):
    """'72,5' -> 72.5 ; '57' -> 57 (entier si possible)."""
    v = float(txt.replace(',', '.'))
    return int(v) if v.is_integer() else v


def dimensions_cm(txt):
    """'72,5x50,5 cm' -> (72.5, 50.5), dans l ordre ecrit dans toiles.txt."""
    m = re.match(r'\s*([\d,.]+)\s*x\s*([\d,.]+)\s*cm', txt or '')
    return (nombre(m.group(1)), nombre(m.group(2))) if m else None


def generer_jsonld_oeuvres():
    """Entrees VisualArtwork, uniquement a partir de data/toiles.txt."""
    entrees = []
    for o in lire_toiles():
        nom = os.path.splitext(os.path.basename(o['fichier']))[0]
        oeuvre = {
            '@type': 'VisualArtwork',
            '@id': f'{SITE}#oeuvre-{nom}',
            'name': o['titre'] or 'Sans titre',
            'creator': {'@id': ID_SUZANNE},
            'artform': 'Aquarelle',
        }
        annee = bool(re.fullmatch(r'\d{4}', o['date']))
        if annee:
            oeuvre['dateCreated'] = o['date']
        if o['technique']:
            oeuvre['artMedium'] = o['technique']
            if 'papier' in o['technique'].lower():
                oeuvre['artworkSurface'] = 'Papier'
        dims = dimensions_cm(o['dimensions'])
        if dims:
            oeuvre['width'] = {'@type': 'QuantitativeValue', 'value': dims[0], 'unitCode': 'CMT'}
            oeuvre['height'] = {'@type': 'QuantitativeValue', 'value': dims[1], 'unitCode': 'CMT'}
        oeuvre['image'] = SITE + o['fichier']
        if o['lieu']:
            oeuvre['locationCreated'] = {'@type': 'Place', 'name': o['lieu']}
        # Description : seulement les infos de toiles.txt sans propriete dediee
        desc = []
        if o['date'] and not annee:
            desc.append(f'Date : {o["date"]}')
        if o['commentaire']:
            desc.append(o['commentaire'])
        if o['proprietaire'] and o['proprietaire'] != 'Collection privée CHARREYRE':
            desc.append(o['proprietaire'])
        if desc:
            oeuvre['description'] = '. '.join(x.rstrip('.') for x in desc) + '.'
        if o['proprietaire'] == 'Collection privée CHARREYRE':
            oeuvre['copyrightHolder'] = {'@id': ID_COLLECTION}
            oeuvre['owner'] = {'@id': ID_COLLECTION}
        entrees.append(oeuvre)
    donnees = {'@context': 'https://schema.org', '@graph': entrees}
    texte = json.dumps(donnees, ensure_ascii=False, indent=4)
    # Evite qu un texte puisse fermer la balise <script>
    texte = texte.replace('<', '\\u003c')
    texte = '\n'.join('    ' + l for l in texte.split('\n'))
    bloc = '    <script type="application/ld+json">' + '\n' + texte + '\n' + '    </script>'
    return bloc, len(entrees)


def remplacer_jsonld(contenu):
    """Regenere tout le second bloc JSON-LD, entre les deux commentaires HTML."""
    bloc, n = generer_jsonld_oeuvres()
    i = contenu.find(JSONLD_DEBUT)
    j = contenu.find(JSONLD_FIN)
    if i < 0 or j < 0 or j < i:
        sys.exit('Marqueurs OEUVRES-JSONLD introuvables dans index.php')
    i += len(JSONLD_DEBUT)
    return contenu[:i] + '\n' + bloc + '\n' + '    ' + contenu[j:], n


def generer_sitemap():
    """Met a jour les images du sitemap.xml entre <!-- OEUVRES:DEBUT --> et <!-- OEUVRES:FIN -->."""
    chemin = os.path.join(RACINE, 'sitemap.xml')
    with open(chemin, encoding='utf-8') as f:
        contenu = f.read()
    lignes = []
    portrait = 'img/Suzanne_peint.webp'
    lignes.append('    <image:image>')
    lignes.append(f'      <image:loc>{SITE}{portrait}</image:loc>')
    lignes.append('      <image:title>Suzanne CHRISTOPHE en train de peindre</image:title>')
    lignes.append('    </image:image>')
    n = 0
    for o in lire_toiles():
        titre = o['titre'] or 'Sans titre'
        lignes.append('    <image:image>')
        lignes.append(f'      <image:loc>{escape(SITE + o["fichier"])}</image:loc>')
        lignes.append(f'      <image:title>{escape(titre)}</image:title>')
        details = [x for x in (o['lieu'], o['date'], o['technique'], o['dimensions']) if x]
        if details:
            lignes.append(f'      <image:caption>{escape("Suzanne CHRISTOPHE : " + titre + ". " + ", ".join(details))}</image:caption>')
        lignes.append('    </image:image>')
        n += 1
    bloc = '\n'.join(lignes)
    debut, fin = '<!-- OEUVRES:DEBUT -->', '<!-- OEUVRES:FIN -->'
    i, j = contenu.find(debut), contenu.find(fin)
    if i < 0 or j < 0 or j < i:
        sys.exit('Marqueurs OEUVRES introuvables dans sitemap.xml')
    contenu = contenu[:i + len(debut)] + '\n' + bloc + '\n    ' + contenu[j:]
    with open(chemin, 'w', encoding='utf-8') as f:
        f.write(contenu)
    return n


def generer_galerie():
    """Construit les vignettes et leurs legendes en HTML, lisibles par les moteurs de recherche sans JavaScript."""
    blocs = []
    for ligne in lire_lignes('data/toiles.txt'):
        p = ligne.split('|')
        f, t, l, d, tech, dim, prop, c, forme = (champ(p, i) for i in range(9))
        nom = os.path.basename(f)
        vignette = 'img/thumbs/' + nom
        titre = t or 'Sans titre'
        # Texte alternatif : titre, lieu, date et technique quand ils sont connus
        details = []
        if l:
            details.append(l)
        if tech:
            details.append(tech[0].lower() + tech[1:])
        if d:
            details.append(d)
        alt = e(f'{titre}, par Suzanne CHRISTOPHE' + (' : ' + ', '.join(details) if details else ''))
        classe = ' oval' if forme == 'oval' else ''
        if not os.path.exists(os.path.join(RACINE, vignette)):
            print(f'Attention : miniature absente {vignette}', file=sys.stderr)
        legende = [
            '                    <div class="caption">',
            f'                        <h3>{e(titre)}</h3>',
        ]
        if l:
            legende.append(f'                        <p class="location">{e(l)}</p>')
        legende.append(
            f'                        <p>{valeur_ou_manquante(d, "date inconnue")}, '
            f'{valeur_ou_manquante(tech, "technique inconnue")}<br>'
            f'{valeur_ou_manquante(dim, "dim. non renseignées")}, '
            f'{valeur_ou_manquante(prop, "propriétaire inconnu")}</p>')
        if c:
            legende.append(f'                        <p class="note">{e(c)}</p>')
        legende.append('                    </div>')
        # Sans JavaScript, le lien ouvre l image en taille reelle ; le JS ouvre la lightbox.
        bloc = [
            '            <figure class="item">',
            f'                <a href="{e(f)}" class="thumb"><img src="{e(vignette)}" alt="{alt}" title="{alt}"'
            f'{attributs_taille(vignette)} class="thumb{classe}" loading="lazy" decoding="async"></a>',
            *legende,
            '            </figure>',
        ]
        blocs.append('\n'.join(bloc))
    return '\n'.join(blocs), len(blocs)


def generer_signatures():
    """Ecrit toutes les signatures dans la page ; le JavaScript en choisit ensuite quelques unes a afficher."""
    blocs = []
    for ligne in lire_lignes('data/signatures.txt'):
        p = ligne.split('|')
        f, t, d, note = (champ(p, i) for i in range(4))
        # "Signature Ruelle ombragee" -> "Signature de Suzanne CHRISTOPHE sur l oeuvre "Ruelle ombragee""
        oeuvre = t[len('Signature '):].strip() if t.startswith('Signature ') else t
        alt = 'Signature de Suzanne CHRISTOPHE'
        if oeuvre:
            alt += f' sur l’oeuvre « {oeuvre} »'
        if note:
            alt += f', {note[0].lower() + note[1:]}'
        if d:
            alt += f', {d}'
        alt = e(alt)
        legende = [
            '                <div class="caption">',
            f'                    <h3>{e(t or "Signature")}</h3>',
            f'                    <p>{valeur_ou_manquante(d, "date inconnue")}</p>',
        ]
        if note:
            legende.append(f'                    <p class="note">{e(note)}</p>')
        legende.append('                </div>')
        bloc = [
            '            <figure class="item">',
            f'                <a href="{e(f)}" class="thumb"><img src="{e(f)}" alt="{alt}" title="{alt}"'
            f'{attributs_taille(f)} loading="lazy" decoding="async"></a>',
            *legende,
            '            </figure>',
        ]
        blocs.append('\n'.join(bloc))
    return '\n'.join(blocs), len(blocs)


def remplacer(contenu, debut, fin, nouveau):
    """Remplace uniquement le contenu entre deux marqueurs et arrete le script si un marqueur manque."""
    i = contenu.find(debut)
    j = contenu.find(fin)
    if i < 0 or j < 0 or j < i:
        sys.exit(f'Marqueurs {debut} / {fin} introuvables dans index.php')
    i += len(debut)
    return contenu[:i] + '\n' + nouveau + '\n' + contenu[j:]


def main():
    """Met a jour la page et le sitemap ensemble pour que leur contenu reste coherent."""
    chemin = os.path.join(RACINE, 'index.php')
    with open(chemin, encoding='utf-8') as f:
        contenu = f.read()
    galerie, n1 = generer_galerie()
    signatures, n2 = generer_signatures()
    contenu = remplacer(contenu, '<!-- GALERIE:DEBUT -->', '<!-- GALERIE:FIN -->', galerie)
    contenu = remplacer(contenu, '<!-- SIGNATURES:DEBUT -->', '<!-- SIGNATURES:FIN -->', signatures)
    contenu, n3 = remplacer_jsonld(contenu)
    n4 = generer_sitemap()
    with open(chemin, 'w', encoding='utf-8') as f:
        f.write(contenu)
    print(f'index.php mis à jour : {n1} oeuvres, {n2} signatures, {n3} oeuvres en JSON-LD ; sitemap.xml : {n4} oeuvres + portrait.')


if __name__ == '__main__':
    main()
