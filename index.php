<?php
// Choix de l image de partage selon le reseau ou la messagerie qui lit la page.
// Ce bloc reste tout au debut du fichier, car les en-tetes partent avant le HTML.
header('Vary: User-Agent', false);

// Description commune aux trois images, qui montrent les memes aquarelles
$partageAlt = "Suzanne CHRISTOPHE, aquarelliste Française, 1900-1956, avec les aquarelles \u{00AB} Château de Carrouges \u{00BB} et \u{00AB} Azalées en faïence \u{00BB}";

// Images disponibles : adresses absolues, independantes de l URL demandee
$partageImages = [
    'paysage' => [
        'url' => 'https://suzannechristophe.fr/img/og/suzanne-christophe-og.jpg',
        'width' => 1200,
        'height' => 630,
        'type' => 'image/jpeg',
        'alt' => $partageAlt,
    ],
    'carre' => [
        'url' => 'https://suzannechristophe.fr/img/og/suzanne-christophe-og-carre.jpg',
        'width' => 1200,
        'height' => 1200,
        'type' => 'image/jpeg',
        'alt' => $partageAlt,
    ],
    'portrait' => [
        'url' => 'https://suzannechristophe.fr/img/og/suzanne-christophe-og-portrait.jpg',
        'width' => 1000,
        'height' => 1500,
        'type' => 'image/jpeg',
        'alt' => $partageAlt,
    ],
];

// Mots recherches dans le User-Agent, en minuscules.
// Twitter, Discord et les services absents de cette liste recoivent l image paysage.
$partageReseaux = [
    'portrait' => ['pinterest'],
    'carre' => ['whatsapp', 'telegrambot', 'signal', 'skypeuripreview', 'viber'],
];

$partageAgent = strtolower((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''));
$partageFormat = 'paysage';
foreach ($partageReseaux as $format => $mots) {
    foreach ($mots as $mot) {
        if ($partageAgent !== '' && strpos($partageAgent, $mot) !== false) {
            $partageFormat = $format;
            break 2;
        }
    }
}
$partage = $partageImages[$partageFormat];

