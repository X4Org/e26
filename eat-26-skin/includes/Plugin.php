<?php

declare(strict_types=1);

namespace Eat26Skin;

final class Plugin
{
    public static function boot(): void
    {
        $plugin = new self();
        add_action('init', [$plugin, 'registerShortcodes']);
        add_action('rest_api_init', [$plugin, 'registerRest']);
        add_action('admin_menu', [$plugin, 'registerAdmin']);
        add_action('wp_ajax_eat26_skin_index', [$plugin, 'adminIndex']);
        add_action('wp_ajax_eat26_skin_delete', [$plugin, 'adminDelete']);
        add_action('admin_enqueue_scripts', [$plugin, 'enqueueAdmin']);
        // Block themes can render shortcodes before wp_enqueue_scripts runs.
        add_action('init', [$plugin, 'registerPublicAssets']);
    }

    public static function activate(): void
    {
        global $wpdb;
        Schema::ensure(new WpdbStore($wpdb));
    }

    public function registerPublicAssets(): void
    {
        wp_register_style('eat26-skin', plugins_url('assets/skin.css', EAT26_SKIN_FILE), [], '1.0.2');
        wp_register_script('eat26-skin', plugins_url('assets/skin.js', EAT26_SKIN_FILE), [], '1.0.2', true);
    }

    public function registerShortcodes(): void
    {
        add_shortcode('eat_26', function () {
            return $this->screening('eat26');
        });
        add_shortcode('eat_40', function () {
            return $this->screening('eat40');
        });
        add_shortcode('permission_eat_26_reproduce', function () {
            return $this->permission('eat26', 'reproduce');
        });
        add_shortcode('permission_eat_40_reproduce', function () {
            return $this->permission('eat40', 'reproduce');
        });
        add_shortcode('permission_eat_26_link', function () {
            return $this->permission('eat26', 'link');
        });
        add_shortcode('permission_eat_40_link', function () {
            return $this->permission('eat40', 'link');
        });
    }

    public function registerRest(): void
    {
        register_rest_route('eat-26-skin/v1', '/submit', [
            'methods' => 'POST',
            'permission_callback' => '__return_true',
            'callback' => [$this, 'restSubmit'],
        ]);
    }

    public function restSubmit(\WP_REST_Request $request): \WP_REST_Response
    {
        global $wpdb;
        $payload = $request->get_json_params();
        if (!is_array($payload) || $payload === []) {
            $payload = $request->get_params();
        }
        $ip = isset($_SERVER['REMOTE_ADDR']) ? (string) $_SERVER['REMOTE_ADDR'] : '';
        $result = (new SubmitHandler(new WpdbStore($wpdb), new ScratchState(), Clock::system()))
            ->handle($payload, $ip);

        return new \WP_REST_Response($result, $result['ok'] ? 200 : 400);
    }

    public function registerAdmin(): void
    {
        add_menu_page(
            'EAT-26 Skin Results',
            'EAT-26 Skin Results',
            'manage_options',
            'eat-26-skin-results',
            [$this, 'renderAdmin'],
            'dashicons-clipboard',
            26
        );
    }

