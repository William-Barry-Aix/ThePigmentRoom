# Blossom Pinit Photo Manager - Guide de Déploiement

## 📋 Vue d'ensemble

Le plugin **Blossom Pinit Photo Manager** offre une interface administrative complète pour gérer les photos utilisées dans la section promo duo du thème Blossom Pinit.

### ✨ Fonctionnalités principales

- ✅ Interface intuitive pour 16 emplacements de photos
- ✅ Upload direct via la librairie WordPress Media
- ✅ Prévisualisation en temps réel
- ✅ Gestion sécurisée avec vérification des permissions
- ✅ Stockage dans les options WordPress
- ✅ Support multilingue (français/anglais)

---

## 🚀 Installation Rapide

### Étape 1 : Activation du Plugin

1. Allez dans votre tableau de bord WordPress
2. Accédez à **Plugins** > **Plugins installés**
3. Le plugin "Blossom Pinit Photo Manager" devrait être visible
4. Cliquez sur **Activer**

### Étape 2 : Accéder à l'Interface

1. Dans le menu d'administration, vous verrez un nouveau menu **Pinit Photos** avec l'icône 📷
2. Cliquez dessus pour accéder au gestionnaire de photos

---

## 📸 Utilisation du Plugin

### Interface Principale

L'écran principal affiche une grille de 16 emplacements de photos :

```
┌─────────────────────────────────────────┐
│ Lipblush Before  │  Lipblush After      │
├─────────────────────────────────────────┤
│ Work Row 1 Left  │  Work Row 1 Right    │
├─────────────────────────────────────────┤
│ Work Row 2 Wide (spanning full width)   │
└─────────────────────────────────────────┘
... et 10 autres emplacements
```

### Ajouter une Photo

**Pour chaque emplacement :**

1. Cliquez sur le bouton **"Upload Photo"**
2. La librairie WordPress Media s'ouvre
3. Sélectionnez une image depuis votre ordinateur ou la librairie
4. Cliquez sur **"Use Photo"**
5. La photo est automatiquement enregistrée

### Modifier une Photo

1. Cliquez sur le bouton **"Change"** sur l'emplacement
2. Sélectionnez une nouvelle image
3. Elle remplace automatiquement l'ancienne

### Supprimer une Photo

1. Cliquez sur le bouton **"Remove"**
2. Confirmez la suppression
3. L'emplacement redevient vide

---

## 💻 Intégration dans le Template

### Option 1 : Utilisation Simple avec Fallback

Modifiez votre `template-promo-duo.php` pour utiliser les photos du plugin :

```php
<?php
// Obtenez toutes les photos du plugin
$plugin_photos = function_exists( 'blossom_pinit_get_photos' ) 
    ? blossom_pinit_get_photos() 
    : array();

// Utilisez avec fallback aux meta du post
$lipblush_before_url = ! empty( $plugin_photos['lipblush_before_url'] ) 
    ? $plugin_photos['lipblush_before_url'] 
    : $resolve_image_url( '_promo_duo_lipblush_before_image', $lipblush_image_url );

$lipblush_after_url = ! empty( $plugin_photos['lipblush_after_url'] ) 
    ? $plugin_photos['lipblush_after_url'] 
    : $resolve_image_url( '_promo_duo_lipblush_after_image', $lipblush_image_url );

// Continuez pour tous les autres emplacements...
?>
```

### Option 2 : Utilisation d'une Fonction Helper

```php
<?php
// Après les déclarations existantes, ajoutez :
$get_promo_image = static function ( $plugin_key, $meta_key, $fallback = '' ) {
    $plugin_photos = function_exists( 'blossom_pinit_get_photos' ) 
        ? blossom_pinit_get_photos() 
        : array();
    
    if ( ! empty( $plugin_photos[ $plugin_key ] ) ) {
        return $plugin_photos[ $plugin_key ];
    }
    
    return $resolve_image_url( $meta_key, $fallback );
};

// Utilisez ensuite :
$lipblush_before_url = $get_promo_image( 'lipblush_before_url', '_promo_duo_lipblush_before_image', $lipblush_image_url );
$lipblush_after_url = $get_promo_image( 'lipblush_after_url', '_promo_duo_lipblush_after_image', $lipblush_image_url );
?>
```

