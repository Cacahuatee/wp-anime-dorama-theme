<?php
get_header();

if (have_posts()) :
    while (have_posts()) : the_post();
        $episodio_id = get_the_ID();
        
        $opts = get_option('anime_theme_options', []);
        if (!empty($opts['views_counter_enabled'])) {
            anime_increment_episode_views($episodio_id);
        }
        
        $numero       = get_post_meta($episodio_id, '_episodio_numero', true);
        $duracion     = get_post_meta($episodio_id, '_episodio_duracion', true);
        $temporada_id = get_post_meta($episodio_id, '_episodio_temporada_id', true);
        $servidores   = get_post_meta($episodio_id, '_episodio_servidores', true);
        $descargas    = get_post_meta($episodio_id, '_episodio_descargas', true);
        
        if (!is_array($servidores)) $servidores = [];
        if (!is_array($descargas)) $descargas = [];
        
        $anime_title     = '';
        $anime_id        = 0;
        $anime_url       = '';
        $temporada_num   = '';
        $temporada_title = '';
        
        $cache_key   = 'episodio_data_' . $episodio_id;
        $cached_data = get_transient($cache_key);
        
        if ($cached_data === false) {
            if ($temporada_id) {
                $temporada = get_post($temporada_id);
                if ($temporada && $temporada->post_type === 'temporada') {
                    $temporada_num   = get_post_meta($temporada_id, '_temporada_numero', true);
                    $temporada_title = $temporada->post_title;
                    $anime_id        = get_post_meta($temporada_id, '_temporada_anime_id', true);
                    
                    if ($anime_id) {
                        $anime = get_post($anime_id);
                        if ($anime && $anime->post_type === 'anime') {
                            $anime_title = $anime->post_title;
                            $anime_url   = get_permalink($anime_id);
                        }
                    }
                }
            }
            
            $cached_data = [
                'anime_title'   => $anime_title,
                'anime_id'      => $anime_id,
                'anime_url'     => $anime_url,
                'temporada_num' => $temporada_num,
            ];
            
            set_transient($cache_key, $cached_data, 12 * HOUR_IN_SECONDS);
        } else {
            extract($cached_data);
        }
        
        $episodios_temporada = [];
        if ($temporada_id) {
            $episodes_cache_key   = 'temporada_episodes_' . $temporada_id;
            $episodios_temporada  = get_transient($episodes_cache_key);
            
            if ($episodios_temporada === false) {
                $episodios_temporada = get_posts([
                    'post_type'      => 'episodio',
                    'posts_per_page' => -1,
                    'orderby'        => 'meta_value_num',
                    'meta_key'       => '_episodio_numero',
                    'order'          => 'ASC',
                    'meta_query'     => [
                        [
                            'key'   => '_episodio_temporada_id',
                            'value' => $temporada_id,
                            'type'  => 'NUMERIC'
                        ]
                    ],
                    'fields' => 'ids',
                ]);
                
                set_transient($episodes_cache_key, $episodios_temporada, 6 * HOUR_IN_SECONDS);
            }
        }
