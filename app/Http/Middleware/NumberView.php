<?php

namespace App\Http\Middleware;

use App\Models\Good;
use App\Models\Post;
use Closure;

class NumberView
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {

        $item = null;
        if (str_contains($request->fullUrl(), 'blog')) {
            $item = Post::with('numberViews')->where('url', $request->url)->first();
        }
        if (str_contains($request->fullUrl(), 'shop')) {
            $item = Good::with('numberViews')->where('url', $request->url)->first();
        }
        $client_ip = $request->getClientIp();
        if (!filter_var($client_ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) return $next($request);
        if (is_null($item)) return $next($request);
        if (is_null($item->numberViews->unique_ip)) {
            $ip[] = $client_ip;
            $item->numberViews->update([
                'unique_ip' => \GuzzleHttp\json_encode($ip),
                'show_count' => 1,
                'show_count_ip' => 1,
            ]);
            return $next($request);
        } else {
            $array_ip = \GuzzleHttp\json_decode($item->numberViews->unique_ip);
            $item->numberViews->update([
                'show_count' => ++$item->numberViews->show_count,
            ]);
            foreach ($array_ip as $ip) {
                if ($ip == $client_ip) {
                    return $next($request);
                }
            }
            array_push($array_ip, $client_ip);
            $item->numberViews->update([
                'show_count_ip' => ++$item->numberViews->show_count_ip,
                'unique_ip' => \GuzzleHttp\json_encode($array_ip),
            ]);
            return $next($request);
        }


    }

}
