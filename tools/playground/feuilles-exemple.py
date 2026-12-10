#!/usr/bin/env python3
"""
Feuilles de match FICTIVES pour l'aperçu Playground (PDF et Excel), et leurs aperçus en image.

Les noms, clubs et chiffres sont inventés (« Exemple », « Club Exemple ») : elles servent seulement à montrer
l'affichage des feuilles sur les fiches résultats. Le blueprint les ajoute à la médiathèque de l'aperçu.

Usage : python3 tools/playground/feuilles-exemple.py
Requiert : reportlab, openpyxl, Pillow, LibreOffice (soffice) et pdftoppm (poppler) pour les aperçus.
Sortie : playground/medias/feuille-*.pdf|xlsx et feuille-*-apercu.png
"""
import os
import shutil
import subprocess
import tempfile

from openpyxl import Workbook
from PIL import Image, ImageOps
from openpyxl.styles import Alignment, Border, Font, PatternFill, Side
from reportlab.lib import colors
from reportlab.lib.pagesizes import A4, landscape
from reportlab.lib.styles import ParagraphStyle
from reportlab.platypus import Paragraph, SimpleDocTemplate, Spacer, Table, TableStyle

ICI = os.path.dirname(os.path.abspath(__file__))
SORTIE = os.path.normpath(os.path.join(ICI, '..', '..', 'playground', 'medias'))
BLEU = colors.HexColor('#0B63CE')
GRIS = colors.HexColor('#F3F5F7')
TRAIT = colors.HexColor('#B8C0CC')
MENTION = 'EXEMPLE FICTIF – feuille inventée pour l’aperçu du site, aucune donnée réelle.'

TITRE = ParagraphStyle('titre', fontName='Helvetica-Bold', fontSize=17, leading=21, textColor=colors.HexColor('#111318'))
SOUS = ParagraphStyle('sous', fontName='Helvetica', fontSize=10.5, leading=14, textColor=colors.HexColor('#4A5361'))
INTER = ParagraphStyle('inter', fontName='Helvetica-Bold', fontSize=12, leading=16, spaceBefore=6, textColor=BLEU)
PIED = ParagraphStyle('pied', fontName='Helvetica-Oblique', fontSize=9, leading=12, textColor=colors.HexColor('#B42318'))


def moyenne(points, reprises):
    return f'{points / reprises:.3f}'.replace('.', ',') if reprises else ''


def tableau(lignes, largeurs, entete_lignes=1, total=False):
    t = Table(lignes, colWidths=largeurs, repeatRows=entete_lignes)
    style = [
        ('FONT', (0, 0), (-1, -1), 'Helvetica', 9.5),
        ('FONT', (0, 0), (-1, entete_lignes - 1), 'Helvetica-Bold', 9),
        ('BACKGROUND', (0, 0), (-1, entete_lignes - 1), colors.HexColor('#111318')),
        ('TEXTCOLOR', (0, 0), (-1, entete_lignes - 1), colors.white),
        ('GRID', (0, 0), (-1, -1), 0.5, TRAIT),
        ('VALIGN', (0, 0), (-1, -1), 'MIDDLE'),
        ('ALIGN', (0, 0), (-1, -1), 'CENTER'),
        ('ROWBACKGROUNDS', (0, entete_lignes), (-1, -1), [colors.white, GRIS]),
        ('TOPPADDING', (0, 0), (-1, -1), 5),
        ('BOTTOMPADDING', (0, 0), (-1, -1), 5),
    ]
    if total:
        style += [('FONT', (0, -1), (-1, -1), 'Helvetica-Bold', 10), ('BACKGROUND', (0, -1), (-1, -1), colors.HexColor('#EAF2FD'))]
    t.setStyle(TableStyle(style))
    return t


def pdf(nom, titre, sous_titre, blocs):
    chemin = os.path.join(SORTIE, nom + '.pdf')
    doc = SimpleDocTemplate(chemin, pagesize=landscape(A4), leftMargin=36, rightMargin=36, topMargin=30, bottomMargin=28,
                            title=titre, author='Exemple fictif', subject=MENTION)
    contenu = [Paragraph(titre, TITRE), Paragraph(sous_titre, SOUS), Spacer(1, 10)]
    for intertitre, element in blocs:
        if intertitre:
            contenu.append(Paragraph(intertitre, INTER))
        contenu += [element, Spacer(1, 8)]
    contenu.append(Paragraph(MENTION, PIED))
    doc.build(contenu)
    return chemin


