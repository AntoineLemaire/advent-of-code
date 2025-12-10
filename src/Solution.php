<?php

declare(strict_types=1);

namespace AdventOfCode;

use Symfony\Component\Console\Output\ConsoleOutput;

abstract class Solution
{
    protected Input $input;
    protected ConsoleOutput $output;

    public function __construct(protected int $day, protected int $year, bool $isTest = false)
    {
        $this->input = new Input($day, $year, $isTest);
        $this->output = new ConsoleOutput();
    }
}
