<?php

declare(strict_types=1);

/*
 * This file is part of Ymir command-line tool.
 *
 * (c) Carl Alexander <support@ymirapp.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Ymir\Cli\Project\Build;

use Ymir\Cli\ExecutionContext;
use Ymir\Cli\Project\EnvironmentConfiguration;

interface BuildStepInterface
{
    /**
     * Get the description of the build step.
     */
    public function getDescription(): string;

    /**
     * Perform the build step.
     */
    public function perform(ExecutionContext $context, EnvironmentConfiguration $environmentConfiguration);
}
