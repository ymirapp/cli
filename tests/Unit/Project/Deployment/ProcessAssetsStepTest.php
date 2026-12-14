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

namespace Ymir\Cli\Tests\Unit\Project\Deployment;

use Ymir\Cli\ApiClient;
use Ymir\Cli\Console\Input;
use Ymir\Cli\Console\Output;
use Ymir\Cli\Exception\Project\DeploymentFailedException;
use Ymir\Cli\ExecutionContext;
use Ymir\Cli\FileUploader;
use Ymir\Cli\Project\Deployment\ProcessAssetsStep;
use Ymir\Cli\Resource\ResourceCollection;
use Ymir\Cli\Tests\Factory\DeploymentFactory;
use Ymir\Cli\Tests\Factory\EnvironmentFactory;
use Ymir\Cli\Tests\Factory\ProjectFactory;
use Ymir\Cli\Tests\TestCase;

class ProcessAssetsStepTest extends TestCase
{
    private const STORE_REQUEST = ['command' => 'store', 'uri' => 'https://example.com', 'headers' => []];

    public static function incompleteAssetRequests(): array
    {
        $missingRequest = 'The Ymir API did not return a signed request for " logo.svg". Check the asset path and retry the deployment.';
        $unsupportedCommand = 'The Ymir API did not return a supported asset command for " logo.svg".';

        return [
            'missing request' => [[], $missingRequest],
            'different path' => [['logo.svg' => self::STORE_REQUEST], $missingRequest],
            'missing command' => [[' logo.svg' => ['uri' => 'https://example.com/logo.svg', 'headers' => []]], $unsupportedCommand],
            'unsupported command' => [[' logo.svg' => ['command' => 'skip'] + self::STORE_REQUEST], $unsupportedCommand],
            'missing URI' => [[' logo.svg' => ['command' => 'store', 'headers' => []]], $missingRequest],
            'empty URI' => [[' logo.svg' => ['uri' => ''] + self::STORE_REQUEST], $missingRequest],
            'non-string URI' => [[' logo.svg' => ['uri' => true] + self::STORE_REQUEST], $missingRequest],
            'missing headers' => [[' logo.svg' => ['command' => 'copy', 'uri' => 'https://example.com/logo.svg']], $missingRequest],
        ];
    }

    public function testPerformDoesNotSkipIfAssetsHashMatchButStatusIsNotFinished(): void
    {
        $assetsDirectory = sys_get_temp_dir().'/ymir-assets-test-'.uniqid();
        mkdir($assetsDirectory);
        file_put_contents($assetsDirectory.'/test.txt', 'test content');

        $apiClient = \Mockery::mock(ApiClient::class);
        $context = \Mockery::mock(ExecutionContext::class);
        $deployment = DeploymentFactory::create(['assets_hash' => 'hash']);
        $environment = EnvironmentFactory::create();
        $input = \Mockery::mock(Input::class);
        $output = \Mockery::mock(Output::class)->shouldIgnoreMissing();
        $project = ProjectFactory::create();
        $uploader = \Mockery::mock(FileUploader::class);

        $context->shouldReceive('getProject')->once()
                ->andReturn($project);

        $context->shouldReceive('getApiClient')->once()
                ->andReturn($apiClient);

        $context->shouldReceive('getOutput')->once()
                ->andReturn($output);

        $context->shouldReceive('getInput')->once()
                ->andReturn($input);

        $input->shouldReceive('getBooleanOption')->once()
              ->with('force-assets')
              ->andReturn(false);

        $apiClient->shouldReceive('getDeployments')->once()
                  ->with($project, $environment)
                  ->andReturn(new ResourceCollection([
                      DeploymentFactory::create(['status' => 'failed', 'assets_hash' => 'hash']),
                  ]));

        $output->shouldReceive('info')->once()
               ->with(sprintf('Processing <comment>%s</comment> assets', $project->getName()));

        $apiClient->shouldReceive('getSignedAssetRequests')->once()
                  ->andReturn(collect(['test.txt' => self::STORE_REQUEST]));

        $uploader->shouldReceive('batch')->once();

        $step = new ProcessAssetsStep($assetsDirectory, $uploader);

        $step->perform($context, $deployment, $environment);

        unlink($assetsDirectory.'/test.txt');
        rmdir($assetsDirectory);
    }

