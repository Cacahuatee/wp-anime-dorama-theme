<?php
get_header();

if (have_posts()) :
    while (have_posts()) : the_post();
        $anime_id   = get_the_ID();

        $titulo_alt = get_post_meta($anime_id, '_anime_titulo_alt', true);
        $anio       = get_post_meta($anime_id, '_anime_anio', true);
        $puntuacion = get_post_meta($anime_id, '_anime_puntuacion', true);
        $total_eps  = get_post_meta($anime_id, '_anime_total_eps', true);
        $trailer    = get_post_meta($anime_id, '_anime_trailer', true);
        $banner_url = get_anime_banner_url($anime_id);

        $tipos   = wp_get_post_terms($anime_id, 'tipo');
        $estados = wp_get_post_terms($anime_id, 'estado');
        $generos = wp_get_post_terms($anime_id, 'genero');

        $temporadas = get_posts([
            'post_type'      => 'temporada',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'meta_key'       => '_temporada_numero',
            'orderby'        => 'meta_value_num',
            'order'          => 'ASC',
            'meta_query'     => [
                [
                    'key'   => '_temporada_anime_id',
                    'value' => $anime_id
                ]
            ]
        ]);
?>

<div class="single-anime-wrapper">
    <section class="anime-hero" <?php if ($banner_url): ?>style="background-image: url('<?php echo esc_url($banner_url); ?>');"<?php endif; ?>>
        <div class="anime-hero-overlay"></div>
        <div class="container">
            <div class="anime-hero-content">
                <div class="anime-poster">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('full', ['class' => 'anime-poster-img']); ?>
                    <?php else : ?>
                        <div class="no-image">Sin Poster</div>
                    <?php endif; ?>
                </div>

                <div class="anime-info">
                    <div class="anime-badges">
                        <?php if ($tipos && !is_wp_error($tipos)) : ?>
                            <span class="badge badge-type"><?php echo esc_html($tipos[0]->name); ?></span>
                        <?php endif; ?>

                        <?php if ($estados && !is_wp_error($estados)) :
                            $estado_name  = strtolower($estados[0]->name);
                            $estado_class = '';
                            if (strpos($estado_name, 'emisi') !== false) {
                                $estado_class = 'badge-emision';
                            } elseif (strpos($estado_name, 'finalizado') !== false) {
                                $estado_class = 'badge-finalizado';
                            } elseif (strpos($estado_name, 'pr') !== false) {
                                $estado_class = 'badge-proximamente';
                            }
                        ?>
                            <span class="badge badge-estado <?php echo $estado_class; ?>">
                                <span class="badge-dot"></span>
                                <?php echo esc_html($estados[0]->name); ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <h1 class="anime-title"><?php the_title(); ?></h1>
                    <?php if ($titulo_alt) : ?>
                        <p class="anime-alt-title"><?php echo esc_html($titulo_alt); ?></p>
                    <?php endif; ?>

                    <div class="anime-meta">
                        <?php if ($puntuacion) : ?>
                            <div class="meta-item meta-score">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                </svg>
                                <span><?php echo number_format((float) $puntuacion, 1); ?>/10</span>
                            </div>
                        <?php endif; ?>

                        <?php if ($anio) : ?>
                            <div class="meta-item">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                    <line x1="16" y1="2" x2="16" y2="6"/>
                                    <line x1="8" y1="2" x2="8" y2="6"/>
                                    <line x1="3" y1="10" x2="21" y2="10"/>
                                </svg>
                                <span><?php echo esc_html($anio); ?></span>
                            </div>
                        <?php endif; ?>

                        <?php if ($total_eps) : ?>
                            <div class="meta-item">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polygon points="23 7 16 12 23 17 23 7"/>
                                    <rect x="1" y="5" width="15" height="14" rx="2" ry="2"/>
                                </svg>
                                <span><?php echo absint($total_eps); ?> <?php echo $total_eps == 1 ? 'episodio' : 'episodios'; ?></span>
                            </div>
                        <?php endif; ?>

                        <?php if ($temporadas) : ?>
                            <div class="meta-item">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="2" y="7" width="20" height="15" rx="2" ry="2"/>
                                    <polyline points="17 2 12 7 7 2"/>
                                </svg>
                                <span><?php echo count($temporadas); ?> <?php echo count($temporadas) == 1 ? 'temporada' : 'temporadas'; ?></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if ($generos && !is_wp_error($generos)) : ?>
                        <div class="anime-genres">
                            <?php foreach ($generos as $genero) : ?>
                                <a href="<?php echo get_term_link($genero); ?>" class="genre-tag">
                                    <?php echo esc_html($genero->name); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="anime-synopsis-wrapper">
                        <div class="anime-synopsis truncate-text" id="animeSynopsis">
                            <?php the_content(); ?>
                        </div>
                        <button class="btn-read-more" id="readMoreBtn" style="display: none;">
                            Leer más
                        </button>
                    </div>

                    <?php if ($trailer) : ?>
                        <div class="anime-actions">
                            <a href="<?php echo esc_url($trailer); ?>" target="_blank" rel="noopener" class="btn-watch btn-trailer">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M8 5v14l11-7z"/>
                                </svg>
                                Ver Trailer
                            </a>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </section>

    <?php if ($temporadas) : ?>
    <section class="anime-seasons">
        <div class="container">
            <div class="section-header-with-selector">
                <div class="season-selector-wrapper">
                    <label for="seasonSelect" class="season-label">Temporadas</label>
                    <div class="custom-select">
                        <button class="select-button" id="seasonSelectBtn">
                            <span class="select-text">
                                <?php 
                                $primera_temp   = $temporadas[0];
                                $primer_numero  = get_post_meta($primera_temp->ID, '_temporada_numero', true);
                                echo 'Temporada ' . ($primer_numero ? absint($primer_numero) : '1');
                                ?>
                            </span>
                            <svg class="select-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="6 9 12 15 18 9"/>
                            </svg>
                        </button>
                        <div class="select-dropdown" id="seasonDropdown">
                            <div class="select-options">
                                <?php foreach ($temporadas as $index => $temporada) :
                                    $temp_numero = get_post_meta($temporada->ID, '_temporada_numero', true);
                                    $temp_nombre = $temporada->post_title;
                                    
                                    $episodios_count = count(get_posts([
                                        'post_type'      => 'episodio',
                                        'posts_per_page' => -1,
                                        'meta_query'     => [
                                            ['key' => '_episodio_temporada_id', 'value' => $temporada->ID]
                                        ]
                                    ]));
                                    
                                    $active_class = $index === 0 ? 'active' : '';
                                ?>
                                    <div class="select-option <?php echo $active_class; ?>" 
                                         data-season-id="<?php echo $temporada->ID; ?>" 
                                         data-season-number="<?php echo $temp_numero ? absint($temp_numero) : ($index + 1); ?>">
                                        <div class="option-content">
                                            <span class="option-title">
                                                Temporada <?php echo $temp_numero ? absint($temp_numero) : ($index + 1); ?>
                                            </span>
                                            <?php if ($temp_nombre && $temp_nombre !== "Temporada {$temp_numero}") : ?>
                                                <span class="option-subtitle"><?php echo esc_html($temp_nombre); ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <span class="option-count"><?php echo $episodios_count; ?> ep</span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="season-episodes-container">
                <?php foreach ($temporadas as $index => $temporada) :
                    $episodios = get_posts([
                        'post_type'      => 'episodio',
                        'posts_per_page' => -1,
                        'meta_key'       => '_episodio_numero',
                        'orderby'        => 'meta_value_num',
                        'order'          => 'ASC',
                        'meta_query'     => [
                            ['key' => '_episodio_temporada_id', 'value' => $temporada->ID]
                        ]
                    ]);

                    $total_episodios      = count($episodios);
                    $episodios_iniciales  = 12;
                    $active_class         = $index === 0 ? 'active' : '';
                ?>

                <div class="season-content <?php echo $active_class; ?>" data-season-id="<?php echo $temporada->ID; ?>">
                    <?php if ($episodios) : ?>
                        <div class="episodes-grid" data-season-id="<?php echo $temporada->ID; ?>">
                            <?php foreach ($episodios as $ep_index => $ep) :
                                $ep_numero   = get_post_meta($ep->ID, '_episodio_numero', true);
                                $ep_duracion = get_post_meta($ep->ID, '_episodio_duracion', true);
                                $ep_thumb    = get_the_post_thumbnail_url($ep->ID, 'medium');
                                $tiempo_pub  = human_time_diff(get_the_time('U', $ep->ID), current_time('timestamp'));
                                
                                $hidden_class = ($ep_index >= $episodios_iniciales) ? 'episode-hidden' : '';
                            ?>
                            <div class="episode-card <?php echo $hidden_class; ?>">
                                <a href="<?php echo get_permalink($ep->ID); ?>" class="episode-link">
                                    <div class="episode-thumbnail">
                                        <?php if ($ep_thumb) : ?>
                                            <img src="<?php echo esc_url($ep_thumb); ?>" alt="<?php echo esc_attr(get_the_title($ep->ID)); ?>">
                                        <?php else : ?>
                                            <div class="no-image">Sin imagen</div>
                                        <?php endif; ?>
                                        
                                        <div class="episode-overlay">
                                            <svg width="48" height="48" viewBox="0 0 24 24" fill="white">
                                                <path d="M8 5v14l11-7z"/>
                                            </svg>
                                        </div>
                                        
                                        <?php if ($ep_numero) : ?>
                                            <span class="episode-number">EP <?php echo str_pad($ep_numero, 2, '0', STR_PAD_LEFT); ?></span>
                                        <?php endif; ?>
                                        
                                        <span class="episode-time">Hace <?php echo esc_html($tiempo_pub); ?></span>
                                    </div>
                                    <div class="episode-info">
                                        <h3 class="episode-anime-name"><?php echo esc_html(get_the_title($ep->ID)); ?></h3>
                                    </div>
                                </a>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <?php if ($total_episodios > $episodios_iniciales) : ?>
                            <button class="btn-load-more" data-season-id="<?php echo $temporada->ID; ?>">
                                Ver todos los episodios (<?php echo $total_episodios - $episodios_iniciales; ?> más)
                            </button>
                        <?php endif; ?>
                    <?php else : ?>
                        <p class="no-episodes">No hay episodios disponibles para esta temporada.</p>
                    <?php endif; ?>
                </div>

                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php echo do_shortcode('[dc_thread]'); ?>

</div>

<?php
    endwhile;
endif;

get_footer();
