<?php

namespace Plugins\WidgetBuilder\Widgets\landlord\Pricing;

use App\Models\PricePlan;
use Xgenious\PageBuilder\Core\BaseWidget;
use Xgenious\PageBuilder\Core\ControlManager;
use Xgenious\PageBuilder\Core\FieldManager;
use Xgenious\PageBuilder\Core\WidgetCategory;

class PricingOne extends BaseWidget
{
    protected function getWidgetType(): string
    {
        return 'pricing_one';
    }

    protected function getWidgetName(): string
    {
        return 'Pricing One';
    }

    protected function getWidgetIcon(): string|array
    {
        return 'las la-tags';
    }

    protected function getWidgetDescription(): string
    {
        return 'Pricing plans section with monthly/yearly toggle, feature lists and CTA buttons';
    }

    protected function getCategory(): string
    {
        return WidgetCategory::THEME;
    }

    protected function getWidgetTags(): array
    {
        return ['pricing', 'plans', 'subscription', 'payment'];
    }

    public function getGeneralFields(): array
    {
        $control = new ControlManager();

        $control->addGroup('heading', 'Section Heading')
            ->registerField('badge_text', FieldManager::TEXT()
                ->setLabel('Badge Text')
                ->setDefault('Affordable and competitive pricing')
            )
            ->registerField('title', FieldManager::TEXT()
                ->setLabel('Heading')
                ->setDefault('Choose the plan that\'s right for your business.')
            )
            ->registerField('decorative_image', FieldManager::IMAGE()
                ->setLabel('Card Decorative Image')
                ->setDescription('Decorative dots/pattern image on pricing cards')
            )
            ->endGroup();

        $control->addGroup('plans', 'Pricing Plans')
            ->registerField('items_count', FieldManager::NUMBER()
                ->setLabel('Number of Plans to Show')
                ->setDefault(3)
                ->setMin(1)
            )
            ->registerField('order_by', FieldManager::SELECT()
                ->setLabel('Order By')
                ->setOptions([
                    'id' => 'ID',
                    'created_at' => 'Date',
                    'price' => 'Price',
                ])
                ->setDefault('id')
            )
            ->registerField('order', FieldManager::SELECT()
                ->setLabel('Order')
                ->setOptions([
                    'asc' => 'Ascending',
                    'desc' => 'Descending',
                ])
                ->setDefault('asc')
            )
            ->registerField('btn_text', FieldManager::TEXT()
                ->setLabel('Button Text')
                ->setDefault('Start Free Trial')
            )
            ->endGroup();

        return $control->getFields();
    }

    public function getStyleFields(): array
    {
        $control = new ControlManager();

        $control->addGroup('section_style', 'Section')
            ->registerField('section_bg', FieldManager::COLOR()
                ->setLabel('Section Background')
                ->setDefault('#ffffff')
            )
            ->registerField('padding_top', FieldManager::NUMBER()
                ->setLabel('Padding Top (px)')
                ->setDefault(144)
                ->setMin(0)
                ->setMax(300)
                ->setStep(5)
            )
            ->registerField('padding_bottom', FieldManager::NUMBER()
                ->setLabel('Padding Bottom (px)')
                ->setDefault(144)
                ->setMin(0)
                ->setMax(300)
                ->setStep(5)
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

        // Heading
        $headingGroup = $general['heading'] ?? [];
        $badgeText = $headingGroup['badge_text'] ?? 'Affordable and competitive pricing';
        $title = $headingGroup['title'] ?? 'Choose the plan that\'s right for your business.';
        $decorativeImage = $this->resolveImageUrl($headingGroup['decorative_image'] ?? '');

        // Plans
        $plansGroup = $general['plans'] ?? [];
        $itemsCount = (int) ($plansGroup['items_count'] ?? 3);
        $orderBy = $plansGroup['order_by'] ?? 'id';
        $order = $plansGroup['order'] ?? 'asc';
        $btnText = $plansGroup['btn_text'] ?? 'Start Free Trial';

        $allowedOrderBy = ['id', 'created_at', 'price'];
        if (!in_array($orderBy, $allowedOrderBy)) {
            $orderBy = 'id';
        }

        try {
            $pricePlans = PricePlan::where('status', 1)
                ->orderBy($orderBy, $order === 'desc' ? 'desc' : 'asc')
                ->get()
                ->groupBy('type')
                ->map(fn($group) => $group->take($itemsCount));
        } catch (\Exception $e) {
            return '';
        }

        if ($pricePlans->flatten()->isEmpty()) {
            return '';
        }

        $periodLabels = [
            0 => '/month',
            1 => '/year',
            2 => '/lifetime',
        ];

        $typeLabels = [
            0 => 'Monthly',
            1 => 'Annual',
            2 => 'Lifetime',
        ];

        // Build plans array per type
        $plansByType = [];
        foreach ($pricePlans as $type => $groupPlans) {
            $type = (int) $type;
            foreach ($groupPlans as $plan) {
                $featureMap = [
                    'product_permission_feature' => 'Products',
                    'page_permission_feature' => 'Pages',
                    'blog_permission_feature' => 'Blog',
                    'storage_permission_feature' => 'Storage (MB)',
                ];

                $features = [];
                foreach ($featureMap as $column => $label) {
                    $value = $plan->{$column};
                    if (is_null($value)) continue;
                    $display = $value == -1 ? 'Unlimited' : $value;
                    $features[] = $display . ' ' . $label;
                }

                try {
                    $btnUrl = route('landlord.frontend.plan.order', $plan->id);
                } catch (\Exception $e) {
                    $btnUrl = '#';
                }

                try {
                    $trialUrl = route('landlord.frontend.plan.view', [$plan->id, 'trial']);
                } catch (\Exception $e) {
                    $trialUrl = '#';
                }
//dd($plan->has_trial === 1);
                $plansByType[$type][] = [
                    'plan_name' => $plan->title ?? '',
                    'subtitle' => $plan->package_description ?? '',
                    'price' => '$' . number_format((float) $plan->price, 0),
                    'period' => $periodLabels[$type] ?? '/month',
                    'is_popular' => !empty($plan->package_badge),
                    'popular_text' => $plan->package_badge ?? 'Most Popular',
                    'features' => $features,
                    'btn_text' => $btnText,
                    'btn_url' => $btnUrl,
                    'has_free_trial' => $plan->has_trial === 1,
                    'trial_url' => $trialUrl,
                ];
            }
        }

        // Build available types in order (0, 1, 2)
        ksort($plansByType);
        $availableTypes = [];
        foreach ($plansByType as $type => $typePlans) {
            $availableTypes[] = [
                'key' => $type,
                'label' => $typeLabels[$type] ?? 'Type ' . $type,
            ];
        }

        return view('widgetbuilder::landlord.pricing.pricing', [
            'badgeText' => $badgeText,
            'title' => $title,
            'decorativeImage' => $decorativeImage,
            'availableTypes' => $availableTypes,
            'plansByType' => $plansByType,
        ])->render();
    }
}
