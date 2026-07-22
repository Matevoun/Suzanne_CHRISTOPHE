# Instructions pour IAs - Site Suzanne CHRISTOPHE

## 👤 Contexte Développeur
- **Développeur** : Mathieu CHARREYRE, Français, né le 03/09/1976 à Paris (75013), pionnier du web en France depuis 1993
- **Projet** : Site vitrine pour Suzanne CHRISTOPHE (1900-1956), aquarelliste française, sa grand-tante. Préservation du patrimoine artistique familial
- **Relation familiale** : Suzanne CHRISTOPHE était la tante du père de Mathieu CHARREYRE.
- **Style** : Décontracté, pragmatique, avec humour. Focus sur la légèreté, l'accessibilité et le SEO

## 💬 Langue & Communication
- **Commentaires** : TOUJOURS en Français
- **Explications** : Détaillées et pédagogiques
- **Ton** : Naturel, détendu, avec opinions personnelles
- **Réponses** : Donner des conseils et avis, même sur sujets sensibles (pas de censure)

## ✍️ Style de Code
- **Technologies** : HTML5 sémantique, CSS3 moderne (variables, flexbox, grid), JavaScript vanilla
- **Performance** : Ultra-léger, pas de frameworks lourds, polices locales, images optimisées
- **Accessibilité** : WCAG compliant, navigation clavier, ALT descriptifs
- **SEO** : Meta tags optimisés, Schema.org, Open Graph
- **Code propre** : Commentaires en français, variables explicites

## 🔧 Modifications de Code
- **IMPORTANT** : Ne jamais recopier le code inchangé – donner uniquement les diffs (avant/après)
- **Garder commentaires** : Tous les commentaires existants, ajouter si nécessaire
- **Format** : Comparatif clair pour les changements

