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

namespace Ymir\Cli\Executable;

use Ymir\Cli\Exception\Executable\ExecutableException;

class GitExecutable extends AbstractExecutable
{
    /**
     * {@inheritdoc}
     */
    public function getDisplayName(): string
    {
        return 'Git';
    }

    /**
     * {@inheritdoc}
     */
    public function getExecutable(): string
    {
        return 'git';
    }

    /**
     * Get the paths, relative to the given directory, of the tracked files that a ".gitignore" rule matches.
     *
     * Returns an empty array when git isn't installed or the directory isn't in a git repository.
     */
    public function getTrackedIgnoredFiles(string $directory): array
    {
        if (!$this->isInstalled()) {
            return [];
        }

        try {
            // LC_ALL=C keeps git's error messages in English so we can recognize a directory outside a repository.
            $output = $this->runWithArguments(['ls-files', '--cached', '--ignored', '--exclude-per-directory=.gitignore', '-z'], $directory, ['LC_ALL' => 'C'])->getOutput();
        } catch (ExecutableException $exception) {
            if (false !== stripos($exception->getMessage(), 'not a git repository')) {
                return [];
            }

            throw $exception;
        }

        return array_values(array_filter(explode("\0", $output), function (string $path): bool {
            return '' !== $path;
        }));
    }
}
