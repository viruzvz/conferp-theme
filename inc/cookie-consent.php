<?php
/** CONFERP — Cookie consent interface. */
defined( 'ABSPATH' ) || exit;
function conferp_cookie_consent_render() {
?>
<section id="conferp-cookie-consent" class="conferp-cookie-consent" aria-labelledby="conferp-cookie-title" hidden>
    <h2 id="conferp-cookie-title" tabindex="-1">Sua privacidade é importante</h2>
    <p>Utilizamos cookies e tecnologias semelhantes para o funcionamento do portal. Você pode escolher se autoriza tecnologias não essenciais. <a href="<?php echo esc_url( home_url( '/politica-de-cookies/' ) ); ?>">Conheça nossa Política de Cookies.</a></p>
    <div id="conferp-cookie-preferences" hidden>
        <fieldset><legend>Preferências de cookies</legend>
            <p><strong>Estritamente necessários</strong> — Sempre ativos.</p>
            <label><input type="checkbox" name="analytics"> Desempenho e análise</label>
            <label><input type="checkbox" name="external"> Serviços externos opcionais</label>
        </fieldset>
        <button type="button" class="btn-conferp btn-conferp-primary" data-consent-action="save">Salvar preferências</button>
        <p class="conferp-cookie-consent__help">Você pode alterar suas preferências ou revogar seu consentimento a qualquer momento. Acesse nossa <a href="<?php echo esc_url( home_url( '/politica-de-cookies/' ) ); ?>">Política de Cookies</a> e clique em “Gerenciar cookies”.</p>
    </div>
    <div class="conferp-cookie-consent__actions">
        <button type="button" class="btn-conferp btn-conferp-primary" data-consent-action="reject">Recusar não essenciais</button>
        <button type="button" class="btn-conferp btn-conferp-primary" data-consent-action="accept">Aceitar todos</button>
        <button type="button" class="btn-conferp btn-conferp-outline" data-consent-action="settings" aria-expanded="false" aria-controls="conferp-cookie-preferences">Configurar preferências</button>
    </div>
</section>
<?php
}
add_action( 'wp_footer', 'conferp_cookie_consent_render', 5 );