    /**
     * @dataProvider incompleteAssetRequests
     */
    public function testPerformFailsBeforeCopyingOrUploadingWhenAnAssetIsUnsigned(array $logoRequest, string $expectedMessage): void
    {
        $assetsDirectory = sys_get_temp_dir().'/ymir-assets-test-'.uniqid();
        mkdir($assetsDirectory);
        file_put_contents($assetsDirectory.'/style.css', 'styles');
        file_put_contents($assetsDirectory.'/app.js', 'script');
        file_put_contents($assetsDirectory.'/ logo.svg', 'image');

        $apiClient = \Mockery::mock(ApiClient::class);
        $context = \Mockery::mock(ExecutionContext::class);
        $input = \Mockery::mock(Input::class);
        $uploader = \Mockery::mock(FileUploader::class);

        $context->shouldReceive('getProject')->andReturn(ProjectFactory::create());
        $context->shouldReceive('getApiClient')->andReturn($apiClient);
        $context->shouldReceive('getOutput')->andReturn(\Mockery::mock(Output::class)->shouldIgnoreMissing());
        $context->shouldReceive('getInput')->andReturn($input);
        $input->shouldReceive('getBooleanOption')->with('force-assets')->andReturn(true);

        $apiClient->shouldReceive('getSignedAssetRequests')->once()
                  ->andReturn(collect([
                      'style.css' => ['command' => 'copy', 'uri' => 'https://example.com/style.css', 'headers' => []],
                      'app.js' => self::STORE_REQUEST,
                  ] + $logoRequest));
        $uploader->shouldNotReceive('batch');

        try {
            (new ProcessAssetsStep($assetsDirectory, $uploader))->perform($context, DeploymentFactory::create(), EnvironmentFactory::create());
            $this->fail('Expected the deployment to stop before transferring assets');
        } catch (DeploymentFailedException $exception) {
            $this->assertSame($expectedMessage, $exception->getMessage());
        } finally {
            unlink($assetsDirectory.'/style.css');
            unlink($assetsDirectory.'/app.js');
            unlink($assetsDirectory.'/ logo.svg');
            rmdir($assetsDirectory);
        }
    }

    public function testPerformForcesAssetsProcessing(): void
    {
        $assetsDirectory = sys_get_temp_dir().'/ymir-assets-test-'.uniqid();
        mkdir($assetsDirectory);
        file_put_contents($assetsDirectory.'/test.txt', 'test content');

        $apiClient = \Mockery::mock(ApiClient::class);
        $context = \Mockery::mock(ExecutionContext::class);
        $deployment = DeploymentFactory::create(['assets_hash' => 'hash']);
        $environment = EnvironmentFactory::create();
        $input = \Mockery::mock(Input::class);
        $output = \Mockery::mock(Output::class)->shouldIgnoreMissing();
        $project = ProjectFactory::create();
        $uploader = \Mockery::mock(FileUploader::class);

        $context->shouldReceive('getProject')->once()
                ->andReturn($project);

        $context->shouldReceive('getApiClient')->once()
                ->andReturn($apiClient);

        $context->shouldReceive('getOutput')->once()
                ->andReturn($output);

        $context->shouldReceive('getInput')->once()
                ->andReturn($input);

        $input->shouldReceive('getBooleanOption')->once()
              ->with('force-assets')
              ->andReturn(true);

        $apiClient->shouldReceive('getDeployments')->never();

        $output->shouldReceive('info')->once()
               ->with(sprintf('Processing <comment>%s</comment> assets', $project->getName()));

        $apiClient->shouldReceive('getSignedAssetRequests')->once()
                  ->andReturn(collect(['test.txt' => self::STORE_REQUEST]));

        $uploader->shouldReceive('batch')->once();

        $step = new ProcessAssetsStep($assetsDirectory, $uploader);

        $step->perform($context, $deployment, $environment);

        unlink($assetsDirectory.'/test.txt');
        rmdir($assetsDirectory);
    }

