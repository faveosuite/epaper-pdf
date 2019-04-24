<?php

namespace App\Http\Middleware;

use Closure;

class Redirect {

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next) {
        $root = $request->root(); //http://localhost/faveo/Faveo-Helpdesk-Pro-fork/public
        $url = $this->setAppUrl($request);
        if ($url == $root) {
            return $next($request);
        }
        $seg = "";
        $segments = $request->segments();
        if (count($segments) > 0) {
            foreach ($segments as $segment) {
                $seg .= "/" . $segment;
            }
        }
        $url = $url . $seg;
        return redirect($url);
    }

    public function setAppUrl($request)
    {
        $url = $request->root().'/probe.php';
    
        if (isInstall()) {
            $Option = \App\models\Option::where('option_name','url')->select('option_value')->first();
            if ($Option && $Option->option_value) {
                $url = $Option->option_value;
            }
        }
        return $url;
    }

}
