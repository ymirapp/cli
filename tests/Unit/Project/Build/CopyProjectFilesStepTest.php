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

namespace Ymir\Cli\Tests\Unit\Project\Build;

use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;
use Ymir\Cli\Console\Output;
use Ymir\Cli\Executable\GitExecutable;
use Ymir\Cli\Executable\WpCliExecutable;
use Ymir\Cli\ExecutionContext;
use Ymir\Cli\GitHubClient;
use Ymir\Cli\Process\Process;
use Ymir\Cli\Project\Build\CopyProjectFilesStep;
use Ymir\Cli\Project\EnvironmentConfiguration;
use Ymir\Cli\Project\ProjectConfiguration;
use Ymir\Cli\Project\Type\ProjectTypeInterface;
use Ymir\Cli\Project\Type\WordPressProjectType;
use Ymir\Cli\Tests\TestCase;

class CopyProjectFilesStepTest extends TestCase
{
    private $tempDirectory;

    protected function setUp(): void
    {
        $tempDirectory = sys_get_temp_dir().'/'.uniqid('ymir-test');

        (new Filesystem())->mkdir($tempDirectory.'/project');

        $this->tempDirectory = realpath($tempDirectory);
    }

    protected function tearDown(): void
    {
        (new Filesystem())->remove($this->tempDirectory);
    }

    public function testGetDescription(): void
    {
        $step = new CopyProjectFilesStep('build', \Mockery::mock(Filesystem::class), \Mockery::mock(GitExecutable::class), 'project');

        $this->assertSame('Copying Project files', $step->getDescription());
    }

    public function testPerformCopiesEmptyFileInSubdirectory(): void
    {
        $context = \Mockery::mock(ExecutionContext::class);
        $environmentConfiguration = \Mockery::mock(EnvironmentConfiguration::class);
        $projectConfiguration = \Mockery::mock(ProjectConfiguration::class);
        $projectType = \Mockery::mock(ProjectTypeInterface::class);
        $filesystem = new Filesystem();
        $tempDir = sys_get_temp_dir().'/ymir-test-'.uniqid();
        $buildDir = $tempDir.'/build';

        $projectConfiguration->shouldReceive('getProjectType')->andReturn($projectType);
        $context->shouldReceive('getProjectConfiguration')->andReturn($projectConfiguration);
        $environmentConfiguration->shouldReceive('getBuildIncludePaths')->andReturn([]);
        $environmentConfiguration->shouldReceive('isImageDeploymentType')->andReturn(false);

        $emptyFile = \Mockery::mock(SplFileInfo::class);
        $emptyFile->shouldReceive('isFile')->andReturn(true);
        $emptyFile->shouldReceive('isDir')->andReturn(false);
        $emptyFile->shouldReceive('getSize')->andReturn(0);
        $emptyFile->shouldReceive('getRelativePathname')->andReturn('subdir/empty.txt');
        $emptyFile->shouldReceive('getPathname')->andReturn('subdir/empty.txt');

        $projectType->shouldReceive('getProjectFiles')->andReturn(Finder::create()->append([$emptyFile]));

        $step = new CopyProjectFilesStep($buildDir, $filesystem, $this->getGitExecutableWithoutTrackedIgnoredFiles(), $tempDir.'/project');

        try {
            $step->perform($context, $environmentConfiguration);
            $this->assertFileExists($buildDir.'/subdir/empty.txt');
        } finally {
            $filesystem->remove($tempDir);
        }
    }

