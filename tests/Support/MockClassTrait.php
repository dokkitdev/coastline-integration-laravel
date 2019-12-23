<?php

namespace App\Tests\Support;

use Illuminate\Support\Arr;

trait MockClassTrait
{
    /**
     * Mock selected class. Call chain should looks like:
     *
     * [
     *     [
     *         'method' => 'methodName',
     *         'arguments' => [
     *             0 => method of PHPUnit_Framework_Assert class, 0 argument assertion,
     *             ...
     *             n => method of PHPUnit_Framework_Assert class, n argument assertion
     *         ]
     *         'result' => any, correct fixture path or array with
     *     ]
     * ]
     *
     * @param string $class
     * @param array $callChain
     * @param bool $checkInvocationIndexes
     */
    public function mockClass(string $class, array $callChain, $checkInvocationIndexes = true)
    {
        $methods = array_unique(Arr::pluck($callChain, 'method'));
        $mock = $this
            ->getMockBuilder($class)
            ->setMethods($methods)
            ->getMock();

        foreach ($callChain as $index => $call) {
            $arguments = Arr::get($call, 'arguments', []);
            $result = $this->getMethodResult(Arr::get($call, 'result', ''));

            if ($checkInvocationIndexes) {
                $mocker = $mock->expects($this->at($index));
            } else {
                $mocker = $mock;
            }

            $mocker
                ->method($call['method'])
                ->with(...$arguments)
                ->willReturn($result);
        }

        $this->app->instance($class, $mock);
    }

    protected function getMethodResult($chainResult)
    {
        $fixtureData = (is_string($chainResult)) ? $this->getJsonFixture($chainResult, false) : $chainResult;

        return ($fixtureData === '') ? $chainResult : $fixtureData;
    }
}