?>
<main class="site-main single-episodio-page">
    <div class="container episodio-layout">
        
        <div class="episodio-player-column">
            
            <div class="episodio-info-top">
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px;">
                    <div>
                        <?php if ($anime_title) : ?>
                            <h2 class="episodio-anime-title"><?php echo esc_html($anime_title); ?></h2>
                        <?php endif; ?>
                        <h1 class="episodio-title">Episodio <?php echo esc_html($numero); ?></h1>
                    </div>
                    
                    <?php if (!empty($opts['views_counter_enabled'])) :
                        $views_count = anime_get_episode_views($episodio_id);
                    ?>
                    <div class="episodio-views-counter">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <span><?php echo number_format($views_count); ?> vistas</span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <?php
            get_template_part('includes/template-parts/player', null, [
                'episodio_id' => $episodio_id,
                'servidores'  => $servidores
            ]);
            ?>
            
            <div class="episodio-nav-and-downloads">
                <div class="episodio-nav-buttons">
                    <?php 
                    $prev_post = get_previous_post();
                    if ($prev_post) : 
                    ?>
                        <a href="<?php echo get_permalink($prev_post); ?>" class="btn-nav" title="Episodio anterior" aria-label="Episodio anterior">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <polyline points="15 18 9 12 15 6"></polyline>
                            </svg>
                        </a>
                    <?php endif; ?>
                    
                    <?php 
                    $next_post = get_next_post();
                    if ($next_post) : 
                    ?>
                        <a href="<?php echo get_permalink($next_post); ?>" class="btn-nav" title="Episodio siguiente" aria-label="Episodio siguiente">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </a>
                    <?php endif; ?>
                </div>
                
                <?php if ($anime_url) : ?>
                <a href="<?php echo esc_url($anime_url); ?>" class="btn-view-all-episodes" title="Ver todos los episodios">
                    <span class="btn-view-all-episodes-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="9" y1="9" x2="15" y2="9"></line>
                            <line x1="9" y1="15" x2="15" y2="15"></line>
                        </svg>
                    </span>
                    <span class="btn-text">Ver todos los episodios</span>
                </a>
                <?php endif; ?>
                
                <?php if (!empty($descargas)) : ?>
                <div class="episodio-downloads-section">
                    <button type="button" class="btn-descargar" id="btn-toggle-downloads" title="Descargar" aria-expanded="false">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" y1="15" x2="12" y2="3"></line>
                        </svg>
                    </button>
                    
                    <div class="downloads-dropdown" id="downloads-dropdown" aria-hidden="true">
                        <div class="downloads-header">
                            <span>Descargas</span>
                            <button class="downloads-close" type="button" aria-label="Cerrar descargas">✕</button>
                        </div>

                        <div class="downloads-list">
                            <?php foreach ($descargas as $descarga) : 
                                $nombre  = $descarga['nombre'] ?? 'Servidor';
                                $url     = $descarga['url'] ?? '';
                                $peso    = $descarga['peso'] ?? '';
                                $calidad = $descarga['calidad'] ?? '';
                            ?>
                                <a href="<?php echo esc_url($url); ?>" 
                                   target="_blank" 
                                   rel="noopener noreferrer" 
                                   class="download-item">
                                    <div class="download-info">
                                        <span class="download-name"><?php echo esc_html($nombre); ?></span>
                                        <div class="download-meta">
                                            <?php if ($calidad) : ?>
                                                <span class="download-quality"><?php echo esc_html($calidad); ?></span>
                                            <?php endif; ?>
                                            <?php if ($peso) : ?>
                                                <span class="download-size"><?php echo esc_html($peso); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                        <polyline points="7 10 12 15 17 10"></polyline>
                                        <line x1="12" y1="15" x2="12" y2="3"></line>
                                    </svg>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <?php if (!empty($servidores)) : 
                $servidores_por_idioma = [];
                foreach ($servidores as $index => $servidor) {
                    $idioma = $servidor['idioma'] ?? 'otros';
                    if (empty($idioma)) {
                        $idioma = 'otros';
                    }
                    
                    if (!isset($servidores_por_idioma[$idioma])) {
                        $servidores_por_idioma[$idioma] = [];
                    }
                    $servidor['index_global'] = $index;
                    $servidores_por_idioma[$idioma][] = $servidor;
                }
                
                $nombres_idiomas = [
                    'sub_espanol'    => 'Sub Español',
                    'espanol_latino' => 'Latino',
                    'sub_ingles'     => 'Sub Inglés',
                    'japones'        => 'Japonés',
                    'otros'          => 'Otros'
                ];
            ?>
            <div class="episodio-servers-section">
                <h3 class="servers-section-title">Servidores de Video</h3>
                
                <?php if (count($servidores_por_idioma) > 1) : ?>
                <div class="language-tabs" role="tablist">
                    <?php 
                    $first_lang = true;
                    foreach ($servidores_por_idioma as $idioma => $servers) : 
                        $nombre_idioma = $nombres_idiomas[$idioma] ?? ucfirst(str_replace('_', ' ', $idioma));
                    ?>
                        <button 
                            type="button" 
                            role="tab"
                            class="lang-tab<?php echo $first_lang ? ' active' : ''; ?>" 
                            data-language="<?php echo esc_attr($idioma); ?>"
                            aria-selected="<?php echo $first_lang ? 'true' : 'false'; ?>">
                            <?php echo esc_html($nombre_idioma); ?>
                        </button>
                    <?php 
                        $first_lang = false;
                    endforeach; 
                    ?>
                </div>
                <?php endif; ?>
                
                <?php 
                $first_language = true;
                foreach ($servidores_por_idioma as $idioma => $servers) : 
                ?>
                <div class="servers-tabs-wrapper" 
                     role="tabpanel"
                     data-language-group="<?php echo esc_attr($idioma); ?>"
                     <?php if (!$first_language) echo 'style="display: none;" aria-hidden="true"'; ?>>
                    <?php 
                    $first_server = true;
                    foreach ($servers as $servidor) : 
                        $nombre       = $servidor['nombre'] ?? 'Servidor';
                        $calidad      = $servidor['calidad'] ?? '';
                        $index_global = $servidor['index_global'];
                        $url_servidor = $servidor['url'] ?? '';
                        
                        $iframe_html = sprintf(
                            '<iframe id="video-player-iframe" src="%s" width="100%%" height="100%%" frameborder="0" scrolling="no" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy"></iframe>',
                            esc_url($url_servidor)
                        );
                    ?>
                    <button 
                        type="button" 
                        class="server-tab<?php echo $first_server && $first_language ? ' active' : ''; ?>" 
                        data-server-index="<?php echo esc_attr($index_global); ?>"
                        data-embed="<?php echo esc_attr(base64_encode($iframe_html)); ?>">
                        <span class="server-tab-name"><?php echo esc_html($nombre); ?></span>
                        <?php if ($calidad) : ?>
                            <span class="server-tab-quality"><?php echo esc_html($calidad); ?></span>
                        <?php endif; ?>
                    </button>
                    <?php 
                        $first_server = false;
                    endforeach; 
                    ?>
                </div>
                <?php 
                    $first_language = false;
                endforeach; 
                ?>
            </div>
            <?php endif; ?>
            
        </div>
        
        <aside class="episodio-sidebar">
            <div class="episodio-watching-header">
                <p class="watching-label">Estás viendo</p>
                <h3 class="watching-episode">Episodio <?php echo esc_html($numero); ?></h3>
            </div>
            
            <?php if (!empty($episodios_temporada)) : ?>
            <div class="episodios-grid">
                <?php 
                foreach ($episodios_temporada as $ep_id) : 
                    $ep_num    = get_post_meta($ep_id, '_episodio_numero', true);
                    $is_active = ($ep_id == $episodio_id);
                ?>
                    <a 
                        href="<?php echo get_permalink($ep_id); ?>" 
                        class="episodio-grid-item<?php echo $is_active ? ' active' : ''; ?>"
                        title="Episodio <?php echo esc_attr($ep_num); ?>"
                        <?php echo $is_active ? 'aria-current="page"' : ''; ?>>
                        <?php echo esc_html($ep_num); ?>
                    </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </aside>
        
    </div>
    <div>
        <?php echo do_shortcode('[dc_thread]'); ?>
    </div>
</main>
<?php
    endwhile;
endif;

get_footer();