    public function testPerformCopiesEmptyFilesUsingTouch(): void
    {
        $context = \Mockery::mock(ExecutionContext::class);
        $environmentConfiguration = \Mockery::mock(EnvironmentConfiguration::class);
        $filesystem = \Mockery::mock(Filesystem::class);
        $projectConfiguration = \Mockery::mock(ProjectConfiguration::class);
        $projectType = \Mockery::mock(ProjectTypeInterface::class);

        $projectConfiguration->shouldReceive('getProjectType')->andReturn($projectType);
        $context->shouldReceive('getProjectConfiguration')->andReturn($projectConfiguration);
        $environmentConfiguration->shouldReceive('getBuildIncludePaths')->andReturn([]);
        $environmentConfiguration->shouldReceive('isImageDeploymentType')->andReturn(false);

        $filesystem->shouldReceive('exists')->andReturn(false);
        $filesystem->shouldReceive('mkdir')->with('build', 0755);
        $filesystem->shouldReceive('mkdir')->with('build');

        $emptyFile = \Mockery::mock(SplFileInfo::class);
        $emptyFile->shouldReceive('isFile')->andReturn(true);
        $emptyFile->shouldReceive('isDir')->andReturn(false);
        $emptyFile->shouldReceive('getSize')->andReturn(0);
        $emptyFile->shouldReceive('getRelativePathname')->andReturn('empty.txt');
        $emptyFile->shouldReceive('getPathname')->andReturn('empty.txt');

        $notEmptyFile = \Mockery::mock(SplFileInfo::class);
        $notEmptyFile->shouldReceive('isFile')->andReturn(true);
        $notEmptyFile->shouldReceive('isDir')->andReturn(false);
        $notEmptyFile->shouldReceive('getSize')->andReturn(10);
        $notEmptyFile->shouldReceive('getRelativePathname')->andReturn('not_empty.txt');
        $notEmptyFile->shouldReceive('getPathname')->andReturn('not_empty.txt');
        $notEmptyFile->shouldReceive('getRealPath')->andReturn('/path/to/not_empty.txt');

        $projectType->shouldReceive('getProjectFiles')->andReturn(Finder::create()->append([$emptyFile, $notEmptyFile]));

        $filesystem->shouldReceive('touch')->once()->with('build/empty.txt');
        $filesystem->shouldReceive('copy')->once()->with('/path/to/not_empty.txt', 'build/not_empty.txt');

        $step = new CopyProjectFilesStep('build', $filesystem, $this->getGitExecutableWithoutTrackedIgnoredFiles(), 'project');

        $step->perform($context, $environmentConfiguration);
    }

    public function testPerformCopiesFiles(): void
    {
        $context = \Mockery::mock(ExecutionContext::class);
        $environmentConfiguration = \Mockery::mock(EnvironmentConfiguration::class);
        $filesystem = \Mockery::mock(Filesystem::class);
        $projectConfiguration = \Mockery::mock(ProjectConfiguration::class);
        $projectType = \Mockery::mock(ProjectTypeInterface::class);

        $projectConfiguration->shouldReceive('getProjectType')->andReturn($projectType);
        $context->shouldReceive('getProjectConfiguration')->andReturn($projectConfiguration);
        $environmentConfiguration->shouldReceive('getBuildIncludePaths')->andReturn([]);
        $environmentConfiguration->shouldReceive('getDeploymentType')->andReturn('zip');
        $environmentConfiguration->shouldReceive('isImageDeploymentType')->andReturn(false);

        $filesystem->shouldReceive('exists')->once()
                   ->with('build')
                   ->andReturn(true);
        $filesystem->shouldReceive('remove')->once()
                   ->with('build');
        $filesystem->shouldReceive('mkdir')->once()
                   ->with('build', 0755);

        $projectType->shouldReceive('getProjectFiles')->once()
                    ->with('project')
                    ->andReturn(Finder::create()->append([]));

        $step = new CopyProjectFilesStep('build', $filesystem, $this->getGitExecutableWithoutTrackedIgnoredFiles(), 'project');

        $step->perform($context, $environmentConfiguration);
    }

    public function testPerformCopiesTrackedFilesThatGitignoreRulesIgnore(): void
    {
        $this->createProjectFiles([
            '.gitignore' => "wp-content/themes/*\n!wp-content/themes/ymir/**\nwp-content/uploads/\n",
            'index.php' => '<?php',
            'wp-content/themes/twentytwenty/style.css' => 'untracked',
            'wp-content/themes/ymir/index.php' => '<?php',
            'wp-content/uploads/photo.jpg' => 'tracked',
        ]);
        $this->trackFiles(['.gitignore', 'index.php', 'wp-content/themes/ymir/index.php', 'wp-content/uploads/photo.jpg']);

        $output = \Mockery::mock(Output::class);
        $output->shouldReceive('warning')->once();
        $output->shouldReceive('list')->once()->with(['wp-content/themes/ymir/index.php']);
        $output->shouldReceive('newLine')->once();

        $this->performWithWordPressProject($output);

        $this->assertFileExists($this->tempDirectory.'/build/index.php');
        $this->assertFileExists($this->tempDirectory.'/build/wp-content/themes/ymir/index.php');
        $this->assertFileDoesNotExist($this->tempDirectory.'/build/wp-content/themes/twentytwenty/style.css');
        $this->assertFileDoesNotExist($this->tempDirectory.'/build/wp-content/uploads/photo.jpg');
    }