// Ecrit une valeur sure dans un attribut HTML, avec les symboles en entites
function partageEchapper($valeur) {
    $texte = htmlspecialchars((string) $valeur, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    return str_replace(["\u{00AB}", "\u{00BB}", "\u{2019}", "\u{00A9}"], ['&laquo;', '&raquo;', '&rsquo;', '&copy;'], $texte);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Suzanne CHRISTOPHE - Aquarelliste Française 1900-1956</title>
    <meta name="description" content="Suzanne CHRISTOPHE (1900-1956), aquarelliste Française sociétaire des Artistes Français, mentionnée dans le Bénézit. Participante JO d'art 1932. Bouquets de fleurs et paysages.">
    <link rel="canonical" href="https://suzannechristophe.fr">
    <meta name="robots" content="index,follow">
    <meta name="author" content="Mathieu CHARREYRE">
    <!-- Annees du copyright calculees par PHP : aucune mise a jour manuelle au 1er janvier -->
    <meta name="copyright" content="Mathieu CHARREYRE &copy;2025-<?php echo date("Y"); ?>">
    <meta name="dcterms.audience" content="Global">
    <meta name="publisher" content="Mathieu CHARREYRE">
    <meta name="dcterms.rightsHolder" content="Mathieu CHARREYRE">
    <meta name="dcterms.dateCopyrighted" content="<?php echo date("Y"); ?>">
    <meta name="Generator" content="A la main, sous Bloc-Note ;)">

    <!-- Social Schema -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@graph": [
            {
                "@type": "Person",
                "name": "Suzanne Renée CHRISTOPHE",
                "givenName": "Suzanne Renée",
                "familyName": "CHRISTOPHE",
                "birthDate": "1900-07-15",
                "birthPlace": {
                    "@type": "Place",
                    "name": "Yerres, Essonne, France"
                },
                "deathDate": "1956-07-22",
                "deathPlace": {
                    "@type": "Place",
                    "name": "Carrouges, Orne, France"
                },
                "gender": "female",
                "nationality": {
                    "@type": "Country",
                    "name": "France"
                },
                "description": "Aquarelliste Française (1900-1956). Participante aux concours d’art des Jeux Olympiques de Los Angeles 1932 (catégorie peinture, dessins et aquarelles), représentant la Belgique. Spécialisée dans les bouquets de fleurs, paysages normands, provençaux et Parisiens. Élève d’Élisabeth DUPUY (dite Zabeth), de Louise STELLA-SAMSON et de Louis Agricol MONTAGNE.",
                "jobTitle": "Aquarelliste, peintre",
                "knowsAbout": [
                    "aquarelle",
                    "peinture",
                    "fleurs",
                    "paysages normands",
                    "paysages provençaux",
                    "Jeux Olympiques d’art 1932"
                ],
                "memberOf": [
                    {
                        "@type": "Organization",
                        "name": "Société des Artistes Français",
                        "description": "Sociétaire depuis 1931, expositions au Salon de 1927 à 1945 (peinture et dessin), mention honorable 1939 (aquarelle)",
                        "url": "https://www.artistes-francais.fr"
                    },
                    {
                        "@type": "Organization",
                        "name": "Équipe Belgique - Concours d’art des Jeux Olympiques de Los Angeles 1932",
                        "url": "https://www.olympedia.org/athletes/920111"
                    }
                ],
                "hasOccupation": {
                    "@type": "Occupation",
                    "name": "Peintre aquarelliste"
                },
                "award": "Mention honorable au Salon des Artistes Français 1939 (aquarelle)",
                "image": "https://suzannechristophe.fr/img/Suzanne_peint.webp",
                "sameAs": [
                    "https://fr.wikipedia.org/wiki/Suzanne_Christophe",
                    "https://www.olympedia.org/athletes/920111",
                    "https://gw.geneanet.org/casio_w?lang=fr&n=christophe&nz=charreyre+lesage&oc=0&p=suzanne+renee&pz=ambre+alfreda+anne&type=fiche"
                ],
                "@id": "https://suzannechristophe.fr/#suzanne"
            },
            {
                "@type": "CreativeWork",
                "name": "Collection privée d’aquarelles de Suzanne CHRISTOPHE",
                "creator": {
                    "@id": "https://suzannechristophe.fr/#suzanne"
                },
                "genre": "Aquarelle",
                "about": "Bouquets de fleurs, paysages normands, provençaux et Parisiens",
                "owner": {
                    "@type": "Person",
                    "name": "Mathieu CHARREYRE",
                    "description": "Petit-neveu de Suzanne CHRISTOPHE (petit-fils de sa soeur Geneviève CHRISTOPHE), créateur et administrateur du site suzannechristophe.fr, propriétaire actuel de la collection familiale CHARREYRE.",
                    "url": "https://mathieu.charreyre.net",
                    "sameAs": "https://mathieu.charreyre.net"
                },
                "maintainer": {
                    "@type": "Person",
                    "name": "Mathieu CHARREYRE",
                    "url": "https://mathieu.charreyre.net"
                },
                "url": "https://suzannechristophe.fr",
                "sameAs": [
                    "https://www.instagram.com/suzanne_christophe/",
                    "https://fr.pinterest.com/Suzanne_CHRISTOPHE/"
                ],
                "@id": "https://suzannechristophe.fr/#collection"
            },
            {
                "@type": "WebSite",
                "@id": "https://suzannechristophe.fr/#website",
                "url": "https://suzannechristophe.fr/",
                "name": "Suzanne CHRISTOPHE, aquarelliste Française 1900-1956",
                "inLanguage": "fr",
                "about": { "@id": "https://suzannechristophe.fr/#suzanne" },
                "publisher": {
                    "@type": "Person",
                    "name": "Mathieu CHARREYRE",
                    "url": "https://mathieu.charreyre.net"
                }
            },
            {
                "@type": "WebPage",
                "@id": "https://suzannechristophe.fr/#webpage",
                "url": "https://suzannechristophe.fr/",
                "name": "Suzanne CHRISTOPHE - Aquarelliste Française 1900-1956",
                "inLanguage": "fr",
                "isPartOf": { "@id": "https://suzannechristophe.fr/#website" },
                "about": { "@id": "https://suzannechristophe.fr/#suzanne" },
                "primaryImageOfPage": "https://suzannechristophe.fr/img/Suzanne_peint.webp",
                "breadcrumb": { "@id": "https://suzannechristophe.fr/#breadcrumb" }
            },
            {
                "@type": "BreadcrumbList",
                "@id": "https://suzannechristophe.fr/#breadcrumb",
                "itemListElement": [
                    {
                        "@type": "ListItem",
                        "position": 1,
                        "name": "Accueil",
                        "item": "https://suzannechristophe.fr/"
                    },
                    {
                        "@type": "ListItem",
                        "position": 2,
                        "name": "Suzanne CHRISTOPHE",
                        "item": "https://suzannechristophe.fr/#suzanne"
                    },
                    {
                        "@type": "ListItem",
                        "position": 3,
                        "name": "Galerie des oeuvres",
                        "item": "https://suzannechristophe.fr/#collection"
                    }
                ]
            }
        ]
    }
    </script>

    <!-- Fiches Schema.org des oeuvres, regenerees depuis data/toiles.txt par -_Off-line/outils/generer-galerie.py -->
    <!-- OEUVRES-JSONLD:DEBUT -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@graph": [
            {
                "@type": "VisualArtwork",
                "@id": "https://suzannechristophe.fr/#oeuvre-azalees-faience",
                "name": "Azalées en faïence",
                "creator": {
                    "@id": "https://suzannechristophe.fr/#suzanne"
                },
                "artform": "Aquarelle",
                "artMedium": "Aquarelle sur papier",
                "artworkSurface": "Papier",
                "width": {
                    "@type": "QuantitativeValue",
                    "value": 72.5,
                    "unitCode": "CMT"
                },
                "height": {
                    "@type": "QuantitativeValue",
                    "value": 50.5,
                    "unitCode": "CMT"
                },
                "image": "https://suzannechristophe.fr/img/azalees-faience.webp",
                "description": "Date : début XXe. Le cache-pot réel existe toujours.",
                "copyrightHolder": {
                    "@id": "https://suzannechristophe.fr/#collection"
                },
                "owner": {
                    "@id": "https://suzannechristophe.fr/#collection"
                }
            },
            {
                "@type": "VisualArtwork",
                "@id": "https://suzannechristophe.fr/#oeuvre-ruelle-ombre",
                "name": "Ruelle ombragée",
                "creator": {
                    "@id": "https://suzannechristophe.fr/#suzanne"
                },
                "artform": "Aquarelle",
                "artMedium": "Aquarelle sur papier",
                "artworkSurface": "Papier",
                "width": {
                    "@type": "QuantitativeValue",
                    "value": 57,
                    "unitCode": "CMT"
                },
                "height": {
                    "@type": "QuantitativeValue",
                    "value": 38.5,
                    "unitCode": "CMT"
                },
                "image": "https://suzannechristophe.fr/img/ruelle-ombre.webp",
                "description": "Date : début XXe.",
                "copyrightHolder": {
                    "@id": "https://suzannechristophe.fr/#collection"
                },
                "owner": {
                    "@id": "https://suzannechristophe.fr/#collection"
                }
            },
            {
                "@type": "VisualArtwork",
                "@id": "https://suzannechristophe.fr/#oeuvre-interieur-eglise",
                "name": "Intérieur d’église",
                "creator": {
                    "@id": "https://suzannechristophe.fr/#suzanne"
                },
                "artform": "Aquarelle",
                "artMedium": "Aquarelle sur papier",
                "artworkSurface": "Papier",
                "width": {
                    "@type": "QuantitativeValue",
                    "value": 39,
                    "unitCode": "CMT"
                },
                "height": {
                    "@type": "QuantitativeValue",
                    "value": 29,
                    "unitCode": "CMT"
                },
                "image": "https://suzannechristophe.fr/img/interieur-eglise.webp",
                "description": "Date : début XXe.",
                "copyrightHolder": {
                    "@id": "https://suzannechristophe.fr/#collection"
                },
                "owner": {
                    "@id": "https://suzannechristophe.fr/#collection"
                }
            },
            {
                "@type": "VisualArtwork",
                "@id": "https://suzannechristophe.fr/#oeuvre-barques-echouees",
                "name": "Barques au fil de l’eau",
                "creator": {
                    "@id": "https://suzannechristophe.fr/#suzanne"
                },
                "artform": "Aquarelle",
                "artMedium": "Aquarelle sur papier",
                "artworkSurface": "Papier",
                "width": {
                    "@type": "QuantitativeValue",
                    "value": 38,
                    "unitCode": "CMT"
                },
                "height": {
                    "@type": "QuantitativeValue",
                    "value": 28,
                    "unitCode": "CMT"
                },
                "image": "https://suzannechristophe.fr/img/barques-echouees.webp",
                "description": "Date : début XXe.",
                "copyrightHolder": {
                    "@id": "https://suzannechristophe.fr/#collection"
                },
                "owner": {
                    "@id": "https://suzannechristophe.fr/#collection"
                }
            },
            {
                "@type": "VisualArtwork",
                "@id": "https://suzannechristophe.fr/#oeuvre-epicerie-auvent",
                "name": "Épicerie de village",
                "creator": {
                    "@id": "https://suzannechristophe.fr/#suzanne"
                },
                "artform": "Aquarelle",
                "artMedium": "Aquarelle sur papier",
                "artworkSurface": "Papier",
                "width": {
                    "@type": "QuantitativeValue",
                    "value": 77,
                    "unitCode": "CMT"
                },
                "height": {
                    "@type": "QuantitativeValue",
                    "value": 59,
                    "unitCode": "CMT"
                },
                "image": "https://suzannechristophe.fr/img/epicerie-auvent.webp",
                "description": "Date : début XXe.",
                "copyrightHolder": {
                    "@id": "https://suzannechristophe.fr/#collection"
                },
                "owner": {
                    "@id": "https://suzannechristophe.fr/#collection"
                }
            },
            {
                "@type": "VisualArtwork",
                "@id": "https://suzannechristophe.fr/#oeuvre-tour-reflet",
                "name": "Tour crénelée au loin",
                "creator": {
                    "@id": "https://suzannechristophe.fr/#suzanne"
                },
                "artform": "Aquarelle",
                "artMedium": "Aquarelle sur papier",
                "artworkSurface": "Papier",
                "width": {
                    "@type": "QuantitativeValue",
                    "value": 57,
                    "unitCode": "CMT"
                },
                "height": {
                    "@type": "QuantitativeValue",
                    "value": 38,
                    "unitCode": "CMT"
                },
                "image": "https://suzannechristophe.fr/img/tour-reflet.webp",
                "locationCreated": {
                    "@type": "Place",
                    "name": "Tour Philippe-le-Bel, Villeneuve-lès-Avignon (Gard)"
                },
                "description": "Date : début XXe. Un « personnage mystérieux » semble venir depuis l’arbre à gauche.",
                "copyrightHolder": {
                    "@id": "https://suzannechristophe.fr/#collection"
                },
                "owner": {
                    "@id": "https://suzannechristophe.fr/#collection"
                }
            },
            {
                "@type": "VisualArtwork",
                "@id": "https://suzannechristophe.fr/#oeuvre-place-du-tertre-montmartre",
                "name": "Place du Tertre a Montmartre",
                "creator": {
                    "@id": "https://suzannechristophe.fr/#suzanne"
                },
                "artform": "Aquarelle",
                "dateCreated": "1944",
                "artMedium": "Aquarelle sur papier",
                "artworkSurface": "Papier",
                "width": {
                    "@type": "QuantitativeValue",
                    "value": 38,
                    "unitCode": "CMT"
                },
                "height": {
                    "@type": "QuantitativeValue",
                    "value": 58,
                    "unitCode": "CMT"
                },
                "image": "https://suzannechristophe.fr/img/place-du-tertre-montmartre.webp",
                "locationCreated": {
                    "@type": "Place",
                    "name": "Paris (18e arrondissement)"
                },
                "description": "Cachet de la Société des Artistes Français.",
                "copyrightHolder": {
                    "@id": "https://suzannechristophe.fr/#collection"
                },
                "owner": {
                    "@id": "https://suzannechristophe.fr/#collection"
                }
            },
            {
                "@type": "VisualArtwork",
                "@id": "https://suzannechristophe.fr/#oeuvre-chateau-carrouges",
                "name": "Château de Carrouges",
                "creator": {
                    "@id": "https://suzannechristophe.fr/#suzanne"
                },
                "artform": "Aquarelle",
                "artMedium": "Aquarelle sur papier",
                "artworkSurface": "Papier",
                "width": {
                    "@type": "QuantitativeValue",
                    "value": 54.5,
                    "unitCode": "CMT"
                },
                "height": {
                    "@type": "QuantitativeValue",
                    "value": 38.5,
                    "unitCode": "CMT"
                },
                "image": "https://suzannechristophe.fr/img/chateau-carrouges.webp",
                "locationCreated": {
                    "@type": "Place",
                    "name": "Carrouges (Orne, Normandie)"
                },
                "description": "Date : début XXe. Exp. au Salon des Artistes Français 1939 (cat. 642).",
                "copyrightHolder": {
                    "@id": "https://suzannechristophe.fr/#collection"
                },
                "owner": {
                    "@id": "https://suzannechristophe.fr/#collection"
                }
            },
            {
                "@type": "VisualArtwork",
                "@id": "https://suzannechristophe.fr/#oeuvre-ane-dame-promenade",
                "name": "Route en Provence",
                "creator": {
                    "@id": "https://suzannechristophe.fr/#suzanne"
                },
                "artform": "Aquarelle",
                "artMedium": "Aquarelle sur papier",
                "artworkSurface": "Papier",
                "width": {
                    "@type": "QuantitativeValue",
                    "value": 55.5,
                    "unitCode": "CMT"
                },
                "height": {
                    "@type": "QuantitativeValue",
                    "value": 38.5,
                    "unitCode": "CMT"
                },
                "image": "https://suzannechristophe.fr/img/ane-dame-promenade.webp",
                "locationCreated": {
                    "@type": "Place",
                    "name": "Les Angles (Gard)"
                },
                "description": "Date : début XXe. La dame et son âne. Avec Mr Louis A. MONTAGNE.",
                "copyrightHolder": {
                    "@id": "https://suzannechristophe.fr/#collection"
                },
                "owner": {
                    "@id": "https://suzannechristophe.fr/#collection"
                }
            },
            {
                "@type": "VisualArtwork",
                "@id": "https://suzannechristophe.fr/#oeuvre-seine-pont-neuf-automne",
                "name": "Automne sur la Seine, Pont-Neuf",
                "creator": {
                    "@id": "https://suzannechristophe.fr/#suzanne"
                },
                "artform": "Aquarelle",
                "artMedium": "Aquarelle sur papier",
                "artworkSurface": "Papier",
                "width": {
                    "@type": "QuantitativeValue",
                    "value": 55.5,
                    "unitCode": "CMT"
                },
                "height": {
                    "@type": "QuantitativeValue",
                    "value": 74.5,
                    "unitCode": "CMT"
                },
                "image": "https://suzannechristophe.fr/img/seine-pont-neuf-automne.webp",
                "locationCreated": {
                    "@type": "Place",
                    "name": "Paris (1er arrondissement)"
                },
                "description": "Date : début XXe.",
                "copyrightHolder": {
                    "@id": "https://suzannechristophe.fr/#collection"
                },
                "owner": {
                    "@id": "https://suzannechristophe.fr/#collection"
                }
            },
            {
                "@type": "VisualArtwork",
                "@id": "https://suzannechristophe.fr/#oeuvre-anemones-vase-cristal-miroir",
                "name": "Anémones",
                "creator": {
                    "@id": "https://suzannechristophe.fr/#suzanne"
                },
                "artform": "Aquarelle",
                "artMedium": "Aquarelle sur papier",
                "artworkSurface": "Papier",
                "width": {
                    "@type": "QuantitativeValue",
                    "value": 67.5,
                    "unitCode": "CMT"
                },
                "height": {
                    "@type": "QuantitativeValue",
                    "value": 56,
                    "unitCode": "CMT"
                },
                "image": "https://suzannechristophe.fr/img/anemones-vase-cristal-miroir.webp",
                "description": "Date : début XXe. Exposition au \"Salon de l'Union des Femmes Peintres et Sculpteurs\" en exempté.",
                "copyrightHolder": {
                    "@id": "https://suzannechristophe.fr/#collection"
                },
                "owner": {
                    "@id": "https://suzannechristophe.fr/#collection"
                }
            },
            {
                "@type": "VisualArtwork",
                "@id": "https://suzannechristophe.fr/#oeuvre-paris-quartier-trinite-saint-lazare",
                "name": "Quartier de la Trinité et Saint-Lazare",
                "creator": {
                    "@id": "https://suzannechristophe.fr/#suzanne"
                },
                "artform": "Aquarelle",
                "artMedium": "Aquarelle sur papier",
                "artworkSurface": "Papier",
                "width": {
                    "@type": "QuantitativeValue",
                    "value": 55.5,
                    "unitCode": "CMT"
                },
                "height": {
                    "@type": "QuantitativeValue",
                    "value": 38,
                    "unitCode": "CMT"
                },
                "image": "https://suzannechristophe.fr/img/paris-quartier-trinite-saint-lazare.webp",
                "locationCreated": {
                    "@type": "Place",
                    "name": "Paris (9e arrondissement)"
                },
                "description": "Date : début XXe.",
                "copyrightHolder": {
                    "@id": "https://suzannechristophe.fr/#collection"
                },
                "owner": {
                    "@id": "https://suzannechristophe.fr/#collection"
                }
            },
            {
                "@type": "VisualArtwork",
                "@id": "https://suzannechristophe.fr/#oeuvre-cloitre-saint-jean-chartreuse",
                "name": "La Rotonde de la fontaine Saint-Jean",
                "creator": {
                    "@id": "https://suzannechristophe.fr/#suzanne"
                },
                "artform": "Aquarelle",
                "artMedium": "Aquarelle sur papier",
                "artworkSurface": "Papier",
                "width": {
                    "@type": "QuantitativeValue",
                    "value": 38.5,
                    "unitCode": "CMT"
                },
                "height": {
                    "@type": "QuantitativeValue",
                    "value": 47,
                    "unitCode": "CMT"
                },
                "image": "https://suzannechristophe.fr/img/cloitre-saint-jean-chartreuse.webp",
                "locationCreated": {
                    "@type": "Place",
                    "name": "Chartreuse de Villeneuve-lès-Avignon (Gard)"
                },
                "description": "Date : début XXe.",
                "copyrightHolder": {
                    "@id": "https://suzannechristophe.fr/#collection"
                },
                "owner": {
                    "@id": "https://suzannechristophe.fr/#collection"
                }
            },
            {
                "@type": "VisualArtwork",
                "@id": "https://suzannechristophe.fr/#oeuvre-port-dinan",
                "name": "Le Port de Dinan",
                "creator": {
                    "@id": "https://suzannechristophe.fr/#suzanne"
                },
                "artform": "Aquarelle",
                "artMedium": "Aquarelle sur papier",
                "artworkSurface": "Papier",
                "width": {
                    "@type": "QuantitativeValue",
                    "value": 34.5,
                    "unitCode": "CMT"
                },
                "height": {
                    "@type": "QuantitativeValue",
                    "value": 28,
                    "unitCode": "CMT"
                },
                "image": "https://suzannechristophe.fr/img/port-dinan.webp",
                "locationCreated": {
                    "@type": "Place",
                    "name": "Port de Dinan sur la Rance (Côtes-d'Armor, Bretagne)"
                },
                "description": "Date : début XXe.",
                "copyrightHolder": {
                    "@id": "https://suzannechristophe.fr/#collection"
                },
                "owner": {
                    "@id": "https://suzannechristophe.fr/#collection"
                }
            },
            {
                "@type": "VisualArtwork",
                "@id": "https://suzannechristophe.fr/#oeuvre-douves-carrouges",
                "name": "Les jardins du château de Carrouges",
                "creator": {
                    "@id": "https://suzannechristophe.fr/#suzanne"
                },
                "artform": "Aquarelle",
                "artMedium": "Aquarelle sur papier",
                "artworkSurface": "Papier",
                "width": {
                    "@type": "QuantitativeValue",
                    "value": 61,
                    "unitCode": "CMT"
                },
                "height": {
                    "@type": "QuantitativeValue",
                    "value": 46,
                    "unitCode": "CMT"
                },
                "image": "https://suzannechristophe.fr/img/douves-carrouges.webp",
                "locationCreated": {
                    "@type": "Place",
                    "name": "Carrouges (Orne, Normandie)"
                },
                "description": "Date : début XXe.",
                "copyrightHolder": {
                    "@id": "https://suzannechristophe.fr/#collection"
                },
                "owner": {
                    "@id": "https://suzannechristophe.fr/#collection"
                }
            },
            {
                "@type": "VisualArtwork",
                "@id": "https://suzannechristophe.fr/#oeuvre-azalees-vase-bleu-1",
                "name": "Azalées au vase bleu 1",
                "creator": {
                    "@id": "https://suzannechristophe.fr/#suzanne"
                },
                "artform": "Aquarelle",
                "artMedium": "Aquarelle sur papier",
                "artworkSurface": "Papier",
                "width": {
                    "@type": "QuantitativeValue",
                    "value": 11.6,
                    "unitCode": "CMT"
                },
                "height": {
                    "@type": "QuantitativeValue",
                    "value": 8.6,
                    "unitCode": "CMT"
                },
                "image": "https://suzannechristophe.fr/img/azalees-vase-bleu-1.webp",
                "description": "Date : début XXe. Médaillon aquarellé.",
                "copyrightHolder": {
                    "@id": "https://suzannechristophe.fr/#collection"
                },
                "owner": {
                    "@id": "https://suzannechristophe.fr/#collection"
                }
            },
            {
                "@type": "VisualArtwork",
                "@id": "https://suzannechristophe.fr/#oeuvre-eglise-villefranche",
                "name": "Rue de l'église",
                "creator": {
                    "@id": "https://suzannechristophe.fr/#suzanne"
                },
                "artform": "Aquarelle",
                "artMedium": "Aquarelle sur papier",
                "artworkSurface": "Papier",
                "width": {
                    "@type": "QuantitativeValue",
                    "value": 73.3,
                    "unitCode": "CMT"
                },
                "height": {
                    "@type": "QuantitativeValue",
                    "value": 44.6,
                    "unitCode": "CMT"
                },
                "image": "https://suzannechristophe.fr/img/eglise-villefranche.webp",
                "locationCreated": {
                    "@type": "Place",
                    "name": "Villefranche-sur-Mer (Alpes-Maritimes)"
                },
                "description": "Date : début XXe.",
                "copyrightHolder": {
                    "@id": "https://suzannechristophe.fr/#collection"
                },
                "owner": {
                    "@id": "https://suzannechristophe.fr/#collection"
                }
            },
            {
                "@type": "VisualArtwork",
                "@id": "https://suzannechristophe.fr/#oeuvre-bouquet-anemones",
                "name": "Bouquet d'anémones",
                "creator": {
                    "@id": "https://suzannechristophe.fr/#suzanne"
                },
                "artform": "Aquarelle",
                "artMedium": "Aquarelle sur papier",
                "artworkSurface": "Papier",
                "width": {
                    "@type": "QuantitativeValue",
                    "value": 37,
                    "unitCode": "CMT"
                },
                "height": {
                    "@type": "QuantitativeValue",
                    "value": 27,
                    "unitCode": "CMT"
                },
                "image": "https://suzannechristophe.fr/img/bouquet-anemones.webp",
                "description": "Date : début XXe. Vente au enchères Drouot du 23/04/2020 (Lot 238). Collection privée inconnue."
            },
            {
                "@type": "VisualArtwork",
                "@id": "https://suzannechristophe.fr/#oeuvre-marche-fleurs-quai-corse",
                "name": "Marché aux fleurs dans le brouillard",
                "creator": {
                    "@id": "https://suzannechristophe.fr/#suzanne"
                },
                "artform": "Aquarelle",
                "artMedium": "Aquarelle sur papier",
                "artworkSurface": "Papier",
                "width": {
                    "@type": "QuantitativeValue",
                    "value": 39,
                    "unitCode": "CMT"
                },
                "height": {
                    "@type": "QuantitativeValue",
                    "value": 55,
                    "unitCode": "CMT"
                },
                "image": "https://suzannechristophe.fr/img/marche-fleurs-quai-corse.webp",
                "locationCreated": {
                    "@type": "Place",
                    "name": "Paris (Marché aux fleurs de la Cité)"
                },
                "description": "Date : début XXe.",
                "copyrightHolder": {
                    "@id": "https://suzannechristophe.fr/#collection"
                },
                "owner": {
                    "@id": "https://suzannechristophe.fr/#collection"
                }
            },
            {
                "@type": "VisualArtwork",
                "@id": "https://suzannechristophe.fr/#oeuvre-interieur-saint-merri-autel-vierge",
                "name": "Autel de la Vierge (Église Saint-Merri)",
                "creator": {
                    "@id": "https://suzannechristophe.fr/#suzanne"
                },
                "artform": "Aquarelle",
                "artMedium": "Aquarelle sur papier",
                "artworkSurface": "Papier",
                "width": {
                    "@type": "QuantitativeValue",
                    "value": 57.5,
                    "unitCode": "CMT"
                },
                "height": {
                    "@type": "QuantitativeValue",
                    "value": 38,
                    "unitCode": "CMT"
                },
                "image": "https://suzannechristophe.fr/img/interieur-saint-merri-autel-vierge.webp",
                "locationCreated": {
                    "@type": "Place",
                    "name": "Paris (4e arrondissement)"
                },
                "description": "Date : début XXe. Exp. au Salon des Artistes Français 1939 (cat. 641).",
                "copyrightHolder": {
                    "@id": "https://suzannechristophe.fr/#collection"
                },
                "owner": {
                    "@id": "https://suzannechristophe.fr/#collection"
                }
            },
            {
                "@type": "VisualArtwork",
                "@id": "https://suzannechristophe.fr/#oeuvre-azalees-vase-bleu-2",
                "name": "Azalées au vase bleu 2",
                "creator": {
                    "@id": "https://suzannechristophe.fr/#suzanne"
                },
                "artform": "Aquarelle",
                "artMedium": "Aquarelle sur papier",
                "artworkSurface": "Papier",
                "width": {
                    "@type": "QuantitativeValue",
                    "value": 11.4,
                    "unitCode": "CMT"
                },
                "height": {
                    "@type": "QuantitativeValue",
                    "value": 8.9,
                    "unitCode": "CMT"
                },
                "image": "https://suzannechristophe.fr/img/azalees-vase-bleu-2.webp",
                "description": "Date : début XXe. Médaillon aquarellé.",
                "copyrightHolder": {
                    "@id": "https://suzannechristophe.fr/#collection"
                },
                "owner": {
                    "@id": "https://suzannechristophe.fr/#collection"
                }
            }
        ]
    }
    </script>
    <!-- OEUVRES-JSONLD:FIN -->

    <!-- Open Graph / Rich snippets : image choisie par le bloc PHP du debut de page -->
    <meta property="og:title" content="Suzanne CHRISTOPHE : Aquarelles 1900-1956">
    <meta property="og:description" content="Aquarelliste Française sociétaire des Artistes Français (mention honorable 1939) et participante aux JO d&rsquo;art 1932 : fleurs, paysages. Collection privée.">
    <meta property="og:image" content="<?php echo partageEchapper($partage['url']); ?>">
    <meta property="og:image:type" content="<?php echo partageEchapper($partage['type']); ?>">
    <meta property="og:image:width" content="<?php echo partageEchapper($partage['width']); ?>">
    <meta property="og:image:height" content="<?php echo partageEchapper($partage['height']); ?>">
    <meta property="og:image:alt" content="<?php echo partageEchapper($partage['alt']); ?>">
    <meta property="og:url" content="https://suzannechristophe.fr">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="fr_FR">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Suzanne CHRISTOPHE, aquarelliste (1900-1956)">
    <meta name="twitter:description" content="Sociétaire des Artistes Français (mention 1939) et participante JO d&rsquo;art 1932. Découvrez ses aquarelles de fleurs et paysages">
    <meta name="twitter:image" content="<?php echo partageEchapper($partage['url']); ?>">
    <meta name="twitter:image:alt" content="<?php echo partageEchapper($partage['alt']); ?>">

    <!-- Prechargement des polices WOFF2 locales pour afficher le texte plus vite avec la bonne police -->
    <!-- crossorigin est necessaire meme en local : le navigateur telecharge toujours les polices en mode CORS -->
    <link rel="preload" href="fonts/Cormorant-Regular.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="fonts/CrimsonText-Regular.woff2" as="font" type="font/woff2" crossorigin>

    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="img/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="img/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="img/favicon/favicon-16x16.png">
    <link rel="manifest" href="img/favicon/site.webmanifest">

    <!-- Changer la version a chaque modification de style.css pour que les visiteurs rechargent le fichier -->
    <link rel="stylesheet" href="style.css?v=20270101-3">

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-ZMLFVER3DL"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-ZMLFVER3DL');
    </script>
