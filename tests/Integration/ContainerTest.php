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

namespace Ymir\Cli\Tests\Integration;

use Carbon\Carbon;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;
use Symfony\Component\Filesystem\Filesystem;
use Ymir\Cli\Application;
use Ymir\Cli\Console\Output;
use Ymir\Cli\ExecutionContext;
use Ymir\Cli\GitHubClient;
use Ymir\Cli\Project\Deployment\WarnEndOfLifePhpVersionStep;
use Ymir\Cli\Tests\Factory\DeploymentFactory;
use Ymir\Cli\Tests\Factory\EnvironmentFactory;
use Ymir\Cli\Tests\TestCase;
use Ymir\Sdk\Client;

class ContainerTest extends TestCase
{
    public function testContainerBuilds(): void
    {
        $container = $this->createContainer();
        $container->compile();

        $this->assertTrue($container->has(Application::class));
    }

    public function testOnlyYmirApiRequestsSendTheCliVersionInTheUserAgent(): void
    {
        $handler = new MockHandler([new Response(200, [], '[]'), new Response(200, [], '[]')]);
        $container = $this->createContainer();
        $container->setParameter('version', '1.2.3');
        $container->getDefinition(GuzzleClient::class)->setArgument(0, ['handler' => $handler]);
        $container->getDefinition(Client::class)->setPublic(true);
        $container->getDefinition(GitHubClient::class)->setPublic(true);
        $container->compile();

        $container->get(Client::class)->getTeams();

        $this->assertStringStartsWith('ymir-cli/1.2.3 ymir-sdk-php/', $handler->getLastRequest()->getHeaderLine('User-Agent'));

        $container->get(GitHubClient::class)->getTags('ymirapp/cli');

        $this->assertStringNotContainsString('ymir-cli/', $handler->getLastRequest()->getHeaderLine('User-Agent'));
    }

    public function testWarnEndOfLifePhpVersionStepUsesBuildDirectoryDockerfile(): void
    {
        $filesystem = new Filesystem();
        $projectDirectory = sys_get_temp_dir().'/ymir-container-test-'.uniqid();

        Carbon::setTestNow(Carbon::parse('2026-10-28', 'UTC'));

        try {
            $filesystem->dumpFile($projectDirectory.'/Dockerfile', "FROM ymirapp/php-runtime:php-83\n");
            $filesystem->dumpFile($projectDirectory.'/.ymir/build/Dockerfile', "FROM ymirapp/php-runtime:php-74\n");

            $container = $this->createContainer($projectDirectory);
            $container->getDefinition(WarnEndOfLifePhpVersionStep::class)->setPublic(true);
            $container->compile();

            $context = \Mockery::mock(ExecutionContext::class);
            $output = \Mockery::mock(Output::class);

            $context->shouldReceive('getOutput')->andReturn($output);
            $output->shouldReceive('warning')->once()->with(\Mockery::pattern('/PHP <comment>7\.4<\/comment>/'));
            $output->shouldReceive('newLine')->once();

            $container->get(WarnEndOfLifePhpVersionStep::class)->perform($context, DeploymentFactory::create(['type' => 'deployment', 'configuration' => ['environments' => ['production' => ['deployment' => 'image']]]]), EnvironmentFactory::create(['name' => 'production']));
        } finally {
            Carbon::setTestNow();
            $filesystem->remove($projectDirectory);
        }
    }

    private function createContainer(string $workingDirectory = 'working_directory'): ContainerBuilder
    {
        $applicationDirectory = dirname(__DIR__, 2);
        $container = new ContainerBuilder();

        $container->setParameter('application_directory', $applicationDirectory);
        $container->setParameter('home_directory', 'home_directory');
        $container->setParameter('vendor_directory', $applicationDirectory.'/vendor');
        $container->setParameter('working_directory', $workingDirectory);
        $container->setParameter('ymir_api_url', 'https://example.com/api');

        (new YamlFileLoader($container, new FileLocator()))->load($applicationDirectory.'/config/services.yml');

        return $container;
    }
}
