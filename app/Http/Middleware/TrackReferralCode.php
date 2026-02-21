<?php


namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Agent;

class TrackReferralCode
{
    public function handle(Request $request, Closure $next)
    {
        $referralCode = $request->route('referralCode');

        if ($referralCode) {
            $agent = Agent::where('referral_code', $referralCode)
                ->where('is_active', true)
                ->first();

            if ($agent) {
                session(['referral_code' => $referralCode]);
                session(['agent_id' => $agent->id]);
                view()->share('agent', $agent);
                view()->share('referralCode', $referralCode);
            }

        } elseif (session('referral_code')) {
            $referralCode = session('referral_code');
            $agent = Agent::where('referral_code', $referralCode)
                ->where('is_active', true)
                ->first();

            if ($agent) {
                view()->share('agent', $agent);
                view()->share('referralCode', $referralCode);
            }
        }

        return $next($request);
    }
}