    public function testPerformCopiesTrackedIgnoredFileNamedZero(): void
    {
        $this->createProjectFiles(['.gitignore' => "/0\n", '0' => 'zero']);
        $this->trackFiles(['.gitignore', '0']);

        $output = \Mockery::mock(Output::class);
        $output->shouldReceive('warning')->once();
        $output->shouldReceive('list')->once()->with(['0']);
        $output->shouldReceive('newLine')->once();

        $this->performWithWordPressProject($output);

        $this->assertFileExists($this->tempDirectory.'/build/0');
    }

    public function testPerformSummarizesManyTrackedIgnoredFilesByDirectory(): void
    {
        $files = ['.gitignore' => "wp-content/themes/*\n!wp-content/themes/ymir/**\n", 'wp-content/themes/ymir/style.css' => 'style'];

        foreach (range(1, 11) as $number) {
            $files["wp-content/themes/ymir/templates/template-{$number}.php"] = '<?php';
        }

        $this->createProjectFiles($files);
        $this->trackFiles(array_keys($files));

        $output = \Mockery::mock(Output::class);
        $output->shouldReceive('warning')->once();
        $output->shouldReceive('list')->once()->with(['wp-content/themes/ymir/style.css', 'wp-content/themes/ymir/templates/ (11 files)']);
        $output->shouldReceive('newLine')->once();

        $this->performWithWordPressProject($output);

        $this->assertFileExists($this->tempDirectory.'/build/wp-content/themes/ymir/templates/template-11.php');
    }

    public function testPerformUsesGitignoreRulesWhenProjectIsNotAGitRepository(): void
    {
        $this->createProjectFiles([
            '.gitignore' => "wp-content/themes/*\n!wp-content/themes/ymir/style.css\n",
            'index.php' => '<?php',
            'wp-content/themes/twentytwenty/style.css' => 'ignored',
        ]);

        $this->performWithWordPressProject(\Mockery::mock(Output::class));

        $this->assertFileExists($this->tempDirectory.'/build/index.php');
        $this->assertFileDoesNotExist($this->tempDirectory.'/build/wp-content/themes/twentytwenty/style.css');
    }

    public function testPerformWarnsWhenGitCannotListTrackedIgnoredFiles(): void
    {
        $this->createProjectFiles(['.gitignore' => "wp-content/themes/*\n", 'index.php' => '<?php']);
        $this->trackFiles(['.gitignore', 'index.php']);
        file_put_contents($this->tempDirectory.'/project/.git/index', 'corrupt');

        $output = \Mockery::mock(Output::class);
        $output->shouldReceive('warning')->once()->with(\Mockery::pattern('/^Unable to find committed files that "\.gitignore" rules ignore, so the build may be missing some of them: .+/'));

        $this->performWithWordPressProject($output);

        $this->assertFileExists($this->tempDirectory.'/build/index.php');
    }

    private function createProjectFiles(array $files): void
    {
        foreach ($files as $path => $content) {
            (new Filesystem())->dumpFile($this->tempDirectory.'/project/'.$path, $content);
        }
    }

    private function getGitExecutableWithoutTrackedIgnoredFiles(): GitExecutable
    {
        $gitExecutable = \Mockery::mock(GitExecutable::class);
        $gitExecutable->shouldReceive('getTrackedIgnoredFiles')->andReturn([]);

        return $gitExecutable;
    }

    private function performWithWordPressProject(Output $output): void
    {
        $context = \Mockery::mock(ExecutionContext::class);
        $environmentConfiguration = \Mockery::mock(EnvironmentConfiguration::class);
        $projectConfiguration = \Mockery::mock(ProjectConfiguration::class);

        $context->shouldReceive('getOutput')->andReturn($output);
        $context->shouldReceive('getProjectConfiguration')->andReturn($projectConfiguration);
        $environmentConfiguration->shouldReceive('getBuildIncludePaths')->andReturn([]);
        $environmentConfiguration->shouldReceive('isImageDeploymentType')->andReturn(false);
        $projectConfiguration->shouldReceive('getProjectType')->andReturn(new WordPressProjectType(new Filesystem(), \Mockery::mock(GitHubClient::class), \Mockery::mock(WpCliExecutable::class)));

        (new CopyProjectFilesStep($this->tempDirectory.'/build', new Filesystem(), new GitExecutable(), $this->tempDirectory.'/project'))
            ->perform($context, $environmentConfiguration);
    }

    private function trackFiles(array $paths): void
    {
        Process::runWithArguments('git', ['init', '--quiet'], $this->tempDirectory.'/project');
        Process::runWithArguments('git', array_merge(['add', '--force'], $paths), $this->tempDirectory.'/project');
    }
}