def xlsx(nom, titre, sous_titre, blocs):
    """Classeur à une feuille, mis en forme comme les feuilles de match tenues sur tableur."""
    chemin = os.path.join(SORTIE, nom + '.xlsx')
    wb = Workbook()
    ws = wb.active
    ws.title = 'Feuille de match'
    fin = Side(style='thin', color='B8C0CC')
    ws['A1'] = titre
    ws['A1'].font = Font(bold=True, size=15)
    ws['A2'] = sous_titre
    ws['A2'].font = Font(size=10, color='4A5361')
    ligne = 4
    largeur = 0
    for intertitre, lignes in blocs:
        if intertitre:
            ws.cell(ligne, 1, intertitre).font = Font(bold=True, size=11, color='0B63CE')
            ligne += 1
        for i, valeurs in enumerate(lignes):
            largeur = max(largeur, len(valeurs))
            for j, v in enumerate(valeurs, start=1):
                c = ws.cell(ligne, j, v)
                c.border = Border(top=fin, bottom=fin, left=fin, right=fin)
                c.alignment = Alignment(horizontal='center', vertical='center')
                if i == 0:
                    c.font = Font(bold=True, color='FFFFFF')
                    c.fill = PatternFill('solid', fgColor='111318')
                elif i % 2 == 0:
                    c.fill = PatternFill('solid', fgColor='F3F5F7')
            ligne += 1
        ligne += 1
    ws.cell(ligne, 1, MENTION).font = Font(italic=True, size=9, color='B42318')
    for j in range(1, largeur + 1):
        ws.column_dimensions[chr(64 + j)].width = 17 if j in (1, 2, 7) else 11
    ws.page_setup.orientation = 'landscape'
    ws.page_setup.fitToWidth = 1
    ws.sheet_properties.pageSetUpPr.fitToPage = True
    wb.save(chemin)
    return chemin


def apercu(chemin):
    """Image PNG de la première page (LibreOffice pour un tableur, puis pdftoppm)."""
    base, ext = os.path.splitext(chemin)
    source = chemin
    tmp = None
    if ext != '.pdf':
        tmp = tempfile.mkdtemp()
        subprocess.run(['soffice', '--headless', '--convert-to', 'pdf', '--outdir', tmp, chemin], check=True, capture_output=True)
        source = os.path.join(tmp, os.path.basename(base) + '.pdf')
    subprocess.run(['pdftoppm', '-png', '-r', '150', '-singlefile', '-f', '1', source, base + '-apercu'], check=True)
    if tmp:
        shutil.rmtree(tmp)
    # Marges blanches retirées : la feuille remplit l'aperçu.
    image = Image.open(base + '-apercu.png').convert('RGB')
    cadre = ImageOps.invert(image).getbbox()
    if cadre:
        marge = 36
        image = image.crop((max(0, cadre[0] - marge), max(0, cadre[1] - marge), min(image.width, cadre[2] + marge), min(image.height, cadre[3] + marge)))
    if image.width > 1400:
        image = image.resize((1400, round(image.height * 1400 / image.width)), Image.LANCZOS)
    image.quantize(colors=64).save(base + '-apercu.png', optimize=True)


# ---------------------------------------------------------------------------
# Compétition individuelle : feuilles de poule (classement et matchs).
# ---------------------------------------------------------------------------
ENT_MATCHS = ['Joueur', 'Club', 'Points', 'Reprises', 'Moyenne', 'Série', '', 'Joueur', 'Club', 'Points', 'Reprises', 'Moyenne', 'Série']
ENT_CLASSEMENT = ['Place', 'Joueur', 'Club', 'Pts de match', 'Points', 'Reprises', 'Moy. générale', 'Moy. part.', 'Série']


