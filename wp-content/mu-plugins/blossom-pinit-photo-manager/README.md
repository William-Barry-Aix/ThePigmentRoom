# Blossom Pinit Photo Manager

## Description

Un plugin WordPress qui permet de gérer facilement l'upload et la sélection des photos pour la section de promo duo de Blossom Pinit. 

Vous pouvez ajouter des photos pour les 20 emplacements différents utilisés par la fonction `blossom_pinit_render_promo_duo_landing_tail`.

## Features

✅ Interface intuitive pour gérer les photos
✅ Support pour 20 emplacements de photos différents
✅ Upload direct via la librairie WordPress Media
✅ Prévisualisation des photos
✅ Suppression facile des photos
✅ Stockage sécurisé dans les options WordPress
✅ Totalement compatible avec le thème Blossom Pinit

## Installation

1. Téléchargez le plugin et placez le dossier `blossom-pinit-photo-manager` dans `/wp-content/plugins/`
2. Allez sur le dashboard WordPress et activez le plugin
3. Un nouveau menu "Pinit Photos" apparaîtra dans le menu d'administration

## Utilisation

### Via le Dashboard WordPress

1. Allez sur **Pinit Photos** dans le menu d'administration
2. Vous verrez 20 emplacements de photos à remplir:
   - Lipblush Before/After
   - Work Row 1-6 (différents formats)
   - Lashlift Before/After (2 séries)
   - About Images
   - Studio Images

3. Pour chaque emplacement:
   - Cliquez sur **"Upload Photo"** pour ajouter une photo
   - Cliquez sur **"Change"** pour remplacer une photo
   - Cliquez sur **"Remove"** pour supprimer une photo

### Dans votre Template

Modifiez votre `template-promo-duo.php` pour utiliser les photos du plugin:

```php
<?php
// Au lieu de:
$lipblush_before_url = $resolve_image_url( '_promo_duo_lipblush_before_image', $lipblush_image_url );

// Utilisez:
$plugin_photos = blossom_pinit_get_photos();
$lipblush_before_url = isset( $plugin_photos['lipblush_before_url'] ) 
	? $plugin_photos['lipblush_before_url'] 
	: $resolve_image_url( '_promo_duo_lipblush_before_image', $lipblush_image_url );
?>
```

Ou utilisez la fonction helper :

```php
<?php
$photo_url = blossom_pinit_resolve_image_with_plugin(
	'lipblush_before_url',
	$fallback_url
);
?>
```

## Emplacements de Photos Disponibles

| Clé | Description |
|-----|-------------|
| `lipblush_before_url` | Lipblush Avant |
| `lipblush_after_url` | Lipblush Après |
| `work_row1_left_url` | Galerie Lipblush - Gauche 1 |
| `work_row1_right_url` | Galerie Lipblush - Droite 1 |
| `work_row2_wide_url` | Galerie Lipblush - Large |
| `work_row3_left_url` | Galerie Lipblush - Gauche 2 |
| `work_row3_right_url` | Galerie Lipblush - Droite 2 |
| `work_row4_left_url` | Galerie Lipblush - Gauche 3 |
| `work_row4_right_url` | Galerie Lipblush - Droite 3 |
| `work_row5_square_url` | Galerie Lipblush - Carré |
| `work_row6_portrait_url` | Galerie Lipblush - Portrait |
| `lashlift_before_1_url` | Lashlift Avant 1 |
| `lashlift_after_1_url` | Lashlift Après 1 |
| `lashlift_before_2_url` | Lashlift Avant 2 |
| `lashlift_after_2_url` | Lashlift Après 2 |
| `about_image_url` | Image À Propos |
| `about_secondary_image_url` | Image Secondaire À Propos |
| `studio_image_url` | Image Studio |
| `studio_secondary_image_url` | Image Secondaire Studio |
| `studio_third_image_url` | Troisième Image Studio |

## Accès à l'API du Plugin

### Fonction PHP

```php
// Obtenir toutes les photos
$photos = blossom_pinit_get_photos();

// Accéder à une photo spécifique
$lipblush_before = isset($photos['lipblush_before_url']) 
	? $photos['lipblush_before_url'] 
	: '';
```

### AJAX Endpoints

Le plugin fournit plusieurs endpoints AJAX pour la gestion des photos:

#### Save Photo
```javascript
jQuery.post(
	ajaxurl,
	{
		action: 'blossom_pinit_save_photo',
		nonce: nonce,
		slot: 'lipblush_before_url',
		url: 'https://example.com/image.jpg'
	},
	function(response) {
		console.log(response);
	}
);
```

#### Remove Photo
```javascript
jQuery.post(
	ajaxurl,
	{
		action: 'blossom_pinit_remove_photo',
		nonce: nonce,
		slot: 'lipblush_before_url'
	},
	function(response) {
		console.log(response);
	}
);
```

#### Get All Photos
```javascript
jQuery.post(
	ajaxurl,
	{
		action: 'blossom_pinit_get_photos',
		nonce: nonce
	},
	function(response) {
		console.log(response.data.photos);
	}
);
```

## Sécurité

- Toutes les opérations nécessitent les permissions d'administrateur
- Les URLs sont validées et échappées
- Les nonces CSRF sont utilisés pour toutes les requêtes AJAX
- Les fichiers uploadés passent par WordPress Media Library

## Compatibilité

- WordPress 5.0+
- Thème Blossom Pinit
- PHP 7.2+

## Support

Pour toute question ou problème, veuillez contacter l'équipe de support.

## Licence

GPL v2 or later

## Auteur

The Pigment Room
https://thepigmentroom.com