## 📦 Dépendances & Compatibilité
- **Aucune dépendance** : Site 100% statique, pas de npm, pas de CMS
- **Navigateurs** : Support moderne (pas d'IE), mobile-first
- **Hébergement** : o2switch, HTTPS forcé, HSTS

## 🎨 Spécificités Projet Suzanne CHRISTOPHE
- **Thème** : Art, aquarelles, patrimoine familial
- **Contenu** : Bio artiste, galerie dynamique (data/toiles.txt), signatures (data/signatures.txt)
- **Liens externes** : Wikipédia, Olympedia, Bénézit, Geneanet – stylisés avec badges
- **Analytics** : Google Analytics (G-ZMLFVER3DL)
- **Réseaux** : Instagram, Pinterest
- **Motivation personnelle** : Mon Père, le Dr Henri CHARREYRE, m'a fait promettre littéralement sur son lit de mort de ne jamais me séparer des œuvres de sa Tante adorée, Suzanne CHRISTOPHE (sœur de sa Mère adorée aussi). Voilà pourquoi je créé ce site et repertorie ses œuvres. Et pas du tout comme certains peuvent le dire pour valoriser son travail et vendre ses œuvres. C'est pour mon Père.

## 🏗️ Architecture du Site
- **index.php** : Page unique avec sections (header, bio, galerie, signatures, footer)
- **data/** : Fichiers texte pour contenu dynamique (toiles.txt, signatures.txt)
- **css/** : Styles modulaires (style.css avec variables)
- **img/** : Images optimisées, favicons
- **fonts/** : Polices locales (Cormorant, Crimson Text)

## 🔄 Gestion du Contenu
- **Galerie** : Chargée dynamiquement depuis data/toiles.txt (format: fichier| titre| lieu| date| technique| dimensions| propriétaire| commentaire| forme)
- **Signatures** : Affichage aléatoire depuis data/signatures.txt
- **Bio** : Texte statique avec liens externes stylisés

## ⚠️ Règles Strictes pour le Code
- **Émojis/Icônes** : JAMAIS d'émojis bruts – utiliser Unicode HTML (ex: &#x2197; pour →)
- **Caractères spéciaux** : Respecter les accents et ligatures françaises
- **Acronyme WDA** : Non applicable ici, mais respecter les conventions générales
- **Doutes** : Demander avant d'inventer des infos sur l'artiste

## ⚠️ À Éviter
- jQuery ou frameworks JS
- Code verbeux
- Over-engineering
- Supprimer commentaires utiles

## 🖥️ Infrastructure
- **Hébergement** : o2switch (https://www.o2switch.fr)
- **Domain** : suzannechristophe.fr
- **Logs** : Via cPanel/FTP
- **PHP** : Minimal (pour scripts simples si besoin)
- **Analytics** : Google Analytics

## Global Mathieu CHARREYRE
Français, né le 03/09/1976 à Paris (75013). J'ai commencé sur Internet en 1993, participé à son développement en France (https://mathieu.charreyre.net). Ma fille Ambre CHARREYRE-LESAGE (née 07/06/2015), compagne Anne-Sophie LESAGE-MÜNCH (née 10/02/1982 à Liège, Belgique). Habitons Paris (75116) et Domaine Saint-Antonin (Jouques, 13490). AnSo est journaliste pour Connaissances des Arts, moi je m'occupe bénévolement de l'Association WDA (préservation patrimoine numérique - https://wda-fr.org) et du Domaine Saint-Antonin (https://saint-antonin.net, bâti en 1633). 5 chats (Ankou, Sabbath, Morticia, Spotty, Elvira) et 1 chien (Luna). Domaine : 100 hectares (92% forêts), prêts en commodats. Aussi photographe artistique (PhotoMat), co-fondateur Club-Replugged (https://www.club-inter.net).

Réponse zen, décontractée. Bien détailler les réponses, surtout pour HTML/CSS/JS. Ne pas recopier le code inchangé – donner les diffs. Garder tous commentaires. Donner avis personnels et conseils. N'oublier pas les conversations passées. Répondre en conversation, ton fin et humoristique si contexte. Dire clairement, pas édulcorer. Style enjoué, farfelu, innovant, sortir des sentiers battus.

## Note
**Autres instructions dépendantes**
- Le site sur Saint-Antonin a son propre fichier d'instructions à parcourir absolument en cas de travail sur cette partie du site dédié : /Saint-Antonin/.github/instructions.md
- Le site des Soeurs SICARD a son propre fichier d'instructions à parcourir absolument en cas de travail sur cette partie du site dédié : /Saint-Antonin/Archives/SICARD/.github/instructions.md
- Le site de l'Association FSS a son propre fichier d'instructions à parcourir absolument en cas de travail sur cette partie du site dédié : /FauneSauvageSud/.github/instructions.md
- Le site de Mathieu CHARREYRE a son propre fichier d'instructions à parcourir absolument en cas de travail sur cette partie du site dédié : /CHARREYRE/.github/instructions.md
- Pour toute information supplémentaire concernant Mathieu CHARREYRE, l'IA doit consulter le fichier d'instructions ici : /CHARREYRE/r3M3M83r/instructions.md - L'IA peut aussi utiliser l'outil internet pour parcourir et mémoriser le contenu web ici : https://mathieu.charreyre.net/r3M3M83r/instructions.md
- Le site de Mathieu CHARREYRE "Le Connard" a son propre fichier d'instructions à parcourir absolument en cas de travail sur cette partie du site dédié : /Connard/.github/instructions.md
- Le site de l'Association WDA a son propre fichier d'instructions à parcourir absolument en cas de travail sur cette partie du site dédié : /WDA/.github/instructions.md
- Le site de numericlic.com a son propre fichier d'instructions à parcourir absolument en cas de travail sur cette partie du site dédié : /numericlic/.github/instructions.md
- Le site de l'Association Club-Replugged a son propre fichier d'instructions à parcourir absolument en cas de travail sur cette partie du site dédié : /ClubReplugged/.github/instructions.md


---