    public function testPerformProcessesAssets(): void
    {
        $assetsDirectory = sys_get_temp_dir().'/ymir-assets-test-'.uniqid();
        mkdir($assetsDirectory);
        file_put_contents($assetsDirectory.'/test.txt', 'test content');

        $apiClient = \Mockery::mock(ApiClient::class);
        $context = \Mockery::mock(ExecutionContext::class);
        $deployment = DeploymentFactory::create(['assets_hash' => 'hash']);
        $environment = EnvironmentFactory::create();
        $input = \Mockery::mock(Input::class);
        $output = \Mockery::mock(Output::class)->shouldIgnoreMissing();
        $project = ProjectFactory::create();
        $uploader = \Mockery::mock(FileUploader::class);

        $context->shouldReceive('getProject')->once()
                ->andReturn($project);

        $context->shouldReceive('getApiClient')->once()
                ->andReturn($apiClient);

        $context->shouldReceive('getOutput')->once()
                ->andReturn($output);

        $context->shouldReceive('getInput')->once()
                ->andReturn($input);

        $input->shouldReceive('getBooleanOption')->once()
              ->with('force-assets')
              ->andReturn(false);

        $apiClient->shouldReceive('getDeployments')->once()
                  ->with($project, $environment)
                  ->andReturn(new ResourceCollection([]));

        $output->shouldReceive('info')->once()
               ->with(sprintf('Processing <comment>%s</comment> assets', $project->getName()));

        $apiClient->shouldReceive('getSignedAssetRequests')->once()
                  ->andReturn(collect(['test.txt' => self::STORE_REQUEST]));

        $uploader->shouldReceive('batch')->once();

        $step = new ProcessAssetsStep($assetsDirectory, $uploader);

        $step->perform($context, $deployment, $environment);

        unlink($assetsDirectory.'/test.txt');
        rmdir($assetsDirectory);
    }

    public function testPerformSkipsIfNoAssetsChangeDetected(): void
    {
        $apiClient = \Mockery::mock(ApiClient::class);
        $context = \Mockery::mock(ExecutionContext::class);
        $deployment = DeploymentFactory::create(['assets_hash' => 'hash']);
        $environment = EnvironmentFactory::create();
        $input = \Mockery::mock(Input::class);
        $output = \Mockery::mock(Output::class)->shouldIgnoreMissing();
        $project = ProjectFactory::create();
        $uploader = \Mockery::mock(FileUploader::class);

        $context->shouldReceive('getProject')->once()
                ->andReturn($project);

        $context->shouldReceive('getApiClient')->once()
                ->andReturn($apiClient);

        $context->shouldReceive('getOutput')->once()
                ->andReturn($output);

        $context->shouldReceive('getInput')->once()
                ->andReturn($input);

        $input->shouldReceive('getBooleanOption')->once()
              ->with('force-assets')
              ->andReturn(false);

        $apiClient->shouldReceive('getDeployments')->once()
                  ->with($project, $environment)
                  ->andReturn(new ResourceCollection([
                      DeploymentFactory::create(['status' => 'finished', 'assets_hash' => 'hash']),
                  ]));

        $output->shouldReceive('infoWithWarning')->once()
               ->with('No assets change detected', 'skipping processing assets');

        $step = new ProcessAssetsStep('assets', $uploader);

        $step->perform($context, $deployment, $environment);
    }
}
