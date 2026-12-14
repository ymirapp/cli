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

namespace Ymir\Cli\Project\Deployment;

use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Finder\Finder;
use Ymir\Cli\Console\Output;
use Ymir\Cli\Exception\LogicException;
use Ymir\Cli\Exception\Project\DeploymentFailedException;
use Ymir\Cli\ExecutionContext;
use Ymir\Cli\FileUploader;
use Ymir\Cli\Resource\Model\Deployment;
use Ymir\Cli\Resource\Model\Environment;
use Ymir\Cli\Resource\Model\Project;

class ProcessAssetsStep implements DeploymentStepInterface
{
    /**
     * The assets directory where the asset files were copied to.
     *
     * @var string
     */
    private $assetsDirectory;

    /**
     * The uploader used to upload all the build files.
     *
     * @var FileUploader
     */
    private $uploader;

    /**
     * Constructor.
     */
    public function __construct(string $assetsDirectory, FileUploader $uploader)
    {
        $this->assetsDirectory = $assetsDirectory;
        $this->uploader = $uploader;
    }

    /**
     * {@inheritdoc}
     */
    public function perform(ExecutionContext $context, Deployment $deployment, Environment $environment): void
    {
        $project = $context->getProject();

        if (!$project instanceof Project) {
            throw new LogicException('No project found in the current context');
        }

        $apiClient = $context->getApiClient();
        $deploymentWithAssetsHash = null;
        $output = $context->getOutput();

        if (!$context->getInput()->getBooleanOption('force-assets')) {
            $deploymentWithAssetsHash = $apiClient->getDeployments($project, $environment)
                ->filter(function (Deployment $deployment): bool {
                    return 'finished' === $deployment->getStatus();
                })
                ->first(function (Deployment $previousDeployment) use ($deployment): bool {
                    return $previousDeployment->getAssetsHash() === $deployment->getAssetsHash();
                });
        }

        if (null !== $deploymentWithAssetsHash) {
            $output->infoWithWarning('No assets change detected', 'skipping processing assets');

            return;
        }

        $output->info(sprintf('Processing <comment>%s</comment> assets', $project->getName()));

        $output->writeStep('Getting signed asset URLs');
        $assetFiles = $this->getAssetFiles();
        $signedAssetRequests = $apiClient->getSignedAssetRequests($deployment, $assetFiles->map(function (array $asset) {
            return [
                'path' => mb_convert_encoding($asset['relative_path'], 'UTF-8'),
                'hash' => $asset['hash'],
            ];
        })->all());

        $copyRequests = collect();
        $uploadRequests = collect();

        foreach ($assetFiles as $asset) {
            $request = $signedAssetRequests->get($asset['relative_path']);
            $command = $request['command'] ?? null;
            $uri = $request['uri'] ?? null;

            match (true) {
                !is_string($uri),
                '' === $uri,
                !is_array($request['headers'] ?? null) => throw new DeploymentFailedException(sprintf('The Ymir API did not return a signed request for "%s". Check the asset path and retry the deployment.', $asset['relative_path'])),
                'copy' === $command => $copyRequests->push($request),
                'store' === $command => $uploadRequests->put($asset['real_path'], $request),
                default => throw new DeploymentFailedException(sprintf('The Ymir API did not return a supported asset command for "%s".', $asset['relative_path'])),
            };
        }

        $this->copyAssetFiles($copyRequests, $output);
        $this->uploadAssetFiles($uploadRequests, $output);
    }

    /**
     * Send the given asset file copy requests.
     */
    private function copyAssetFiles(Collection $requests, Output $output): void
    {
        if ($requests->isEmpty()) {
            return;
        }

        $progressBar = new ProgressBar($output);
        $progressBar->setFormat('  > Copying unchanged asset files (<comment>%current%/%max%</comment>)');

        $this->uploader->batch('PUT', $requests, $progressBar);

        $output->newLine();
    }

    /**
     * Get all the asset files.
     */
    private function getAssetFiles(): Collection
    {
        $assetFiles = [];
        $finder = Finder::create()
            ->in($this->assetsDirectory)
            ->files();

        foreach ($finder as $assetFile) {
            $assetFiles[] = [
                'real_path' => $assetFile->getRealPath(),
                'relative_path' => str_replace('\\', '/', $assetFile->getRelativePathname()),
                'hash' => md5_file((string) $assetFile->getRealPath()),
            ];
        }

        return collect($assetFiles);
    }

    /**
     * Send the given asset file upload requests.
     */
    private function uploadAssetFiles(Collection $requests, Output $output): void
    {
        if ($requests->isEmpty()) {
            return;
        }

        $progressBar = new ProgressBar($output);
        $progressBar->setFormat('  > Uploading new asset files (<comment>%current%/%max%</comment>)');

        $requests = LazyCollection::make($requests)->map(function (array $request, string $realFilePath) {
            $request['body'] = fopen($realFilePath, 'r+');

            return $request;
        });

        $this->uploader->batch('PUT', $requests, $progressBar);

        $output->newLine();
    }
}
