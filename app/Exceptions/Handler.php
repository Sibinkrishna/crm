<?php

namespace App\Exceptions;

use Throwable;
use Illuminate\Auth\AuthenticationException;
use Spatie\Permission\Exceptions\UnauthorizedException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }
    public function render($request, Throwable $exception)
    {
        if ($exception instanceof UnauthorizedException) {

            // For AJAX requests
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Access denied'
                ], 403);
            }

            // Normal request → redirect back with toast message
            return redirect()
                ->back()
                ->with('error', 'Access denied. You do not have permission to access this.');
            }
            if ($exception instanceof AuthenticationException) {

                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Session expired. Please login again.',
                        'redirect' => route('admin.login')
                    ], 401);
                }

                return redirect()->route('admin.login');
            }

        return parent::render($request, $exception);
    }
}
