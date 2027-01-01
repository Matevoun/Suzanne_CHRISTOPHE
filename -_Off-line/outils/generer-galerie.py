#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Génère la galerie des œuvres et les signatures directement dans index.html,
à partir de data/toiles.txt et data/signatures.txt.

Usage (depuis la racine du site) :
    python3 -_Off-line/outils/generer-galerie.py

Le script remplace uniquement ce qui se trouve entre les marqueurs
<!-- GALERIE:DEBUT --> / <!-- GALERIE:FIN --> et
<!-- SIGNATURES:DEBUT --> / <!-- SIGNATURES:FIN --> dans index.html.
Il ne touche à rien d'autre. Aucune dépendance : Python 3 standard.
Les dimensions des miniatures sont lues dans l'en-tête des fichiers WebP.
"""
import html
import os
import struct
import sys

RACINE = os.path.abspath(os.path.join(os.path.dirname(__file__), '..', '..'))


def e(texte):
    """Échappe &, <, > et " pour insertion dans du HTML."""
    return html.escape((texte or '').strip(), quote=True)


def dimensions_webp(chemin):
    """Retourne (largeur, hauteur) d'un fichier WebP, ou None."""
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
    dims = dimensions_webp(os.path.join(RACINE, chemin_relatif))
    return f' width="{dims[0]}" height="{dims[1]}"' if dims else ''


def lire_lignes(chemin):
    with open(os.path.join(RACINE, chemin), encoding='utf-8') as f:
        return [l.strip() for l in f if l.strip() and not l.strip().startswith('#')]


def champ(parts, i):
    return parts[i].strip() if i < len(parts) else ''


def valeur_ou_manquante(valeur, texte):
    return e(valeur) if valeur else f'<span class="missing">{texte}</span>'


def generer_galerie():
    blocs = []
    for n, ligne in enumerate(lire_lignes('data/toiles.txt')):
        id_ = 'i' + str(n + 1).zfill(2)
        p = ligne.split('|')
        f, t, l, d, tech, dim, prop, c, forme = (champ(p, i) for i in range(9))
        nom = os.path.basename(f)
        vignette = 'img/thumbs/' + nom
        titre = t or 'Sans titre'
        lieu = f' ({l})' if l else ''
        alt = e(f'Suzanne CHRISTOPHE – {titre}{lieu}')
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
            f'                        <p>{valeur_ou_manquante(d, "date inconnue")} — '
            f'{valeur_ou_manquante(tech, "technique inconnue")}<br>'
            f'{valeur_ou_manquante(dim, "dim. non renseignées")} — '
            f'{valeur_ou_manquante(prop, "propriétaire inconnu")}</p>')
        if c:
            legende.append(f'                        <p class="note">{e(c)}</p>')
        legende.append('                    </div>')
        bloc = [
            '            <figure class="item">',
            f'                <a href="#{id_}" class="thumb"><img src="{e(vignette)}" alt="{alt}" title="{alt}"'
            f'{attributs_taille(vignette)} class="thumb{classe}" loading="lazy" decoding="async"></a>',
            *legende,
            '            </figure>',
            '',
            f'            <div class="lightbox" id="{id_}">',
            '                <a href="#" class="close">×</a>',
            '                <a href="#" class="overlay-close"></a>',
            f'                <img src="{e(f)}" class="big-img{classe}">',
            *legende,
            '            </div>',
        ]
        blocs.append('\n'.join(bloc))
    return '\n'.join(blocs), len(blocs)


def generer_signatures():
    blocs = []
    for n, ligne in enumerate(lire_lignes('data/signatures.txt')):
        id_ = 's' + str(n + 1).zfill(2)
        p = ligne.split('|')
        f, t, d, note = (champ(p, i) for i in range(4))
        alt = e(f'Signature – {t or "Suzanne CHRISTOPHE"}')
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
            f'                <a href="#{id_}" class="thumb"><img src="{e(f)}" alt="{alt}" title="{alt}"'
            f'{attributs_taille(f)} loading="lazy" decoding="async"></a>',
            *legende,
            '            </figure>',
            '',
            f'            <div class="lightbox" id="{id_}">',
            '                <a href="#" class="close">×</a>',
            '                <a href="#" class="overlay-close"></a>',
            f'                <img src="{e(f)}" class="big-img">',
            *legende,
            '            </div>',
        ]
        blocs.append('\n'.join(bloc))
    return '\n'.join(blocs), len(blocs)


def remplacer(contenu, debut, fin, nouveau):
    i = contenu.find(debut)
    j = contenu.find(fin)
    if i < 0 or j < 0 or j < i:
        sys.exit(f'Marqueurs {debut} / {fin} introuvables dans index.html')
    i += len(debut)
    return contenu[:i] + '\n' + nouveau + '\n' + contenu[j:]


def main():
    chemin = os.path.join(RACINE, 'index.html')
    with open(chemin, encoding='utf-8') as f:
        contenu = f.read()
    galerie, n1 = generer_galerie()
    signatures, n2 = generer_signatures()
    contenu = remplacer(contenu, '<!-- GALERIE:DEBUT -->', '<!-- GALERIE:FIN -->', galerie)
    contenu = remplacer(contenu, '<!-- SIGNATURES:DEBUT -->', '<!-- SIGNATURES:FIN -->', signatures)
    with open(chemin, 'w', encoding='utf-8') as f:
        f.write(contenu)
    print(f'index.html mis à jour : {n1} œuvres, {n2} signatures.')


if __name__ == '__main__':
    main()
