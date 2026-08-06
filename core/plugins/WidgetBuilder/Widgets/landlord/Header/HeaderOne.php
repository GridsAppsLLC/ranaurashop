<?php

namespace Plugins\WidgetBuilder\Widgets\landlord\Header;

use Xgenious\PageBuilder\Core\BaseWidget;
use Xgenious\PageBuilder\Core\ControlManager;
use Xgenious\PageBuilder\Core\FieldManager;
use Xgenious\PageBuilder\Core\WidgetCategory;

class HeaderOne extends BaseWidget
{
    protected function getWidgetType(): string
    {
        return 'header_one';
    }

    protected function getWidgetName(): string
    {
        return 'Header One';
    }

    protected function getWidgetIcon(): string|array
    {
        return 'las la-heading';
    }

    protected function getWidgetDescription(): string
    {
        return __('Hero banner with heading, buttons, and a showcase image carousel slider');
    }

    protected function getCategory(): string
    {
        return WidgetCategory::THEME;
    }

    protected function getWidgetTags(): array
    {
        return ['header', 'hero', 'banner', 'slider', 'landing'];
    }

    public function getGeneralFields(): array
    {
        $control = new ControlManager();

        $control->addGroup('content', 'Content')
            ->registerField('title', FieldManager::TEXT()
                ->setLabel('Title')
                ->setDefault('Build Your <span class="highlighted-text">E-Commerce</span> Store Within Minutes')
                ->setDescription('Use <span class="highlighted-text">text</span> to highlight words')
            )
            ->registerField('subtitle', FieldManager::TEXT()
                ->setLabel('Subtitle Text')
                ->setDefault('Try Now. No credit card required.')
            )
            ->endGroup();

        $control->addGroup('buttons', 'Buttons')
            ->registerField('primary_button_text', FieldManager::TEXT()
                ->setLabel('Primary Button Text')
                ->setDefault('Start Free Trial')
            )
            ->registerField('primary_button_url', FieldManager::TEXT()
                ->setLabel('Primary Button URL')
                ->setDefault('#')
            )
            ->registerField('secondary_button_text', FieldManager::TEXT()
                ->setLabel('Secondary Button Text')
                ->setDefault('Watch Demo')
            )
            ->registerField('secondary_button_url', FieldManager::TEXT()
                ->setLabel('Secondary Button URL')
                ->setDefault('#')
            )
            ->endGroup();

        $control->addGroup('background', 'Background')
            ->registerField('background_image', FieldManager::IMAGE()
                ->setLabel('Background Image')
                ->setDescription('Dark overlay will be applied automatically')
            )
            ->registerField('background_video', FieldManager::VIDEO()
                ->setLabel('Background Video (optional)')
                ->setDescription('If set, replaces the background image')
            )
            ->endGroup();

        $control->addGroup('showcase', 'Showcase Slider')
            ->registerField('showcase_images', FieldManager::REPEATER()
                ->setLabel('Showcase Images')
                ->setItemLabel('Image')
                ->setAddButtonText('Add Image')
                ->setMin(1)
                ->setMax(20)
                ->setFields([
                    'image' => FieldManager::IMAGE()
                        ->setLabel('Screenshot / Mockup Image')
                        ->setRequired(true),
                ])
            )
            ->endGroup();

        $control->addGroup('slider_settings', 'Slider Settings')
            ->registerField('autoplay', FieldManager::TOGGLE()
                ->setLabel('Auto Play')
                ->setDefault(true)
            )
            ->registerField('autoplay_speed', FieldManager::NUMBER()
                ->setLabel('Auto Play Speed (ms)')
                ->setDefault(4000)
                ->setMin(1000)
                ->setMax(15000)
                ->setStep(500)
            )
            ->registerField('transition_speed', FieldManager::NUMBER()
                ->setLabel('Transition Speed (ms)')
                ->setDefault(500)
                ->setMin(200)
                ->setMax(2000)
                ->setStep(100)
            )
            ->endGroup();

        return $control->getFields();
    }

    public function getStyleFields(): array
    {
        $control = new ControlManager();

        $control->addGroup('section_style', 'Section')
            ->registerField('section_padding',FieldManager::DIMENSION()
                ->setLabel('Margin')
                ->setSides(['top', 'bottom'])
                ->asMargin()                      // preset: sides top/right/bottom/left, units px/em/rem/%
                ->setDefault(['top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'unit' => 'px'])
                ->setLinked(true)                  // link all sides together
                ->setAllowNegative(false)
                ->setSelectors(['{{WRAPPER}} .header_one_container_outer'])
            )
            ->endGroup();
        return $control->getFields();
    }

    private function resolveImageUrl($value): string
    {
        if (is_array($value)) {
            return $value['url'] ?? '';
        }
        return is_string($value) ? $value : '';
    }

    public function render(array $settings = []): string
    {
        $general = $settings['general'] ?? [];
        $style = $settings['style'] ?? [];

        // Content
        $content = $general['content'] ?? [];
        $title = $content['title'] ?? 'Build Your <span class="highlighted-text">E-Commerce</span> Store Within Minutes';
        $subtitle = $content['subtitle'] ?? 'Try Now. No credit card required.';

        // Buttons
        $buttons = $general['buttons'] ?? [];
        $primaryBtnText = $buttons['primary_button_text'] ?? 'Start Free Trial';
        $primaryBtnUrl = $buttons['primary_button_url'] ?? '#';
        $secondaryBtnText = $buttons['secondary_button_text'] ?? 'Watch Demo';
        $secondaryBtnUrl = $buttons['secondary_button_url'] ?? '#';

        // Background
        $bg = $general['background'] ?? [];
        $bgImage = $this->resolveImageUrl($bg['background_image'] ?? '');
        $bgVideo = $this->resolveImageUrl($bg['background_video'] ?? '');

        // Showcase images
        $showcase = $general['showcase'] ?? [];
        $showcaseItems = $showcase['showcase_images'] ?? [];
        $images = [];
        foreach ($showcaseItems as $item) {
            $url = $this->resolveImageUrl($item['image'] ?? '');
            if (!empty($url)) {
                $images[] = $url;
            }
        }

        // Slider settings
        $sliderSettings = $general['slider_settings'] ?? [];
        $autoplay = $sliderSettings['autoplay'] ?? true;
        $autoplaySpeed = (int)($sliderSettings['autoplay_speed'] ?? 4000);
        $transitionSpeed = (int)($sliderSettings['transition_speed'] ?? 500);

        return view('widgetbuilder::landlord.header.header_one', [
            'uid' => 'ho_' . uniqid(),
            'title' => $title,
            'subtitle' => $subtitle,
            'primaryBtnText' => $primaryBtnText,
            'primaryBtnUrl' => $primaryBtnUrl,
            'secondaryBtnText' => $secondaryBtnText,
            'secondaryBtnUrl' => $secondaryBtnUrl,
            'bgImage' => $bgImage,
            'bgVideo' => $bgVideo,
            'images' => $images,
            'autoplay' => $autoplay,
            'autoplaySpeed' => $autoplaySpeed,
            'transitionSpeed' => $transitionSpeed
        ])->render();
    }
}