</head>
<body>
    <header>
        <h1>Suzanne CHRISTOPHE</h1>
        <p class="subtitle">1900-1956&emsp;|&emsp;Aquarelliste&emsp;|&emsp;Sociétaire des Artistes Français (1931-45, mention 1939)&emsp;|&emsp;Jeux Olympiques d&rsquo;art Los Angeles 1932</p>
    </header>

    <!-- Section Bio / Histoire : le navigateur ouvre et ferme details sans JavaScript -->
    <!-- Ancre #suzanne : le lien https://suzannechristophe.fr/#suzanne arrive ici et le JavaScript deplie la biographie -->
    <section class="bio-section" id="suzanne">
        <h2 class="sr-only">À propos de Suzanne CHRISTOPHE</h2>
        <details class="bio-details">
        <summary class="bio-toggle-wrapper">
            <span class="bio-toggle">
                À propos de Suzanne CHRISTOPHE et de ce site <span class="arrow" aria-hidden="true">&#9660;</span>
            </span>
        </summary>
        <div class="bio-content">
            <div class="bio-text">
                <p><a href="https://fr.wikipedia.org/wiki/Suzanne_Christophe" target="_blank" title="Page Wikipédia de Suzanne CHRISTOPHE" class="bio-link-badge">Suzanne Renée CHRISTOPHE (1900-1956)</a> est née le 15 juillet 1900 à Yerres (Essonne), dans une famille bourgeoise Parisienne. Fille d'Eugène CHRISTOPHE, pharmacien, et de Marthe BARBE, elle grandit entre Paris et la Normandie, où elle passe une partie de son enfance à Carrouges (Orne). <a href="https://gw.geneanet.org/casio_w?lang=fr&n=christophe&nz=charreyre+lesage&oc=0&p=suzanne+renee&pz=ambre+alfreda+anne&type=fiche" target="_blank" title="Fiche généalogique détaillée de Suzanne Renée CHRISTOPHE sur Geneanet" class="bio-link-badge">Fiche généalogique</a></p>
                <p>Aquarelliste talentueuse, elle participe aux concours d&rsquo;art des <a href="https://www.olympedia.org/athletes/920111" target="_blank" title="Page Olympedia de Suzanne CHRISTOPHE" class="bio-link-badge">Jeux Olympiques de Los Angeles en 1932</a> (catégorie peinture, dessins et aquarelles), où elle représente la Belgique (un fait rare pour une artiste Française de l&rsquo;époque).</p>
                <p>Sociétaire de la Société des Artistes Français depuis 1931 (expositions au Salon de 1927 à 1945, mention honorable 1939), <a href="https://www.oxfordartonline.com/benezit/display/10.1093/benz/9780199773787.001.0001/acref-9780199773787-e-00038030" target="_blank" title="Notice Bénézit de Suzanne CHRISTOPHE" class="bio-link-badge">mentionnée dans le Bénézit</a>, elle était élève de Mlles Zabeth (<a href="https://fr.wikipedia.org/wiki/%C3%89lisabeth_Zabeth" target="_blank" title="Page Wikipédia d'Élisabeth DUPUY (Zabeth)" class="bio-link-badge">Élisabeth DUPUY</a>) et <a href="https://fr.wikipedia.org/wiki/Louise_Stella-Samson" target="_blank" title="Page Wikipédia de Louise STELLA-SAMSON" class="bio-link-badge">Louise STELLA-SAMSON</a>, ainsi que de Mr <a href="https://fr.wikipedia.org/wiki/Louis_Agricol_Montagn%C3%A9" target="_blank" title="Page Wikipédia de Louis Agricol MONTAGNE" class="bio-link-badge">Louis Agricol MONTAGNE</a>.</p>
                <p>Elle peint principalement des bouquets de fleurs, des paysages normands, provençaux et Parisiens, avec une touche légère et lumineuse. Ce site rassemble les oeuvres conservées principalement dans la collection familiale CHARREYRE (je suis le petit-fils de sa soeur Geneviève).</p>
                <p>Si vous possédez une oeuvre de Suzanne ou des informations complémentaires (par exemple, une aquarelle passée en vente chez Drouot comme ce <a href="https://www.gazette-drouot.com/lots/12447368-suzanne-christophe-xix-xx-----" target="_blank" title="Vente Drouot - Bouquet d&rsquo;anémones par Suzanne CHRISTOPHE" class="bio-link-badge">Bouquet d&rsquo;anémones</a>), n&rsquo;hésitez pas à me contacter via <a href="https://mathieu.charreyre.net" title="Carte de visite de Mathieu CHARREYRE" target="_blank" class="bio-link-badge">ma carte de visite</a> : chaque découverte enrichit sa mémoire.</p>
                <!-- Annee courante ajoutee par PHP, visible meme sans JavaScript -->
                <p>Mathieu CHARREYRE, <?php echo date("Y"); ?></p>
            </div>
            <img src="img/Suzanne_peint.webp" alt="Suzanne CHRISTOPHE en train de peindre" title="Suzanne CHRISTOPHE en train de peindre" class="bio-photo" width="1080" height="1689" loading="lazy" decoding="async">
        </div>
        </details>
    </section>

    <!-- Ancre #collection : meme nom que l identifiant de la collection dans les donnees structurees (ancien nom : #gallery) -->
    <main class="gallery" id="collection">
        <h2 class="sr-only">Galerie des oeuvres</h2>
        <!-- Ne pas modifier ce bloc a la main : il est regenere depuis data/toiles.txt par -_Off-line/outils/generer-galerie.py -->
        <!-- GALERIE:DEBUT -->
            <figure class="item">
                <a href="img/azalees-faience.webp" class="thumb"><img src="img/thumbs/azalees-faience.webp" alt="Azalées en faïence, par Suzanne CHRISTOPHE : aquarelle sur papier, début XXe" title="Azalées en faïence, par Suzanne CHRISTOPHE : aquarelle sur papier, début XXe" width="600" height="872" class="thumb" loading="lazy" decoding="async"></a>
                    <div class="caption">
                        <h3>Azalées en faïence</h3>
                        <p>début XXe, Aquarelle sur papier<br>72,5x50,5 cm, Collection privée CHARREYRE</p>
                        <p class="note">Le cache-pot réel existe toujours</p>
                    </div>
            </figure>
            <figure class="item">
                <a href="img/ruelle-ombre.webp" class="thumb"><img src="img/thumbs/ruelle-ombre.webp" alt="Ruelle ombragée, par Suzanne CHRISTOPHE : aquarelle sur papier, début XXe" title="Ruelle ombragée, par Suzanne CHRISTOPHE : aquarelle sur papier, début XXe" width="600" height="894" class="thumb" loading="lazy" decoding="async"></a>
                    <div class="caption">
                        <h3>Ruelle ombragée</h3>
                        <p>début XXe, Aquarelle sur papier<br>57x38,5 cm, Collection privée CHARREYRE</p>
                    </div>
            </figure>
            <figure class="item">
                <a href="img/interieur-eglise.webp" class="thumb"><img src="img/thumbs/interieur-eglise.webp" alt="Intérieur d&rsquo;église, par Suzanne CHRISTOPHE : aquarelle sur papier, début XXe" title="Intérieur d&rsquo;église, par Suzanne CHRISTOPHE : aquarelle sur papier, début XXe" width="600" height="794" class="thumb" loading="lazy" decoding="async"></a>
                    <div class="caption">
                        <h3>Intérieur d&rsquo;église</h3>
                        <p>début XXe, Aquarelle sur papier<br>39x29 cm, Collection privée CHARREYRE</p>
                    </div>
            </figure>
            <figure class="item">
                <a href="img/barques-echouees.webp" class="thumb"><img src="img/thumbs/barques-echouees.webp" alt="Barques au fil de l&rsquo;eau, par Suzanne CHRISTOPHE : aquarelle sur papier, début XXe" title="Barques au fil de l&rsquo;eau, par Suzanne CHRISTOPHE : aquarelle sur papier, début XXe" width="600" height="812" class="thumb" loading="lazy" decoding="async"></a>
                    <div class="caption">
                        <h3>Barques au fil de l&rsquo;eau</h3>
                        <p>début XXe, Aquarelle sur papier<br>38x28 cm, Collection privée CHARREYRE</p>
                    </div>
            </figure>
            <figure class="item">
                <a href="img/epicerie-auvent.webp" class="thumb"><img src="img/thumbs/epicerie-auvent.webp" alt="Épicerie de village, par Suzanne CHRISTOPHE : aquarelle sur papier, début XXe" title="Épicerie de village, par Suzanne CHRISTOPHE : aquarelle sur papier, début XXe" width="600" height="800" class="thumb" loading="lazy" decoding="async"></a>
                    <div class="caption">
                        <h3>Épicerie de village</h3>
                        <p>début XXe, Aquarelle sur papier<br>77x59 cm, Collection privée CHARREYRE</p>
                    </div>
            </figure>
            <figure class="item">
                <a href="img/tour-reflet.webp" class="thumb"><img src="img/thumbs/tour-reflet.webp" alt="Tour crénelée au loin, par Suzanne CHRISTOPHE : Tour Philippe-le-Bel, Villeneuve-lès-Avignon (Gard), aquarelle sur papier, début XXe" title="Tour crénelée au loin, par Suzanne CHRISTOPHE : Tour Philippe-le-Bel, Villeneuve-lès-Avignon (Gard), aquarelle sur papier, début XXe" width="600" height="896" class="thumb" loading="lazy" decoding="async"></a>
                    <div class="caption">
                        <h3>Tour crénelée au loin</h3>
                        <p class="location">Tour Philippe-le-Bel, Villeneuve-lès-Avignon (Gard)</p>
                        <p>début XXe, Aquarelle sur papier<br>57x38 cm, Collection privée CHARREYRE</p>
                        <p class="note">Un &laquo; personnage mystérieux &raquo; semble venir depuis l&rsquo;arbre à gauche</p>
                    </div>
            </figure>
            <figure class="item">
                <a href="img/place-du-tertre-montmartre.webp" class="thumb"><img src="img/thumbs/place-du-tertre-montmartre.webp" alt="Place du Tertre a Montmartre, par Suzanne CHRISTOPHE : Paris (18e arrondissement), aquarelle sur papier, 1944" title="Place du Tertre a Montmartre, par Suzanne CHRISTOPHE : Paris (18e arrondissement), aquarelle sur papier, 1944" width="600" height="379" class="thumb" loading="lazy" decoding="async"></a>
                    <div class="caption">
                        <h3>Place du Tertre a Montmartre</h3>
                        <p class="location">Paris (18e arrondissement)</p>
                        <p>1944, Aquarelle sur papier<br>38x58 cm, Collection privée CHARREYRE</p>
                        <p class="note">Cachet de la Société des Artistes Français</p>
                    </div>
            </figure>
            <figure class="item">
                <a href="img/chateau-carrouges.webp" class="thumb"><img src="img/thumbs/chateau-carrouges.webp" alt="Château de Carrouges, par Suzanne CHRISTOPHE : Carrouges (Orne, Normandie), aquarelle sur papier, début XXe" title="Château de Carrouges, par Suzanne CHRISTOPHE : Carrouges (Orne, Normandie), aquarelle sur papier, début XXe" width="600" height="858" class="thumb" loading="lazy" decoding="async"></a>
                    <div class="caption">
                        <h3>Château de Carrouges</h3>
                        <p class="location">Carrouges (Orne, Normandie)</p>
                        <p>début XXe, Aquarelle sur papier<br>54,5x38,5 cm, Collection privée CHARREYRE</p>
                        <p class="note">Exp. au Salon des Artistes Français 1939 (cat. 642)</p>
                    </div>
            </figure>
            <figure class="item">
                <a href="img/ane-dame-promenade.webp" class="thumb"><img src="img/thumbs/ane-dame-promenade.webp" alt="Route en Provence, par Suzanne CHRISTOPHE : Les Angles (Gard), aquarelle sur papier, début XXe" title="Route en Provence, par Suzanne CHRISTOPHE : Les Angles (Gard), aquarelle sur papier, début XXe" width="600" height="869" class="thumb" loading="lazy" decoding="async"></a>
                    <div class="caption">
                        <h3>Route en Provence</h3>
                        <p class="location">Les Angles (Gard)</p>
                        <p>début XXe, Aquarelle sur papier<br>55,5x38,5 cm, Collection privée CHARREYRE</p>
                        <p class="note">La dame et son âne. Avec Mr Louis A. MONTAGNE</p>
                    </div>
            </figure>
            <figure class="item">
                <a href="img/seine-pont-neuf-automne.webp" class="thumb"><img src="img/thumbs/seine-pont-neuf-automne.webp" alt="Automne sur la Seine, Pont-Neuf, par Suzanne CHRISTOPHE : Paris (1er arrondissement), aquarelle sur papier, début XXe" title="Automne sur la Seine, Pont-Neuf, par Suzanne CHRISTOPHE : Paris (1er arrondissement), aquarelle sur papier, début XXe" width="600" height="441" class="thumb" loading="lazy" decoding="async"></a>
                    <div class="caption">
                        <h3>Automne sur la Seine, Pont-Neuf</h3>
                        <p class="location">Paris (1er arrondissement)</p>
                        <p>début XXe, Aquarelle sur papier<br>55,5x74,5 cm, Collection privée CHARREYRE</p>
                    </div>
            </figure>
            <figure class="item">
                <a href="img/anemones-vase-cristal-miroir.webp" class="thumb"><img src="img/thumbs/anemones-vase-cristal-miroir.webp" alt="Anémones, par Suzanne CHRISTOPHE : aquarelle sur papier, début XXe" title="Anémones, par Suzanne CHRISTOPHE : aquarelle sur papier, début XXe" width="600" height="727" class="thumb" loading="lazy" decoding="async"></a>
                    <div class="caption">
                        <h3>Anémones</h3>
                        <p>début XXe, Aquarelle sur papier<br>67,5x56 cm, Collection privée CHARREYRE</p>
                        <p class="note">Exposition au &quot;Salon de l&#x27;Union des Femmes Peintres et Sculpteurs&quot; en exempté</p>
                    </div>
            </figure>
            <figure class="item">
                <a href="img/paris-quartier-trinite-saint-lazare.webp" class="thumb"><img src="img/thumbs/paris-quartier-trinite-saint-lazare.webp" alt="Quartier de la Trinité et Saint-Lazare, par Suzanne CHRISTOPHE : Paris (9e arrondissement), aquarelle sur papier, début XXe" title="Quartier de la Trinité et Saint-Lazare, par Suzanne CHRISTOPHE : Paris (9e arrondissement), aquarelle sur papier, début XXe" width="600" height="885" class="thumb" loading="lazy" decoding="async"></a>
                    <div class="caption">
                        <h3>Quartier de la Trinité et Saint-Lazare</h3>
                        <p class="location">Paris (9e arrondissement)</p>
                        <p>début XXe, Aquarelle sur papier<br>55,5x38 cm, Collection privée CHARREYRE</p>
                    </div>
            </figure>
            <figure class="item">
                <a href="img/cloitre-saint-jean-chartreuse.webp" class="thumb"><img src="img/thumbs/cloitre-saint-jean-chartreuse.webp" alt="La Rotonde de la fontaine Saint-Jean, par Suzanne CHRISTOPHE : Chartreuse de Villeneuve-lès-Avignon (Gard), aquarelle sur papier, début XXe" title="La Rotonde de la fontaine Saint-Jean, par Suzanne CHRISTOPHE : Chartreuse de Villeneuve-lès-Avignon (Gard), aquarelle sur papier, début XXe" width="600" height="485" class="thumb" loading="lazy" decoding="async"></a>
                    <div class="caption">
                        <h3>La Rotonde de la fontaine Saint-Jean</h3>
                        <p class="location">Chartreuse de Villeneuve-lès-Avignon (Gard)</p>
                        <p>début XXe, Aquarelle sur papier<br>38,5x47 cm, Collection privée CHARREYRE</p>
                    </div>
            </figure>
            <figure class="item">
                <a href="img/port-dinan.webp" class="thumb"><img src="img/thumbs/port-dinan.webp" alt="Le Port de Dinan, par Suzanne CHRISTOPHE : Port de Dinan sur la Rance (Côtes-d&#x27;Armor, Bretagne), aquarelle sur papier, début XXe" title="Le Port de Dinan, par Suzanne CHRISTOPHE : Port de Dinan sur la Rance (Côtes-d&#x27;Armor, Bretagne), aquarelle sur papier, début XXe" width="600" height="758" class="thumb" loading="lazy" decoding="async"></a>
                    <div class="caption">
                        <h3>Le Port de Dinan</h3>
                        <p class="location">Port de Dinan sur la Rance (Côtes-d&#x27;Armor, Bretagne)</p>
                        <p>début XXe, Aquarelle sur papier<br>34,5x28 cm, Collection privée CHARREYRE</p>
                    </div>
            </figure>
            <figure class="item">
                <a href="img/douves-carrouges.webp" class="thumb"><img src="img/thumbs/douves-carrouges.webp" alt="Les jardins du château de Carrouges, par Suzanne CHRISTOPHE : Carrouges (Orne, Normandie), aquarelle sur papier, début XXe" title="Les jardins du château de Carrouges, par Suzanne CHRISTOPHE : Carrouges (Orne, Normandie), aquarelle sur papier, début XXe" width="600" height="450" class="thumb" loading="lazy" decoding="async"></a>
                    <div class="caption">
                        <h3>Les jardins du château de Carrouges</h3>
                        <p class="location">Carrouges (Orne, Normandie)</p>
                        <p>début XXe, Aquarelle sur papier<br>61x46 cm, Collection privée CHARREYRE</p>
                    </div>
            </figure>
            <figure class="item">
                <a href="img/azalees-vase-bleu-1.webp" class="thumb"><img src="img/thumbs/azalees-vase-bleu-1.webp" alt="Azalées au vase bleu 1, par Suzanne CHRISTOPHE : aquarelle sur papier, début XXe" title="Azalées au vase bleu 1, par Suzanne CHRISTOPHE : aquarelle sur papier, début XXe" width="600" height="827" class="thumb oval" loading="lazy" decoding="async"></a>
                    <div class="caption">
                        <h3>Azalées au vase bleu 1</h3>
                        <p>début XXe, Aquarelle sur papier<br>11,6x8,6 cm, Collection privée CHARREYRE</p>
                        <p class="note">Médaillon aquarellé</p>
                    </div>
            </figure>
            <figure class="item">
                <a href="img/eglise-villefranche.webp" class="thumb"><img src="img/thumbs/eglise-villefranche.webp" alt="Rue de l&#x27;église, par Suzanne CHRISTOPHE : Villefranche-sur-Mer (Alpes-Maritimes), aquarelle sur papier, début XXe" title="Rue de l&#x27;église, par Suzanne CHRISTOPHE : Villefranche-sur-Mer (Alpes-Maritimes), aquarelle sur papier, début XXe" width="600" height="1001" class="thumb" loading="lazy" decoding="async"></a>
                    <div class="caption">
                        <h3>Rue de l&#x27;église</h3>
                        <p class="location">Villefranche-sur-Mer (Alpes-Maritimes)</p>
                        <p>début XXe, Aquarelle sur papier<br>73,3x44,6 cm, Collection privée CHARREYRE</p>
                    </div>
            </figure>
            <figure class="item">
                <a href="img/bouquet-anemones.webp" class="thumb"><img src="img/thumbs/bouquet-anemones.webp" alt="Bouquet d&#x27;anémones, par Suzanne CHRISTOPHE : aquarelle sur papier, début XXe" title="Bouquet d&#x27;anémones, par Suzanne CHRISTOPHE : aquarelle sur papier, début XXe" width="600" height="808" class="thumb" loading="lazy" decoding="async"></a>
                    <div class="caption">
                        <h3>Bouquet d&#x27;anémones</h3>
                        <p>début XXe, Aquarelle sur papier<br>37x27 cm, Collection privée inconnue</p>
                        <p class="note">Vente au enchères Drouot du 23/04/2020 (Lot 238)</p>
                    </div>
            </figure>
            <figure class="item">
                <a href="img/marche-fleurs-quai-corse.webp" class="thumb"><img src="img/thumbs/marche-fleurs-quai-corse.webp" alt="Marché aux fleurs dans le brouillard, par Suzanne CHRISTOPHE : Paris (Marché aux fleurs de la Cité), aquarelle sur papier, début XXe" title="Marché aux fleurs dans le brouillard, par Suzanne CHRISTOPHE : Paris (Marché aux fleurs de la Cité), aquarelle sur papier, début XXe" width="600" height="414" class="thumb" loading="lazy" decoding="async"></a>
                    <div class="caption">
                        <h3>Marché aux fleurs dans le brouillard</h3>
                        <p class="location">Paris (Marché aux fleurs de la Cité)</p>
                        <p>début XXe, Aquarelle sur papier<br>39x55 cm, Collection privée CHARREYRE</p>
                    </div>
            </figure>
            <figure class="item">
                <a href="img/interieur-saint-merri-autel-vierge.webp" class="thumb"><img src="img/thumbs/interieur-saint-merri-autel-vierge.webp" alt="Autel de la Vierge (Église Saint-Merri), par Suzanne CHRISTOPHE : Paris (4e arrondissement), aquarelle sur papier, début XXe" title="Autel de la Vierge (Église Saint-Merri), par Suzanne CHRISTOPHE : Paris (4e arrondissement), aquarelle sur papier, début XXe" width="600" height="911" class="thumb" loading="lazy" decoding="async"></a>
                    <div class="caption">
                        <h3>Autel de la Vierge (Église Saint-Merri)</h3>
                        <p class="location">Paris (4e arrondissement)</p>
                        <p>début XXe, Aquarelle sur papier<br>57,5x38 cm, Collection privée CHARREYRE</p>
                        <p class="note">Exp. au Salon des Artistes Français 1939 (cat. 641)</p>
                    </div>
            </figure>
            <figure class="item">
                <a href="img/azalees-vase-bleu-2.webp" class="thumb"><img src="img/thumbs/azalees-vase-bleu-2.webp" alt="Azalées au vase bleu 2, par Suzanne CHRISTOPHE : aquarelle sur papier, début XXe" title="Azalées au vase bleu 2, par Suzanne CHRISTOPHE : aquarelle sur papier, début XXe" width="600" height="767" class="thumb oval" loading="lazy" decoding="async"></a>
                    <div class="caption">
                        <h3>Azalées au vase bleu 2</h3>
                        <p>début XXe, Aquarelle sur papier<br>11,4x8,9 cm, Collection privée CHARREYRE</p>
                        <p class="note">Médaillon aquarellé</p>
                    </div>
            </figure>
<!-- GALERIE:FIN -->
    </main>

    <!-- Section Signatures -->
    <section class="gallery" id="signatures">
        <h2 class="sr-only">Exemples de signatures</h2>
        <!-- Ne pas modifier ce bloc a la main : il est regenere depuis data/signatures.txt par -_Off-line/outils/generer-galerie.py -->
        <!-- SIGNATURES:DEBUT -->
            <figure class="item">
                <a href="img/Signature_1.webp" class="thumb"><img src="img/Signature_1.webp" alt="Signature de Suzanne CHRISTOPHE sur l&rsquo;oeuvre &laquo; Ruelle ombragée &raquo;, paraphe au pinceau" title="Signature de Suzanne CHRISTOPHE sur l&rsquo;oeuvre &laquo; Ruelle ombragée &raquo;, paraphe au pinceau" width="1920" height="725" loading="lazy" decoding="async"></a>
                <div class="caption">
                    <h3>Signature Ruelle ombragée</h3>
                    <p><span class="missing">date inconnue</span></p>
                    <p class="note">Paraphe au pinceau</p>
                </div>
            </figure>
            <figure class="item">
                <a href="img/Signature_2.webp" class="thumb"><img src="img/Signature_2.webp" alt="Signature de Suzanne CHRISTOPHE sur l&rsquo;oeuvre &laquo; Tour crénelée au loin &raquo;, paraphe au pinceau" title="Signature de Suzanne CHRISTOPHE sur l&rsquo;oeuvre &laquo; Tour crénelée au loin &raquo;, paraphe au pinceau" width="1437" height="1080" loading="lazy" decoding="async"></a>
                <div class="caption">
                    <h3>Signature Tour crénelée au loin</h3>
                    <p><span class="missing">date inconnue</span></p>
                    <p class="note">Paraphe au pinceau</p>
                </div>
            </figure>
            <figure class="item">
                <a href="img/Signature_3.webp" class="thumb"><img src="img/Signature_3.webp" alt="Signature de Suzanne CHRISTOPHE sur l&rsquo;oeuvre &laquo; Place du Tertre a Montmartre &raquo;, paraphe au pinceau, 1944" title="Signature de Suzanne CHRISTOPHE sur l&rsquo;oeuvre &laquo; Place du Tertre a Montmartre &raquo;, paraphe au pinceau, 1944" width="1920" height="806" loading="lazy" decoding="async"></a>
                <div class="caption">
                    <h3>Signature Place du Tertre a Montmartre</h3>
                    <p>1944</p>
                    <p class="note">Paraphe au pinceau</p>
                </div>
            </figure>
            <figure class="item">
                <a href="img/Signature_4.webp" class="thumb"><img src="img/Signature_4.webp" alt="Signature de Suzanne CHRISTOPHE sur l&rsquo;oeuvre &laquo; Cour intérieure du château de Carrouges &raquo;, paraphe au pinceau" title="Signature de Suzanne CHRISTOPHE sur l&rsquo;oeuvre &laquo; Cour intérieure du château de Carrouges &raquo;, paraphe au pinceau" width="1920" height="613" loading="lazy" decoding="async"></a>
                <div class="caption">
                    <h3>Signature Cour intérieure du château de Carrouges</h3>
                    <p><span class="missing">date inconnue</span></p>
                    <p class="note">Paraphe au pinceau</p>
                </div>
            </figure>
            <figure class="item">
                <a href="img/Signature_5.webp" class="thumb"><img src="img/Signature_5.webp" alt="Signature de Suzanne CHRISTOPHE sur l&rsquo;oeuvre &laquo; Quartier de la Trinité &amp; Saint-Lazare &raquo;, paraphe au pinceau" title="Signature de Suzanne CHRISTOPHE sur l&rsquo;oeuvre &laquo; Quartier de la Trinité &amp; Saint-Lazare &raquo;, paraphe au pinceau" width="1375" height="500" loading="lazy" decoding="async"></a>
                <div class="caption">
                    <h3>Signature Quartier de la Trinité &amp; Saint-Lazare</h3>
                    <p><span class="missing">date inconnue</span></p>
                    <p class="note">Paraphe au pinceau</p>
                </div>
            </figure>
            <figure class="item">
                <a href="img/Signature_6.webp" class="thumb"><img src="img/Signature_6.webp" alt="Signature de Suzanne CHRISTOPHE sur l&rsquo;oeuvre &laquo; Le Port de Dinan &raquo;, paraphe au pinceau" title="Signature de Suzanne CHRISTOPHE sur l&rsquo;oeuvre &laquo; Le Port de Dinan &raquo;, paraphe au pinceau" width="1920" height="886" loading="lazy" decoding="async"></a>
                <div class="caption">
                    <h3>Signature Le Port de Dinan</h3>
                    <p><span class="missing">date inconnue</span></p>
                    <p class="note">Paraphe au pinceau</p>
                </div>
            </figure>
            <figure class="item">
                <a href="img/Signature_7.webp" class="thumb"><img src="img/Signature_7.webp" alt="Signature de Suzanne CHRISTOPHE sur l&rsquo;oeuvre &laquo; La Rotonde de la fontaine Saint-Jean &raquo;, paraphe au pinceau" title="Signature de Suzanne CHRISTOPHE sur l&rsquo;oeuvre &laquo; La Rotonde de la fontaine Saint-Jean &raquo;, paraphe au pinceau" width="1445" height="585" loading="lazy" decoding="async"></a>
                <div class="caption">
                    <h3>Signature La Rotonde de la fontaine Saint-Jean</h3>
                    <p><span class="missing">date inconnue</span></p>
                    <p class="note">Paraphe au pinceau</p>
                </div>
            </figure>
            <figure class="item">
                <a href="img/Signature_8.webp" class="thumb"><img src="img/Signature_8.webp" alt="Signature de Suzanne CHRISTOPHE sur l&rsquo;oeuvre &laquo; Les jardins du château de Carrouges &raquo;, paraphe au pinceau" title="Signature de Suzanne CHRISTOPHE sur l&rsquo;oeuvre &laquo; Les jardins du château de Carrouges &raquo;, paraphe au pinceau" width="1920" height="822" loading="lazy" decoding="async"></a>
                <div class="caption">
                    <h3>Signature Les jardins du château de Carrouges</h3>
                    <p><span class="missing">date inconnue</span></p>
                    <p class="note">Paraphe au pinceau</p>
                </div>
            </figure>
            <figure class="item">
                <a href="img/Signature_9.webp" class="thumb"><img src="img/Signature_9.webp" alt="Signature de Suzanne CHRISTOPHE sur l&rsquo;oeuvre &laquo; Rue de l&#x27;église &raquo;, paraphe au pinceau" title="Signature de Suzanne CHRISTOPHE sur l&rsquo;oeuvre &laquo; Rue de l&#x27;église &raquo;, paraphe au pinceau" width="1691" height="1080" loading="lazy" decoding="async"></a>
                <div class="caption">
                    <h3>Signature Rue de l&#x27;église</h3>
                    <p><span class="missing">date inconnue</span></p>
                    <p class="note">Paraphe au pinceau</p>
                </div>
            </figure>
<!-- SIGNATURES:FIN -->
    </section>

    <!-- Lightbox unique (element <dialog> natif) : remplie par le JavaScript a partir de la vignette cliquee -->
    <dialog class="lightbox" id="lightbox" aria-label="Image agrandie">
        <button type="button" class="close" aria-label="Fermer">&times;</button>
        <img class="big-img" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" alt="">
        <div class="caption"></div>
    </dialog>

    <!-- Footer : PHP ajoute automatiquement l annee courante au copyright -->
    <footer>
        <p>Collection privée famille CHARREYRE | &copy; <a href="https://mathieu.charreyre.net" target="_blank" title="Mathieu CHARREYRE">Mathieu CHARREYRE</a> <?php echo date("Y"); ?> | <samp><a href="https://suzannechristophe.fr" target="_top" title="Suzanne CHRISTOPHE, Peintre aquarelliste - 1900-1956">suzannechristophe.fr</a></samp></p>

        <!-- Liens sociaux : discrets et elegants -->
        <p class="social-links">
            <a href="https://www.instagram.com/suzanne_christophe/" target="_blank" title="Instagram de Suzanne CHRISTOPHE" class="social-icon-link">
                <img src="img/social/instagram.svg" alt="" class="social-icon"> Instagram
            </a>
            &nbsp;
            <a href="https://fr.pinterest.com/Suzanne_CHRISTOPHE/" target="_blank" title="Pinterest de Suzanne CHRISTOPHE" class="social-icon-link">
                <img src="img/social/pinterest.svg" alt="" class="social-icon"> Pinterest
            </a>
        </p>
    </footer>

    <!-- Bloc navigation flottant -->
    <div class="scroll-nav">
        <button type="button" class="scroll-btn" id="scroll-top" title="Remonter tout en haut">&#8648;</button>
        <button type="button" class="scroll-btn" id="scroll-down-one" title="Descendre d'un écran">&#8595;</button>
        <button type="button" class="scroll-btn" id="scroll-bottom" title="Aller tout en bas">&#8650;</button>
    </div>

    <script>
        // Lightbox : amelioration progressive : sans JS, les vignettes ouvrent l image en taille reelle
        const lightbox = document.getElementById('lightbox');
        if (typeof lightbox.showModal === 'function') {
            const grandeImage = lightbox.querySelector('.big-img');
            const IMAGE_VIDE = grandeImage.getAttribute('src'); // image vide de depart
            const legendeLightbox = lightbox.querySelector('.caption');
            let vignetteOrigine = null; // pour rendre le focus a la fermeture

            document.querySelectorAll('#collection a.thumb, #signatures a.thumb').forEach(lien => {
                lien.addEventListener('click', event => {
                    event.preventDefault();
                    const vignette = lien.querySelector('img');
                    const legende = lien.closest('figure').querySelector('.caption');
                    vignetteOrigine = lien;
                    grandeImage.src = lien.getAttribute('href'); // image en taille reelle
                    grandeImage.alt = vignette.alt;              // meme texte alternatif que la vignette
                    grandeImage.classList.toggle('oval', vignette.classList.contains('oval'));
                    // On clone la legende deja presente dans la page (aucun innerHTML)
                    legendeLightbox.replaceChildren(...(legende ? Array.from(legende.cloneNode(true).childNodes) : []));
                    lightbox.showModal();
                });
            });

            // Bouton "Fermer"
            lightbox.querySelector('.close').addEventListener('click', () => lightbox.close());

            // Clic sur le fond (en dehors du contenu) : ferme aussi
            lightbox.addEventListener('click', event => {
                if (event.target === lightbox) lightbox.close();
            });

            // Echap ferme nativement le <dialog> ; a la fermeture, le focus revient sur la vignette
            lightbox.addEventListener('close', () => {
                grandeImage.src = IMAGE_VIDE;
                if (vignetteOrigine) vignetteOrigine.focus();
            });
        }

        // Signatures : selection aleatoire et responsive (3/2/1), a partir des figures deja dans le HTML
        const sectionSignatures = document.getElementById('signatures');
        const toutesSignatures = Array.from(sectionSignatures.querySelectorAll('figure.item'));
        if (toutesSignatures.length > 0) {
            const melanger = (arr) => arr
                .map(v => ({ v, r: Math.random() }))
                .sort((a, b) => a.r - b.r)
                .map(o => o.v);

            const nombreVisible = () => {
                const w = window.innerWidth;
                if (w <= 540) return 1;
                if (w <= 860) return 2;
                return 3;
            };

            const ordre = melanger(toutesSignatures);
            const afficherSignatures = () => {
                const n = nombreVisible();
                ordre.forEach((figure, i) => {
                    figure.hidden = i >= n;
                    sectionSignatures.appendChild(figure); // replace les figures dans l ordre melange, sans effacer le <h2>
                });
            };

            afficherSignatures();
            // Attendre la fin du redimensionnement avant de recalculer le nombre de signatures visibles
            let minuteur;
            window.addEventListener('resize', () => {
                clearTimeout(minuteur);
                minuteur = setTimeout(afficherSignatures, 150);
            });
        }

        // Ancres de la page : #suzanne deplie la biographie avant d y descendre,
        // et l ancien lien #gallery mene desormais a #collection.
        // Fonctionne a l arrivee sur la page comme lors d un clic sur un lien interne.
        const suivreAncre = () => {
            let cible = window.location.hash;
            if (cible === '#gallery') {
                history.replaceState(null, '', '#collection'); // on corrige l adresse sans recharger
                cible = '#collection';
            }
            if (cible === '#suzanne') {
                document.querySelector('#suzanne .bio-details').open = true; // deplie le bloc informatif
            }
            const element = cible.length > 1 ? document.getElementById(cible.slice(1)) : null;
            if (element) element.scrollIntoView({ behavior: 'auto', block: 'start' });
        };
        suivreAncre();
        window.addEventListener('hashchange', suivreAncre);

        // Navigation flottante : smooth et instantane
        const defilementDoux = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        document.getElementById('scroll-top').addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: defilementDoux ? 'smooth' : 'auto' });
        });

        document.getElementById('scroll-down-one').addEventListener('click', () => {
            window.scrollBy({ top: window.innerHeight, behavior: defilementDoux ? 'smooth' : 'auto' });
        });

        document.getElementById('scroll-bottom').addEventListener('click', () => {
            window.scrollTo({ top: document.body.scrollHeight, behavior: defilementDoux ? 'smooth' : 'auto' });
        });
    </script>
</body>
</html>