def poule(joueurs, matchs, distance):
    """joueurs : nom -> club ; matchs : (j1, p1, j2, p2, reprises, s1, s2). Renvoie (lignes matchs, lignes classement)."""
    lignes_m = [ENT_MATCHS]
    bilan = {n: {'pm': 0, 'pts': 0, 'rep': 0, 'mp': 0.0, 'ms': 0} for n in joueurs}
    for j1, p1, j2, p2, rep, s1, s2 in matchs:
        lignes_m.append([j1, joueurs[j1], p1, rep, moyenne(p1, rep), s1, 'contre', j2, joueurs[j2], p2, rep, moyenne(p2, rep), s2])
        for n, p, s, adv in ((j1, p1, s1, p2), (j2, p2, s2, p1)):
            b = bilan[n]
            b['pm'] += 2 if p == distance or p > adv else (1 if p == adv else 0)
            b['pts'] += p
            b['rep'] += rep
            b['mp'] = max(b['mp'], p / rep)
            b['ms'] = max(b['ms'], s)
    ordre = sorted(joueurs, key=lambda n: (-bilan[n]['pm'], -bilan[n]['pts'] / bilan[n]['rep']))
    lignes_c = [ENT_CLASSEMENT]
    for i, n in enumerate(ordre, start=1):
        b = bilan[n]
        lignes_c.append([i, n, joueurs[n], b['pm'], b['pts'], b['rep'], moyenne(b['pts'], b['rep']), f"{b['mp']:.3f}".replace('.', ','), b['ms']])
    return lignes_m, lignes_c


def individuelles():
    # Libre R4 – Tour 2, poule A au club (PDF).
    joueurs = {'Jean Exemple': 'BCS', 'Claire Exemple': 'BCS', 'Pierre Modèle': 'Club Exemple', 'Marc Témoin': 'Club Exemple B'}
    m, c = poule(joueurs, [
        ('Jean Exemple', 80, 'Pierre Modèle', 52, 38, 21, 9),
        ('Claire Exemple', 80, 'Marc Témoin', 61, 40, 14, 11),
        ('Jean Exemple', 80, 'Claire Exemple', 70, 40, 17, 12),
        ('Pierre Modèle', 80, 'Marc Témoin', 44, 42, 13, 7),
        ('Jean Exemple', 80, 'Marc Témoin', 38, 36, 15, 6),
        ('Claire Exemple', 80, 'Pierre Modèle', 75, 43, 10, 12),
    ], 80)
    lm = [100, 70, 42, 50, 52, 38, 40, 100, 80, 42, 50, 52, 38]
    lc = [44, 150, 110, 80, 60, 64, 90, 80, 60]
    sous = 'Libre R4 – Tour 2 · Poule A · Au club · distance 80 points, limite 50 reprises'
    apercu(pdf('feuille-libre-r4-tour-2-poule-a', 'Feuille de poule – Poule A', sous,
               [('Classement de la poule', tableau(c, lc)), ('Matchs', tableau(m, lm))]))

    # Libre R4 – Tour 2, poule B chez un autre club (Excel).
    joueurs = {'Paul Exemple': 'BCS', 'Pierre Modèle': 'Club Exemple', 'Louis Essai': 'Club Exemple'}
    m, c = poule(joueurs, [
        ('Paul Exemple', 61, 'Louis Essai', 61, 50, 9, 8),
        ('Pierre Modèle', 80, 'Louis Essai', 59, 44, 12, 10),
        ('Paul Exemple', 57, 'Pierre Modèle', 80, 46, 7, 14),
    ], 80)
    apercu(xlsx('feuille-libre-r4-tour-2-poule-b', 'Feuille de poule – Poule B',
                'Libre R4 – Tour 2 · Poule B · Club Exemple · distance 80 points, limite 50 reprises',
                [('Classement de la poule', c), ('Matchs', m)]))

    # 3 bandes R2 – Finale départementale (PDF).
    joueurs = {'Claire Exemple': 'BCS', 'Pierre Modèle': 'Club Exemple', 'Hugo Essai': 'Club Exemple B', 'Marc Témoin': 'Club Exemple B'}
    m, c = poule(joueurs, [
        ('Claire Exemple', 20, 'Hugo Essai', 14, 48, 5, 3),
        ('Pierre Modèle', 20, 'Marc Témoin', 17, 50, 4, 4),
        ('Claire Exemple', 20, 'Pierre Modèle', 18, 46, 4, 5),
        ('Hugo Essai', 20, 'Marc Témoin', 12, 49, 3, 2),
        ('Claire Exemple', 20, 'Marc Témoin', 11, 50, 3, 2),
        ('Pierre Modèle', 20, 'Hugo Essai', 19, 52, 4, 4),
    ], 20)
    apercu(pdf('feuille-3-bandes-r2-finale', 'Feuille de finale – 3 bandes R2', '3 bandes R2 – Finale départementale · Club Exemple · distance 20 points, limite 60 reprises',
               [('Classement de la finale', tableau(c, [44, 150, 110, 80, 60, 64, 90, 80, 60])), ('Matchs', tableau(m, [100, 70, 42, 50, 52, 38, 40, 100, 80, 42, 50, 52, 38]))]))


