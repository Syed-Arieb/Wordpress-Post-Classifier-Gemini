<?php
/**
 * Plugin Name: Post Classifier AI
 * Description: Automatically categorizes WordPress posts using Gemini AI.
 * Version: 1.0.0
 * Author: Syed Muhammad Arieb
 */

if (!defined('ABSPATH'))
    exit;

class SMA_AI_Classifier
{

    public function __construct()
    {
        add_action('publish_post', [$this, 'handle_classification'], 10, 2);
        add_action('admin_menu', [$this, 'create_settings_page']);
        add_action('admin_init', [$this, 'setup_settings_fields']);
    }

    /**
     * Logic to handle the post save event.
     */
    public function handle_classification($post_id, $post)
    {
        if ($post->post_type !== 'post' || wp_is_post_autosave($post_id)) {
            return;
        }

        // Temporary remove action to avoid loop
        remove_action('publish_post', [$this, 'handle_classification']);

        $ai_suggestion = $this->get_ai_suggestions($post->post_content);

        if ($ai_suggestion) {
            $this->assign_categories($post_id, $ai_suggestion);
        }

        // Re-add the action
        add_action('publish_post', [$this, 'handle_classification'], 10, 2);
    }

    /**
     * Connects to Gemini API.
     */
    private function get_ai_suggestions($content)
    {
        $stored_key = get_option('sma_ai_api_key');

        if (!$stored_key) {
            error_log('AI Classifier: API Key is missing in settings.');
            return false;
        }

        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-lite:generateContent?key=" . $stored_key;

        $prompt = "Suggest 3 relevant WordPress categories for this text. Return ONLY names separated by commas. Text: " . wp_trim_words($content, 100);

        $response = wp_remote_post($url, [
            'body' => json_encode([
                'contents' => [['parts' => [['text' => $prompt]]]]
            ]),
            'headers' => ['Content-Type' => 'application/json'],
            'timeout' => 15,
        ]);

        if (is_wp_error($response))
            return false;

        $data = json_decode(wp_remote_retrieve_body($response), true);
        return $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
    }

    /**
     * Processes and assigns categories, removing 'Uncategorized'.
     */
    private function assign_categories($post_id, $suggestions)
    {
        $names = explode(',', $suggestions);
        $ids = [];

        foreach ($names as $name) {
            $name = sanitize_text_field(trim($name));
            if (empty($name))
                continue;

            $term = term_exists($name, 'category');
            if (!$term) {
                $term = wp_insert_term($name, 'category');
            }

            if (!is_wp_error($term)) {
                $ids[] = (int) (is_array($term) ? $term['term_id'] : $term);
            }
        }

        if (!empty($ids)) {
            // Uncategorized fix
            wp_set_post_categories($post_id, $ids, false);
        }
    }

    /**
     * Create the menu item in the Sidebar
     */
    public function create_settings_page()
    {
        add_options_page(
            'Post Classifier AI Settings',
            'Post Classifier AI',
            'manage_options',
            'post-classifier-ai',
            [$this, 'render_settings_html']
        );
    }

    /**
     * Register the settings and fields
     */
    public function setup_settings_fields()
    {
        register_setting('sma_ai_group', 'sma_ai_api_key');

        add_settings_section('sma_main_section', 'API Configuration', null, 'post-classifier-ai');

        add_settings_field(
            'sma_api_key_field',
            'Gemini API Key',
            [$this, 'render_key_input'],
            'post-classifier-ai',
            'sma_main_section'
        );
    }

    /**
     * Render the API Key input field
     */
    public function render_key_input()
    {
        $value = get_option('sma_ai_api_key', '');
        echo '<input type="password" name="sma_ai_api_key" value="' . esc_attr($value) . '" class="regular-text">';
        echo '<p class="description">Enter your Gemini API key from Google AI Studio.</p>';
    }

    /**
     * The HTML for the full settings page
     */
    public function render_settings_html()
    {
        ?>
        <div class="wrap">
            <h1>AI Content Classifier Settings</h1>
            <form method="post" action="options.php">
                <?php
                settings_fields('sma_ai_group');
                do_settings_sections('post-classifier-ai');
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }
}

// Instantiate the class
new SMA_AI_Classifier();