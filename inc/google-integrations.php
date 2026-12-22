<?php
/** CONFERP — Google integration configuration, isolated per WordPress site. */
defined( 'ABSPATH' ) || exit;

function conferp_google_integrations_config() {
    $data = get_option( 'conferp_google_integrations', array() );
    if ( ! is_array( $data ) || empty( $data['enabled'] ) || ( $data['site'] ?? '' ) !== home_url() ) return array();
    $gtm = $data['containerId'] ?? '';
    $ga = $data['measurementId'] ?? '';
    if ( ! is_string( $gtm ) || ! is_string( $ga ) || ! preg_match( '/^GTM-[A-Z0-9]+$/D', $gtm ) || ! preg_match( '/^G-[A-Z0-9]+$/D', $ga ) ) return array();
    return array( 'containerId' => $gtm, 'measurementId' => $ga );
}

add_action( 'admin_menu', function () {
    add_theme_page( 'Integrações Google', 'Integrações Google', 'manage_options', 'conferp-google', 'conferp_google_settings_page' );
} );
add_action( 'admin_init', function () {
    register_setting( 'conferp_google', 'conferp_google_integrations', array( 'type' => 'array', 'sanitize_callback' => 'conferp_google_sanitize' ) );
} );
function conferp_google_sanitize( $input ) {
    $input = is_array( $input ) ? $input : array();
    $gtm = is_string( $input['containerId'] ?? null ) ? strtoupper( trim( $input['containerId'] ) ) : '';
    $ga = is_string( $input['measurementId'] ?? null ) ? strtoupper( trim( $input['measurementId'] ) ) : '';
    $enabled = ! empty( $input['enabled'] );
    if ( ( $gtm !== '' && ! preg_match( '/^GTM-[A-Z0-9]+$/D', $gtm ) ) || ( $ga !== '' && ! preg_match( '/^G-[A-Z0-9]+$/D', $ga ) ) || ( $enabled && ( ! $gtm || ! $ga ) ) ) {
        add_settings_error( 'conferp_google_integrations', 'invalid_ids', 'Identificadores inválidos ou incompletos. Integração desativada; confira os campos.' );
        return array( 'enabled' => false, 'containerId' => '', 'measurementId' => '', 'site' => home_url() );
    }
    return array( 'enabled' => $enabled, 'containerId' => $gtm, 'measurementId' => $ga, 'site' => home_url() );
}
function conferp_google_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) return;
    $data = get_option( 'conferp_google_integrations', array() );
    if ( ! is_array( $data ) ) $data = array();
    $same_site = ( $data['site'] ?? '' ) === home_url();
    if ( ! $same_site ) $data = array();
    ?>
    <div class="wrap" style="max-width:960px">
        <h1>Integrações Google — Sistema CONFERP/CONRERPs</h1>
        <p>Configure exclusivamente as ferramentas analíticas deste Conselho. Este painel não aceita scripts HTML nem substitui a configuração do Google Tag Manager.</p>
        <?php settings_errors(); ?>
        <div class="notice notice-info inline"><p><strong>Privacidade por padrão:</strong> o banner nativo bloqueia o GTM até a autorização de Desempenho e análise. O Consent Mode v2 inicia com as quatro permissões negadas; somente analytics_storage é liberada. Publicidade permanece negada, inclusive em Aceitar todos.</p></div>
        <h2>1. Prepare as ferramentas antes de ativar</h2>
        <ol>
            <li>Crie uma propriedade GA4 e um fluxo Web exclusivos deste Conselho em <a href="https://analytics.google.com/">Google Analytics</a>.</li>
            <li>Crie um contêiner Web próprio no <a href="https://tagmanager.google.com/">Google Tag Manager</a>. Não cole o snippet padrão no tema, Elementor ou plugins.</li>
            <li>No GTM, crie uma Tag do Google com o mesmo ID G- informado abaixo. Use Initialization - All Pages, uma vez por página, e exija consentimento adicional analytics_storage.</li>
            <li>Não adicione tags de publicidade, HTML personalizado ou serviços externos sem revisão específica de consentimento. Publique o contêiner após validar a configuração.</li>
            <li>Consulte o <a href="<?php echo esc_url( get_template_directory_uri() . '/docs/manual-google.pdf' ); ?>">Manual de consentimento e integrações Google (PDF)</a> antes de ativar. Repita os testes de bloqueio, aceitação, revogação e relatório em tempo real.</li>
        </ol>
        <h2>2. Identificadores desta instalação</h2>
        <p>Site: <code><?php echo esc_html( home_url() ); ?></code> — Estado: <strong><?php echo conferp_google_integrations_config() ? 'Ativada (configuração local válida)' : 'Desativada'; ?></strong>. O estado não comprova publicação ou recebimento de dados.</p>
        <form method="post" action="options.php">
            <?php settings_fields( 'conferp_google' ); ?>
            <table class="form-table" role="presentation">
                <tr><th scope="row"><label for="conferp-gtm">ID do contêiner GTM</label></th><td><input class="regular-text" id="conferp-gtm" name="conferp_google_integrations[containerId]" value="<?php echo esc_attr( $data['containerId'] ?? '' ); ?>" placeholder="GTM-XXXXXXX"><p class="description">Identificador usado para carregar o contêiner somente após autorização analítica.</p></td></tr>
                <tr><th scope="row"><label for="conferp-ga">ID de medição GA4</label></th><td><input class="regular-text" id="conferp-ga" name="conferp_google_integrations[measurementId]" value="<?php echo esc_attr( $data['measurementId'] ?? '' ); ?>" placeholder="G-XXXXXXXXXX"><p class="description">Deve corresponder à tag publicada no GTM. Usado também para desabilitar a coleta GA4 na revogação; não instala GA4 diretamente.</p></td></tr>
                <tr><th scope="row">Ativação</th><td><label><input type="checkbox" name="conferp_google_integrations[enabled]" value="1" <?php checked( ! empty( $data['enabled'] ) ); ?>> Ativar após concluir a configuração e consultar o manual.</label></td></tr>
            </table>
            <?php submit_button(); ?>
        </form>
        <h2>3. Validação obrigatória após salvar</h2>
        <p>Limpe o cache do portal. Em janela anônima, confirme ausência de GTM e GA4 antes da escolha e após recusa; aceite análise e confirme eventos no GA4. Revogue em Política de Cookies → Gerenciar cookies e confira cookies e requisições. Em migrações ou clonagens, configure novamente os IDs: a integração fica desativada quando o endereço do site muda.</p>
        <p><strong>Atenção:</strong> o GTM pode executar outras tags. A configuração do contêiner é responsabilidade do administrador; este painel não audita nem restringe internamente tags de terceiros. Google Fonts e outros serviços do portal exigem avaliação separada.</p>
    </div>
    <?php
}
