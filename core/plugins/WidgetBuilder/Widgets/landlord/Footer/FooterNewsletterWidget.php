<?php

namespace Plugins\WidgetBuilder\Widgets\landlord\Footer;

use App\Helpers\SanitizeInput;
use Plugins\PageBuilder\Fields\Text;
use Plugins\WidgetBuilder\WidgetBase;

class FooterNewsletterWidget extends WidgetBase
{
    public function admin_render()
    {
        $output = $this->admin_form_before();
        $output .= $this->admin_form_start();
        $output .= $this->default_fields();

        $widget_saved_values = $this->get_settings();

        $output .= Text::get([
            'name' => 'heading',
            'label' => __('Heading'),
            'value' => $widget_saved_values['heading'] ?? null
        ]);

        $output .= Text::get([
            'name' => 'button_text',
            'label' => __('Button Text'),
            'value' => $widget_saved_values['button_text'] ?? null
        ]);

        $output .= Text::get([
            'name' => 'disclaimer',
            'label' => __('Disclaimer Text'),
            'value' => $widget_saved_values['disclaimer'] ?? null
        ]);

        $output .= $this->admin_form_submit_button();
        $output .= $this->admin_form_end();
        $output .= $this->admin_form_after();

        return $output;
    }

    public function frontend_render()
    {
        $widget_saved_values = $this->get_settings();
        $heading = SanitizeInput::esc_html($widget_saved_values['heading'] ?? 'Join our newsletter to stay updated on new features and releases');
        $button_text = SanitizeInput::esc_html($widget_saved_values['button_text'] ?? 'Start Free Trial');
        $disclaimer = SanitizeInput::esc_html($widget_saved_values['disclaimer'] ?? 'Subscribe to agree to our Privacy Policy and get updates');

        $action_url = route('landlord.frontend.newsletter.store.ajax');
        $csrf_token = csrf_token();

        return <<<HTML
            <div class="col-span-4 mt-3">
                <p class="max-w-[333px] w-full text-gray-900 font-medium mb-4 leading-snug">{$heading}</p>
                <form action="{$action_url}" method="POST" class="newsletter-form-widget">
                    <input type="hidden" name="_token" value="{$csrf_token}">
                    <div class="flex items-center justify-center flex-wrap gap-2 mb-3">
                        <input type="email" name="email" placeholder="Email"
                            class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-teal-600">
                        <button type="submit"
                            class="px-5 py-2 bg-primary text-white text-sm font-medium rounded-lg hover:bg-teal-800 whitespace-nowrap">{$button_text}</button>
                    </div>
                </form>
                <p class="text-gray-500 text-xs">{$disclaimer}</p>
            </div>
HTML;
    }

    public function widget_title()
    {
        return __('New Footer: Newsletter');
    }

    public function enable(): bool
    {
        return is_null(tenant());
    }
}