### Option 3 : Fallback Inverse (Plugin en Fallback)

Si vous préférez utiliser en priorité les meta du post :

```php
<?php
$lipblush_before_url = $resolve_image_url( '_promo_duo_lipblush_before_image', $lipblush_image_url );

// Fallback au plugin si aucune meta n'existe
if ( empty( $lipblush_before_url ) && function_exists( 'blossom_pinit_get_photos' ) ) {
    $plugin_photos = blossom_pinit_get_photos();
    if ( ! empty( $plugin_photos['lipblush_before_url'] ) ) {
        $lipblush_before_url = $plugin_photos['lipblush_before_url'];
    }
}
?>
```

---

## 🔑 Liste Complète des Clés d'Accès

| Clé | Description | Préférence |
|-----|-------------|-----------|
| `lipblush_before_url` | Lipblush Avant | Avant/Après |
| `lipblush_after_url` | Lipblush Après | Avant/Après |
| `work_row1_left_url` | Galerie Lipblush - Gauche 1 | Galerie |
| `work_row1_right_url` | Galerie Lipblush - Droite 1 | Galerie |
| `work_row2_wide_url` | Galerie Lipblush - Large | Galerie |
| `work_row3_left_url` | Galerie Lipblush - Gauche 2 | Galerie |
| `work_row3_right_url` | Galerie Lipblush - Droite 2 | Galerie |
| `work_row4_left_url` | Galerie Lipblush - Gauche 3 | Galerie |
| `work_row4_right_url` | Galerie Lipblush - Droite 3 | Galerie |
| `work_row5_square_url` | Galerie Lipblush - Carré | Galerie |
| `work_row6_portrait_url` | Galerie Lipblush - Portrait | Galerie |
| `lashlift_before_1_url` | Lashlift Avant 1 | Avant/Après |
| `lashlift_after_1_url` | Lashlift Après 1 | Avant/Après |
| `lashlift_before_2_url` | Lashlift Avant 2 | Avant/Après |
| `lashlift_after_2_url` | Lashlift Après 2 | Avant/Après |
| `about_image_url` | Image À Propos | Main |
| `about_secondary_image_url` | Image Secondaire À Propos | Main |

---

## 🔐 Sécurité

### Mesures de Sécurité Implémentées

✅ **Vérification des Permissions**
- Seuls les administrateurs peuvent accéder au plugin
- Les vérifications `current_user_can( 'manage_options' )` sont appliquées à toutes les opérations

✅ **Protection CSRF**
- Nonces WordPress utilisés pour toutes les requêtes AJAX
- Vérification avec `check_ajax_referer()`

✅ **Validation des Entrées**
- Les URLs sont validées avec `esc_url_raw()`
- Les clés sont nettoyées avec `sanitize_key()`
- Les fichiers uploadés passent par `media_handle_upload()`

✅ **Échappement des Sorties**
- Toutes les URLs d'affichage utilisent `esc_url()`
- Tous les textes affichés utilisent `esc_html()`

---

## 🛠️ Référence API Développeur

### Fonction PHP

```php
// Obtenez toutes les photos
$all_photos = blossom_pinit_get_photos();

// Accédez à une photo spécifique
$photo_url = isset( $all_photos['lipblush_before_url'] ) 
    ? $all_photos['lipblush_before_url'] 
    : '';

// Dans les boucles
foreach ( $all_photos as $key => $url ) {
    echo $key . ': ' . $url;
}
```

### Endpoints AJAX

#### Enregistrer une Photo
```javascript
jQuery.post(
    '/wp-admin/admin-ajax.php',
    {
        action: 'blossom_pinit_save_photo',
        nonce: 'nonce_value',
        slot: 'lipblush_before_url',
        url: 'https://example.com/image.jpg'
    },
    function(response) {
        if (response.success) {
            console.log('Photo enregistrée');
        }
    }
);
```

