<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

#[Signature('app:fix-client-permissions')]
#[Description('Fix client permissions to include view missions')]
class FixClientPermissions extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $clientRole = Role::where('name', 'Client')->first();
        $viewMissionsPermission = Permission::where('name', 'view missions')->first();
        
        if ($clientRole && $viewMissionsPermission) {
            $clientRole->givePermissionTo($viewMissionsPermission);
            $this->info('Client role updated with view missions permission');
        } else {
            $this->error('Could not find client role or view missions permission');
        }
        
        return 0;
    }
}
