<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Create Roles
        $roles = [
            'Admin',
            'Doctor',
            'Nurse',
            'Pharmacist',
            'HR Staff',
            'Receptionist',
        ];

        foreach ($roles as $role) {
            Role::create(['name' => $role]);
        }

        // Create Permissions
        $permissions = [
            // Patient
            'view patients', 'create patients', 'edit patients', 'delete patients',
            // Medical Records
            'view medical_records', 'create medical_records', 'edit medical_records', 'delete medical_records',
            // Appointments
            'view appointments', 'create appointments', 'edit appointments', 'delete appointments',
            // Inventory
            'view inventory', 'create inventory', 'edit inventory', 'delete inventory',
            // HR
            'view employees', 'create employees', 'edit employees', 'delete employees',
            'view attendance', 'manage attendance',
            'view payroll', 'manage payroll',
            // Billing
            'view bills', 'create bills', 'edit bills', 'delete bills',
            // Reports
            'view reports',
            // User Management
            'view users', 'create users', 'edit users', 'delete users',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Assign Permissions to Roles
        $adminRole = Role::findByName('Admin');
        $adminRole->givePermissionTo(Permission::all());

        $doctorRole = Role::findByName('Doctor');
        $doctorRole->givePermissionTo([
            'view patients', 'edit patients',
            'view medical_records', 'create medical_records', 'edit medical_records',
            'view appointments', 'edit appointments',
            'view bills',
        ]);

        $nurseRole = Role::findByName('Nurse');
        $nurseRole->givePermissionTo([
            'view patients',
            'view medical_records', 'create medical_records',
            'view appointments',
            'manage attendance',
        ]);

        $pharmacistRole = Role::findByName('Pharmacist');
        $pharmacistRole->givePermissionTo([
            'view patients',
            'view inventory', 'create inventory', 'edit inventory',
            'view bills',
        ]);

        $hrRole = Role::findByName('HR Staff');
        $hrRole->givePermissionTo([
            'view employees', 'create employees', 'edit employees',
            'view attendance', 'manage attendance',
            'view payroll', 'manage payroll',
        ]);

        $receptionistRole = Role::findByName('Receptionist');
        $receptionistRole->givePermissionTo([
            'view patients', 'create patients', 'edit patients',
            'view appointments', 'create appointments', 'edit appointments',
            'view bills', 'create bills',
        ]);
    }
}