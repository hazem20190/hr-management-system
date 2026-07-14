<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: [
            __DIR__ . '/../routes/web.php',
            __DIR__ . '/../routes/system_setup.php',
            __DIR__ . '/../routes/user_roles.php',
            __DIR__ . '/../routes/auth.php',
            __DIR__ . '/../routes/settings.php',
            __DIR__ . '/../routes/employee.php',
            __DIR__ . '/../routes/attendance.php',
            __DIR__ . '/../routes/leave.php',
            __DIR__ . '/../routes/performance.php',
            __DIR__ . '/../routes/organization_structure.php',
            __DIR__ . '/../routes/EmployeeLifecycle.php',
            __DIR__ . '/../routes/recruitment.php',
            __DIR__ . '/../routes/training.php',
            __DIR__ . '/../routes/payroll.php',
            __DIR__ . '/../routes/asset.php',
            __DIR__ . '/../routes/docs.php',

        ],
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();