<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define all permissions based on the school management system
        $permissions = [
            // User Management
            'user-list', 'user-create', 'user-edit', 'user-delete',
            
            // Role & Permission Management
            'role-list', 'role-create', 'role-edit', 'role-delete',
            'permission-list', 'permission-create', 'permission-edit', 'permission-delete',
            
            // Student Management
            'student-list', 'student-create', 'student-edit', 'student-delete',
            'student-view', 'student-export', 'student-import',
            
            // Teacher Management
            'teacher-list', 'teacher-create', 'teacher-edit', 'teacher-delete',
            'teacher-view', 'teacher-export', 'teacher-import',
            
            // Classroom Management
            'classroom-list', 'classroom-create', 'classroom-edit', 'classroom-delete',
            'classroom-view', 'classroom-assign-students', 'classroom-assign-homeroom',
            
            // Subject Management
            'subject-list', 'subject-create', 'subject-edit', 'subject-delete',
            'subject-view', 'subject-assign-teacher',
            
            // Enrollment Management
            'enrollment-list', 'enrollment-create', 'enrollment-edit', 'enrollment-delete',
            'enrollment-view', 'enrollment-approve', 'enrollment-reject',
            
            // Teaching Assignment Management
            'teaching-assignment-list', 'teaching-assignment-create',
            'teaching-assignment-edit', 'teaching-assignment-delete',
            
            // Academic Year Management
            'academic-year-manage',
            
            // Reports
            'report-student', 'report-teacher', 'report-classroom',
            'report-enrollment', 'report-attendance',
        ];

        // Create all permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Create Roles
        $superAdmin = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $teacher = Role::firstOrCreate(['name' => 'teacher', 'guard_name' => 'web']);
        $student = Role::firstOrCreate(['name' => 'student', 'guard_name' => 'web']);
        $parent = Role::firstOrCreate(['name' => 'parent', 'guard_name' => 'web']);

        // Super Admin - Full Access
        $superAdmin->syncPermissions($permissions);

        // Admin - Manage everything except system settings
        $admin->syncPermissions([
            // User Management
            'user-list', 'user-create', 'user-edit', 'user-delete',
            
            // Role Management (view only)
            'role-list',
            
            // Student Management
            'student-list', 'student-create', 'student-edit', 'student-delete',
            'student-view', 'student-export', 'student-import',
            
            // Teacher Management
            'teacher-list', 'teacher-create', 'teacher-edit', 'teacher-delete',
            'teacher-view', 'teacher-export', 'teacher-import',
            
            // Classroom Management
            'classroom-list', 'classroom-create', 'classroom-edit', 'classroom-delete',
            'classroom-view', 'classroom-assign-students', 'classroom-assign-homeroom',
            
            // Subject Management
            'subject-list', 'subject-create', 'subject-edit', 'subject-delete',
            'subject-view', 'subject-assign-teacher',
            
            // Enrollment Management
            'enrollment-list', 'enrollment-create', 'enrollment-edit', 'enrollment-delete',
            'enrollment-view', 'enrollment-approve', 'enrollment-reject',
            
            // Teaching Assignment Management
            'teaching-assignment-list', 'teaching-assignment-create',
            'teaching-assignment-edit', 'teaching-assignment-delete',
            
            // Academic Year
            'academic-year-manage',
            
            // Reports
            'report-student', 'report-teacher', 'report-classroom',
            'report-enrollment', 'report-attendance',
        ]);

        // Teacher - Manage own classes and students
        $teacher->syncPermissions([
            // View students in their classes
            'student-list', 'student-view',
            
            // View other teachers
            'teacher-list', 'teacher-view',
            
            // View classrooms they teach
            'classroom-list', 'classroom-view',
            
            // View subjects they teach
            'subject-list', 'subject-view',
            
            // View enrollments in their classes
            'enrollment-list', 'enrollment-view',
            
            // View teaching assignments
            'teaching-assignment-list',
            
            // Reports for their classes
            'report-student', 'report-classroom', 'report-attendance',
        ]);

        // Student - View own data
        $student->syncPermissions([
            // View own student data
            'student-view',
            
            // View own classroom
            'classroom-view',
            
            // View subjects
            'subject-list', 'subject-view',
            
            // View teachers
            'teacher-list', 'teacher-view',
            
            // View own enrollment
            'enrollment-view',
        ]);

        // Parent - View child data
        $parent->syncPermissions([
            // View child student data
            'student-view',
            
            // View classroom
            'classroom-view',
            
            // View subjects
            'subject-list', 'subject-view',
            
            // View teachers
            'teacher-list', 'teacher-view',
            
            // View enrollment
            'enrollment-view',
            
            // View reports
            'report-student', 'report-attendance',
        ]);
    }
}