#### Supprimer une Photo
```javascript
jQuery.post(
    '/wp-admin/admin-ajax.php',
    {
        action: 'blossom_pinit_remove_photo',
        nonce: 'nonce_value',
        slot: 'lipblush_before_url'
    },
    function(response) {
        if (response.success) {
            console.log('Photo supprimée');
        }
    }
);
```

#### Obtenir Toutes les Photos
```javascript
jQuery.post(
    '/wp-admin/admin-ajax.php',
    {
        action: 'blossom_pinit_get_photos',
        nonce: 'nonce_value'
    },
    function(response) {
        if (response.success) {
            console.log(response.data.photos);
        }
    }
);
```

---

## 🌍 Support Multilingue

Le plugin supporte actuellement :
- 🇬🇧 Anglais (English) - par défaut
- 🇫🇷 Français (Français)

Les traductions se trouvent dans `/languages/`

Pour ajouter une langue :
1. Créez un fichier `.po` : `blossom-pinit-photo-manager-{locale}.po`
2. Compilez en `.mo` : `blossom-pinit-photo-manager-{locale}.mo`

---

## 🐛 Dépannage

### Le plugin n'apparaît pas
- Vérifiez que le plugin est activé dans **Plugins** > **Plugins installés**
- Videz le cache si vous utilisez un plugin de cache
- Rafraîchissez la page

### Les photos ne s'enregistrent pas
- Vérifiez que vous êtes administrateur
- Vérifiez les permissions du dossier uploads
- Vérifiez la console du navigateur pour les erreurs AJAX

### Les images n'apparaissent pas dans le template
- Vérifiez que vous avez correctement intégré le code dans `template-promo-duo.php`
- Utilisez `var_dump( blossom_pinit_get_photos() )` pour déboguer
- Vérifiez que les URLs sont correctes

---

## 📱 Responsive Design

L'interface s'adapte automatiquement à tous les appareils :
- 📱 Mobile : 1 colonne adaptée
- 💻 Tablette : 2 colonnes
- 🖥️ Desktop : 3-4 colonnes selon l'écran

---

## ⚙️ Configuration Avancée

### Modifier les Slots Disponibles

Modifiez le tableau `$slots` dans `blossom-pinit-photo-manager.php` pour ajouter/retirer des emplacements :

```php
$slots = array(
    'votre_cle' => __( 'Votre Label', 'blossom-pinit-photo-manager' ),
    // ... autres slots
);
```

### Filtrer les Types de Fichiers Autorisés

Dans la fonction `handle_photo_upload()`, WordPress Media Library gère déjà cela. Pour plus de contrôle :

```php
add_filter( 'upload_mimes', function( $mimes ) {
    $mimes['jpg|jpeg|jpe'] = 'image/jpeg';
    $mimes['png'] = 'image/png';
    // Autorise seulement JPG et PNG
    return $mimes;
} );
```

---

## 📊 Structure des Données

Les photos sont enregistrées comme option WordPress :

```php
// Accès direct
get_option( 'blossom_pinit_photos' );

// Résultat
array(
    'lipblush_before_url' => 'https://example.com/image1.jpg',
    'lipblush_after_url' => 'https://example.com/image2.jpg',
    // ... autres photos
)
```

---

## 🎓 Cas d'Usage Avancés

### Utiliser les Photos dans une Requête Ajax Personnalisée

```php
add_action( 'wp_ajax_my_custom_action', function() {
    if ( ! function_exists( 'blossom_pinit_get_photos' ) ) {
        wp_send_json_error( 'Plugin not active' );
    }
    
    $photos = blossom_pinit_get_photos();
    wp_send_json_success( array( 'photos' => $photos ) );
} );
```

### Exporter les Photos

```php
$photos = blossom_pinit_get_photos();
$json = wp_json_encode( $photos );
// Utilisez $json pour l'export
```

---

## 📞 Support et Contact

Pour toute question ou problème :
- Vérifiez la section Dépannage ci-dessus
- Consultez le fichier README.md
- Contactez The Pigment Room

---

## 📄 Licence

GPL v2 or later

© 2026 The Pigment Room
