<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use RootInc\LaravelAzureMiddleware\Azure as BaseAzure;
use Microsoft\Graph\Graph;
use Microsoft\Graph\Model\User as GraphUser;
use App\Models\User;
use App\Models\OfficeMapping;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Spatie\Permission\Exceptions\UnauthorizedException;
use Closure;

class AppAzure extends BaseAzure
{
    /**
     * Handle successful Azure authentication.
     *
     * @param Request $request
     * @param string $access_token
     * @param string $refresh_token
     * @param array $profile
     * @return mixed
     */
    
    protected function success(Request $request, $access_token, $refresh_token, $profile)
    {
        try {
            // Initialize Microsoft Graph API with access token
            $graph = new Graph();
            $graph->setAccessToken($access_token);

            // Fetch user details from Graph API
            $graph_user = $graph->createRequest("GET", "/me")
                ->setReturnType(GraphUser::class)
                ->execute();

            // Extract login ID from email (user principal name)
            $login_id = explode('@', $graph_user->getUserPrincipalName())[0];

            // Fetch local user from the database using the login ID
            $user = User::where('LoginID', $login_id)->first();

            if (!$user) {
                throw new Exception("User not found for LoginID: $login_id");
            }

            // Check if the user has the required permission
            if (!$user->hasPermissionTo('FIT-Express-Access')) {
                throw new UnauthorizedException('You do not have permission to access FIT Express');
            }

            // Log in the user using their EmployeeCode
            Auth::loginUsingId($user->EmployeeCode);

            // Store session data as per the original LoginController
            Session::put('SysCountryCode', $user->OfficeCode);
            $UserOfficeMappings = OfficeMapping::where('UserID', $user->ID)->get();
            Session::put('UserOfficeMappings', $UserOfficeMappings);

            // Optionally log the user's role or permissions (for debugging)
            Log::info('User ' . $user->LoginID . ' logged in with roles: ' . implode(', ', $user->getRoleNames()->toArray()));

            // Call parent success method for additional handling
            return parent::success($request, $access_token, $refresh_token, $profile);
        } catch (UnauthorizedException $ex) {
            Log::warning("User does not have required permissions: " . $ex->getMessage());
            Auth::logout();
            return redirect()->route('login')->withErrors('You do not have permission to access FIT Express.');
        } catch (Exception $ex) {
            Log::warning("Azure login error: " . $ex->getMessage());
            return redirect()->route('login')->withErrors('Azure login failed.');
        }
    }

// protected function success(Request $request, $access_token, $refresh_token, $profile)
// {
//     try {
//         $graph = new Graph();
//         $graph->setAccessToken($access_token);

//         $graph_user = $graph->createRequest("GET", "/me")
//             ->setReturnType(GraphUser::class)
//             ->execute();

//         $login_id = explode('@', $graph_user->getUserPrincipalName())[0];

//         // === EXTRA DEBUG FOR THIS USER ===
//         Log::info("=== AZURE LOGIN DEBUG START ===");
//         Log::info("Azure LoginID: " . $login_id);

//         $users = User::where('LoginID', $login_id)->get();
//         Log::info("Found users with this LoginID: " . $users->count());

//         $user = $users->first();

//         if (!$user) {
//             throw new Exception("User not found for LoginID: $login_id");
//         }

//         Log::info("User ID: " . $user->ID);
//         Log::info("EmployeeCode: " . $user->EmployeeCode);
//         Log::info("OfficeCode: " . $user->OfficeCode);
//         Log::info("Has Permission: " . ($user->hasPermissionTo('FIT-Express-Access') ? 'YES' : 'NO'));
//         Log::info("Roles: " . implode(', ', $user->getRoleNames()->toArray()));

//         // === LOGIN ===
//         Auth::login($user);                    // Changed from loginUsingId
//         $request->session()->regenerate(true); // Very important

//         // Store session data
//         Session::put('SysCountryCode', $user->OfficeCode ?? 'UNKNOWN');

//         $UserOfficeMappings = OfficeMapping::where('UserID', $user->ID)->get();
//         Session::put('UserOfficeMappings', $UserOfficeMappings);

//         Log::info("Session regenerated. Auth ID now: " . Auth::id());
//         Log::info("=== AZURE LOGIN DEBUG END ===");

//         return redirect()->intended('/dashboard')   // Change to your actual dashboard route
//                         ->with('success', 'Logged in successfully');

//     } catch (UnauthorizedException $ex) {
//         Log::warning("Permission error for {$login_id}: " . $ex->getMessage());
//         Auth::logout();
//         return redirect()->route('login')->withErrors('You do not have permission to access FIT Express.');
//     } catch (Exception $ex) {
//         Log::error("Azure login error for {$login_id}: " . $ex->getMessage(), ['trace' => $ex->getTraceAsString()]);
//         return redirect()->route('login')->withErrors('Login failed. Please contact admin.');
//     }
// }
    /**
     * Handle failed Azure authentication.
     *
     * @param Request $request
     * @param Exception $e
     * @return void
     */
    protected function fail(Request $request, Exception $e)
    {
        Log::warning("Azure authentication failed: " . $e->getMessage());
        // Optionally, redirect to a failure page or perform further error handling.
    }

    /**
     * Handle the callback from Azure with tokens.
     *
     * @param Request $request
     * @param Closure $next
     * @param string $access_token
     * @param string $refresh_token
     * @return mixed
     */
    protected function handlecallback(Request $request, Closure $next, $access_token, $refresh_token)
    {
        Log::notice("Handling Azure callback: " . json_encode($request->all()));

        // Optionally, additional logic before parent call
        return parent::handlecallback($request, $next, $access_token, $refresh_token);
    }

    /**
     * Handle redirect decision based on the current authentication state.
     *
     * @param Request $request
     * @return mixed
     */
    protected function redirect(Request $request)
    {
        if (Auth::check()) {
            Log::notice('User already authenticated, redirecting to Azure.');
            return $this->azure($request); // Custom Azure redirection if logged in
        } else {
            Log::notice('User not authenticated, redirecting to parent.');
            return parent::redirect($request); // Default parent redirection
        }
    }

    /**
     * Handle Azure logout and session clean-up.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function azurelogout(Request $request)
    {
        // Remove Azure tokens from the session
        $request->session()->forget(['_rootinc_azure_access_token', '_rootinc_azure_refresh_token']);

        // Redirect to Azure logout URL with post logout redirect
        $logoutUrl = $this->getLogoutUrl() . '?post_logout_redirect_uri=https://fitexpressuat.freightintime.com';

        return redirect()->away($logoutUrl);
    }
}
