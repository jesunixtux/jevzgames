<?php
require dirname(__DIR__, 2) . '/_includes/site.php';
$description = jg_text('One button. One objective. An experimental 2D game by JEVZGames, powered by Jevaing. Coming soon.', 'Un botón. Un objetivo. Un videojuego experimental 2D de JEVZGames, desarrollado con Jevaing. Próximamente.');
$page = array(
    'title' => jg_text('Press the Button to Win - Coming Soon | JEVZGames', 'Press the Button to Win - Próximamente | JEVZGames'),
    'description' => $description,
    'path' => '/games/pressthebuttom/',
    'image' => '/games/pressthebuttom/cover.svg',
    'jsonld' => array(jg_org_schema())
);
?><!doctype html>
<html lang="<?php echo jg_e(jg_lang()); ?>">
<head>
<?php jg_head($page); ?>
<style>
.ptb-hero{display:grid;grid-template-columns:1.15fr 1fr;align-items:center;gap:clamp(24px,5vw,72px);padding:clamp(24px,6vw,80px);min-height:460px;border:1px solid #3d3b40;border-radius:20px;background:radial-gradient(ellipse at 85% 50%,#4c2025 0%,#17171c 45%,#101116 80%);color:#f5f2ed}
.ptb-hero h1{font-size:clamp(2.8rem,7vw,6rem);line-height:.98;letter-spacing:-.055em;margin:20px 0;color:#f5f2ed;font-weight:900}
.ptb-hero h1 span{color:#ff6057;display:block}
.ptb-hero p{color:#d2c9c8}
.ptb-status{display:inline-flex;align-items:center;gap:10px;border:1px solid #a34440;border-radius:5px;padding:9px 15px;background:#371e21;color:#fff;font-weight:800;letter-spacing:.13em;text-transform:uppercase;font-size:.85rem}
.ptb-status:before{content:'';width:8px;height:8px;border-radius:50%;background:#ff6057}
.ptb-machine{text-align:center;min-width:0}
.ptb-panel{position:relative;display:grid;place-items:center;aspect-ratio:1.23;max-width:340px;margin:0 auto 18px;border:1px solid #656165;border-radius:20px;background:linear-gradient(145deg,#48484b,#1b1c20 72%);box-shadow:0 14px 0 #0a0b0d,0 28px 50px #0008}
.ptb-panel:before,.ptb-panel:after{content:'';position:absolute;left:13px;right:13px;height:9px;background:radial-gradient(circle at 5px 4px,#aaa 0 3px,#333 4px,transparent 5px),radial-gradient(circle at calc(100% - 5px) 4px,#aaa 0 3px,#333 4px,transparent 5px)}
.ptb-panel:before{top:12px}.ptb-panel:after{bottom:12px}
.ptb-ring{display:grid;place-items:center;width:64%;aspect-ratio:1;border-radius:50%;background:repeating-conic-gradient(#c7a347 0 20deg,#26272a 20deg 40deg);box-shadow:0 0 0 4px #121316}
.ptb-button{width:83%;aspect-ratio:1;border-radius:50%;border:5px solid #252529;background:radial-gradient(circle at 32% 20%,#ff8276,#e93832 47%,#ac1418 100%);box-shadow:0 9px 0 #7c1015,0 14px 16px #0008,inset 0 2px 5px #ffb7a2;color:white;font-size:clamp(.75rem,2vw,1.2rem);font-weight:900;letter-spacing:.09em;cursor:pointer;transition:transform .12s,box-shadow .12s}
.ptb-button:hover{filter:brightness(1.13)}.ptb-button:active,.ptb-button.is-pressed{transform:translateY(7px);box-shadow:0 2px 0 #7c1015,0 5px 10px #0008}.ptb-button:focus-visible{outline:3px solid white;outline-offset:5px}
.ptb-message{min-height:3em;margin:24px 0 0;font-size:.9rem;letter-spacing:.04em}.ptb-note{margin-top:22px;font-size:.9rem}
@media(max-width:740px){.ptb-hero{grid-template-columns:1fr;min-height:0}.ptb-panel{max-width:270px}.ptb-hero h1{font-size:clamp(2.65rem,12vw,4.5rem)}}
@media(prefers-reduced-motion:reduce){.ptb-button{transition:none}}
</style>
</head>
<body>
<?php jg_header('games'); ?>
<main id="main" class="page">
    <div class="breadcrumb"><a href="<?php echo jg_e(jg_path('/games/')); ?>"><?php echo jg_e(jg_text('Games', 'Juegos')); ?></a> / Press the Button to Win</div>
    <section class="ptb-hero" aria-labelledby="ptb-title">
        <div>
            <span class="eyebrow"><?php echo jg_e(jg_text('JEVZGames presents', 'JEVZGames presenta')); ?></span>
            <h1 id="ptb-title">PRESS THE <span>BUTTON</span> TO WIN.</h1>
            <p class="lead"><?php echo jg_e(jg_text('One button. One objective.', 'Un botón. Un objetivo.')); ?></p>
            <p><?php echo jg_e(jg_text('A small experimental 2D game powered by Jevaing, our own game engine.', 'Un pequeño videojuego experimental 2D desarrollado con Jevaing, nuestro propio motor de videojuegos.')); ?></p>
            <span class="ptb-status"><?php echo jg_e(jg_text('Coming soon', 'Próximamente')); ?></span>
            <p class="ptb-note"><?php echo jg_e(jg_text('Release date to be announced.', 'Fecha de lanzamiento por anunciar.')); ?></p>
        </div>
        <div class="ptb-machine">
            <div class="ptb-panel">
                <div class="ptb-ring"><button type="button" id="ptb-button" class="ptb-button"><?php echo jg_e(jg_text('PRESS', 'PULSA')); ?></button></div>
            </div>
            <p class="ptb-message" id="ptb-message" aria-live="polite"><?php echo jg_e(jg_text('Go on. Press it.', 'Adelante. Púlsalo.')); ?></p>
        </div>
    </section>
    <section class="section">
        <div class="actions"><a class="button secondary" href="<?php echo jg_e(jg_path('/games/')); ?>"><?php echo jg_e(jg_text('Back to games', 'Volver a juegos')); ?></a></div>
    </section>
</main>
<?php jg_footer(); ?>
<script>
(function(){
    const button = document.getElementById('ptb-button');
    const message = document.getElementById('ptb-message');
    const replies = <?php echo jg_json(jg_text(array('Not yet. Coming soon.', 'Nice try. Still coming soon.', 'The button works. The game is not out yet.'), array('Todavía no. Próximamente.', 'Buen intento. Aún no sale.', 'El botón funciona. El juego todavía no está disponible.'))); ?>;
    let clicks = 0;
    button.addEventListener('click', function(){
        message.textContent = replies[clicks % replies.length];
        clicks++;
    });
})();
</script>
</body>
</html>
