<style>
    :root {
        --main-color-one: {{get_static_option('main_color_one') ?? '#F04751'}};
        --main-color-one-rgb: {{get_static_option('main_color_one') ? str_replace(['rgb','(',')'], '',get_static_option('main_color_one')) : '240, 72, 83'}};
        --main-color-two: {{get_static_option('main_color_two') ?? '#FF805D'}};
        --main-color-two-rgb: {{get_static_option('main_color_two') ? str_replace(['rgb','(',')'], '',get_static_option('main_color_two')) : '255, 128, 93'}};
        --main-color-three: {{get_static_option('main_color_three') ?? '#599A8D'}};
        --main-color-three-rgb: {{get_static_option('main_color_three') ? str_replace(['rgb','(',')'], '',get_static_option('main_color_three')) : '89, 154, 141'}};
        --main-color-four: {{get_static_option('main_color_four') ?? '#1E88E5'}};
        --main-color-four-rgb: {{get_static_option('main_color_four') ? str_replace(['rgb','(',')'], '',get_static_option('main_color_four')) : '30, 136, 229'}};
        --secondary-color: {{get_static_option('secondary_color') ?? '#F7A3A8'}};
        --secondary-color-rgb: {{get_static_option('secondary_color') ? str_replace(['rgb','(',')'], '',get_static_option('secondary_color')) : '247, 163, 168'}};
        --secondary-color-two: {{get_static_option('secondary_color_two') ?? '#ffdcd2'}};
        --secondary-color-two-rgb: {{get_static_option('secondary_color_two') ? str_replace(['rgb','(',')'], '',get_static_option('secondary_color_two')) : '255, 220, 210'}};
        --section-bg-1: {{get_static_option('section_bg_1') ?? '#FFFBFB'}};
        --section-bg-2: {{get_static_option('section_bg_2') ?? '#FFF6EE'}};
        --section-bg-3: {{get_static_option('section_bg_3') ?? '#F4F8FB'}};
        --section-bg-4: {{get_static_option('section_bg_4') ?? '#F2F3FB'}};
        --section-bg-5: {{get_static_option('section_bg_5') ?? '#F9F5F2'}};
        --section-bg-6: {{get_static_option('section_bg_6') ?? '#E5EFF8'}};
        --heading-color: {{get_static_option('heading_color') ?? '#333333'}};
        --body-color: {{get_static_option('body_color') ?? '#666666'}};
        --light-color: {{get_static_option('light_color') ?? '#666666'}};
        --extra-light-color: {{get_static_option('extra_light_color') ?? '#888888'}};
        --review-color: {{get_static_option('review_color') ?? '#FABE50'}};
        --new-color: {{get_static_option('new_color') ?? '#5AB27E'}};

        --heading-font: "{{get_static_option('heading_font_family') ?? 'Roboto Slab'}}",serif;
        --body-font: "{{get_static_option('body_font_family') ?? 'Manrope'}}",sans-serif;
    }
</style>
