<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\StaticOptionCentral;
use Illuminate\Support\Facades\Log;
use Modules\CpanelAutomation\Http\Services\CpanelHelper;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Events\DatabaseDeleted;
use Stancl\Tenancy\Events\DeletingDatabase;
use Stancl\Tenancy\Jobs\DeleteDatabase;

class DeleteDatabaseWithFallback extends DeleteDatabase
{


    public function handle()
    {
        event(new DeletingDatabase($this->tenant));

        try {
            // Try the default database deletion first
            $this->tenant->database()->manager()->deleteDatabase($this->tenant);
        } catch (\Exception $e) {
            Log::warning('Default database deletion failed: ' . $e->getMessage());

            // Get CPanel automation status
            $cpanelAutomationStatus = StaticOptionCentral::where('option_name', '_cpanel_automation_status')
                ->first()?->option_value;

            if ($cpanelAutomationStatus) {
                try {
                    // Get CPanel configuration from StaticOptionCentral
                    $cpanelHost = StaticOptionCentral::where('option_name', '_cpanel_url')->first()?->option_value;
                    $cpanelUsername = StaticOptionCentral::where('option_name', '_cpanel_username')->first()?->option_value;
                    $cpanelPassword = StaticOptionCentral::where('option_name', '_cpanel_access_token')->first()?->option_value;

                    $cpanel = new CpanelHelper(
                        cpanelUrl: $cpanelHost,
                        cpanelToken: $cpanelPassword,
                        cpanelUser: $cpanelUsername
                    );

                    // Get database information from tenant object (not from database, as tenant is already deleted)
                    // The tenant object still has the data in memory
                    $prefix = config('tenancy.database.prefix', '');
                    $suffix = config('tenancy.database.suffix', '');
                    $baseDatabaseName = $prefix . $this->tenant->getTenantKey() . $suffix;

                    $dbName = $this->tenant->getInternal('db_name') ?? $cpanelUsername . '_' . $baseDatabaseName;
                    $userName = $this->tenant->getInternal('db_username') ?? $cpanelUsername . '_' . substr($this->tenant->getTenantKey(), 0, 10);

                    // Delete database user
                    $cpanel->deleteDatabaseUser($userName);

                    // Delete database (use the full database name with cPanel prefix)
                    $cpanel->deleteDatabase($dbName);

                    Log::info('CPanel database deletion successful', [
                        'tenant_id' => $this->tenant->id,
                        'db_name' => $dbName,
                        'db_user' => $userName,
                    ]);

                    // Don't return early - let the DatabaseDeleted event fire below
                } catch (\Exception $cpanelError) {
                    Log::error('CPanel database deletion also failed: ' . $cpanelError->getMessage());
                    // Both methods failed, throw the CPanel error
                    throw $cpanelError;
                }
            } else {
                // CPanel automation not enabled and default deletion failed
                Log::error('Database deletion failed and CPanel automation is not enabled', [
                    'tenant_id' => $this->tenant->id,
                    'error' => $e->getMessage(),
                ]);
                throw $e;
            }
        }

        event(new DatabaseDeleted($this->tenant));
    }
}
