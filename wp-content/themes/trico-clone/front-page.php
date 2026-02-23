<?php
/**
 * Static front page template.
 *
 * @package TricoCloneStatic
 */

get_header();
?>
<main id="inicio">
    <section class="hero">
        <div class="container hero__grid">
            <div>
                <h1><?php esc_html_e('Clone estático pronto para WordPress', 'trico-clone-static'); ?></h1>
                <p><?php esc_html_e('Ao instalar o tema, a página inicial já exibe este layout imediatamente para replicar o visual do site de referência.', 'trico-clone-static'); ?></p>
                <a class="btn btn--primary" href="#servicos"><?php esc_html_e('Ver serviços', 'trico-clone-static'); ?></a>
                <a class="btn btn--ghost" href="#sobre"><?php esc_html_e('Saiba mais', 'trico-clone-static'); ?></a>
            </div>

            <div class="mockup" aria-hidden="true">
                <div class="mockup__window">
                    <div class="mockup__line"></div>
                    <div class="mockup__line"></div>
                    <div class="mockup__line"></div>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="servicos">
        <div class="container">
            <h2 class="section-title"><?php esc_html_e('Seções do clone', 'trico-clone-static'); ?></h2>
            <div class="cards">
                <article class="card">
                    <h3><?php esc_html_e('Hero idêntico', 'trico-clone-static'); ?></h3>
                    <p><?php esc_html_e('Estrutura principal pronta para editar textos e imagens conforme o site original.', 'trico-clone-static'); ?></p>
                </article>
                <article class="card">
                    <h3><?php esc_html_e('Componentes estáticos', 'trico-clone-static'); ?></h3>
                    <p><?php esc_html_e('Cards, botões e seções criados para manter aparência consistente após instalação.', 'trico-clone-static'); ?></p>
                </article>
                <article class="card">
                    <h3><?php esc_html_e('Fácil customização', 'trico-clone-static'); ?></h3>
                    <p><?php esc_html_e('Troque cores, conteúdo e menu sem quebrar o layout base do clone.', 'trico-clone-static'); ?></p>
                </article>
            </div>
        </div>
    </section>

    <section class="section" id="sobre">
        <div class="container">
            <h2 class="section-title"><?php esc_html_e('Sobre este tema', 'trico-clone-static'); ?></h2>
            <p><?php esc_html_e('Este tema foi desenvolvido para entregar uma versão estática pronta, fazendo com que o WordPress exiba o mesmo estilo visual logo após a ativação.', 'trico-clone-static'); ?></p>
        </div>
    </section>
</main>
<?php
get_footer();
