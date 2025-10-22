<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\HttpFoundation\Response;

class ResolveResource
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $route = $request->route();
        $parameters = $route->parameters();
        
        foreach ($parameters as $key => $value) {
            if ($value instanceof Model) {
                continue;
            }
            
            $parameter = $route->bindingFieldFor($key);
            $parameterClass = $route->getBindingCallback($key);
            
            if ($parameter && $parameterClass) {
                $model = $parameterClass::where($parameter, $value)->first();
                
                if (!$model) {
                    $class = class_basename($parameterClass);
                    throw new \App\Exceptions\CompteNotFoundException("$class introuvable.");
                }
                
                $route->setParameter($key, $model);
            }
        }

        return $next($request);
    }
}