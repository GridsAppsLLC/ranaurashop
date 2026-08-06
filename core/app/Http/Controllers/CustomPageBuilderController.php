<?php

namespace App\Http\Controllers;

use Xgenious\PageBuilder\Http\Controllers\PageBuilderUIController;

class CustomPageBuilderController extends PageBuilderUIController
{
    /**
     * Override edit method to detect landlord/tenant context
     */
    public function edit(int $pageId)
    {
        // Detect context from route prefix
        $routeName = request()->route()->getName();
        $context = str_starts_with($routeName, 'landlord.') ? 'landlord' : 'tenant';

        // You can use this context to:
        // 1. Load different page models
        // 2. Apply different middleware
        // 3. Use different views
        // 4. etc.

        // For now, just call parent
        return parent::edit($pageId);
    }

    /**
     * Alternative: Detect context from tenant() helper
     */
    public function editWithTenantCheck(int $pageId)
    {
        $isTenant = !is_null(tenant());
        $context = $isTenant ? 'tenant' : 'landlord';

        // Use $context for your logic

        return parent::edit($pageId);
    }
}