# ---------------------------------------------------------------------------
# Rencontres par équipes : une feuille par rencontre (club rencontré).
# ---------------------------------------------------------------------------
ENT_EQUIPE = ['Mode de jeu', 'Joueur BCS', 'Points', 'Reprises', 'Moyenne', 'Série', 'Joueur adverse', 'Points', 'Reprises', 'Moyenne', 'Série', 'Pts BCS', 'Pts adv.']
LARG_EQUIPE = [72, 100, 44, 50, 52, 38, 100, 44, 50, 52, 38, 48, 50]


def rencontre(parties):
    """parties : (mode, joueur, pts, rep, serie, adversaire, pts_adv, serie_adv, match_bcs, match_adv)."""
    lignes = [ENT_EQUIPE]
    tb = ta = 0
    for mode, j, p, rep, s, a, pa, sa, mb, ma in parties:
        lignes.append([mode, j, p, rep, moyenne(p, rep), s, a, pa, rep, moyenne(pa, rep), sa, mb, ma])
        tb += mb
        ta += ma
    lignes.append(['Total', '', '', '', '', '', '', '', '', '', '', tb, ta])
    return lignes


def equipes():
    # PL D1 – Journée 3 au club : deux clubs reçus, un match contre chacun.
    a = rencontre([
        ('Libre', 'Jean Exemple', 150, 46, 28, 'Pierre Modèle', 98, 17, 6, 0),
        ('Bande', 'Claire Exemple', 50, 55, 7, 'Hugo Essai', 41, 6, 4, 2),
        ('3 bandes', 'Paul Exemple', 18, 50, 4, 'Marc Témoin', 25, 5, 0, 6),
        ('Cadre', 'Luc Exemple', 120, 48, 19, 'Louis Essai', 88, 14, 6, 0),
    ])
    apercu(pdf('feuille-pl-d1-journee-3-club-exemple-a', 'Feuille de match – BCS contre Club Exemple A',
               'PL D1 – Journée 3 · Au club', [('', tableau(a, LARG_EQUIPE, total=True))]))
    b = rencontre([
        ('Libre', 'Jean Exemple', 150, 40, 31, 'Théo Modèle', 120, 22, 6, 0),
        ('Bande', 'Claire Exemple', 47, 60, 6, 'Anne Essai', 50, 8, 0, 6),
        ('3 bandes', 'Paul Exemple', 25, 58, 4, 'Yves Témoin', 25, 3, 3, 3),
        ('Cadre', 'Luc Exemple', 120, 51, 16, 'Rémi Essai', 101, 12, 6, 0),
    ])
    apercu(xlsx('feuille-pl-d1-journee-3-club-exemple-e', 'Feuille de match – BCS contre Club Exemple E',
                'PL D1 – Journée 3 · Au club', [('', b)]))

    # PL D4 – Journée 2 : aller et retour contre le même club, sur une seule feuille.
    aller = rencontre([
        ('Libre', 'Marc Exemple', 60, 50, 8, 'Hugo Essai', 80, 11, 0, 2),
        ('Libre', 'Henri Exemple', 80, 47, 10, 'Louis Essai', 71, 9, 2, 0),
    ])
    retour = rencontre([
        ('Libre', 'Marc Exemple', 54, 50, 7, 'Hugo Essai', 80, 12, 0, 2),
        ('Libre', 'Henri Exemple', 62, 50, 9, 'Louis Essai', 80, 10, 0, 2),
    ])
    apercu(pdf('feuille-pl-d4-journee-2-club-exemple-b', 'Feuille de match – BCS contre Club Exemple B',
               'PL D4 – Journée 2 · Club Exemple · match aller et match retour',
               [('Match aller', tableau(aller, LARG_EQUIPE, total=True)), ('Match retour', tableau(retour, LARG_EQUIPE, total=True))]))


if __name__ == '__main__':
    os.makedirs(SORTIE, exist_ok=True)
    individuelles()
    equipes()
    for f in sorted(os.listdir(SORTIE)):
        if f.startswith('feuille-'):
            print(f, os.path.getsize(os.path.join(SORTIE, f)) // 1024, 'Ko')
