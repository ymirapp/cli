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

use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Finder\SplFileInfo;
use Ymir\Cli\Exception\Executable\ExecutableException;
use Ymir\Cli\Executable\GitExecutable;
use Ymir\Cli\ExecutionContext;
use Ymir\Cli\Project\EnvironmentConfiguration;

class CopyProjectFilesStep implements BuildStepInterface
{
    /**
     * The number of paths the warning lists before it summarizes them by directory.
     */
    private const MAX_LISTED_PATHS = 10;

    /**
     * The build directory where the project files are copied to.
     *
     * @var string
     */
    private $buildDirectory;

    /**
     * The file system.
     *
     * @var Filesystem
     */
    private $filesystem;

    /**
     * The Git executable.
     *
     * @var GitExecutable
     */
    private $gitExecutable;

    /**
     * The project directory where the project files are copied from.
     *
     * @var string
     */
    private $projectDirectory;

    /**
     * Constructor.
     */
    public function __construct(string $buildDirectory, Filesystem $filesystem, GitExecutable $gitExecutable, string $projectDirectory)
    {
        $this->buildDirectory = rtrim($buildDirectory, '/');
        $this->filesystem = $filesystem;
        $this->gitExecutable = $gitExecutable;
        $this->projectDirectory = rtrim($projectDirectory, '/');
    }

    /**
     * {@inheritdoc}
     */
    public function getDescription(): string
    {
        return 'Copying Project files';
    }

    /**
     * {@inheritdoc}
     */
    public function perform(ExecutionContext $context, EnvironmentConfiguration $environmentConfiguration): void
    {
        if ($this->filesystem->exists($this->buildDirectory)) {
            $this->filesystem->remove($this->buildDirectory);
        }

        $this->filesystem->mkdir($this->buildDirectory, 0755);
        $files = $context->getProjectConfiguration()->getProjectType()->getProjectFiles($this->projectDirectory);
        $includePaths = $environmentConfiguration->getBuildIncludePaths();

        if ($environmentConfiguration->isImageDeploymentType()) {
            $files->append([$this->getSplFileInfo('/.dockerignore')]);
        }

        if (!empty($includePaths)) {
            $files->append($context->getProjectConfiguration()->getProjectType()->getIncludedFiles($this->projectDirectory, $includePaths));
        }

        foreach ($files as $file) {
            $this->copyFile($file);
        }

        try {
            $trackedIgnoredFiles = array_flip($this->gitExecutable->getTrackedIgnoredFiles($this->projectDirectory));
        } catch (ExecutableException $exception) {
            $context->getOutput()->warning(sprintf('Unable to find committed files that ".gitignore" rules ignore, so the build may be missing some of them: %s', trim($exception->getMessage())));

            return;
        }

        if (empty($trackedIgnoredFiles)) {
            return;
        }

        // Symfony Finder versions disagree on whether a file inside an ignored directory can be re-included, so
        // tracked files that ".gitignore" rules match get copied here whatever the version. They come from a second
        // project file Finder because copying the paths directly would bypass the project type's exclusions, such as
        // the media directory.
        $copiedTrackedIgnoredFiles = [];

        foreach ($context->getProjectConfiguration()->getProjectType()->getProjectFiles($this->projectDirectory)->ignoreVCSIgnored(false) as $file) {
            $path = str_replace('\\', '/', $file->getRelativePathname());

            if (!isset($trackedIgnoredFiles[$path])) {
                continue;
            }

            $this->copyFile($file);
            $copiedTrackedIgnoredFiles[] = $path;
        }

        if (empty($copiedTrackedIgnoredFiles)) {
            return;
        }

        $output = $context->getOutput();

        $output->warning('Your ".gitignore" rules ignore these files committed to your git repository. They were copied into the build anyway, but you should fix the rules that match them:');
        $output->list($this->summarizePaths($copiedTrackedIgnoredFiles));
        $output->newLine();
    }

    /**
     * Copy an individual file or directory.
     */
    private function copyFile(SplFileInfo $file): void
    {
        $targetPath = $this->buildDirectory.'/'.$file->getRelativePathname();

        if ($file->isDir()) {
            $this->filesystem->mkdir($targetPath);
        } elseif ($file->isFile() && 0 === $file->getSize()) {
            $this->filesystem->mkdir(dirname($targetPath));
            $this->filesystem->touch($targetPath);
        } elseif ($file->isFile() && is_string($file->getRealPath())) {
            $this->filesystem->copy($file->getRealPath(), $targetPath);
        }
    }

    /**
     * Get a SplFileInfo object for a project file.
     */
    private function getSplFileInfo(string $path): SplFileInfo
    {
        return new SplFileInfo($this->projectDirectory.$path, $this->projectDirectory, $path);
    }

    /**
     * Summarize the given paths by directory, from the deepest directories that keep the list short enough to read.
     */
    private function summarizePaths(array $paths): array
    {
        if (count($paths) <= self::MAX_LISTED_PATHS) {
            return $paths;
        }

        $depth = max(array_map(function (string $path): int {
            return substr_count($path, '/');
        }, $paths));

        do {
            $groups = [];

            foreach ($paths as $path) {
                $segments = explode('/', $path);
                $group = count($segments) > $depth ? implode('/', array_slice($segments, 0, $depth)).'/' : $path;
                $groups[$group] = ($groups[$group] ?? 0) + 1;
            }

            --$depth;
        } while (count($groups) > self::MAX_LISTED_PATHS && $depth > 0);

        ksort($groups);

        return array_map(function (string $group, int $count): string {
            return str_ends_with($group, '/') ? sprintf('%s (%d %s)', $group, $count, 1 === $count ? 'file' : 'files') : $group;
        }, array_keys($groups), $groups);
    }
}