    public function enqueueAdmin(string $hook): void
    {
        if ($hook !== 'toplevel_page_eat-26-skin-results') {
            return;
        }
        wp_enqueue_style('eat26-skin-admin', plugins_url('assets/admin.css', EAT26_SKIN_FILE), [], '1.0.1');
        wp_enqueue_script('eat26-skin-admin', plugins_url('assets/admin.js', EAT26_SKIN_FILE), [], '1.0.2', true);
        wp_localize_script('eat26-skin-admin', 'Eat26SkinAdmin', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('eat26_skin_admin'),
        ]);
    }

    public function renderAdmin(): void
    {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have sufficient permissions to access this page.'));
        }
        echo '<div class="wrap eat26-skin-admin">';
        echo '<h1>EAT-26 Skin Results</h1>';
        echo '<ul class="eat26-skin-tabs">';
        echo '<li><button type="button" data-bucket="eat26">EAT-26</button></li>';
        echo '<li><button type="button" data-bucket="eat40">EAT-40</button></li>';
        echo '<li><button type="button" data-bucket="perm">Permission</button></li>';
        echo '</ul>';
        echo '<div id="eat26-skin-export"></div>';
        echo '<div id="eat26-skin-table"></div>';
        echo '<div id="eat26-skin-pager"></div>';
        echo '</div>';
    }

    public function adminIndex(): void
    {
        if (!current_user_can('manage_options')) {
            wp_die(-1, 403);
        }
        check_ajax_referer('eat26_skin_admin', 'nonce');
        global $wpdb;
        $admin = new AdminQuery(new WpdbStore($wpdb));
        $bucket = isset($_REQUEST['test_type']) ? sanitize_text_field((string) $_REQUEST['test_type']) : 'eat26';
        if (!in_array($bucket, ['eat26', 'eat40', 'perm'], true)) {
            $bucket = 'eat26';
        }
        $year = isset($_REQUEST['year']) && $_REQUEST['year'] !== '' ? (int) $_REQUEST['year'] : null;
        $csv = isset($_REQUEST['csv']);

        if ($csv && $bucket !== 'perm') {
            $body = $admin->csv($bucket, $year);
            nocache_headers();
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="eat-26-skin-' . $bucket . '.csv"');
            echo $body;
            wp_die();
        }

        $offset = max(0, (int) ($_REQUEST['offset'] ?? 0));
        $page = intdiv($offset, AdminQuery::PAGE_SIZE);
        $listing = $admin->listings($bucket, [
            'order_by' => sanitize_text_field((string) ($_REQUEST['order_by'] ?? 'id')),
            'direction' => sanitize_text_field((string) ($_REQUEST['direction'] ?? 'DESC')),
            'page' => $page,
            'year' => $year,
        ]);
        wp_send_json($listing);
    }

    public function adminDelete(): void
    {
        if (!current_user_can('manage_options')) {
            wp_die(-1, 403);
        }
        check_ajax_referer('eat26_skin_admin', 'nonce');
        global $wpdb;
        $admin = new AdminQuery(new WpdbStore($wpdb));
        $bucket = isset($_REQUEST['test_type']) ? sanitize_text_field((string) $_REQUEST['test_type']) : 'eat26';
        if (!in_array($bucket, ['eat26', 'eat40', 'perm'], true)) {
            $bucket = 'eat26';
        }
        $id = (int) ($_REQUEST['id'] ?? 0);
        wp_send_json(['ok' => $admin->delete($bucket, $id)]);
    }

    private function screening(string $testType): string
    {
        wp_enqueue_style('eat26-skin');
        wp_enqueue_script('eat26-skin');
        wp_localize_script('eat26-skin', 'Eat26Skin', [
            'submitUrl' => rest_url('eat-26-skin/v1/submit'),
            'nonce' => wp_create_nonce('wp_rest'),
            'testType' => $testType,
            'testName' => Questions::testName($testType),
            'citation' => Questions::citation($testType),
            'questions' => array_map(static function (array $item) {
                return $item['question'];
            }, Questions::partB($testType)),
            'partC' => Questions::partC(),
            'menstrualIndex' => Questions::menstrualIndex(),
        ]);

        return SkinRenderer::screening($testType);
    }

    private function permission(string $testType, string $formType): string
    {
        wp_enqueue_style('eat26-skin');
        $message = '';
        $posted = [];
        if (isset($_POST['submit'])) {
            $posted = wp_unslash($_POST);
            global $wpdb;
            $result = (new PermissionHandler(new WpdbStore($wpdb), new WpMailer()))
                ->handle($testType, $formType, $posted);
            if (($result['error'] ?? '') === 'header_injection') {
                $message = 'Request could not be sent.';
            } elseif (!$result['ok']) {
                $message = 'Please fill in all required form fields.';
            } else {
                $message = 'Request submitted successfully.';
                $posted = [];
            }
        }

        return SkinRenderer::permission($testType, $formType, $posted, $message);
    }
}
