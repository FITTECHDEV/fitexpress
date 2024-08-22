<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Routing\Exceptions\InvalidSignatureException;
use Illuminate\Support\Facades\Log;
use RealRashid\SweetAlert\Facades\Alert;
use Symfony\Component\HttpFoundation\File\Exception\FileNotFoundException;
use Throwable;
use Illuminate\Database\QueryException;
class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (FileNotFoundException $e) {
            Log::info($e->getMessage());
        });

        $this->renderable(function (Exception $exception) {
            if ($exception instanceof \Illuminate\Session\TokenMismatchException) {
                return redirect()->route('login');
            }
        });

        $this->renderable(function (InvalidSignatureException $e) {
            abort(403);
        });
    }

    public function render($request, Throwable $exception)
    {
        // Handle database query exceptions specifically
        if ($exception instanceof QueryException) {
            // Log the detailed exception for internal review
            \Log::error('Database query error: ' . $exception->getMessage());

            // Return a custom error view with a friendly message
            return response()->view('errors.database', [], 500);
        }

        // Fallback to default exception handling for other exceptions
        return parent::render($request, $exception);
    }
}
