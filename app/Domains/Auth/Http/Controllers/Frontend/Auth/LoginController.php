<?php

namespace App\Domains\Auth\Http\Controllers\Frontend\Auth;

use App\Domains\Auth\Events\User\UserLoggedIn;
use App\Rules\Captcha;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Laragear\TwoFactor\Facades\Auth2FA;
use App\Rules\PasswordRules;
use App\Models\Sede;
/**
 * Class LoginController.
 */
class LoginController
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;
    

    /**
     * Where to redirect users after login.
     *
     * @return string
     */
    public function redirectPath()
    {
        return route(homeRoute());
    }

    /**
     * Show the application's login form.
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function showLoginForm()
    {
        //$sedes = Sede::where('estado','=','1')->pluck('denominacion', 'id');
        return view('frontend.auth.login');
    }

    /**
     * Validate the user login request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function validateLogin(Request $request)
    {
        // Second step of a 2FA login: only the code is posted, the credentials
        // were kept in the session by laragear/two-factor (see attemptLogin).
        if ($request->has('2fa_code') && $request->session()->has(config('two-factor.login.key', '_2fa_login'))) {
            $request->validate(['2fa_code' => ['required', 'string', 'max:20']]);

            return;
        }

        $request->validate([
            //'sede' => ['required'],
            $this->username() => ['required', 'max:255', 'string'],
            'password' => array_merge(['max:100'], PasswordRules::login()),
            'g-recaptcha-response' => ['required_if:captcha_status,true', new Captcha],
        ], [
            'g-recaptcha-response.required_if' => __('validation.required', ['attribute' => 'captcha']),
        ]);
    }

    /**
     * Overidden for 2FA
     * https://github.com/Laragear/TwoFactor#logging-in
     *
     * Attempt to log the user into the application. When the user has Two
     * Factor Authentication enabled, Auth2FA answers with the code form
     * (resources/views/vendor/two-factor/login.blade.php) and the login is
     * completed once the code is posted back to this same route.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    protected function attemptLogin(Request $request)
    {
        try {
            return Auth2FA::view('two-factor::login')->attempt(
                $this->credentials($request),
                $request->filled('remember')
            );
        } catch (HttpResponseException $exception) {
            $this->incrementLoginAttempts($request);

            throw $exception;
        }
    }

    /**
     * The user has been authenticated.
     *
     * @param  Request  $request
     * @param $user
     * @return mixed
     */
    protected function authenticated(Request $request, $user)
    {
        /*
        //print($user); exit();
        $sedes_id = $user->sedes->pluck('id')->toArray();
        $sede_id = (int)$request->sede;
        $es_sede = in_array($sede_id , $sedes_id);

        if (! $es_sede) {
            auth()->logout();

            return redirect()->route('frontend.auth.login')->withFlashDanger(__('Your account has been deactivated.'));
        }
        */
        
        $id_sede = auth()->user()->id_sede;
        //print($id_sede); exit();
        //$id_sede = $request->input('sede');                
        $sede = Sede::find($id_sede);

        //print($id_sede); exit();
        session(['id_sede' => $id_sede]);
        session(['denominacion_sede' => $sede->denominacion]);
        session(['id_afectacion_sede' => $sede->id_afectacion]);

        if (! $user->isActive()) {
            auth()->logout();

            return redirect()->route('frontend.auth.login')->withFlashDanger(__('Your account has been deactivated.'));
        }

        event(new UserLoggedIn($user));

        if (config('boilerplate.access.user.single_login')) {
            auth()->logoutOtherDevices($request->password);
        }
    }
}
