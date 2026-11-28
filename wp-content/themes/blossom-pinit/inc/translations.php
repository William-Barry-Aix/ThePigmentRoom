<?php
/**
 * Translation Helper - Charge les traductions depuis le fichier JSON
 * 
 * Usage:
 * get_text( 'welcome' )  - Retourne la traduction pour la langue active
 */

class ThemeTranslations {
    private static $translations = null;
    private static $current_language = null;

    /**
     * Charger les traductions depuis le fichier JSON
     */
    public static function load() {
        if ( self::$translations !== null ) {
            return;
        }

        $json_file = get_stylesheet_directory() . '/languages/translations.json';
        
        if ( ! file_exists( $json_file ) ) {
            self::$translations = array();
            return;
        }

        $json_content = file_get_contents( $json_file );
        self::$translations = json_decode( $json_content, true );
        
        if ( self::$translations === null ) {
            self::$translations = array();
        }
    }

    /**
     * Obtenir la langue actuelle du site
     */
    public static function get_current_language() {
        if ( self::$current_language !== null ) {
            return self::$current_language;
        }

        // WordPress multilingue avec WPML ou Polylang
        if ( function_exists( 'pll_current_language' ) ) {
            self::$current_language = pll_current_language();
        } else {
            // Fallback: utiliser la langue du site WordPress
            self::$current_language = substr( get_locale(), 0, 2 ); // 'fr', 'en', 'es'
            
            // Mapper la langue courte vers la langue complète
            $lang_map = array(
                'fr' => 'fr_CA',
                'en' => 'en_US',
                'es' => 'es_ES',
            );
            
            if ( isset( $lang_map[ self::$current_language ] ) ) {
                self::$current_language = $lang_map[ self::$current_language ];
            }
        }

        return self::$current_language;
    }

    /**
     * Obtenir une traduction
     * 
     * @param string $key La clé de la traduction
     * @param string $default Valeur par défaut si la traduction n'existe pas
     * @return string
     */
    public static function get( $key, $default = '' ) {
        self::load();

        $language = self::get_current_language();

        // Essayer d'abord avec la langue complète (fr_CA)
        if ( isset( self::$translations[ $language ][ $key ] ) ) {
            return self::$translations[ $language ][ $key ];
        }

        // Essayer avec la langue courte (fr)
        $short_lang = substr( $language, 0, 2 );
        foreach ( self::$translations as $lang => $texts ) {
            if ( substr( $lang, 0, 2 ) === $short_lang && isset( $texts[ $key ] ) ) {
                return $texts[ $key ];
            }
        }

        // Fallback: français
        if ( isset( self::$translations['fr_CA'][ $key ] ) ) {
            return self::$translations['fr_CA'][ $key ];
        }

        // Dernière option: valeur par défaut
        return ! empty( $default ) ? $default : $key;
    }
}

/**
 * Fonction helper pour faciliter l'utilisation
 */
function get_text( $key, $default = '' ) {
    return ThemeTranslations::get( $key, $default );
}

/**
 * Fonction helper pour afficher directement
 */
function the_text( $key, $default = '' ) {
    echo wp_kses_post( get_text( $key, $default ) );
}
