<?php

namespace Tests\Unit;

use Illuminate\Support\Facades\Route;
use ReflectionClass;
use ReflectionNamedType;
use ReflectionUnionType;
use Tests\TestCase;

class ControllerRouteParametersTest extends TestCase
{
    public function test_all_scalar_route_params_are_of_type_string()
    {
        $routes = Route::getRoutes()->getRoutes();
        $ignorePrefixes = ['__clockwork', 'clockwork'];

        foreach ($routes as $route) {
            foreach ($ignorePrefixes as $prefix) {
                if (str_starts_with($route->uri(), $prefix)) {
                    continue 2;
                }
            }

            $actionParts = explode('@', $route->getActionName());
            if (count($actionParts) !== 2) {
                continue;
            }

            [$controllerName, $methodName] = $actionParts;
            $class = new ReflectionClass($controllerName);
            $method = $class->getMethod($methodName);
            $params = $method->getParameters();

            foreach ($params as $param) {
                $type = $param->getType();
                $types = $type instanceof ReflectionUnionType ? $type->getTypes() : [$type];

                foreach ($types as $memberType) {
                    if (
                        $memberType instanceof ReflectionNamedType
                        && $memberType->isBuiltin()
                        && !in_array($memberType->getName(), ['string', 'null'], true)
                    ) {
                        $this->fail("Method {$controllerName}@{$methodName} accepts a non-allowed parameter type of '{$memberType->getName()}'");
                    }
                }
            }
        }

        $this->assertTrue(true);
    }
}
